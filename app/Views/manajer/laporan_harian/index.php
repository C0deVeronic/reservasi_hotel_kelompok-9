<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <h1>Verifikasi Laporan Harian Karyawan</h1>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Karyawan</th>
                    <th>Check-In / Out</th>
                    <th>Pemasukan</th>
                    <th>Pengeluaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reports)): ?>
                    <tr><td colspan="7" class="text-center text-muted">Belum ada laporan harian.</td></tr>
                <?php else: ?>
                    <?php foreach ($reports as $rep): ?>
                        <tr>
                            <td><?= format_tanggal($rep['report_date']) ?></td>
                            <td><?= esc($rep['creator_name']) ?></td>
                            <td><?= esc($rep['total_checkin']) ?> / <?= esc($rep['total_checkout']) ?></td>
                            <td><?= format_rupiah($rep['total_payment_received']) ?></td>
                            <td><?= format_rupiah($rep['total_expense']) ?></td>
                            <td><span class="status-label"><?= esc(label_status($rep['status'])) ?></span></td>
                            <td>
                                <a href="<?= site_url('manajer/laporan-harian/' . $rep['id']) ?>" class="btn btn-primary btn-sm">Periksa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
