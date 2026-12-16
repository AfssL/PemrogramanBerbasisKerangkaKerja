<?php

namespace App\Models;

use CodeIgniter\Model;

class RegistrationModel extends Model
{
    protected $table         = 'registrations';
    protected $allowedFields = ['event_id', 'user_id', 'attendance'];

    public function participants(int $eventId): array
    {
        return $this->select('registrations.*, users.name, users.email')
            ->join('users', 'users.id = registrations.user_id')
            ->where('event_id', $eventId)
            ->orderBy('users.name')
            ->findAll();
    }
}
