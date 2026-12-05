<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<h1>Dashboard Manajer</h1>

<div class="grid-4" style="margin-bottom:16px;">
    <div class="stat-card">
        <div class="stat-label">Pembayaran Menunggu</div>
        <div class="stat-value"><?= esc($pendingPaymentsCount) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Laporan Perlu Verifikasi</div>
        <div class="stat-value"><?= esc($pendingReportsCount) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Reservasi Aktif</div>
        <div class="stat-value"><?= esc($activeBookingsCount) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pemasukan Bulan Ini</div>
        <div class="stat-value"><?= format_rupiah($monthIncome) ?></div>
    </div>
</div>

<div class="box">
    <div class="box-header">
        <h2>Pembayaran Menunggu Verifikasi</h2>
        <a href="<?= site_url('manajer/pembayaran') ?>" class="btn btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Booking</th>
                    <th>Tamu</th>
                    <th>Kamar</th>
                    <th>Total (+Pajak 10%)</th>
                    <th>Tanggal Unggah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pendingPayments)): ?>
                    <tr><td colspan="6" class="text-center text-muted">Tidak ada pembayaran yang menunggu verifikasi.</td></tr>
                <?php else: ?>
                    <?php foreach ($pendingPayments as $p): ?>
                        <tr>
                            <td>#<?= esc($p['booking_id']) ?></td>
                            <td><?= esc($p['guest_name']) ?></td>
                            <td><?= esc($p['room_number']) ?> (<?= esc($p['type_name']) ?>)</td>
                            <td><?= format_rupiah($p['amount']) ?></td>
                            <td><?= format_datetime($p['payment_date']) ?></td>
                            <td><a href="<?= site_url('manajer/pembayaran') ?>" class="btn btn-primary btn-sm">Periksa</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
