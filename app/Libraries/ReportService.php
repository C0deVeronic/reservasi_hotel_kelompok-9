<?php

namespace App\Libraries;

class ReportService
{
    /**
     * Memvalidasi filter periode (7 hari terakhir, bulan ini, atau rentang bebas maks 31 hari).
     *
     * @return array{ok: bool, error?: string, period: string, start: string, end: string}
     */
    public function resolvePeriod(?string $period, ?string $startDate, ?string $endDate): array
    {
        $period = in_array($period, ['7d', 'month', 'custom'], true) ? $period : '7d';
        $today  = date('Y-m-d');

        if ($period === '7d') {
            return [
                'ok'     => true,
                'period' => '7d',
                'start'  => date('Y-m-d', strtotime('-6 days')),
                'end'    => $today,
            ];
        }

        if ($period === 'month') {
            return [
                'ok'     => true,
                'period' => 'month',
                'start'  => date('Y-m-01'),
                'end'    => date('Y-m-t'),
            ];
        }

        $start = trim((string) $startDate);
        $end   = trim((string) $endDate);

        if (strtotime($start) === false || strtotime($end) === false) {
            return [
                'ok'     => false,
                'error'  => 'Tanggal mulai dan tanggal selesai wajib diisi dengan format yang benar.',
                'period' => 'custom',
                'start'  => date('Y-m-d', strtotime('-6 days')),
                'end'    => $today,
            ];
        }

        if ($end < $start) {
            return [
                'ok'     => false,
                'error'  => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
                'period' => 'custom',
                'start'  => $start,
                'end'    => $end,
            ];
        }

        $days = (int) ((strtotime($end) - strtotime($start)) / 86400) + 1;
        if ($days > 31) {
            return [
                'ok'     => false,
                'error'  => 'Rentang tanggal maksimal adalah 31 hari.',
                'period' => 'custom',
                'start'  => $start,
                'end'    => $end,
            ];
        }

        return [
            'ok'     => true,
            'period' => 'custom',
            'start'  => $start,
            'end'    => $end,
        ];
    }

    /**
     * Mengambil data pemasukan, pengeluaran, selisih, dan status laporan harian per tanggal.
     */
    public function getDailyCashflow(string $startDate, string $endDate): array
    {
        $db = db_connect();

        // 1. Pemasukan per tanggal: SUM(payments.amount) berstatus 'berhasil' per DATE(payment_date)
        $incomeRows = $db->query(
            "SELECT DATE(payment_date) AS tgl, SUM(amount) AS total
             FROM payments
             WHERE status = 'berhasil'
               AND payment_date IS NOT NULL
               AND DATE(payment_date) BETWEEN ? AND ?
             GROUP BY DATE(payment_date)",
            [$startDate, $endDate]
        )->getResultArray();

        $incomeMap = [];
        foreach ($incomeRows as $r) {
            $incomeMap[$r['tgl']] = (float) $r['total'];
        }

        // 2. Pengeluaran dari refund: SUM(payments.amount) berstatus 'dikembalikan' per DATE(refunded_at)
        $refundRows = $db->query(
            "SELECT DATE(COALESCE(refunded_at, verified_at, payment_date)) AS tgl, SUM(amount) AS total
             FROM payments
             WHERE status = 'dikembalikan'
               AND DATE(COALESCE(refunded_at, verified_at, payment_date)) BETWEEN ? AND ?
             GROUP BY DATE(COALESCE(refunded_at, verified_at, payment_date))",
            [$startDate, $endDate]
        )->getResultArray();

        $refundMap = [];
        foreach ($refundRows as $r) {
            $refundMap[$r['tgl']] = (float) $r['total'];
        }

        // 3. Pengeluaran operasional dari daily_expenses untuk laporan berstatus 'benar' atau 'diajukan'
        $expenseRows = $db->query(
            "SELECT dr.report_date AS tgl, SUM(de.amount) AS total
             FROM daily_expenses de
             INNER JOIN daily_reports dr ON dr.id = de.report_id
             WHERE dr.status IN ('benar', 'diajukan')
               AND dr.report_date BETWEEN ? AND ?
             GROUP BY dr.report_date",
            [$startDate, $endDate]
        )->getResultArray();

        $expenseMap = [];
        foreach ($expenseRows as $r) {
            $expenseMap[$r['tgl']] = (float) $r['total'];
        }

        // 4. Status laporan harian per tanggal
        $reportRows = $db->query(
            "SELECT report_date AS tgl, status
             FROM daily_reports
             WHERE report_date BETWEEN ? AND ?
             ORDER BY id DESC",
            [$startDate, $endDate]
        )->getResultArray();

        $reportStatusMap = [];
        foreach ($reportRows as $r) {
            if (! isset($reportStatusMap[$r['tgl']])) {
                $reportStatusMap[$r['tgl']] = $r['status'];
            }
        }

        $rows          = [];
        $totalIncome   = 0.0;
        $totalExpense  = 0.0;
        $hasAnyActivity = false;

        $cur = $startDate;
        while ($cur <= $endDate) {
            $inc = $incomeMap[$cur] ?? 0.0;
            $exp = ($refundMap[$cur] ?? 0.0) + ($expenseMap[$cur] ?? 0.0);
            $net = $inc - $exp;
            $repStatus = $reportStatusMap[$cur] ?? null;

            if ($inc > 0 || $exp > 0 || $repStatus !== null) {
                $hasAnyActivity = true;
            }

            $totalIncome  += $inc;
            $totalExpense += $exp;

            $rows[] = [
                'date'          => $cur,
                'label'         => date('d-m-Y', strtotime($cur)),
                'short_label'   => date('d/m', strtotime($cur)),
                'income'        => round($inc, 2),
                'expense'       => round($exp, 2),
                'net'           => round($net, 2),
                'report_status' => $repStatus,
            ];

            $cur = date('Y-m-d', strtotime($cur . ' +1 day'));
        }

        return [
            'rows'           => $rows,
            'total_income'   => round($totalIncome, 2),
            'total_expense'  => round($totalExpense, 2),
            'total_net'      => round($totalIncome - $totalExpense, 2),
            'has_data'       => $hasAnyActivity,
        ];
    }

