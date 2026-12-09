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
        <tr><th>Rekening Tujuan</th><td>Bank BCA 1234567890 a.n. HotelGo</td></tr>
    </table>

    <?php if ($booking['status'] === 'menunggu' && ($booking['payment_status'] ?? 'menunggu') === 'menunggu'): ?>
        <?php $selectedMethod = old('payment_method', $booking['payment_method'] ?? 'Transfer Bank'); ?>
        <form action="<?= site_url('tamu/pembayaran/' . $booking['id'] . '/upload') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="grid-2">
                <div class="form-group">
                    <label for="payment_method">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="Transfer Bank" <?= $selectedMethod === 'Transfer Bank' ? 'selected' : '' ?>>Transfer Bank</option>
                        <option value="QRIS" <?= $selectedMethod === 'QRIS' ? 'selected' : '' ?>>QRIS</option>
                        <option value="Kartu Debit/Kredit" <?= $selectedMethod === 'Kartu Debit/Kredit' ? 'selected' : '' ?>>Kartu Debit/Kredit</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="transaction_reference">Nomor Referensi / Pengirim</label>
                    <input type="text" id="transaction_reference" name="transaction_reference" value="<?= old('transaction_reference', $booking['transaction_reference'] ?? '') ?>" placeholder="Opsional">
                </div>
            </div>

            <div id="qrisBox" class="qris-box<?= $selectedMethod === 'QRIS' ? ' visible' : '' ?>">
                <div class="qris-card">
                    <div class="qris-title">QRIS &mdash; HotelGo</div>
                    <div class="text-muted">NMID: ID1020304050607 (Dummy)</div>
                    <svg class="qris-svg" viewBox="0 0 21 21" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="QR Code QRIS Dummy">
                        <rect width="21" height="21" fill="#ffffff"/>
                        <!-- Finder pattern top-left -->
                        <path fill="#1a202c" d="M0,0 h7 v7 h-7 z M1,1 v5 h5 v-5 z M2,2 h3 v3 h-3 z"/>
                        <!-- Finder pattern top-right -->
                        <path fill="#1a202c" d="M14,0 h7 v7 h-7 z M15,1 v5 h5 v-5 z M16,2 h3 v3 h-3 z"/>
                        <!-- Finder pattern bottom-left -->
                        <path fill="#1a202c" d="M0,14 h7 v7 h-7 z M1,15 v5 h5 v-5 z M2,16 h3 v3 h-3 z"/>
                        <!-- Timing & data modules (dummy pattern) -->
                        <path fill="#1a202c" d="
                            M8,0 h1 v1 h-1 z M10,0 h2 v1 h-2 z
                            M9,1 h1 v1 h-1 z M12,1 h1 v1 h-1 z
                            M8,2 h2 v1 h-2 z M11,2 h2 v1 h-2 z
                            M8,4 h1 v1 h-1 z M10,4 h1 v1 h-1 z M12,4 h1 v1 h-1 z
                            M9,5 h2 v1 h-2 z
                            M8,6 h1 v1 h-1 z M10,6 h1 v1 h-1 z M12,6 h1 v1 h-1 z
                            M0,8 h1 v1 h-1 z M2,8 h2 v1 h-2 z M6,8 h1 v1 h-1 z M8,8 h2 v1 h-2 z M11,8 h3 v1 h-3 z M15,8 h2 v1 h-2 z M19,8 h2 v1 h-2 z
                            M1,9 h2 v1 h-2 z M5,9 h2 v1 h-2 z M9,9 h2 v1 h-2 z M13,9 h2 v1 h-2 z M17,9 h2 v1 h-2 z
                            M0,10 h2 v1 h-2 z M4,10 h1 v1 h-1 z M6,10 h1 v1 h-1 z M8,10 h1 v1 h-1 z M12,10 h2 v1 h-2 z M16,10 h1 v1 h-1 z M18,10 h3 v1 h-3 z
                            M2,11 h2 v1 h-2 z M7,11 h2 v1 h-2 z M10,11 h2 v1 h-2 z M14,11 h2 v1 h-2 z M19,11 h1 v1 h-1 z
                            M0,12 h1 v1 h-1 z M3,12 h2 v1 h-2 z M6,12 h1 v1 h-1 z M9,12 h3 v1 h-3 z M13,12 h1 v1 h-1 z M15,12 h3 v1 h-3 z M20,12 h1 v1 h-1 z
                            M8,14 h2 v1 h-2 z M12,14 h3 v1 h-3 z M17,14 h2 v1 h-2 z
                            M9,15 h1 v1 h-1 z M11,15 h2 v1 h-2 z M15,15 h2 v1 h-2 z M19,15 h2 v1 h-2 z
                            M8,16 h1 v1 h-1 z M10,16 h3 v1 h-3 z M14,16 h2 v1 h-2 z M18,16 h1 v1 h-1 z
                            M9,17 h2 v1 h-2 z M13,17 h2 v1 h-2 z M16,17 h3 v1 h-3 z
                            M8,18 h2 v1 h-2 z M11,18 h1 v1 h-1 z M14,18 h1 v1 h-1 z M17,18 h2 v1 h-2 z M20,18 h1 v1 h-1 z
                            M9,19 h1 v1 h-1 z M12,19 h2 v1 h-2 z M15,19 h2 v1 h-2 z M19,19 h1 v1 h-1 z
                            M8,20 h3 v1 h-3 z M13,20 h1 v1 h-1 z M16,20 h3 v1 h-3 z
                        "/>
                    </svg>
                    <div class="qris-amount"><?= format_rupiah($totalPay) ?></div>
                </div>
                <p class="text-muted" style="margin:6px 0 0 0;">
                    Pindai QR Code di atas menggunakan e-wallet atau mobile banking, lalu unggah bukti pembayaran di bawah.
                </p>
            </div>

            <div class="form-group">
                <label for="proof">Unggah Bukti Pembayaran (JPG, PNG, atau PDF, maks 2 MB)</label>
                <input type="file" id="proof" name="proof" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Bukti Pembayaran</button>
        </form>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            var methodSelect = document.getElementById('payment_method');
            var qrisBox = document.getElementById('qrisBox');
            if (!methodSelect || !qrisBox) return;
            function toggleQris() {
                qrisBox.classList.toggle('visible', methodSelect.value === 'QRIS');
            }
            methodSelect.addEventListener('change', toggleQris);
            toggleQris();
        });
        </script>
    <?php else: ?>
        <div class="alert">Status pembayaran saat ini: <strong><?= esc(label_status($booking['payment_status'] ?? 'menunggu')) ?></strong>.</div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
