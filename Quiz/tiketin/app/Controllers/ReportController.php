<?php

namespace App\Controllers;

use App\Services\ReportService;

class ReportController extends BaseController
{
    public function index()
    {
        $reportService = new ReportService();
        $organizerId   = session()->get('role_name') === 'organizer' ? session()->get('user_id') : null;

        return view('admin/reports', [
            'title'    => 'Laporan Penjualan & Kehadiran – TIKETIN',
            'bookings' => $reportService->getTransactionReport($organizerId),
            'stats'    => $reportService->getSummaryStats($organizerId),
        ]);
    }

    public function exportCsv()
    {
        $reportService = new ReportService();
        $organizerId   = session()->get('role_name') === 'organizer' ? session()->get('user_id') : null;
        $rows          = $reportService->getTransactionReport($organizerId);

        $filename = 'Laporan_TIKETIN_' . date('Y-m-d') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        $output = fopen('php://output', 'w');
        fputcsv($output, ['Booking Code', 'Customer', 'Event', 'Subtotal', 'Admin Fee', 'Total Amount', 'Status', 'Booking Date']);
        foreach ($rows as $row) {
            fputcsv($output, [
                $row['booking_code'],
                $row['customer_name'] ?? '-',
                $row['event_name'] ?? '-',
                $row['subtotal'],
                $row['admin_fee'],
                $row['total_amount'],
                $row['status'],
                $row['booking_date'],
            ]);
        }
        fclose($output);
        exit;
    }
}