    /**
     * Mengambil detail lengkap untuk satu tanggal:
     * ringkasan check-in/check-out, daftar pembayaran berhasil, daftar refund, dan daftar pengeluaran operasional.
     */
    public function getDailyDetail(string $date): array
    {
        $db = db_connect();

        $checkinCount = $db->table('booking_logs')
            ->where('new_status', 'check_in')
            ->where('DATE(created_at)', $date)
            ->countAllResults();

        $checkoutCount = $db->table('booking_logs')
            ->where('new_status', 'selesai')
            ->where('DATE(created_at)', $date)
            ->countAllResults();

        $payments = $db->table('payments p')
            ->select('p.*, b.id AS booking_id, u.full_name AS guest_name, r.room_number')
            ->join('bookings b', 'b.id = p.booking_id')
            ->join('users u', 'u.id = b.user_id')
            ->join('rooms r', 'r.id = b.room_id')
            ->where('p.status', 'berhasil')
            ->where('DATE(p.payment_date)', $date)
            ->orderBy('p.payment_date', 'ASC')
            ->get()
            ->getResultArray();

        $refunds = $db->query(
            "SELECT p.*, b.id AS booking_id, u.full_name AS guest_name, r.room_number
             FROM payments p
             INNER JOIN bookings b ON b.id = p.booking_id
             INNER JOIN users u ON u.id = b.user_id
             INNER JOIN rooms r ON r.id = b.room_id
             WHERE p.status = 'dikembalikan'
               AND DATE(COALESCE(p.refunded_at, p.verified_at, p.payment_date)) = ?",
            [$date]
        )->getResultArray();

        $expenses = $db->table('daily_expenses de')
            ->select('de.*, dr.status AS report_status, u.full_name AS creator_name')
            ->join('daily_reports dr', 'dr.id = de.report_id')
            ->join('users u', 'u.id = dr.created_by')
            ->where('dr.report_date', $date)
            ->whereIn('dr.status', ['benar', 'diajukan'])
            ->orderBy('de.id', 'ASC')
            ->get()
            ->getResultArray();

        $reports = $db->table('daily_reports dr')
            ->select('dr.*, u.full_name AS creator_name')
            ->join('users u', 'u.id = dr.created_by')
            ->where('dr.report_date', $date)
            ->get()
            ->getResultArray();

        return [
            'date'          => $date,
            'checkinCount'  => (int) $checkinCount,
            'checkoutCount' => (int) $checkoutCount,
            'payments'      => $payments,
            'refunds'       => $refunds,
            'expenses'      => $expenses,
            'reports'       => $reports,
        ];
    }
}
