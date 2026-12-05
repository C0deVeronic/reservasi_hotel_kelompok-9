<?php

namespace App\Controllers\Tamu;

use App\Controllers\BaseController;
use App\Models\BookingLogModel;
use App\Models\BookingModel;
use App\Models\BookingRequestModel;
use App\Models\RoomModel;
use App\Models\UserModel;

class Reservasi extends BaseController
{
    public function index()
    {
        $bookingModel = new BookingModel();
        $userModel    = new UserModel();
        $userId       = (int) session()->get('user_id');
        $user         = $userModel->select('verification_status')->find($userId);
        $verStatus    = $user['verification_status'] ?? 'belum';
        session()->set('verification_status', $verStatus);

        return view('tamu/reservasi/index', [
            'title'              => 'Reservasi Saya',
            'bookings'           => $bookingModel->getByUser($userId),
            'verificationStatus' => $verStatus,
        ]);
    }

    public function create()
    {
        $roomId     = (int) $this->request->getGet('room_id');
        $checkIn    = trim((string) $this->request->getGet('check_in'));
        $checkOut   = trim((string) $this->request->getGet('check_out'));
        $guestCount = (int) ($this->request->getGet('guest_count') ?? 1);

        if ($roomId <= 0 || $checkIn === '' || $checkOut === '' || $checkOut <= $checkIn) {
            return redirect()->to('/')->with('error', 'Silakan pilih tanggal dan kamar terlebih dahulu.');
        }

        $roomModel = new RoomModel();
        $room = $roomModel->getWithType($roomId);
        if (! $room || $room['status'] !== 'tersedia') {
            return redirect()->to('/')->with('error', 'Kamar tidak tersedia.');
        }

        $nights   = (int) ((strtotime($checkOut) - strtotime($checkIn)) / 86400);
        $subtotal = round($nights * (float) $room['price_per_night'], 2);
        $tax      = round($subtotal * BookingModel::TAX_RATE, 2);
        $total    = round($subtotal + $tax, 2);

        return view('tamu/reservasi/create', [
            'title'      => 'Konfirmasi Reservasi',
            'room'       => $room,
            'checkIn'    => $checkIn,
            'checkOut'   => $checkOut,
            'guestCount' => $guestCount,
            'nights'     => $nights,
            'subtotal'   => $subtotal,
            'tax'        => $tax,
            'total'      => $total,
        ]);
    }

    public function store()
    {
        $rules = [
            'room_id'     => 'required|integer|greater_than[0]',
            'check_in'    => 'required|valid_date[Y-m-d]',
            'check_out'   => 'required|valid_date[Y-m-d]',
            'guest_count' => 'required|integer|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId     = (int) session()->get('user_id');
        $roomId     = (int) $this->request->getPost('room_id');
        $checkIn    = (string) $this->request->getPost('check_in');
        $checkOut   = (string) $this->request->getPost('check_out');
        $guestCount = (int) $this->request->getPost('guest_count');

        $bookingModel = new BookingModel();
        $result = $bookingModel->createBookingWithLock($userId, $roomId, $checkIn, $checkOut, $guestCount);

        if (! $result['ok']) {
            return redirect()->to('/?' . http_build_query([
                'check_in'    => $checkIn,
                'check_out'   => $checkOut,
                'guest_count' => $guestCount,
            ]))->with('error', $result['message']);
        }

        return redirect()->to('/tamu/pembayaran/' . $result['booking_id'])
            ->with('success', 'Reservasi berhasil dibuat. Silakan lakukan pembayaran dan unggah bukti.');
    }

    public function detail(int $id)
    {
        $bookingModel = new BookingModel();
        $booking = $bookingModel->getDetail($id);
        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/tamu/reservasi')->with('error', 'Reservasi tidak ditemukan.');
        }

        $logModel     = new BookingLogModel();
        $requestModel = new BookingRequestModel();
        $roomModel    = new RoomModel();

        return view('tamu/reservasi/detail', [
            'title'          => 'Detail Reservasi #' . $id,
            'booking'        => $booking,
            'logs'           => $logModel->getByBooking($id),
            'requests'       => $requestModel->getByBooking($id),
            'refundEligible' => $bookingModel->isRefundEligible($booking['check_in']),
            'rooms'          => $roomModel->where('status', 'tersedia')->orderBy('room_number', 'ASC')->findAll(),
        ]);
    }
}
