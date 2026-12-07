<?php

namespace App\Services;

use App\Models\BookingModel;
use App\Models\BookingItemModel;
use App\Models\PaymentModel;
use App\Models\PaymentLogModel;
use App\Models\ETicketModel;
use App\Models\ActivityLogModel;
use Config\Database;
use RuntimeException;

class PaymentService
{
    /**
     * Memverifikasi callback webhook dari Payment Gateway (PRD Bagian 11.5).
     */
    public function handleGatewayWebhook(array $data, string $rawPayload, string $signature): string
    {
        $secret        = (string) env('payment.webhookSecret');
        $expectedSig   = hash_hmac('sha256', $rawPayload, $secret);
        $isSigValid    = hash_equals($expectedSig, $signature);

        $bookingCode   = $data['booking_code'] ?? '';
        $gatewayRef    = $data['payment_reference'] ?? ('GW-' . time());
        $method        = $data['payment_method'] ?? 'QRIS';
        $gatewayEvent  = $data['event_id'] ?? ('EVT-' . uniqid());

        $booking = (new BookingModel())->where('booking_code', $bookingCode)->first();
        if (! $booking) {
            throw new RuntimeException('Booking tidak ditemukan.');
        }

        // Idempotency Check: Jika sudah Paid, abaikan callback berulang
        if ($booking['status'] === 'Paid') {
            return 'ALREADY_PAID_IDEMPOTENT';
        }

        $paymentId = (new PaymentModel())->insert([
            'booking_id'        => $booking['id'],
            'payment_reference' => $gatewayRef,
            'payment_method'    => $method,
            'amount'            => $booking['total_amount'],
            'payment_status'    => $isSigValid ? 'Paid' : 'Failed',
            'paid_at'           => $isSigValid ? date('Y-m-d H:i:s') : null,
        ]);

        (new PaymentLogModel())->insert([
            'payment_id'       => $paymentId,
            'gateway_event_id' => $gatewayEvent,
            'payload'          => $rawPayload,
            'signature_valid'  => $isSigValid ? 1 : 0,
            'processed_at'     => date('Y-m-d H:i:s'),
        ]);

        if (! $isSigValid) {
            throw new RuntimeException('Signature webhook tidak valid.');
        }

        $this->verifyAndSettlePayment($bookingCode, $method, $gatewayRef);
        return 'SETTLED_AND_TICKETS_ISSUED';
    }

    /**
     * Mengubah status booking menjadi Paid, memindahkan stok Reserved -> Sold,
     * dan menerbitkan E-Ticket + QR Token unik (FR-045 s.d. FR-047).
     */
    public function verifyAndSettlePayment(string $bookingCode, string $method, string $reference): void
    {
        $db           = Database::connect();
        $bookingModel = new BookingModel();
        $itemModel    = new BookingItemModel();
        $eticketModel = new ETicketModel();

        $db->transException(true)->transStart();

        $booking = $db->query('SELECT * FROM bookings WHERE booking_code = ? FOR UPDATE', [$bookingCode])->getRowArray();
        if (! $booking) {
            throw new RuntimeException('Transaksi booking tidak ditemukan.');
        }

        if ($booking['status'] === 'Paid') {
            $db->transComplete();
            return;
        }

        if ($booking['status'] !== 'Pending') {
            throw new RuntimeException("Status booking ({$booking['status']}) tidak dapat diproses.");
        }

        // 1. Update Booking Status -> Paid
        $bookingModel->update($booking['id'], ['status' => 'Paid']);

        // 2. Catat Pembayaran
        (new PaymentModel())->insert([
            'booking_id'        => $booking['id'],
            'payment_reference' => $reference,
            'payment_method'    => $method,
            'amount'            => $booking['total_amount'],
            'payment_status'    => 'Paid',
            'paid_at'           => date('Y-m-d H:i:s'),
        ]);

        // 3. Pindahkan Stok Reserved -> Sold & Terbitkan E-Ticket untuk tiap unit
        $items = $itemModel->where('booking_id', $booking['id'])->findAll();
        foreach ($items as $item) {
            $qty = (int) $item['quantity'];
            $db->table('ticket_categories')
                ->where('id', $item['ticket_category_id'])
                ->set('reserved_qty', "GREATEST(0, reserved_qty - {$qty})", false)
                ->set('sold_qty', "sold_qty + {$qty}", false)
                ->update();

            for ($i = 1; $i <= $qty; $i++) {
                $ticketCode = 'ETIX-' . $booking['event_id'] . $booking['id'] . '-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);
                $qrToken    = 'QR-' . strtoupper(bin2hex(random_bytes(6)));
                $attendee   = $qty > 1 ? "{$item['attendee_name']} (Peserta #{$i})" : $item['attendee_name'];

                $eticketModel->insert([
                    'booking_item_id' => $item['id'],
                    'ticket_code'     => $ticketCode,
                    'attendee_name'   => $attendee,
                    'attendee_email'  => $item['attendee_email'],
                    'qr_token'        => $qrToken,
                    'status'          => 'Valid',
                    'issued_at'       => date('Y-m-d H:i:s'),
                ]);
            }
        }

        (new ActivityLogModel())->record((int) $booking['user_id'], 'PAYMENT_PAID', "Pembayaran {$bookingCode} ({$method}) terverifikasi. E-Ticket diterbitkan.");

        $db->transComplete();
    }
}
