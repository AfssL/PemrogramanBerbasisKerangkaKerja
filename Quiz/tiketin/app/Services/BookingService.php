<?php

namespace App\Services;

use App\Models\BookingModel;
use App\Models\BookingItemModel;
use App\Models\TicketCategoryModel;
use App\Models\ActivityLogModel;
use Config\Database;
use RuntimeException;

class BookingService
{
    /**
     * Membuat booking baru dengan Database Transaction & Row Locking (FOR UPDATE)
     * untuk mencegah overselling (PRD Bagian 8.3, 8.4, dan NFR-007).
     */
    public function createBooking(
        int $userId,
        int $eventId,
        int $ticketCategoryId,
        int $quantity,
        string $attendeeName,
        string $attendeeEmail,
        string $paymentMethod
    ): array {
        $db = Database::connect();
        $db->transException(true)->transStart();

        // Pessimistic Lock pada baris ticket_categories
        $ticket = $db->query(
            'SELECT * FROM ticket_categories WHERE id = ? AND event_id = ? FOR UPDATE',
            [$ticketCategoryId, $eventId]
        )->getRowArray();

        if (! $ticket || $ticket['status'] !== 'Active') {
            throw new RuntimeException('Kategori tiket tidak tersedia.');
        }

        $available = (int) $ticket['quota'] - (int) $ticket['reserved_qty'] - (int) $ticket['sold_qty'];
        if ($quantity < 1 || $quantity > (int) $ticket['max_per_order']) {
            throw new RuntimeException("Jumlah tiket harus antara 1 hingga {$ticket['max_per_order']} per transaksi.");
        }

        if ($available < $quantity) {
            throw new RuntimeException('Maaf, sisa kuota tiket tidak mencukupi.');
        }

        // 1. Reservasi Stok secara Atomik
        $db->table('ticket_categories')
            ->where('id', $ticketCategoryId)
            ->set('reserved_qty', "reserved_qty + {$quantity}", false)
            ->update();

        // 2. Hitung Total Pembayaran (PRD Bagian 11.1)
        $unitPrice   = (int) $ticket['price'];
        $subtotal    = $unitPrice * $quantity;
        $adminFee    = 5000;
        $discount    = 0;
        $totalAmount = $subtotal + $adminFee - $discount;

        $bookingCode   = 'TKT-' . date('Y') . '-' . random_int(1000, 9999);
        $expiryMinutes = (int) (env('booking.expiryMinutes') ?: 15);
        $expiredAt     = date('Y-m-d H:i:s', strtotime("+{$expiryMinutes} minutes"));

        $bookingModel = new BookingModel();
        $bookingId    = $bookingModel->insert([
            'booking_code' => $bookingCode,
            'user_id'      => $userId,
            'event_id'     => $eventId,
            'booking_date' => date('Y-m-d H:i:s'),
            'subtotal'     => $subtotal,
            'admin_fee'    => $adminFee,
            'discount'     => $discount,
            'total_amount' => $totalAmount,
            'status'       => 'Pending',
            'expired_at'   => $expiredAt,
        ]);

        // 3. Simpan Snapshot Harga pada booking_items (PRD Bagian 8.3)
        (new BookingItemModel())->insert([
            'booking_id'         => $bookingId,
            'ticket_category_id' => $ticketCategoryId,
            'quantity'           => $quantity,
            'unit_price'         => $unitPrice,
            'subtotal'           => $subtotal,
            'attendee_name'      => $attendeeName,
            'attendee_email'     => $attendeeEmail,
        ]);

        (new ActivityLogModel())->record($userId, 'CREATE_BOOKING', "Booking {$bookingCode} dibuat ({$quantity}x {$ticket['ticket_name']})");

        $db->transComplete();

        return $bookingModel->find($bookingId);
    }

    /**
     * Melepas stok yang direservasi apabila booking kedaluwarsa (FR-034 & PRD 5.2).
     */
    public function releaseExpiredBookings(): int
    {
        $db           = Database::connect();
        $bookingModel = new BookingModel();
        $itemModel    = new BookingItemModel();

        $expiredList = $bookingModel
            ->where('status', 'Pending')
            ->where('expired_at <', date('Y-m-d H:i:s'))
            ->findAll();

        $count = 0;
        foreach ($expiredList as $booking) {
            $db->transStart();
            $items = $itemModel->where('booking_id', $booking['id'])->findAll();
            foreach ($items as $item) {
                $db->table('ticket_categories')
                    ->where('id', $item['ticket_category_id'])
                    ->set('reserved_qty', "GREATEST(0, reserved_qty - {$item['quantity']})", false)
                    ->update();
            }
            $bookingModel->update($booking['id'], ['status' => 'Expired']);
            $db->transComplete();
            $count++;
        }

        return $count;
    }
}
