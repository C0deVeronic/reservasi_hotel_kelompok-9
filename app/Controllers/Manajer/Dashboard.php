<?php

namespace App\Controllers\Manajer;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\DailyReportModel;
use App\Models\PaymentModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $paymentModel = new PaymentModel();
        $reportModel  = new DailyReportModel();
        $bookingModel = new BookingModel();

        $pendingPayments = $paymentModel->getPendingVerification();
        $pendingReports  = $reportModel->where('status', 'diajukan')->countAllResults();
        $activeBookings  = $bookingModel->whereIn('status', ['menunggu', 'dikonfirmasi', 'check_in'])->countAllResults();

        $incomeMonth = db_connect()->table('payments')
            ->selectSum('amount', 'total')
            ->where('status', 'berhasil')
            ->where('DATE(payment_date) >=', date('Y-m-01'))
            ->get()
            ->getRowArray();

        return view('manajer/dashboard', [
            'title'                => 'Dashboard Manajer',
            'pendingPaymentsCount' => count($pendingPayments),
            'pendingReportsCount'  => $pendingReports,
            'activeBookingsCount'  => $activeBookings,
            'monthIncome'          => (float) ($incomeMonth['total'] ?? 0),
            'pendingPayments'      => array_slice($pendingPayments, 0, 5),
        ]);
    }
}
