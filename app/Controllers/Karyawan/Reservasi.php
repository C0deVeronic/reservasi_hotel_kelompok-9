<?php

namespace App\Controllers\Karyawan;

use App\Controllers\BaseController;
use App\Models\BookingLogModel;
use App\Models\BookingModel;

class Reservasi extends BaseController
{
    public function index()
    {
        $bookingModel = new BookingModel();
        $status = $this->request->getGet('status');

        return view('karyawan/reservasi/index', [
            'title'    => 'Daftar Reservasi',
            'bookings' => $bookingModel->getAllWithDetails($status ? (string) $status : null),
            'status'   => $status,
        ]);
    }

    public function detail(int $id)
    {
        $bookingModel = new BookingModel();
        $booking = $bookingModel->getDetail($id);
        if (! $booking) {
            return redirect()->to('/karyawan/reservasi')->with('error', 'Reservasi tidak ditemukan.');
        }

        $logModel = new BookingLogModel();
        return view('karyawan/reservasi/detail', [
            'title'   => 'Detail Reservasi #' . $id,
            'booking' => $booking,
            'logs'    => $logModel->getByBooking($id),
        ]);
    }

    public function checkin(int $id)
    {
        $bookingModel = new BookingModel();
        $booking = $bookingModel->find($id);
        if (! $booking) {
            return redirect()->to('/karyawan/reservasi')->with('error', 'Reservasi tidak ditemukan.');
        }

        if ($booking['status'] !== 'dikonfirmasi') {
            return redirect()->back()->with('error', 'Hanya reservasi berstatus Dikonfirmasi yang dapat melakukan check-in.');
        }

        $bookingModel->updateStatusWithLog($id, 'check_in', (int) session()->get('user_id'));
        return redirect()->back()->with('success', 'Check-in tamu berhasil dicatat.');
    }

    public function checkout(int $id)
    {
        $bookingModel = new BookingModel();
        $booking = $bookingModel->find($id);
        if (! $booking) {
            return redirect()->to('/karyawan/reservasi')->with('error', 'Reservasi tidak ditemukan.');
        }

        if ($booking['status'] !== 'check_in') {
            return redirect()->back()->with('error', 'Hanya reservasi berstatus Check-In yang dapat melakukan check-out.');
        }

        $bookingModel->updateStatusWithLog($id, 'selesai', (int) session()->get('user_id'));
        return redirect()->back()->with('success', 'Check-out tamu berhasil dicatat.');
    }
}
