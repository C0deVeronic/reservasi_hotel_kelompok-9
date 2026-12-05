<?php

namespace App\Controllers\Manajer;

use App\Controllers\BaseController;
use App\Models\DailyReportModel;

class LaporanHarian extends BaseController
{
    public function index()
    {
        $reportModel = new DailyReportModel();
        return view('manajer/laporan_harian/index', [
            'title'   => 'Verifikasi Laporan Harian Karyawan',
            'reports' => $reportModel->getAllWithDetails(),
        ]);
    }

    public function detail(int $id)
    {
        $reportModel = new DailyReportModel();
        $report = $reportModel->getDetailWithExpenses($id);
        if (! $report) {
            return redirect()->to('/manajer/laporan-harian')->with('error', 'Laporan tidak ditemukan.');
        }

        $systemRecap = $reportModel->getSystemRecap($report['report_date']);

        return view('manajer/laporan_harian/detail', [
            'title'       => 'Verifikasi Laporan ' . format_tanggal($report['report_date']),
            'report'      => $report,
            'systemRecap' => $systemRecap,
        ]);
    }

    public function verify(int $id)
    {
        $reportModel = new DailyReportModel();
        $report = $reportModel->find($id);
        if (! $report) {
            return redirect()->to('/manajer/laporan-harian')->with('error', 'Laporan tidak ditemukan.');
        }

        $status = (string) $this->request->getPost('status');
        $note   = trim((string) $this->request->getPost('review_note'));

        if (! in_array($status, ['benar', 'salah'], true)) {
            return redirect()->back()->with('error', 'Status verifikasi tidak valid.');
        }

        if ($status === 'salah' && $note === '') {
            return redirect()->back()->with('error', 'Catatan revisi wajib diisi jika laporan ditandai Salah.');
        }

        $reportModel->update($id, [
            'status'      => $status,
            'review_note' => $note !== '' ? $note : null,
            'reviewed_by' => (int) session()->get('user_id'),
            'reviewed_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/manajer/laporan-harian')->with('success', 'Laporan harian telah diverifikasi sebagai ' . label_status($status) . '.');
    }
}
