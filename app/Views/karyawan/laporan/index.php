<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Laporan Harian Karyawan</h1>
        <a href="<?= site_url('karyawan/laporan-harian/create') ?>" class="btn btn-primary">Buat Laporan Harian</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th>Pemasukan Sistem</th>
                    <th>Pengeluaran Operasional</th>
                    <th>Status</th>
                    <th>Catatan Manajer</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reports)): ?>
                    <tr><td colspan="8" class="text-center text-muted">Belum ada laporan harian.</td></tr>
                <?php else: ?>
                    <?php foreach ($reports as $rep): ?>
                        <tr>
                            <td><?= format_tanggal($rep['report_date']) ?></td>
                            <td><?= esc($rep['total_checkin']) ?></td>
                            <td><?= esc($rep['total_checkout']) ?></td>
                            <td><?= format_rupiah($rep['total_payment_received']) ?></td>
                            <td><?= format_rupiah($rep['total_expense']) ?></td>
                            <td><span class="status-label"><?= esc(label_status($rep['status'])) ?></span></td>
                            <td><?= esc($rep['review_note'] ?: '-') ?></td>
                            <td>
                                <?php if ($rep['status'] !== 'benar'): ?>
                                    <a href="<?= site_url('karyawan/laporan-harian/' . $rep['id'] . '/edit') ?>" class="btn btn-sm">
                                        <?= $rep['status'] === 'salah' ? 'Perbaiki & Ajukan Ulang' : 'Ubah' ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Terkunci</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
