<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'booking_code', 'user_id', 'event_id', 'booking_date',
        'subtotal', 'admin_fee', 'discount', 'total_amount', 'status', 'expired_at'
    ];

    public function getUserBookings(int $userId): array
    {
        return $this->select('bookings.*, events.event_name, events.venue, events.event_date')
            ->join('events', 'events.id = bookings.event_id', 'left')
            ->where('bookings.user_id', $userId)
            ->orderBy('bookings.id', 'DESC')
            ->findAll();
    }
}
