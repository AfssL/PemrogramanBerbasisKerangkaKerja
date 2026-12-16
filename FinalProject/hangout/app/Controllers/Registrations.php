<?php

namespace App\Controllers;

use App\Models\RegistrationModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Registrations extends BaseController
{
    public function join(int $eventId)
    {
        $db = db_connect();
        $db->transStart();

        // FOR UPDATE mengunci baris event supaya kuota tidak jebol saat daftar bersamaan.
        $event = $db->query('SELECT * FROM events WHERE id = ? FOR UPDATE', [$eventId])->getRowArray();
        $error = null;

        if (! $event) {
            $error = 'Event tidak ditemukan.';
        } elseif (strtotime($event['event_date']) <= time()) {
            $error = 'Pendaftaran sudah ditutup.';
        } else {
            $model = new RegistrationModel();
            if ($model->where(['event_id' => $eventId, 'user_id' => session('user_id')])->first()) {
                $error = 'Kamu sudah terdaftar.';
            } elseif ($model->where('event_id', $eventId)->countAllResults() >= (int) $event['quota']) {
                $error = 'Kuota sudah penuh.';
            } else {
                $model->insert(['event_id' => $eventId, 'user_id' => session('user_id')]);
            }
        }

        $db->transComplete();

        return $error
            ? redirect()->back()->with('error', $error)
            : redirect()->back()->with('success', 'Berhasil daftar. Sampai ketemu di lokasi!');
    }

    public function cancel(int $eventId)
    {
        $event = db_connect()->table('events')->where('id', $eventId)->get()->getRowArray();

        if (! $event || strtotime($event['event_date']) <= time()) {
            return redirect()->back()->with('error', 'Pendaftaran tidak bisa dibatalkan.');
        }

        (new RegistrationModel())->where(['event_id' => $eventId, 'user_id' => session('user_id')])->delete();

        return redirect()->back()->with('success', 'Pendaftaran dibatalkan.');
    }

    public function mine()
    {
        $rows = (new RegistrationModel())
            ->select('registrations.id AS ticket_id, registrations.attendance, events.id, events.title, events.event_date, events.location, events.poster, communities.name AS community, categories.name AS category')
            ->join('events', 'events.id = registrations.event_id')
            ->join('communities', 'communities.id = events.community_id')
            ->join('categories', 'categories.id = events.category_id')
            ->where('user_id', session('user_id'))
            ->orderBy('events.event_date')
            ->findAll();

        $upcoming = array_values(array_filter($rows, static fn ($r) => strtotime($r['event_date']) > time()));
        $history  = array_reverse(array_values(array_filter($rows, static fn ($r) => strtotime($r['event_date']) <= time())));

        return view('events/mine', [
            'upcoming' => $upcoming,
            'history'  => $history,
            'attended' => count(array_filter($rows, static fn ($r) => $r['attendance'] === 'hadir')),
            'tab'      => $this->request->getGet('tab') === 'history' ? 'history' : 'upcoming',
        ]);
    }

    public function attendance(int $id)
    {
        $model        = new RegistrationModel();
        $registration = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $status       = $this->request->getPost('attendance');

        if (! in_array($status, ['terdaftar', 'hadir', 'absen'], true)) {
            return redirect()->back()->with('error', 'Status presensi tidak valid.');
        }

        $model->update($id, ['attendance' => $status]);

        return redirect()->to('/events/' . $registration['event_id'])->with('success', 'Presensi diperbarui.');
    }
}
