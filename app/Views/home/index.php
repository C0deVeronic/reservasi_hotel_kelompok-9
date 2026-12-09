<?= $this->extend('layouts/tamu') ?>

<?= $this->section('content') ?>
<div class="hero-banner" style="background-image: url('<?= base_url('uploads/rooms/room-deluxe.jpg') ?>');">
    <div class="hero-inner">
        <span class="hero-kicker">Reservasi Mudah &amp; Cepat</span>
        <h1>Temukan Kamar Hotel Terbaik untuk Anda</h1>
        <p class="hero-desc">Pilih tanggal menginap dan jumlah tamu untuk melihat kamar yang tersedia beserta foto dan fasilitas lengkapnya.</p>
        <div class="hero-search-card">
            <form action="<?= site_url('/') ?>" method="get" class="form-inline">
                <div class="form-group">
                    <label for="check_in">Check-In</label>
                    <input type="date" id="check_in" name="check_in" value="<?= esc($checkIn) ?>" required>
                </div>
                <div class="form-group">
                    <label for="check_out">Check-Out</label>
                    <input type="date" id="check_out" name="check_out" value="<?= esc($checkOut) ?>" required>
                </div>
                <div class="form-group" style="width:120px;">
                    <label for="guest_count">Jumlah Tamu</label>
                    <input type="number" id="guest_count" name="guest_count" min="1" value="<?= esc($guestCount) ?>" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Cari Kamar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($searched): ?>
    <div class="box">
        <h2>Hasil Pencarian (<?= format_tanggal($checkIn) ?> s.d. <?= format_tanggal($checkOut) ?>, <?= esc($nights) ?> malam, <?= esc($guestCount) ?> tamu)</h2>
        <?php if ($searchError): ?>
            <div class="alert alert-error"><?= esc($searchError) ?></div>
        <?php elseif (empty($availableRooms)): ?>
            <div class="alert alert-warn">Kamar tidak tersedia pada tanggal ini.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>No. Kamar</th>
                            <th>Tipe Kamar</th>
                            <th>Kapasitas</th>
                            <th>Fasilitas</th>
                            <th>Tarif / Malam</th>
                            <th>Estimasi (+Pajak 10%)</th>
                            <?php if ($canBook): ?>
                                <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($availableRooms as $r): ?>
                            <?php
                            $subtotal = $nights * (float) $r['price_per_night'];
                            $withTax  = $subtotal * 1.10;
                            $imgUrl   = room_image_url($r['image_path'] ?? null);
                            ?>
                            <tr>
                                <td>
                                    <?php if ($imgUrl): ?>
                                        <img src="<?= esc($imgUrl) ?>" alt="Kamar <?= esc($r['room_number']) ?>" class="room-thumb room-img-preview" data-title="Kamar <?= esc($r['room_number']) ?> - <?= esc($r['type_name']) ?>">
                                    <?php else: ?>
                                        <span class="text-muted">Tidak ada gambar</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= esc($r['room_number']) ?></strong></td>
                                <td><?= esc($r['type_name']) ?></td>
                                <td><?= esc($r['capacity']) ?> tamu</td>
                                <td><?= esc($r['facilities']) ?></td>
                                <td><?= format_rupiah($r['price_per_night']) ?></td>
                                <td><?= format_rupiah($withTax) ?></td>
                                <?php if ($canBook): ?>
                                    <td>
                                        <a href="<?= site_url('tamu/reservasi/create?' . http_build_query([
                                            'room_id'     => $r['id'],
                                            'check_in'    => $checkIn,
                                            'check_out'   => $checkOut,
                                            'guest_count' => $guestCount,
                                        ])) ?>" class="btn btn-primary btn-sm">Pilih Kamar</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if (! $canBook): ?>
                <p class="text-muted" style="margin-top:10px;">Masuk dan verifikasi akun untuk memesan.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="box">
    <h2>Daftar Kamar Hotel</h2>
    <?php if (empty($rooms)): ?>
        <p class="text-muted">Belum ada data kamar.</p>
    <?php else: ?>
        <div class="room-grid">
            <?php foreach ($rooms as $rm): ?>
                <?php $imgUrl = room_image_url($rm['image_path'] ?? null); ?>
                <div class="room-card">
                    <?php if ($imgUrl): ?>
                        <div class="room-card-media">
                            <img src="<?= esc($imgUrl) ?>" alt="Kamar <?= esc($rm['room_number']) ?>" class="room-card-img room-img-preview" data-title="Kamar <?= esc($rm['room_number']) ?> - <?= esc($rm['type_name']) ?>">
                            <span class="room-card-zoom-hint">Klik perbesar</span>
                        </div>
                    <?php else: ?>
                        <div class="room-card-placeholder">Belum ada gambar</div>
                    <?php endif; ?>
                    <div class="room-card-body">
                        <div class="room-card-top">
                            <strong>Kamar <?= esc($rm['room_number']) ?></strong>
                            <span class="status-label"><?= esc(label_status($rm['status'])) ?></span>
                        </div>
                        <div class="room-card-type"><?= esc($rm['type_name']) ?> &middot; <?= esc($rm['capacity']) ?> tamu</div>
                        <div class="room-card-price"><?= format_rupiah($rm['price_per_night']) ?> <span class="text-muted">/ malam</span></div>
                        <?php if (! empty($rm['facilities'])): ?>
                            <div class="text-muted" style="margin-top:6px;"><?= esc($rm['facilities']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="box">
    <h2>Daftar Tipe Kamar</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tipe Kamar</th>
                    <th>Kapasitas</th>
                    <th>Fasilitas</th>
                    <th>Tarif / Malam</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roomTypes as $rt): ?>
                    <tr>
                        <td><strong><?= esc($rt['name']) ?></strong></td>
                        <td><?= esc($rt['capacity']) ?> tamu</td>
                        <td><?= esc($rt['facilities']) ?></td>
                        <td><?= format_rupiah($rt['price_per_night']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="roomImageModal" class="room-modal" aria-hidden="true">
    <div class="room-modal-dialog">
        <div class="room-modal-header">
            <strong id="roomModalTitle">Foto Kamar</strong>
            <button type="button" id="roomModalClose" class="btn btn-sm">Tutup</button>
        </div>
        <img id="roomModalImg" src="" alt="Foto Kamar" class="room-modal-img">
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('roomImageModal');
    var modalImg = document.getElementById('roomModalImg');
    var modalTitle = document.getElementById('roomModalTitle');
    var closeBtn = document.getElementById('roomModalClose');

    document.querySelectorAll('.room-img-preview').forEach(function (img) {
        img.addEventListener('click', function () {
            modalImg.src = img.src;
            modalTitle.textContent = img.getAttribute('data-title') || 'Foto Kamar';
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
        });
    });

    function closeModal() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        modalImg.src = '';
    }

    closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            closeModal();
        }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('open')) {
            closeModal();
        }
    });
});
</script>
<?= $this->endSection() ?>
