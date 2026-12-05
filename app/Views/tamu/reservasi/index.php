<?= $this->extend('layouts/tamu') ?>

<?= $this->section('content') ?>
<p class="text-muted" style="margin-bottom:10px;">
    Status Verifikasi Akun: <span class="status-label"><?= esc(label_status($verificationStatus ?? 'belum')) ?></span>
    — <a href="<?= site_url('tamu/verifikasi') ?>">Kelola Verifikasi</a>
</p>
<div class="box">
    <div class="box-header">
        <h1>Riwayat & Status Reservasi Saya</h1>
        <a href="<?= site_url('/') ?>" class="btn btn-primary btn-sm">Buat Reservasi Baru</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kamar</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th>Tagihan (+Pajak 10%)</th>
                    <th>Status Booking</th>
                    <th>Status Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="8" class="text-center text-muted">Belum ada reservasi.</td></tr>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td>#<?= esc($b['id']) ?></td>
                            <td><?= esc($b['room_number']) ?> (<?= esc($b['type_name']) ?>)</td>
                            <td><?= format_tanggal($b['check_in']) ?></td>
                            <td><?= format_tanggal($b['check_out']) ?></td>
                            <td><?= format_rupiah($b['payment_amount'] ?? ($b['total_price'] * 1.1)) ?></td>
                            <td><span class="status-label"><?= esc(label_status($b['status'])) ?></span></td>
                            <td>
                                <span class="status-label"><?= esc(label_status($b['payment_status'] ?? 'menunggu')) ?></span>
                                <?php if (! empty($b['payment_note']) && ($b['payment_status'] ?? '') === 'menunggu'): ?>
                                    <div class="text-muted">Perlu perbaikan bukti</div>
                                <?php endif; ?>
                            </td>
                            <td class="actions">
                                <a href="<?= site_url('tamu/reservasi/' . $b['id']) ?>" class="btn btn-sm">Detail</a>
                                <?php if ($b['status'] === 'menunggu' && ($b['payment_status'] ?? 'menunggu') === 'menunggu'): ?>
                                    <a href="<?= site_url('tamu/pembayaran/' . $b['id']) ?>" class="btn btn-primary btn-sm">
                                        <?= empty($b['proof_path']) ? 'Bayar' : 'Unggah Ulang' ?>
                                    </a>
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
