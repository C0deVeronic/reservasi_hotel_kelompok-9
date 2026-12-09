<?php

namespace App\Controllers;

use App\Models\RoomModel;
use App\Models\RoomTypeModel;
use App\Models\UserModel;

class Home extends BaseController
{
    public function index()
    {
        $roomTypeModel = new RoomTypeModel();
        $roomModel     = new RoomModel();

        $checkIn    = trim((string) $this->request->getGet('check_in'));
        $checkOut   = trim((string) $this->request->getGet('check_out'));
        $guestCount = (int) ($this->request->getGet('guest_count') ?? 1);

        $searched       = ($checkIn !== '' && $checkOut !== '');
        $availableRooms = [];
        $searchError    = null;
        $nights         = 0;

        if ($searched) {
            $throttler = service('throttler');
            $throttleKey = 'search_' . md5((string) $this->request->getIPAddress());
            if ($throttler->check($throttleKey, 30, MINUTE) === false) {
                $searchError = 'Terlalu banyak permintaan pencarian. Silakan coba lagi dalam 1 menit.';
            } elseif (strtotime($checkIn) === false || strtotime($checkOut) === false) {
                $searchError = 'Format tanggal tidak valid.';
            } elseif ($checkOut <= $checkIn) {
                $searchError = 'Tanggal check-out harus setelah check-in.';
            } elseif ($guestCount < 1) {
                $searchError = 'Jumlah tamu minimal 1 orang.';
            } else {
                $nights = (int) ((strtotime($checkOut) - strtotime($checkIn)) / 86400);
                $rawRooms = $roomModel->getAvailableRooms($checkIn, $checkOut, $guestCount);
                foreach ($rawRooms as $rm) {
                    $availableRooms[] = [
                        'id'              => $rm['id'],
                        'room_number'     => $rm['room_number'],
                        'type_name'       => $rm['type_name'],
                        'capacity'        => $rm['capacity'],
                        'facilities'      => $rm['facilities'],
                        'price_per_night' => $rm['price_per_night'],
                        'image_path'      => $rm['image_path'] ?? null,
                    ];
                }
            }
        }

        $canBook = false;
        if (session()->get('isLoggedIn') && session()->get('role') === 'pengguna') {
            $userModel = new UserModel();
            $canBook = $userModel->isVerified((int) session()->get('user_id'));
        }

        $rooms = $roomModel->select('rooms.*, room_types.name AS type_name, room_types.capacity, room_types.price_per_night, room_types.facilities, room_types.description')
            ->join('room_types', 'room_types.id = rooms.room_type_id')
            ->where('rooms.status !=', 'tidak aktif')
            ->orderBy('rooms.room_number', 'ASC')
            ->findAll();

        return view('home/index', [
            'title'          => 'Sistem Informasi Reservasi Kamar Hotel',
            'roomTypes'      => $roomTypeModel->orderBy('price_per_night', 'ASC')->findAll(),
            'rooms'          => $rooms,
            'searched'       => $searched,
            'searchError'    => $searchError,
            'availableRooms' => $availableRooms,
            'checkIn'        => $checkIn,
            'checkOut'       => $checkOut,
            'guestCount'     => $guestCount,
            'nights'         => $nights,
            'canBook'        => $canBook,
        ]);
    }

    public function jadwal()
    {
        $monthParam = trim((string) $this->request->getGet('bulan'));
        if (preg_match('/^\d{4}-\d{2}$/', $monthParam)) {
            [$year, $month] = array_map('intval', explode('-', $monthParam));
        } else {
            $year  = (int) date('Y');
            $month = (int) date('n');
        }

        if ($month < 1 || $month > 12) {
            $year  = (int) date('Y');
            $month = (int) date('n');
        }

        $roomModel = new RoomModel();
        $grid = $roomModel->getScheduleGrid($year, $month);

        $role = (string) session()->get('role');
        $layout = in_array($role, ['admin', 'karyawan', 'manajer'], true) ? 'layouts/panel' : 'layouts/tamu';

        return view('jadwal/index', [
            'title'      => 'Jadwal Ketersediaan Kamar',
            'grid'       => $grid,
            'monthValue' => sprintf('%04d-%02d', $year, $month),
            'layout'     => $layout,
        ]);
    }
}
