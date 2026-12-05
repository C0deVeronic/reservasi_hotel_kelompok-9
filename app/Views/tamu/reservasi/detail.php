<?= $this->extend('layouts/tamu') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Detail Reservasi #<?= esc($booking['id']) ?></h1>
        <div class="actions">
            <?php if ($booking['status'] === 'menunggu' && ($booking['payment_status'] ?? 'menunggu') === 'menunggu'): ?>
                <a href="<?= site_url('tamu/pembayaran/' . $booking['id']) ?>" class="btn btn-primary btn-sm">Halaman Pembayaran</a>
            <?php endif; ?>
            <a href="<?= site_url('tamu/reservasi') ?>" class="btn btn-sm">Kembali</a>
        </div>
    </div>

    <?php
    $subtotal = (float) $booking['total_price'];
    $tax      = round($subtotal * 0.10, 2);
    $totalPay = (float) ($booking['payment_amount'] ?? ($subtotal + $tax));
    ?>

    <div class="grid-2">
        <div>
            <table>
                <tr><th style="width:160px;">Kamar</th><td><?= esc($booking['room_number']) ?> (<?= esc($booking['type_name']) ?>)</td></tr>
                <tr><th>Check-In</th><td><?= format_tanggal($booking['check_in']) ?></td></tr>
                <tr><th>Check-Out</th><td><?= format_tanggal($booking['check_out']) ?></td></tr>
                <tr><th>Jumlah Tamu</th><td><?= esc($booking['guest_count']) ?> orang</td></tr>
                <tr><th>Status Reservasi</th><td><span class="status-label"><?= esc(label_status($booking['status'])) ?></span></td></tr>
            </table>
        </div>
        <div>
            <table>
                <tr><th style="width:180px;">Subtotal Kamar</th><td><?= format_rupiah($subtotal) ?></td></tr>
                <tr><th>Pajak (10%)</th><td><?= format_rupiah($tax) ?></td></tr>
                <tr><th>Total Pembayaran</th><td><strong><?= format_rupiah($totalPay) ?></strong></td></tr>
                <tr><th>Status Pembayaran</th><td><span class="status-label"><?= esc(label_status($booking['payment_status'] ?? 'menunggu')) ?></span></td></tr>
                <?php if (! empty($booking['payment_note'])): ?>
                    <tr><th>Catatan Verifikasi</th><td><?= esc($booking['payment_note']) ?></td></tr>
                <?php endif; ?>
                <?php if (! empty($booking['proof_path']) && ! empty($booking['payment_id'])): ?>
                    <tr><th>Bukti Bayar</th><td><a href="<?= site_url('file/proof/' . $booking['payment_id']) ?>" target="_blank" class="btn btn-sm">Lihat Berkas</a></td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<?php if (in_array($booking['status'], ['menunggu', 'dikonfirmasi'], true)): ?>
<div class="box">
    <h2>Ajukan Pembatalan atau Perubahan</h2>
    <p class="text-muted">
        Kebijakan pembatalan: Pengajuan pembatalan minimal H-3 sebelum tanggal check-in berhak mendapatkan pengembalian dana penuh (100%).
        Status kelayakan refund saat ini: <strong><?= $refundEligible ? 'Memenuhi syarat refund penuh' : 'Kurang dari H-3 (tidak ada refund)' ?></strong>.
    </p>
    <form action="<?= site_url('tamu/reservasi/' . $booking['id'] . '/request') ?>" method="post">
        <?= csrf_field() ?>
        <div class="grid-2">
            <div class="form-group">
                <label for="type">Jenis Pengajuan</label>
                <select id="type" name="type" required>
                    <option value="pembatalan">Pembatalan Reservasi</option>
                    <option value="perubahan">Perubahan Jadwal / Kamar</option>
                </select>
            </div>
            <div class="form-group">
                <label for="new_room_id">Kamar Pengganti (khusus perubahan)</label>
                <select id="new_room_id" name="new_room_id">
                    <option value="">Sama seperti kamar saat ini</option>
                    <?php foreach ($rooms as $rm): ?>
                        <option value="<?= esc($rm['id']) ?>">Kamar <?= esc($rm['room_number']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="new_check_in">Check-In Baru (khusus perubahan)</label>
                <input type="date" id="new_check_in" name="new_check_in">
            </div>
            <div class="form-group">
                <label for="new_check_out">Check-Out Baru (khusus perubahan)</label>
                <input type="date" id="new_check_out" name="new_check_out">
            </div>
        </div>
        <div class="form-group">
            <label for="note">Keterangan / Alasan</label>
            <textarea id="note" name="note" rows="2"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
    </form>
</div>
<?php endif; ?>

<div class="grid-2">
    <div class="box">
        <h2>Riwayat Status Reservasi</h2>
        <table>
            <thead>
                <tr><th>Waktu</th><th>Dari</th><th>Menjadi</th><th>Oleh</th></tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= format_datetime($log['created_at']) ?></td>
                        <td><?= $log['old_status'] ? esc(label_status($log['old_status'])) : '-' ?></td>
                        <td><span class="status-label"><?= esc(label_status($log['new_status'])) ?></span></td>
                        <td><?= esc($log['actor_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="box">
        <h2>Riwayat Pengajuan Pembatalan / Perubahan</h2>
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Jenis</th><th>Status</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
                <?php if (empty($requests)): ?>
                    <tr><td colspan="4" class="text-muted">Belum ada pengajuan.</td></tr>
                <?php else: ?>
                    <?php foreach ($requests as $req): ?>
                        <tr>
                            <td><?= format_datetime($req['created_at']) ?></td>
                            <td><?= esc(ucfirst($req['type'])) ?></td>
                            <td><span class="status-label"><?= esc(label_status($req['status'])) ?></span></td>
                            <td><?= esc($req['note'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
