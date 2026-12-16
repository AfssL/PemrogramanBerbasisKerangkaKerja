<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\RegistrationModel;

/** Presensi cepat: pilih event, ketik kode tiket, peserta ditandai hadir. */
class Checkin extends BaseController
{
    public function index()
    {
        $events  = (new EventModel())->orderBy('event_date', 'DESC')->findAll();
        $eventId = (int) $this->request->getGet('event');

        if (! $eventId) {
            // Bawaan: event terdekat mulai hari ini.
            $next    = (new EventModel())->where('event_date >=', date('Y-m-d 00:00:00'))->orderBy('event_date')->first();
            $eventId = (int) ($next['id'] ?? $events[0]['id'] ?? 0);
        }

        $participants = $eventId ? (new RegistrationModel())->participants($eventId) : [];

        return view('checkin/index', [
            'events'  => $events,
            'eventId' => $eventId,
            'total'   => count($participants),
            'present' => array_values(array_filter($participants, static fn ($p) => $p['attendance'] === 'hadir')),
        ]);
    }

    public function store()
    {
        $eventId = (int) $this->request->getPost('event');
        $code    = strtoupper(trim((string) $this->request->getPost('code')));
        $back    = redirect()->to('/checkin?event=' . $eventId);

        if (! preg_match('/^(?:HO-?)?0*([1-9]\d{0,9})$/', $code, $match)) {
            return $back->with('error', 'Format kode salah. Contoh yang benar: HO-00012.');
        }

        $model  = new RegistrationModel();
        $ticket = $model->select('registrations.*, users.name')
            ->join('users', 'users.id = registrations.user_id')
            ->where('registrations.id', (int) $match[1])
            ->where('registrations.event_id', $eventId)
            ->first();

        if (! $ticket) {
            return $back->with('error', 'Kode tiket tidak terdaftar di event ini.');
        }
        if ($ticket['attendance'] === 'hadir') {
            return $back->with('error', $ticket['name'] . ' sudah dipresensi sebelumnya.');
        }

        (new RegistrationModel())->update($ticket['id'], ['attendance' => 'hadir']);

        return $back->with('success', $ticket['name'] . ' tercatat hadir.');
    }
}
