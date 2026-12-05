<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\BookingRequestModel;
use App\Models\PaymentModel;

class Monitoring extends BaseController
{
    public function bookings()
    {
        $bookingModel = new BookingModel();
        $status = $this->request->getGet('status');

        return view('admin/monitoring/bookings', [
            'title'    => 'Data Reservasi (Hanya Baca)',
            'bookings' => $bookingModel->getAllWithDetails($status ? (string) $status : null),
            'status'   => $status,
        ]);
    }

    public function payments()
    {
        $paymentModel = new PaymentModel();
        $status = $this->request->getGet('status');

        return view('admin/monitoring/payments', [
            'title'    => 'Data Pembayaran (Hanya Baca)',
            'payments' => $paymentModel->getAllWithDetails($status ? (string) $status : null),
            'status'   => $status,
        ]);
    }

    public function requests()
    {
        $requestModel = new BookingRequestModel();
        $status = $this->request->getGet('status');

        return view('monitoring/requests', [
            'title'    => 'Permintaan Pembatalan & Perubahan (Hanya Baca)',
            'baseUrl'  => site_url('admin/requests'),
            'requests' => $requestModel->getAllWithDetails($status ? (string) $status : null),
            'status'   => $status,
        ]);
    }
}
