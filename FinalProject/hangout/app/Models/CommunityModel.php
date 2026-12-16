<?php

namespace App\Models;

use CodeIgniter\Model;

class CommunityModel extends Model
{
    protected $table         = 'communities';
    protected $allowedFields = ['name', 'description'];
    protected $useTimestamps = true;
}
