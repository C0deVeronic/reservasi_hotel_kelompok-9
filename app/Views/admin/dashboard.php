<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<h1>Dashboard Admin</h1>

<div class="grid-4" style="margin-bottom:16px;">
    <div class="stat-card">
        <div class="stat-label">Total Akun</div>
        <div class="stat-value"><?= esc($totalUsers) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Tipe Kamar</div>
        <div class="stat-value"><?= esc($totalRoomTypes) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Kamar</div>
        <div class="stat-value"><?= esc($totalRooms) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Reservasi Aktif</div>
        <div class="stat-value"><?= esc($activeBookings) ?></div>
    </div>
</div>

<div class="box">
    <div class="box-header">
        <h2>Reservasi Terbaru</h2>
        <a href="<?= site_url('admin/reservasi') ?>" class="btn btn-sm">Lihat Semua</a>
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
                    <th>Total Kamar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentBookings)): ?>
                    <tr><td colspan="7" class="text-center text-muted">Belum ada data reservasi.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentBookings as $b): ?>
                        <tr>
                            <td>#<?= esc($b['id']) ?></td>
                            <td><?= esc($b['guest_name']) ?></td>
                            <td><?= esc($b['room_number']) ?> (<?= esc($b['type_name']) ?>)</td>
                            <td><?= format_tanggal($b['check_in']) ?></td>
                            <td><?= format_tanggal($b['check_out']) ?></td>
                            <td><?= format_rupiah($b['total_price']) ?></td>
                            <td><span class="status-label"><?= esc(label_status($b['status'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
