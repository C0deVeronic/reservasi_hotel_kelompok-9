<?= $this->extend('layouts/tamu') ?>

<?= $this->section('content') ?>
<div class="box" style="max-width:620px;">
    <div class="box-header">
        <h1>Konfirmasi Reservasi</h1>
        <a href="<?= site_url('/') ?>" class="btn btn-sm">Kembali</a>
    </div>

    <?php $imgUrl = room_image_url($room['image_path'] ?? null); ?>
    <?php if ($imgUrl): ?>
        <div style="margin-bottom:14px;">
            <img src="<?= esc($imgUrl) ?>" alt="Kamar <?= esc($room['room_number']) ?>" style="width:100%; max-height:260px; object-fit:cover; border-radius:4px; border:1px solid var(--border); display:block;">
        </div>
    <?php endif; ?>

    <table>
        <tr><th style="width:180px;">Kamar</th><td><?= esc($room['room_number']) ?> - <?= esc($room['type_name']) ?></td></tr>
        <tr><th>Kapasitas Maksimal</th><td><?= esc($room['capacity']) ?> tamu</td></tr>
        <tr><th>Fasilitas</th><td><?= esc($room['facilities']) ?></td></tr>
        <tr><th>Check-In</th><td><?= format_tanggal($checkIn) ?></td></tr>
        <tr><th>Check-Out</th><td><?= format_tanggal($checkOut) ?></td></tr>
        <tr><th>Lama Menginap</th><td><?= esc($nights) ?> malam</td></tr>
        <tr><th>Jumlah Tamu</th><td><?= esc($guestCount) ?> orang</td></tr>
        <tr><th>Tarif per Malam</th><td><?= format_rupiah($room['price_per_night']) ?></td></tr>
        <tr><th>Subtotal Kamar</th><td><?= format_rupiah($subtotal) ?></td></tr>
        <tr><th>Pajak (10%)</th><td><?= format_rupiah($tax) ?></td></tr>
        <tr><th>Total Pembayaran</th><td><strong><?= format_rupiah($total) ?></strong></td></tr>
    </table>

    <form action="<?= site_url('tamu/reservasi/store') ?>" method="post" style="margin-top:16px;">
        <?= csrf_field() ?>
        <input type="hidden" name="room_id" value="<?= esc($room['id']) ?>">
        <input type="hidden" name="check_in" value="<?= esc($checkIn) ?>">
        <input type="hidden" name="check_out" value="<?= esc($checkOut) ?>">
        <input type="hidden" name="guest_count" value="<?= esc($guestCount) ?>">
        <button type="submit" class="btn btn-primary">Simpan Reservasi</button>
    </form>
</div>
<?= $this->endSection() ?>
