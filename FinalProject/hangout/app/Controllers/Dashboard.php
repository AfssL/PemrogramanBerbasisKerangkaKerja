<?php

namespace App\Controllers;

use App\Models\EventModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $db  = db_connect();
        $now = date('Y-m-d H:i:s');

        if (session('role') === 'admin') {
            $stats = [
                'Total event'       => $db->table('events')->countAll(),
                'Event mendatang'   => $db->table('events')->where('event_date >=', $now)->countAllResults(),
                'Komunitas'         => $db->table('communities')->countAll(),
                'Total pendaftaran' => $db->table('registrations')->countAll(),
            ];
        } else {
            $mine = static fn () => $db->table('registrations')->join('events', 'events.id = registrations.event_id')->where('user_id', session('user_id'));
            $stats = [
                'Event kuikuti'     => $mine()->countAllResults(),
                'Akan datang'       => $mine()->where('event_date >=', $now)->countAllResults(),
                'Sudah hadir'       => $mine()->where('attendance', 'hadir')->countAllResults(),
                'Komunitas tersedia' => $db->table('communities')->countAll(),
            ];
        }

        $perCategory = $db->table('categories c')
            ->select('c.name, COUNT(e.id) AS total')
            ->join('events e', 'e.category_id = c.id', 'left')
            ->groupBy('c.id, c.name')
            ->orderBy('total', 'DESC')
            ->get()->getResultArray();

        $upcoming = (new EventModel())->detailed()->where('event_date >=', $now)->orderBy('event_date')->findAll(5);

        $latest = session('role') !== 'admin' ? [] : $db->table('registrations r')
            ->select('r.created_at, u.name, e.title, e.id AS event_id')
            ->join('users u', 'u.id = r.user_id')
            ->join('events e', 'e.id = r.event_id')
            ->orderBy('r.id', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        return view('dashboard', compact('stats', 'perCategory', 'upcoming', 'latest'));
    }
}
