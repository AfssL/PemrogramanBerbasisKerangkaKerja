<?php

namespace App\Controllers;

use App\Services\ReportService;
use App\Models\ActivityLogModel;

class DashboardController extends BaseController
{
    public function customer()
    {
        return redirect()->to('/customer/bookings');
    }

    public function organizer()
    {
        $reportService = new ReportService();
        $stats         = $reportService->getSummaryStats(session()->get('user_id'));

        return view('admin/dashboard', [
            'title' => 'Dashboard Event Organizer – TIKETIN',
            'stats' => $stats,
            'logs'  => (new ActivityLogModel())->orderBy('id', 'DESC')->findAll(15),
        ]);
    }

    public function admin()
    {
        $reportService = new ReportService();
        $stats         = $reportService->getSummaryStats();

        return view('admin/dashboard', [
            'title' => 'Dashboard Super Admin – TIKETIN',
            'stats' => $stats,
            'logs'  => (new ActivityLogModel())->orderBy('id', 'DESC')->findAll(20),
        ]);
    }
}
