<?= $this->extend('layouts/tamu') ?>

<?= $this->section('content') ?>
<div class="box">
    <h1>Cari Ketersediaan Kamar</h1>
    <form action="<?= site_url('/') ?>" method="get" class="form-inline">
        <div class="form-group">
            <label for="check_in">Check-In</label>
            <input type="date" id="check_in" name="check_in" value="<?= esc($checkIn) ?>" required>
        </div>
        <div class="form-group">
            <label for="check_out">Check-Out</label>
            <input type="date" id="check_out" name="check_out" value="<?= esc($checkOut) ?>" required>
        </div>
        <div class="form-group" style="width:110px;">
            <label for="guest_count">Jumlah Tamu</label>
            <input type="number" id="guest_count" name="guest_count" min="1" value="<?= esc($guestCount) ?>" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary">Cari Kamar</button>
        </div>
    </form>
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
                            ?>
                            <tr>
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
<?= $this->endSection() ?>
