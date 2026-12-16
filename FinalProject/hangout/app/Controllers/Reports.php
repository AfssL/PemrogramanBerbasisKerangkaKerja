<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\RegistrationModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Dompdf\Dompdf;

class Reports extends BaseController
{
    public function participants(int $eventId)
    {
        $event = (new EventModel())->detailed()->where('events.id', $eventId)->first() ?? throw PageNotFoundException::forPageNotFound();

        return $this->pdf(
            view('reports/participants', ['event' => $event, 'participants' => (new RegistrationModel())->participants($eventId)]),
            "peserta-event-$eventId.pdf"
        );
    }

    public function ticket(int $id)
    {
        // Disaring dengan user_id supaya tiket orang lain tidak bisa diunduh.
        $ticket = (new RegistrationModel())
            ->select('registrations.id, users.name, events.title, events.event_date, events.location, communities.name AS community')
            ->join('users', 'users.id = registrations.user_id')
            ->join('events', 'events.id = registrations.event_id')
            ->join('communities', 'communities.id = events.community_id')
            ->where('registrations.id', $id)
            ->where('registrations.user_id', session('user_id'))
            ->first() ?? throw PageNotFoundException::forPageNotFound();

        return $this->pdf(view('reports/ticket', ['t' => $ticket]), 'tiket-' . kode_tiket($id) . '.pdf');
    }

    public function csv(int $eventId)
    {
        if (! (new EventModel())->find($eventId)) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Cegah isian pengguna dibaca Excel sebagai rumus.
        $safe = static fn (string $v) => preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;

        $out = fopen('php://temp', 'r+');
        fputcsv($out, ['Kode tiket', 'Nama', 'Email', 'Presensi'], ';', '"', '');
        foreach ((new RegistrationModel())->participants($eventId) as $p) {
            fputcsv($out, [kode_tiket($p['id']), $safe($p['name']), $safe($p['email']), $p['attendance']], ';', '"', '');
        }
        rewind($out);

        return $this->response
            ->setContentType('text/csv')
            ->setHeader('Content-Disposition', "attachment; filename=\"peserta-event-$eventId.csv\"")
            ->setBody("\xEF\xBB\xBF" . stream_get_contents($out));
    }

    public function events()
    {
        $events = (new EventModel())->detailed()->orderBy('event_date')->findAll();

        return $this->pdf(view('reports/events', ['events' => $events]), 'rekap-event.pdf');
    }

    private function pdf(string $html, string $filename)
    {
        require_once APPPATH . 'ThirdParty/dompdf/autoload.inc.php';

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4');
        $dompdf->render();

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }
}
