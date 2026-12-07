<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\EventCategoryModel;
use App\Models\TicketCategoryModel;
use App\Models\ActivityLogModel;

class EventController extends BaseController
{
    public function index()
    {
        return (new HomeController())->index();
    }

    public function show(string $slug)
    {
        $eventModel  = new EventModel();
        $ticketModel = new TicketCategoryModel();

        $event = $eventModel->where('slug', $slug)->first();
        if (! $event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Acara tidak ditemukan.');
        }

        $tickets = $ticketModel->where('event_id', $event['id'])->findAll();
        return view('events/show', [
            'title'   => $event['event_name'] . ' – TIKETIN',
            'event'   => $event,
            'tickets' => $tickets,
        ]);
    }

    public function manage()
    {
        $eventModel  = new EventModel();
        $ticketModel = new TicketCategoryModel();

        $builder = $eventModel->orderBy('id', 'DESC');
        if (session()->get('role_name') === 'organizer') {
            $builder->where('organizer_id', session()->get('user_id'));
        }
        $events = $builder->findAll();

        foreach ($events as &$ev) {
            $ev['tickets'] = $ticketModel->where('event_id', $ev['id'])->findAll();
        }

        return view('admin/events', [
            'title'      => 'Kelola Acara & Kategori Tiket – TIKETIN',
            'events'     => $events,
            'categories' => (new EventCategoryModel())->findAll(),
        ]);
    }

    public function store()
    {
        $eventModel  = new EventModel();
        $ticketModel = new TicketCategoryModel();

        $eventName = trim((string) $this->request->getPost('event_name'));
        $slug      = url_title($eventName, '-', true) . '-' . time();

        // Secure Poster Upload Validation (PRD Bagian 7.3 & NFR)
        $posterName = null;
        $posterFile = $this->request->getFile('poster');
        if ($posterFile && $posterFile->isValid() && ! $posterFile->hasMoved()) {
            $mime = $posterFile->getMimeType();
            if (in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                $posterName = $posterFile->getRandomName();
                $posterFile->move(FCPATH . 'uploads/posters', $posterName);
            }
        }

        $eventId = $eventModel->insert([
            'organizer_id' => session()->get('user_id'),
            'category_id'  => (int) $this->request->getPost('category_id'),
            'event_name'   => $eventName,
            'slug'         => $slug,
            'description'  => (string) $this->request->getPost('description'),
            'poster'       => $posterName,
            'event_date'   => (string) $this->request->getPost('event_date'),
            'start_time'   => (string) $this->request->getPost('start_time'),
            'end_time'     => (string) $this->request->getPost('end_time'),
            'venue'        => (string) $this->request->getPost('venue'),
            'address'      => (string) $this->request->getPost('address'),
            'status'       => 'Published',
        ]);

        // Create Default Ticket Category
        $price = (int) $this->request->getPost('ticket_price');
        $quota = (int) $this->request->getPost('ticket_quota');
        $ticketModel->insert([
            'event_id'      => $eventId,
            'ticket_name'   => (string) ($this->request->getPost('ticket_name') ?: 'Regular Pass'),
            'price'         => $price,
            'quota'         => $quota,
            'reserved_qty'  => 0,
            'sold_qty'      => 0,
            'max_per_order' => 5,
            'sale_start'    => date('Y-m-d H:i:s'),
            'sale_end'      => (string) $this->request->getPost('event_date') . ' 23:59:59',
            'status'        => 'Active',
        ]);

        (new ActivityLogModel())->record(session()->get('user_id'), 'CREATE_EVENT', "Membuat acara: {$eventName}", $this->request->getIPAddress());

        return redirect()->back()->with('success', 'Acara baru berhasil dipublikasikan!');
    }

    public function delete(int $id)
    {
        (new EventModel())->delete($id);
        return redirect()->back()->with('success', 'Acara berhasil diarsipkan/dihapus.');
    }
}
