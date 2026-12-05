<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\RoomModel;
use App\Models\RoomTypeModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $userModel     = new UserModel();
        $roomTypeModel = new RoomTypeModel();
        $roomModel     = new RoomModel();
        $bookingModel  = new BookingModel();

        return view('admin/dashboard', [
            'title'           => 'Dashboard Admin',
            'totalUsers'      => $userModel->countAllResults(),
            'totalRoomTypes'  => $roomTypeModel->countAllResults(),
            'totalRooms'      => $roomModel->countAllResults(),
            'activeBookings'  => $bookingModel->whereIn('status', ['menunggu', 'dikonfirmasi', 'check_in'])->countAllResults(),
            'recentBookings'  => array_slice($bookingModel->getAllWithDetails(), 0, 10),
        ]);
    }
}
