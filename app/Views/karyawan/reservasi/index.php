<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Daftar Reservasi</h1>
        <form action="<?= site_url('karyawan/reservasi') ?>" method="get" class="form-inline">
            <div class="form-group">
                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <?php foreach (['menunggu', 'dikonfirmasi', 'check_in', 'selesai', 'dibatalkan', 'ditolak'] as $st): ?>
                        <option value="<?= esc($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= esc(label_status($st)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tamu</th>
                    <th>Kamar</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th>Status Booking</th>
                    <th>Status Bayar (Lihat Saja)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="8" class="text-center text-muted">Tidak ada reservasi.</td></tr>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td>#<?= esc($b['id']) ?></td>
                            <td><?= esc($b['guest_name']) ?></td>
                            <td><?= esc($b['room_number']) ?> (<?= esc($b['type_name']) ?>)</td>
                            <td><?= format_tanggal($b['check_in']) ?></td>
                            <td><?= format_tanggal($b['check_out']) ?></td>
                            <td><span class="status-label"><?= esc(label_status($b['status'])) ?></span></td>
                            <td><span class="status-label"><?= esc(label_status($b['payment_status'] ?? 'menunggu')) ?></span></td>
                            <td class="actions">
                                <a href="<?= site_url('karyawan/reservasi/' . $b['id']) ?>" class="btn btn-sm">Detail</a>
                                <?php if ($b['status'] === 'dikonfirmasi'): ?>
                                    <form action="<?= site_url('karyawan/reservasi/' . $b['id'] . '/checkin') ?>" method="post" onsubmit="return confirm('Pastikan identitas tamu sesuai. Catat check-in?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-primary btn-sm">Check-In</button>
                                    </form>
                                <?php elseif ($b['status'] === 'check_in'): ?>
                                    <form action="<?= site_url('karyawan/reservasi/' . $b['id'] . '/checkout') ?>" method="post" onsubmit="return confirm('Catat check-out tamu ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-primary btn-sm">Check-Out</button>
                                    </form>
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
