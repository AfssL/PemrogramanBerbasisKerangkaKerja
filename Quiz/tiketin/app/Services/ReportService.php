<?php

namespace App\Services;

use App\Models\EventModel;
use App\Models\BookingModel;
use App\Models\ETicketModel;
use Config\Database;

class ReportService
{
    public function getSummaryStats(?int $organizerId = null): array
    {
        $db           = Database::connect();
        $eventModel   = new EventModel();
        $bookingModel = new BookingModel();
        $eticketModel = new ETicketModel();

        if ($organizerId !== null) {
            $eventModel->where('organizer_id', $organizerId);
        }
        $totalEvents = $eventModel->countAllResults();

        $paidBuilder = $bookingModel->where('status', 'Paid');
        $paidList    = $paidBuilder->findAll();
        $revenue     = array_sum(array_column($paidList, 'total_amount'));

        $soldRow = $db->table('ticket_categories')->selectSum('sold_qty')->get()->getRowArray();
        $totalSold = (int) ($soldRow['sold_qty'] ?? 0);

        $totalTickets   = $eticketModel->countAllResults();
        $checkedInCount = (new ETicketModel())->where('status', 'Used')->countAllResults();

        return [
            'total_events'     => $totalEvents,
            'total_tickets'    => $totalSold,
            'total_revenue'    => $revenue,
            'paid_count'       => count($paidList),
            'total_etickets'   => $totalTickets,
            'checked_in_count' => $checkedInCount,
        ];
    }

    public function getTransactionReport(?int $organizerId = null): array
    {
        $db = Database::connect();
        $builder = $db->table('bookings b')
            ->select('b.*, u.name as customer_name, u.email as customer_email, e.event_name')
            ->join('users u', 'u.id = b.user_id', 'left')
            ->join('events e', 'e.id = b.event_id', 'left')
            ->orderBy('b.id', 'DESC');

        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }

        return $builder->get()->getResultArray();
    }
}
