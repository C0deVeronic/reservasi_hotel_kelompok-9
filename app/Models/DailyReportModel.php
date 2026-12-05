<?php

namespace App\Models;

use CodeIgniter\Model;

class DailyReportModel extends Model
{
    protected $table            = 'daily_reports';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'report_date',
        'created_by',
        'summary',
        'total_checkin',
        'total_checkout',
        'total_payment_received',
        'status',
        'review_note',
        'reviewed_by',
        'reviewed_at',
        'created_at',
    ];

    /**
     * Menghitung rekap sistem otomatis untuk tanggal tertentu:
     * - total_checkin: jumlah log perubahan status ke 'check_in' pada tanggal tersebut
     * - total_checkout: jumlah log perubahan status ke 'selesai' pada tanggal tersebut
     * - total_payment_received: SUM(payments.amount) berstatus 'berhasil' pada DATE(payment_date)
     */
    public function getSystemRecap(string $date): array
    {
        $db = $this->db;

        $checkinCount = $db->table('booking_logs')
            ->where('new_status', 'check_in')
            ->where('DATE(created_at)', $date)
            ->countAllResults();

        $checkoutCount = $db->table('booking_logs')
            ->where('new_status', 'selesai')
            ->where('DATE(created_at)', $date)
            ->countAllResults();

        $payRow = $db->table('payments')
            ->selectSum('amount', 'total')
            ->where('status', 'berhasil')
            ->where('DATE(payment_date)', $date)
            ->get()
            ->getRowArray();

        return [
            'total_checkin'          => (int) $checkinCount,
            'total_checkout'         => (int) $checkoutCount,
            'total_payment_received' => (float) ($payRow['total'] ?? 0),
        ];
    }

    public function getAllWithDetails(?int $createdBy = null): array
    {
        $builder = $this->db->table('daily_reports dr')
            ->select('dr.*, u.full_name AS creator_name, r.full_name AS reviewer_name, COALESCE(SUM(de.amount), 0) AS total_expense')
            ->join('users u', 'u.id = dr.created_by')
            ->join('users r', 'r.id = dr.reviewed_by', 'left')
            ->join('daily_expenses de', 'de.report_id = dr.id', 'left')
            ->groupBy('dr.id');

        if ($createdBy !== null) {
            $builder->where('dr.created_by', $createdBy);
        }

        return $builder->orderBy('dr.report_date', 'DESC')->orderBy('dr.id', 'DESC')->get()->getResultArray();
    }

    public function getDetailWithExpenses(int $reportId): ?array
    {
        $report = $this->db->table('daily_reports dr')
            ->select('dr.*, u.full_name AS creator_name, r.full_name AS reviewer_name')
            ->join('users u', 'u.id = dr.created_by')
            ->join('users r', 'r.id = dr.reviewed_by', 'left')
            ->where('dr.id', $reportId)
            ->get()
            ->getRowArray();

        if (! $report) {
            return null;
        }

        $report['expenses'] = $this->db->table('daily_expenses')
            ->where('report_id', $reportId)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return $report;
    }

    /**
     * Menyimpan atau memperbarui laporan harian beserta daftar pengeluaran operasionalnya.
     */
    public function saveWithExpenses(array $reportData, array $expenses, ?int $reportId = null): bool
    {
        $db = $this->db;
        $db->transStart();

        if ($reportId === null) {
            $db->table('daily_reports')->insert($reportData);
            $reportId = (int) $db->insertID();
        } else {
            $db->table('daily_reports')->where('id', $reportId)->update($reportData);
            $db->table('daily_expenses')->where('report_id', $reportId)->delete();
        }

        $now = date('Y-m-d H:i:s');
        foreach ($expenses as $exp) {
            $db->table('daily_expenses')->insert([
                'report_id'   => $reportId,
                'category'    => $exp['category'],
                'description' => $exp['description'],
                'amount'      => $exp['amount'],
                'created_at'  => $now,
            ]);
        }

        $db->transComplete();
        return $db->transStatus();
    }
}
