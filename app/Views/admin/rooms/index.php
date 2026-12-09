<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Data Kamar</h1>
        <a href="<?= site_url('admin/rooms/create') ?>" class="btn btn-primary">Tambah Kamar</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>No. Kamar</th>
                    <th>Tipe Kamar</th>
                    <th>Kapasitas</th>
                    <th>Tarif / Malam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rooms as $r): ?>
                    <?php $imgUrl = room_image_url($r['image_path'] ?? null); ?>
                    <tr>
                        <td>
                            <?php if ($imgUrl): ?>
                                <img src="<?= esc($imgUrl) ?>" alt="Kamar <?= esc($r['room_number']) ?>" class="room-thumb">
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= esc($r['room_number']) ?></strong></td>
                        <td><?= esc($r['type_name']) ?></td>
                        <td><?= esc($r['capacity']) ?> tamu</td>
                        <td><?= format_rupiah($r['price_per_night']) ?></td>
                        <td><span class="status-label"><?= esc(label_status($r['status'])) ?></span></td>
                        <td class="actions">
                            <a href="<?= site_url('admin/rooms/' . $r['id'] . '/edit') ?>" class="btn btn-sm">Ubah</a>
                            <?php if ($r['status'] !== 'tidak aktif'): ?>
                                <form action="<?= site_url('admin/rooms/' . $r['id'] . '/deactivate') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm">Nonaktifkan</button>
                                </form>
                            <?php endif; ?>
                            <form action="<?= site_url('admin/rooms/' . $r['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus kamar ini?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
