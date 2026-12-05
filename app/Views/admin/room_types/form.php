<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box" style="max-width:640px;">
    <div class="box-header">
        <h1><?= esc($title) ?></h1>
        <a href="<?= site_url('admin/room-types') ?>" class="btn btn-sm">Kembali</a>
    </div>
    <form action="<?= $roomType ? site_url('admin/room-types/' . $roomType['id'] . '/update') : site_url('admin/room-types/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="grid-2">
            <div class="form-group">
                <label for="name">Nama Tipe</label>
                <input type="text" id="name" name="name" value="<?= old('name', $roomType['name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="capacity">Kapasitas (orang)</label>
                <input type="number" id="capacity" name="capacity" min="1" value="<?= old('capacity', $roomType['capacity'] ?? 2) ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label for="price_per_night">Tarif per Malam (Rp)</label>
            <input type="number" id="price_per_night" name="price_per_night" min="1000" step="1000" value="<?= old('price_per_night', $roomType['price_per_night'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="facilities">Fasilitas</label>
            <textarea id="facilities" name="facilities" rows="2"><?= old('facilities', $roomType['facilities'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="2"><?= old('description', $roomType['description'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
<?= $this->endSection() ?>
