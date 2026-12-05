<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Data Reservasi (Hanya Baca)</h1>
        <form action="<?= site_url('admin/reservasi') ?>" method="get" class="form-inline">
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
                    <th>Tamu</th>
                    <th>Harga Kamar</th>
                    <th>Tagihan (+Pajak 10%)</th>
                    <th>Status Booking</th>
                    <th>Status Bayar</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="10" class="text-center text-muted">Tidak ada data reservasi.</td></tr>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td>#<?= esc($b['id']) ?></td>
                            <td><?= esc($b['guest_name']) ?></td>
                            <td><?= esc($b['room_number']) ?> (<?= esc($b['type_name']) ?>)</td>
                            <td><?= format_tanggal($b['check_in']) ?></td>
                            <td><?= format_tanggal($b['check_out']) ?></td>
                            <td><?= esc($b['guest_count']) ?></td>
                            <td><?= format_rupiah($b['total_price']) ?></td>
                            <td><?= format_rupiah($b['payment_amount'] ?? ($b['total_price'] * 1.1)) ?></td>
                            <td><span class="status-label"><?= esc(label_status($b['status'])) ?></span></td>
                            <td><span class="status-label"><?= esc(label_status($b['payment_status'] ?? 'menunggu')) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
