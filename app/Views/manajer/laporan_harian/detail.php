<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Verifikasi Laporan Tanggal <?= format_tanggal($report['report_date']) ?></h1>
        <a href="<?= site_url('manajer/laporan-harian') ?>" class="btn btn-sm">Kembali</a>
    </div>

    <p>
        Dibuat oleh: <strong><?= esc($report['creator_name']) ?></strong> |
        Status saat ini: <span class="status-label"><?= esc(label_status($report['status'])) ?></span>
    </p>
    <p><strong>Ringkasan Karyawan:</strong> <?= esc($report['summary']) ?></p>

    <h2>Perbandingan Data Laporan vs Data Sistem</h2>
    <table style="margin-bottom:16px;">
        <thead>
            <tr>
                <th>Metrik</th>
                <th>Laporan Karyawan</th>
                <th>Data Sistem (Otomatis)</th>
                <th>Selisih</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total Check-In</td>
                <td><?= esc($report['total_checkin']) ?></td>
                <td><?= esc($systemRecap['total_checkin']) ?></td>
                <td><?= esc((int) $report['total_checkin'] - (int) $systemRecap['total_checkin']) ?></td>
            </tr>
            <tr>
                <td>Total Check-Out</td>
                <td><?= esc($report['total_checkout']) ?></td>
                <td><?= esc($systemRecap['total_checkout']) ?></td>
                <td><?= esc((int) $report['total_checkout'] - (int) $systemRecap['total_checkout']) ?></td>
            </tr>
            <tr>
                <td>Total Pemasukan</td>
                <td><?= format_rupiah($report['total_payment_received']) ?></td>
                <td><?= format_rupiah($systemRecap['total_payment_received']) ?></td>
                <td><?= format_rupiah((float) $report['total_payment_received'] - (float) $systemRecap['total_payment_received']) ?></td>
            </tr>
        </tbody>
    </table>

    <h2>Pengeluaran Operasional yang Diinput Karyawan</h2>
    <table style="margin-bottom:16px;">
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php $totalExp = 0; ?>
            <?php if (empty($report['expenses'])): ?>
                <tr><td colspan="3" class="text-muted">Tidak ada pengeluaran operasional dicatat.</td></tr>
            <?php else: ?>
                <?php foreach ($report['expenses'] as $exp): ?>
                    <?php $totalExp += (float) $exp['amount']; ?>
                    <tr>
                        <td><?= esc($exp['category']) ?></td>
                        <td><?= esc($exp['description']) ?></td>
                        <td class="text-right"><?= format_rupiah($exp['amount']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">Total Pengeluaran Operasional</td>
                <td class="text-right"><?= format_rupiah($totalExp) ?></td>
            </tr>
        </tfoot>
    </table>

    <form action="<?= site_url('manajer/laporan-harian/' . $report['id'] . '/verify') ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="review_note">Catatan Verifikasi / Revisi (wajib diisi jika Salah)</label>
            <textarea id="review_note" name="review_note" rows="2"><?= esc($report['review_note'] ?? '') ?></textarea>
        </div>
        <div class="actions">
            <button type="submit" name="status" value="benar" class="btn btn-primary">Tandai Benar</button>
            <button type="submit" name="status" value="salah" class="btn btn-danger">Tandai Salah (Minta Revisi)</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
