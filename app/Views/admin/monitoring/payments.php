<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Data Pembayaran (Hanya Baca)</h1>
        <form action="<?= site_url('admin/pembayaran') ?>" method="get" class="form-inline">
            <div class="form-group">
                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <?php foreach (['menunggu', 'berhasil', 'gagal', 'dikembalikan'] as $st): ?>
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
                    <th>Booking</th>
                    <th>Tamu</th>
                    <th>Kamar</th>
                    <th>Jumlah (+Pajak 10%)</th>
                    <th>Metode</th>
                    <th>Tanggal Bayar</th>
                    <th>Status</th>
                    <th>Diverifikasi Oleh</th>
                    <th>Bukti</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payments)): ?>
                    <tr><td colspan="10" class="text-center text-muted">Tidak ada data pembayaran.</td></tr>
                <?php else: ?>
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <td>#<?= esc($p['id']) ?></td>
                            <td>#<?= esc($p['booking_id']) ?></td>
                            <td><?= esc($p['guest_name']) ?></td>
                            <td><?= esc($p['room_number']) ?> (<?= esc($p['type_name']) ?>)</td>
                            <td><?= format_rupiah($p['amount']) ?></td>
                            <td><?= esc($p['payment_method'] ?: '-') ?></td>
                            <td><?= format_datetime($p['payment_date']) ?></td>
                            <td><span class="status-label"><?= esc(label_status($p['status'])) ?></span></td>
                            <td><?= esc($p['verifier_name'] ?: '-') ?></td>
                            <td>
                                <?php if (! empty($p['proof_path'])): ?>
                                    <a href="<?= site_url('file/proof/' . $p['id']) ?>" target="_blank" class="btn btn-sm">Lihat</a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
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
