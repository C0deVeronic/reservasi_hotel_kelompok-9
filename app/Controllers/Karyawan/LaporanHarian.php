<?php

namespace App\Controllers\Karyawan;

use App\Controllers\BaseController;
use App\Models\DailyReportModel;

class LaporanHarian extends BaseController
{
    public function index()
    {
        $reportModel = new DailyReportModel();
        $userId = (int) session()->get('user_id');

        return view('karyawan/laporan/index', [
            'title'   => 'Laporan Harian Saya',
            'reports' => $reportModel->getAllWithDetails($userId),
        ]);
    }

    public function create()
    {
        $reportDate = trim((string) ($this->request->getGet('report_date') ?: date('Y-m-d')));
        if (strtotime($reportDate) === false) {
            $reportDate = date('Y-m-d');
        }

        $reportModel = new DailyReportModel();
        $recap = $reportModel->getSystemRecap($reportDate);

        return view('karyawan/laporan/form', [
            'title'      => 'Buat Laporan Harian',
            'report'     => null,
            'reportDate' => $reportDate,
            'recap'      => $recap,
            'expenses'   => [],
        ]);
    }

    public function store()
    {
        $rules = [
            'report_date' => 'required|valid_date[Y-m-d]',
            'summary'     => 'required|min_length[5]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId     = (int) session()->get('user_id');
        $reportDate = (string) $this->request->getPost('report_date');
        $reportModel = new DailyReportModel();

        // Cek unique created_by + report_date
        $existing = $reportModel->where('created_by', $userId)->where('report_date', $reportDate)->first();
        if ($existing) {
            return redirect()->to('/karyawan/laporan-harian')->with('error', 'Laporan untuk tanggal ' . format_tanggal($reportDate) . ' sudah ada.');
        }

        // Total pemasukan dan rekap diambil otomatis dari sistem agar tidak bisa dimanipulasi
        $recap    = $reportModel->getSystemRecap($reportDate);
        $expenses = $this->parseExpensesFromPost();

        $reportModel->saveWithExpenses([
            'report_date'            => $reportDate,
            'created_by'             => $userId,
            'summary'                => trim((string) $this->request->getPost('summary')),
            'total_checkin'          => $recap['total_checkin'],
            'total_checkout'         => $recap['total_checkout'],
            'total_payment_received' => $recap['total_payment_received'],
            'status'                 => 'diajukan',
            'created_at'             => date('Y-m-d H:i:s'),
        ], $expenses);

        return redirect()->to('/karyawan/laporan-harian')->with('success', 'Laporan harian berhasil dikirim ke Manajer.');
    }

    public function edit(int $id)
    {
        $reportModel = new DailyReportModel();
        $report = $reportModel->getDetailWithExpenses($id);
        $userId = (int) session()->get('user_id');

        if (! $report || (int) $report['created_by'] !== $userId) {
            return redirect()->to('/karyawan/laporan-harian')->with('error', 'Laporan tidak ditemukan.');
        }

        if ($report['status'] === 'benar') {
            return redirect()->to('/karyawan/laporan-harian')->with('error', 'Laporan yang sudah berstatus Benar tidak dapat diubah.');
        }

        $recap = $reportModel->getSystemRecap($report['report_date']);

        return view('karyawan/laporan/form', [
            'title'      => 'Perbaiki Laporan Harian',
            'report'     => $report,
            'reportDate' => $report['report_date'],
            'recap'      => $recap,
            'expenses'   => $report['expenses'],
        ]);
    }

    public function update(int $id)
    {
        $reportModel = new DailyReportModel();
        $report = $reportModel->find($id);
        $userId = (int) session()->get('user_id');

        if (! $report || (int) $report['created_by'] !== $userId) {
            return redirect()->to('/karyawan/laporan-harian')->with('error', 'Laporan tidak ditemukan.');
        }

        if ($report['status'] === 'benar') {
            return redirect()->to('/karyawan/laporan-harian')->with('error', 'Laporan yang sudah berstatus Benar tidak dapat diubah.');
        }

        $rules = [
            'summary' => 'required|min_length[5]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $recap    = $reportModel->getSystemRecap($report['report_date']);
        $expenses = $this->parseExpensesFromPost();

        $reportModel->saveWithExpenses([
            'summary'                => trim((string) $this->request->getPost('summary')),
            'total_checkin'          => $recap['total_checkin'],
            'total_checkout'         => $recap['total_checkout'],
            'total_payment_received' => $recap['total_payment_received'],
            'status'                 => 'diajukan',
        ], $expenses, $id);

        return redirect()->to('/karyawan/laporan-harian')->with('success', 'Laporan berhasil diperbaiki dan diajukan ulang.');
    }

    private function parseExpensesFromPost(): array
    {
        $categories   = (array) $this->request->getPost('exp_category');
        $descriptions = (array) $this->request->getPost('exp_description');
        $amounts      = (array) $this->request->getPost('exp_amount');

        $items = [];
        foreach ($categories as $idx => $cat) {
            $c = trim((string) $cat);
            $d = trim((string) ($descriptions[$idx] ?? ''));
            $a = (float) ($amounts[$idx] ?? 0);
            if ($c !== '' && $d !== '' && $a > 0) {
                $items[] = [
                    'category'    => mb_substr($c, 0, 50),
                    'description' => mb_substr($d, 0, 150),
                    'amount'      => round($a, 2),
                ];
            }
        }
        return $items;
    }
}
