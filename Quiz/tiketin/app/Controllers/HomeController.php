<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\EventCategoryModel;
use App\Models\TicketCategoryModel;

class HomeController extends BaseController
{
    public function index()
    {
        $eventModel    = new EventModel();
        $categoryModel = new EventCategoryModel();
        $ticketModel   = new TicketCategoryModel();

        $category = $this->request->getGet('category');
        $keyword  = $this->request->getGet('q');

        $events = $eventModel->getPublishedEvents($category, $keyword);
        foreach ($events as &$ev) {
            $ev['tickets'] = $ticketModel->where('event_id', $ev['id'])->findAll();
        }

        return view('home/index', [
            'title'            => 'TIKETIN – Platform Tiket Event Terpercaya',
            'events'           => $events,
            'categories'       => $categoryModel->findAll(),
            'selectedCategory' => $category ?? 'Semua Event',
            'searchQuery'      => $keyword ?? '',
        ]);
    }
}
