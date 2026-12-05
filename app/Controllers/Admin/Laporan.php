<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ReportService;

class Laporan extends BaseController
{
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
            $filename = "laporan-harian-{$resolved['start']}-sd-{$resolved['end']}.csv";
            $fp = fopen('php://temp', 'r+');
            fputcsv($fp, ['Tanggal', 'Pemasukan', 'Pengeluaran', 'Selisih', 'Status Laporan']);
            foreach ($cashflow['rows'] as $r) {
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

        $detailDate = trim((string) $this->request->getGet('detail_date'));
        $detail = ($detailDate !== '' && strtotime($detailDate) !== false)
            ? $service->getDailyDetail($detailDate)
            : null;

        return view('admin/laporan/harian', [
            'title'     => 'Laporan Harian Pemasukan & Pengeluaran (Hanya Baca)',
            'baseUrl'   => site_url('admin/laporan-harian'),
            'period'    => $resolved['period'],
            'startDate' => $resolved['start'],
            'endDate'   => $resolved['end'],
            'errorMsg'  => $resolved['ok'] ? null : $resolved['error'],
            'cashflow'  => $cashflow,
            'detail'    => $detail,
            'isManager' => false,
        ]);
    }
}
