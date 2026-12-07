<?php

namespace App\Controllers;

use App\Services\BookingService;
use App\Models\BookingModel;

class BookingController extends BaseController
{
    public function index()
    {
        $bookingModel = new BookingModel();
        $bookings     = $bookingModel->getUserBookings(session()->get('user_id'));

        return view('customer/bookings', [
            'title'    => 'Pesanan Saya – TIKETIN',
            'bookings' => $bookings,
        ]);
    }

    public function store()
    {
        $bookingService = new BookingService();

        try {
            $booking = $bookingService->createBooking(
                userId: (int) session()->get('user_id'),
                eventId: (int) $this->request->getPost('event_id'),
                ticketCategoryId: (int) $this->request->getPost('ticket_category_id'),
                quantity: (int) $this->request->getPost('quantity'),
                attendeeName: trim((string) $this->request->getPost('attendee_name')),
                attendeeEmail: trim((string) $this->request->getPost('attendee_email')),
                paymentMethod: (string) $this->request->getPost('payment_method')
            );

            return redirect()->to('/customer/bookings/' . $booking['booking_code'])
                ->with('success', "Booking {$booking['booking_code']} berhasil dibuat. Selesaikan pembayaran dalam 15 menit.");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show(string $bookingCode)
    {
        $booking = (new BookingModel())->where('booking_code', $bookingCode)->first();
        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Booking tidak ditemukan.');
        }

        return view('customer/booking_detail', [
            'title'   => 'Detail Pembayaran ' . $bookingCode,
            'booking' => $booking,
        ]);
    }

    public function adminIndex()
    {
        $bookings = (new BookingModel())->orderBy('id', 'DESC')->findAll();
        return view('admin/reports', ['title' => 'Data Transaksi – TIKETIN', 'bookings' => $bookings]);
    }
}
