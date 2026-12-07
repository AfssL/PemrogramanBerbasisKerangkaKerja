<?php

namespace App\Models;

use CodeIgniter\Model;

class CheckInModel extends Model
{
    protected $table         = 'check_ins';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['e_ticket_id', 'officer_id', 'checkin_time', 'status'];

    public function getRecentCheckins(int $limit = 20): array
    {
        return $this->select('check_ins.*, e_tickets.ticket_code, e_tickets.attendee_name, users.name as officer_name')
            ->join('e_tickets', 'e_tickets.id = check_ins.e_ticket_id')
            ->join('users', 'users.id = check_ins.officer_id', 'left')
            ->orderBy('check_ins.id', 'DESC')
            ->findAll($limit);
    }
}
