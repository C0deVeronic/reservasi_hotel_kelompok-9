<?= $this->extend('layouts/tamu') ?>

<?= $this->section('content') ?>
<?php
$subtotal = (float) $booking['total_price'];
$tax      = round($subtotal * 0.10, 2);
$totalPay = (float) ($booking['payment_amount'] ?? ($subtotal + $tax));
?>
<div class="box" style="max-width:620px;">
    <div class="box-header">
        <h1>Instruksi Pembayaran #<?= esc($booking['id']) ?></h1>
        <a href="<?= site_url('tamu/reservasi/' . $booking['id']) ?>" class="btn btn-sm">Kembali</a>
    </div>

    <?php if (! empty($booking['payment_note'])): ?>
        <div class="alert alert-warn">
            <strong>Catatan Perbaikan dari Manajer:</strong> <?= esc($booking['payment_note']) ?>
        </div>
    <?php endif; ?>

    <table style="margin-bottom:14px;">
        <tr><th style="width:180px;">Kamar</th><td><?= esc($booking['room_number']) ?> (<?= esc($booking['type_name']) ?>)</td></tr>
        <tr><th>Tanggal Menginap</th><td><?= format_tanggal($booking['check_in']) ?> s.d. <?= format_tanggal($booking['check_out']) ?></td></tr>
        <tr><th>Subtotal Kamar</th><td><?= format_rupiah($subtotal) ?></td></tr>
        <tr><th>Pajak (10%)</th><td><?= format_rupiah($tax) ?></td></tr>
        <tr><th>Total yang Harus Dibayar</th><td><strong><?= format_rupiah($totalPay) ?></strong></td></tr>
        <tr><th>Rekening Tujuan</th><td>Bank BCA 1234567890 a.n. Hotel Reservasi</td></tr>
    </table>

    <?php if ($booking['status'] === 'menunggu' && ($booking['payment_status'] ?? 'menunggu') === 'menunggu'): ?>
        <form action="<?= site_url('tamu/pembayaran/' . $booking['id'] . '/upload') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="grid-2">
                <div class="form-group">
                    <label for="payment_method">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Kartu Debit/Kredit">Kartu Debit/Kredit</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="transaction_reference">Nomor Referensi / Pengirim</label>
                    <input type="text" id="transaction_reference" name="transaction_reference" value="<?= old('transaction_reference', $booking['transaction_reference'] ?? '') ?>" placeholder="Opsional">
                </div>
            </div>
            <div class="form-group">
                <label for="proof">Unggah Bukti Pembayaran (JPG, PNG, atau PDF, maks 2 MB)</label>
                <input type="file" id="proof" name="proof" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Bukti Pembayaran</button>
        </form>
    <?php else: ?>
        <div class="alert">Status pembayaran saat ini: <strong><?= esc(label_status($booking['payment_status'] ?? 'menunggu')) ?></strong>.</div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
