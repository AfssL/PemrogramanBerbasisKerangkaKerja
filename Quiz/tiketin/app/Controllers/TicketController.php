<?php

namespace App\Controllers;

use App\Services\TicketService;

class TicketController extends BaseController
{
    public function store()
    {
        $ticketService = new TicketService();
        $ticketService->createCategory([
            'event_id'      => (int) $this->request->getPost('event_id'),
            'ticket_name'   => (string) $this->request->getPost('ticket_name'),
            'price'         => (int) $this->request->getPost('price'),
            'quota'         => (int) $this->request->getPost('quota'),
            'max_per_order' => (int) ($this->request->getPost('max_per_order') ?: 4),
            'sale_start'    => (string) $this->request->getPost('sale_start'),
            'sale_end'      => (string) $this->request->getPost('sale_end'),
            'status'        => 'Active',
        ]);

        return redirect()->back()->with('success', 'Kategori tiket berhasil ditambahkan.');
    }
}
