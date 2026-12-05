<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1><?= esc($title) ?></h1>
        <form action="<?= esc($baseUrl) ?>" method="get" class="form-inline">
            <select name="status" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <?php foreach (['diajukan', 'disetujui', 'ditolak'] as $st): ?>
                    <option value="<?= esc($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= esc(label_status($st)) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Booking & Tamu</th>
                    <th>Jenis</th>
                    <th>Detail Pengajuan</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th>Ditangani Oleh</th>
                    <th>Tanggal Pengajuan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($requests)): ?>
                    <tr><td colspan="8" class="text-center text-muted">Belum ada permintaan pembatalan atau perubahan.</td></tr>
                <?php else: ?>
                    <?php foreach ($requests as $req): ?>
                        <tr>
                            <td>#<?= esc($req['id']) ?></td>
                            <td>
                                Booking #<?= esc($req['booking_id']) ?> - <?= esc($req['guest_name']) ?><br>
                                <span class="text-muted">Kamar <?= esc($req['room_number']) ?> (<?= format_tanggal($req['check_in']) ?> - <?= format_tanggal($req['check_out']) ?>)</span>
                            </td>
                            <td><?= esc(ucfirst($req['type'])) ?></td>
                            <td>
                                <?php if ($req['type'] === 'perubahan'): ?>
                                    Jadwal baru: <?= format_tanggal($req['new_check_in']) ?> s.d. <?= format_tanggal($req['new_check_out']) ?><br>
                                    Kamar baru: <?= esc($req['new_room_number'] ?: $req['room_number']) ?>
                                <?php else: ?>
                                    Pembatalan reservasi
                                <?php endif; ?>
                            </td>
                            <td><span class="status-label"><?= esc(label_status($req['status'])) ?></span></td>
                            <td><?= esc($req['note'] ?: '-') ?></td>
                            <td><?= esc($req['handler_name'] ?: '-') ?></td>
                            <td><?= format_datetime($req['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
