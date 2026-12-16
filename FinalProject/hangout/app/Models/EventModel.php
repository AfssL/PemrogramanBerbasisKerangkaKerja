<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table         = 'events';
    protected $allowedFields = ['community_id', 'category_id', 'title', 'description', 'location', 'event_date', 'quota', 'poster'];
    protected $useTimestamps = true;

    /** Event lengkap dengan nama komunitas, kategori, dan jumlah peserta. */
    public function detailed(): static
    {
        return $this->select('events.*, communities.name AS community, categories.name AS category')
            ->select('(SELECT COUNT(*) FROM registrations r WHERE r.event_id = events.id) AS participants', false)
            ->join('communities', 'communities.id = events.community_id')
            ->join('categories', 'categories.id = events.category_id');
    }
}
