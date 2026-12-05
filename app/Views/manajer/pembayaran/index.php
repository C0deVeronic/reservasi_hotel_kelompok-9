<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <h1>Verifikasi Pembayaran</h1>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID / Booking</th>
                    <th>Tamu</th>
                    <th>Kamar & Jadwal</th>
                    <th>Tagihan (+Pajak 10%)</th>
                    <th>Metode & Ref</th>
                    <th>Pratinjau Bukti</th>
                    <th>Keputusan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payments)): ?>
                    <tr><td colspan="7" class="text-center text-muted">Tidak ada pembayaran menunggu verifikasi.</td></tr>
                <?php else: ?>
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <td>
                                #<?= esc($p['id']) ?><br>
                                <span class="text-muted">Booking #<?= esc($p['booking_id']) ?></span>
                            </td>
                            <td>
                                <?= esc($p['guest_name']) ?><br>
                                <span class="text-muted"><?= esc($p['guest_email']) ?></span>
                            </td>
                            <td>
                                Kamar <?= esc($p['room_number']) ?> (<?= esc($p['type_name']) ?>)<br>
                                <span class="text-muted"><?= format_tanggal($p['check_in']) ?> s.d. <?= format_tanggal($p['check_out']) ?></span>
                            </td>
                            <td><strong><?= format_rupiah($p['amount']) ?></strong></td>
                            <td>
                                <?= esc($p['payment_method'] ?: '-') ?><br>
                                <span class="text-muted">Ref: <?= esc($p['transaction_reference'] ?: '-') ?></span>
                                <?php if (! empty($p['note'])): ?>
                                    <div class="text-muted">Catatan: <?= esc($p['note']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (! empty($p['proof_path'])): ?>
                                    <?php $ext = strtolower(pathinfo($p['proof_path'], PATHINFO_EXTENSION)); ?>
                                    <?php if (in_array($ext, ['jpg', 'jpeg', 'png'], true)): ?>
                                        <a href="<?= site_url('file/proof/' . $p['id']) ?>" target="_blank">
                                            <img src="<?= site_url('file/proof/' . $p['id']) ?>" alt="Bukti" style="max-width:110px;max-height:80px;border:1px solid #d8dce2;border-radius:3px;">
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= site_url('file/proof/' . $p['id']) ?>" target="_blank" class="btn btn-sm">Buka PDF</a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">Belum diunggah</span>
                                <?php endif; ?>
                            </td>
                            <td style="min-width:220px;">
                                <form action="<?= site_url('manajer/pembayaran/' . $p['id'] . '/verify') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <div class="form-group" style="margin-bottom:6px;">
                                        <input type="text" name="note" placeholder="Catatan (wajib jika revisi/tolak)">
                                    </div>
                                    <div class="actions">
                                        <button type="submit" name="action" value="valid" class="btn btn-primary btn-sm">Valid</button>
                                        <button type="submit" name="action" value="revisi" class="btn btn-sm">Minta Perbaikan</button>
                                        <button type="submit" name="action" value="tolak" class="btn btn-danger btn-sm">Tolak</button>
                                    </div>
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
