<?php

namespace App\Controllers\Manajer;

use App\Controllers\BaseController;
use App\Libraries\ReportService;
use App\Models\BookingModel;
use App\Models\PaymentModel;

class Laporan extends BaseController
{
    public function index()
    {
        $startDate = trim((string) ($this->request->getGet('start_date') ?: date('Y-m-01')));
        $endDate   = trim((string) ($this->request->getGet('end_date') ?: date('Y-m-t')));

        $bookingModel = new BookingModel();
        $paymentModel = new PaymentModel();

        $bookings = $bookingModel->getAllWithDetails(null, $startDate, $endDate);
        $payments = $paymentModel->getAllWithDetails(null, $startDate, $endDate);

        if ($this->request->getGet('export') === 'csv') {
            return $this->exportFinancialCsv($bookings, $startDate, $endDate);
        }

        $totalBerhasil = 0.0;
        $totalRefund   = 0.0;
        foreach ($payments as $p) {
            if ($p['status'] === 'berhasil') {
                $totalBerhasil += (float) $p['amount'];
            } elseif ($p['status'] === 'dikembalikan') {
                $totalRefund += (float) $p['amount'];
            }
        }

        return view('manajer/laporan/index', [
            'title'         => 'Laporan Reservasi & Keuangan',
            'startDate'     => $startDate,
            'endDate'       => $endDate,
            'bookings'      => $bookings,
            'payments'      => $payments,
            'totalBerhasil' => $totalBerhasil,
            'totalRefund'   => $totalRefund,
        ]);
    }

    public function harian()
    {
        $service = new ReportService();
        $resolved = $service->resolvePeriod(
            $this->request->getGet('period'),
            $this->request->getGet('start_date'),
            $this->request->getGet('end_date')
        );

        $cashflow = $service->getDailyCashflow($resolved['start'], $resolved['end']);

        if ($this->request->getGet('export') === 'csv') {
            return $this->exportDailyCsv($cashflow['rows'], $resolved['start'], $resolved['end']);
        }

        $detailDate = trim((string) $this->request->getGet('detail_date'));
        $detail = ($detailDate !== '' && strtotime($detailDate) !== false)
            ? $service->getDailyDetail($detailDate)
            : null;

        return view('manajer/laporan/harian', [
            'title'      => 'Laporan Harian Pemasukan & Pengeluaran',
            'baseUrl'    => site_url('manajer/laporan/harian'),
            'period'     => $resolved['period'],
            'startDate'  => $resolved['start'],
            'endDate'    => $resolved['end'],
            'errorMsg'   => $resolved['ok'] ? null : $resolved['error'],
            'cashflow'   => $cashflow,
            'detail'     => $detail,
            'isManager'  => true,
        ]);
    }

    private function exportDailyCsv(array $rows, string $start, string $end)
    {
        $filename = "laporan-harian-{$start}-sd-{$end}.csv";
        $fp = fopen('php://temp', 'r+');
        fputcsv($fp, ['Tanggal', 'Pemasukan', 'Pengeluaran', 'Selisih', 'Status Laporan']);
        foreach ($rows as $r) {
            fputcsv($fp, [
                $r['label'],
                $r['income'],
                $r['expense'],
                $r['net'],
                $r['report_status'] ? label_status($r['report_status']) : 'Belum Ada',
            ]);
        }
        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }

    private function exportFinancialCsv(array $bookings, string $start, string $end)
    {
        $filename = "laporan-reservasi-{$start}-sd-{$end}.csv";
        $fp = fopen('php://temp', 'r+');
        fputcsv($fp, ['ID', 'Tamu', 'Kamar', 'Check-In', 'Check-Out', 'Harga Kamar', 'Tagihan (+Pajak 10%)', 'Status Booking', 'Status Bayar']);
        foreach ($bookings as $b) {
            fputcsv($fp, [
                $b['id'],
                $b['guest_name'],
                $b['room_number'] . ' (' . $b['type_name'] . ')',
                format_tanggal($b['check_in']),
                format_tanggal($b['check_out']),
                $b['total_price'],
                $b['payment_amount'] ?? ($b['total_price'] * 1.1),
                label_status($b['status']),
                label_status($b['payment_status'] ?? 'menunggu'),
            ]);
        }
        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }
}
