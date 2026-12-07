<?php

namespace App\Models;

use CodeIgniter\Model;

class ETicketModel extends Model
{
    protected $table         = 'e_tickets';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'booking_item_id', 'ticket_code', 'attendee_name', 'attendee_email', 'qr_token', 'status', 'issued_at'
    ];

    public function getTicketsByUser(int $userId): array
    {
        return $this->select('e_tickets.*, bookings.booking_code, events.event_name, events.event_date, events.start_time, events.venue, ticket_categories.ticket_name')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->where('bookings.user_id', $userId)
            ->orderBy('e_tickets.id', 'DESC')
            ->findAll();
    }

    public function getTicketDetailByCode(string $ticketCode): ?array
    {
        return $this->select('e_tickets.*, bookings.booking_code, events.event_name, events.event_date, events.start_time, events.venue, ticket_categories.ticket_name')
            ->join('booking_items', 'booking_items.id = e_tickets.booking_item_id')
            ->join('bookings', 'bookings.id = booking_items.booking_id')
            ->join('events', 'events.id = bookings.event_id')
            ->join('ticket_categories', 'ticket_categories.id = booking_items.ticket_category_id')
            ->where('e_tickets.ticket_code', $ticketCode)
            ->first();
    }
}
