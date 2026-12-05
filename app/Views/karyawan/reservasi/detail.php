<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Detail Reservasi #<?= esc($booking['id']) ?></h1>
        <div class="actions">
            <?php if ($booking['status'] === 'dikonfirmasi'): ?>
                <form action="<?= site_url('karyawan/reservasi/' . $booking['id'] . '/checkin') ?>" method="post" onsubmit="return confirm('Identitas tamu sudah diperiksa dan sesuai?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary btn-sm">Catat Check-In</button>
                </form>
            <?php elseif ($booking['status'] === 'check_in'): ?>
                <form action="<?= site_url('karyawan/reservasi/' . $booking['id'] . '/checkout') ?>" method="post" onsubmit="return confirm('Catat check-out sekarang?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary btn-sm">Catat Check-Out</button>
                </form>
            <?php endif; ?>
            <a href="<?= site_url('karyawan/reservasi') ?>" class="btn btn-sm">Kembali</a>
        </div>
    </div>

    <div class="grid-2">
        <table>
            <tr><th style="width:160px;">Nama Tamu</th><td><?= esc($booking['guest_name']) ?></td></tr>
            <tr><th>No. Identitas Akun</th><td><?= esc($booking['guest_id_number'] ?: '-') ?> (<span class="status-label"><?= esc(label_status($booking['guest_verification_status'] ?? 'belum')) ?></span>)</td></tr>
            <tr><th>Email</th><td><?= esc($booking['guest_email']) ?></td></tr>
            <tr><th>Telepon</th><td><?= esc($booking['guest_phone'] ?: '-') ?></td></tr>
            <tr><th>Kamar</th><td><?= esc($booking['room_number']) ?> (<?= esc($booking['type_name']) ?>)</td></tr>
            <tr><th>Check-In / Out</th><td><?= format_tanggal($booking['check_in']) ?> s.d. <?= format_tanggal($booking['check_out']) ?></td></tr>
        </table>
        <table>
            <tr><th style="width:180px;">Status Booking</th><td><span class="status-label"><?= esc(label_status($booking['status'])) ?></span></td></tr>
            <tr><th>Total Kamar</th><td><?= format_rupiah($booking['total_price']) ?></td></tr>
            <tr><th>Tagihan (+Pajak 10%)</th><td><?= format_rupiah($booking['payment_amount'] ?? ($booking['total_price'] * 1.1)) ?></td></tr>
            <tr><th>Status Pembayaran</th><td><span class="status-label"><?= esc(label_status($booking['payment_status'] ?? 'menunggu')) ?></span> (lihat saja)</td></tr>
            <tr><th>Metode / Referensi</th><td><?= esc($booking['payment_method'] ?: '-') ?> / <?= esc($booking['transaction_reference'] ?: '-') ?></td></tr>
        </table>
    </div>
</div>

<div class="box">
    <h2>Riwayat Status</h2>
    <table>
        <thead>
            <tr><th>Waktu</th><th>Status Lama</th><th>Status Baru</th><th>Diubah Oleh</th></tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= format_datetime($log['created_at']) ?></td>
                    <td><?= $log['old_status'] ? esc(label_status($log['old_status'])) : '-' ?></td>
                    <td><span class="status-label"><?= esc(label_status($log['new_status'])) ?></span></td>
                    <td><?= esc($log['actor_name']) ?> (<?= esc($log['actor_role']) ?>)</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
