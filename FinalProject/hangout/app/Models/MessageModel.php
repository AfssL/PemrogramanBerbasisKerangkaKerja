<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table         = 'messages';
    protected $allowedFields = ['name', 'email', 'subject', 'body', 'is_read'];
}
