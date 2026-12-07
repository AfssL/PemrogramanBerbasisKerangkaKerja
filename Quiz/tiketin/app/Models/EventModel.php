<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table          = 'events';
    protected $primaryKey     = 'id';
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'organizer_id', 'category_id', 'event_name', 'slug', 'description',
        'poster', 'event_date', 'start_time', 'end_time', 'venue', 'address', 'status'
    ];

    public function getPublishedEvents(?string $category = null, ?string $keyword = null): array
    {
        $builder = $this->select('events.*, event_categories.category_name')
            ->join('event_categories', 'event_categories.id = events.category_id', 'left')
            ->where('events.status', 'Published');

        if ($category && $category !== 'Semua Event') {
            $builder->where('event_categories.category_name', $category);
        }

        if ($keyword) {
            $builder->groupStart()
                ->like('events.event_name', $keyword)
                ->orLike('events.venue', $keyword)
                ->groupEnd();
        }

        return $builder->orderBy('events.event_date', 'ASC')->findAll();
    }
}
