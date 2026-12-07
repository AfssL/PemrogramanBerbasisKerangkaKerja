<?php

namespace App\Controllers;

use App\Models\ETicketModel;
use Dompdf\Dompdf;

class ETicketController extends BaseController
{
    public function index()
    {
        $tickets = (new ETicketModel())->getTicketsByUser(session()->get('user_id'));
        return view('customer/tickets', [
            'title'   => 'Tiket Saya (E-Ticket) – TIKETIN',
            'tickets' => $tickets,
        ]);
    }

    public function downloadPdf(string $ticketCode)
    {
        $ticket = (new ETicketModel())->getTicketDetailByCode($ticketCode);
        if (! $ticket) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('E-Ticket tidak ditemukan.');
        }

        $html   = view('customer/eticket_pdf', ['ticket' => $ticket]);
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'portrait');
        $dompdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setBody($dompdf->output());
    }
}
