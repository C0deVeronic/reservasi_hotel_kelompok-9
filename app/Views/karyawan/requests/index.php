<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Permintaan Pembatalan & Perubahan</h1>
        <form action="<?= site_url('karyawan/requests') ?>" method="get" class="form-inline">
            <select name="status" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <?php foreach (['diajukan', 'disetujui', 'ditolak'] as $st): ?>
                    <option value="<?= esc($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= esc(label_status($st)) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <p class="text-muted">Kebijakan pembatalan: Refund penuh berlaku bila pengajuan dibuat minimal H-3 sebelum tanggal check-in.</p>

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
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($requests)): ?>
                    <tr><td colspan="7" class="text-center text-muted">Tidak ada permintaan.</td></tr>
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
                            <td>
                                <?php if ($req['status'] === 'diajukan'): ?>
                                    <form action="<?= site_url('karyawan/requests/' . $req['id'] . '/approve') ?>" method="post" style="margin-bottom:6px;">
                                        <?= csrf_field() ?>
                                        <input type="text" name="note" placeholder="Catatan persetujuan (opsional)" style="margin-bottom:4px;">
                                        <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
                                    </form>
                                    <form action="<?= site_url('karyawan/requests/' . $req['id'] . '/reject') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="text" name="note" placeholder="Alasan penolakan (wajib)" required style="margin-bottom:4px;">
                                        <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted">Ditangani oleh <?= esc($req['handler_name'] ?: '-') ?></span>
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
