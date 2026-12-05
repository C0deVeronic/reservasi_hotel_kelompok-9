<?php

namespace App\Controllers\Karyawan;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\BookingRequestModel;
use App\Models\DailyReportModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $bookingModel = new BookingModel();
        $requestModel = new BookingRequestModel();
        $reportModel  = new DailyReportModel();
        $userId       = (int) session()->get('user_id');

        return view('karyawan/dashboard', [
            'title'            => 'Dashboard Karyawan',
            'confirmedCount'   => $bookingModel->where('status', 'dikonfirmasi')->countAllResults(),
            'checkedInCount'   => $bookingModel->where('status', 'check_in')->countAllResults(),
            'pendingRequests'  => $requestModel->where('status', 'diajukan')->countAllResults(),
            'rejectedReports'  => $reportModel->where('created_by', $userId)->where('status', 'salah')->countAllResults(),
            'todayCheckins'    => $bookingModel->getAllWithDetails('dikonfirmasi'),
        ]);
    }
}
