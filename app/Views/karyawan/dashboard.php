<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<h1>Dashboard Karyawan</h1>

<div class="grid-4" style="margin-bottom:16px;">
    <div class="stat-card">
        <div class="stat-label">Siap Check-In</div>
        <div class="stat-value"><?= esc($confirmedCount) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Sedang Menginap</div>
        <div class="stat-value"><?= esc($checkedInCount) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Permintaan Tamu</div>
        <div class="stat-value"><?= esc($pendingRequests) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Laporan Perlu Revisi</div>
        <div class="stat-value"><?= esc($rejectedReports) ?></div>
    </div>
</div>

<div class="box">
    <div class="box-header">
        <h2>Reservasi Siap Check-In</h2>
        <a href="<?= site_url('karyawan/reservasi') ?>" class="btn btn-sm">Semua Reservasi</a>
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
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($todayCheckins)): ?>
                    <tr><td colspan="6" class="text-center text-muted">Tidak ada tamu siap check-in.</td></tr>
                <?php else: ?>
                    <?php foreach ($todayCheckins as $b): ?>
                        <tr>
                            <td>#<?= esc($b['id']) ?></td>
                            <td><?= esc($b['guest_name']) ?></td>
                            <td><?= esc($b['room_number']) ?> (<?= esc($b['type_name']) ?>)</td>
                            <td><?= format_tanggal($b['check_in']) ?></td>
                            <td><?= format_tanggal($b['check_out']) ?></td>
                            <td class="actions">
                                <a href="<?= site_url('karyawan/reservasi/' . $b['id']) ?>" class="btn btn-sm">Detail</a>
                                <form action="<?= site_url('karyawan/reservasi/' . $b['id'] . '/checkin') ?>" method="post" onsubmit="return confirm('Identitas tamu sudah sesuai dan catat check-in?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-primary btn-sm">Catat Check-In</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
