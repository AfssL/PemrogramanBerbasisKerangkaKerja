<?php

namespace App\Controllers;

use App\Services\QRCodeService;
use App\Models\CheckInModel;

class ValidationController extends BaseController
{
    public function index()
    {
        $checkInModel = new CheckInModel();
        return view('officer/checkin', [
            'title'            => 'Validasi QR Code Gate – TIKETIN',
            'recentCheckins'   => $checkInModel->getRecentCheckins(15),
            'validationResult' => session()->getFlashdata('validationResult'),
        ]);
    }

    public function scan()
    {
        $token     = strtoupper(trim((string) $this->request->getPost('qr_token')));
        $officerId = (int) session()->get('user_id');

        $qrService = new QRCodeService();
        $result    = $qrService->validateAndCheckIn($token, $officerId);

        return redirect()->to('/officer/checkin')->with('validationResult', $result);
    }

    public function history()
    {
        $checkInModel = new CheckInModel();
        return view('officer/history', [
            'title'    => 'Riwayat Check-in Peserta – TIKETIN',
            'checkins' => $checkInModel->getRecentCheckins(100),
        ]);
    }
}
