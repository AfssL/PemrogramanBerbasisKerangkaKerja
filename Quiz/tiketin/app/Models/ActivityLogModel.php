<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table         = 'activity_logs';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['user_id', 'activity', 'description', 'ip_address', 'created_at'];

    public function record(?int $userId, string $activity, string $description, string $ip = '127.0.0.1'): void
    {
        $this->insert([
            'user_id'     => $userId,
            'activity'    => $activity,
            'description' => $description,
            'ip_address'  => $ip,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
