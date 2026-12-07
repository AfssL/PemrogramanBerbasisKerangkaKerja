<?php

namespace App\Controllers;

use App\Services\PaymentService;
use App\Models\PaymentModel;

class PaymentController extends BaseController
{
    public function index()
    {
        $payments = (new PaymentModel())->orderBy('id', 'DESC')->findAll();
        return view('admin/payments', ['title' => 'Histori Pembayaran – TIKETIN', 'payments' => $payments]);
    }

    // Simulasi / Trigger Konfirmasi Pembayaran Gateway
    public function create()
    {
        $bookingCode = (string) $this->request->getPost('booking_code');
        $method      = (string) ($this->request->getPost('payment_method') ?: 'QRIS');

        try {
            $paymentService = new PaymentService();
            $paymentService->verifyAndSettlePayment($bookingCode, $method, 'SIM-' . time());
            return redirect()->to('/customer/tickets')->with('success', 'Pembayaran terverifikasi! E-Ticket & QR Code berhasil diterbitkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // Endpoint Webhook Resmi Payment Gateway (PRD Bagian 11.5)
    public function webhook()
    {
        $rawPayload = $this->request->getBody();
        $signature  = $this->request->getHeaderLine('X-Callback-Signature');
        $data       = json_decode($rawPayload, true) ?? $this->request->getPost();

        try {
            $paymentService = new PaymentService();
            $result = $paymentService->handleGatewayWebhook($data, $rawPayload, $signature);
            return $this->response->setJSON(['status' => 'ok', 'result' => $result]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
