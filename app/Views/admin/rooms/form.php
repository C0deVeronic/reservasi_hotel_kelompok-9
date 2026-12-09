<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box" style="max-width:540px;">
    <div class="box-header">
        <h1><?= esc($title) ?></h1>
        <a href="<?= site_url('admin/rooms') ?>" class="btn btn-sm">Kembali</a>
    </div>
    <form action="<?= $room ? site_url('admin/rooms/' . $room['id'] . '/update') : site_url('admin/rooms/store') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="room_number">Nomor Kamar</label>
            <input type="text" id="room_number" name="room_number" value="<?= old('room_number', $room['room_number'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="room_type_id">Tipe Kamar</label>
            <select id="room_type_id" name="room_type_id" required>
                <?php $selType = (int) old('room_type_id', $room['room_type_id'] ?? 0); ?>
                <?php foreach ($roomTypes as $rt): ?>
                    <option value="<?= esc($rt['id']) ?>" <?= $selType === (int) $rt['id'] ? 'selected' : '' ?>>
                        <?= esc($rt['name']) ?> (<?= format_rupiah($rt['price_per_night']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <?php $selStatus = old('status', $room['status'] ?? 'tersedia'); ?>
                <?php foreach ($statuses as $st): ?>
                    <option value="<?= esc($st) ?>" <?= $selStatus === $st ? 'selected' : '' ?>><?= esc(label_status($st)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="image">Gambar Kamar (JPG/PNG/WEBP, maks 2 MB)</label>
            <?php $currentImg = $room ? room_image_url($room['image_path'] ?? null) : null; ?>
            <?php if ($currentImg): ?>
                <div style="margin-bottom:8px;">
                    <img src="<?= esc($currentImg) ?>" alt="Gambar Kamar <?= esc($room['room_number']) ?>" style="max-width:220px; border-radius:4px; border:1px solid var(--border); display:block;">
                    <span class="text-muted">Unggah gambar baru untuk mengganti gambar saat ini.</span>
                </div>
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
<?= $this->endSection() ?>
