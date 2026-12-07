<?php

namespace App\Services;

use App\Models\ETicketModel;
use App\Models\CheckInModel;
use App\Models\ActivityLogModel;
use Config\Database;

class QRCodeService
{
    /**
     * Validasi atomik QR Token saat check-in di gerbang acara (PRD Bagian 11.4).
     */
    public function validateAndCheckIn(string $token, int $officerId): array
    {
        $db           = Database::connect();
        $eticketModel = new ETicketModel();
        $checkInModel = new CheckInModel();

        $db->transStart();

        $ticket = $db->query(
            'SELECT * FROM e_tickets WHERE qr_token = ? OR ticket_code = ? FOR UPDATE',
            [$token, $token]
        )->getRowArray();

        if (! $ticket) {
            $db->transComplete();
            return [
                'success' => false,
                'reason'  => 'Tiket Tidak Ditemukan / Token Tidak Valid',
                'detail'  => "Token '{$token}' tidak terdaftar dalam sistem.",
            ];
        }

        if ($ticket['status'] === 'Used') {
            $db->transComplete();
            (new ActivityLogModel())->record($officerId, 'QR_DUPLICATE_ALERT', "Percobaan scan ulang tiket terpakai: {$ticket['ticket_code']}");
            return [
                'success' => false,
                'reason'  => 'TIKET SUDAH DIGUNAKAN (DUPLICATE SCAN)',
                'detail'  => "Tiket {$ticket['ticket_code']} atas nama {$ticket['attendee_name']} sudah digunakan check-in sebelumnya.",
            ];
        }

        if ($ticket['status'] !== 'Valid') {
            $db->transComplete();
            return [
                'success' => false,
                'reason'  => 'Tiket Dibatalkan',
                'detail'  => "Tiket {$ticket['ticket_code']} berstatus {$ticket['status']}.",
            ];
        }

        // Ubah status menjadi Used & catat ke tabel check_ins
        $checkinTime = date('Y-m-d H:i:s');
        $eticketModel->update($ticket['id'], ['status' => 'Used']);
        $checkInModel->insert([
            'e_ticket_id'  => $ticket['id'],
            'officer_id'   => $officerId,
            'checkin_time' => $checkinTime,
            'status'       => 'Success',
        ]);

        (new ActivityLogModel())->record($officerId, 'CHECKIN_SUCCESS', "Check-in berhasil: {$ticket['ticket_code']} ({$ticket['attendee_name']})");

        $db->transComplete();

        $ticket['checkin_time'] = $checkinTime;
        return [
            'success' => true,
            'ticket'  => $ticket,
        ];
    }
}
