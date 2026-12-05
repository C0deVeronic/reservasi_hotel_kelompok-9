<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Data Tipe Kamar</h1>
        <a href="<?= site_url('admin/room-types/create') ?>" class="btn btn-primary">Tambah Tipe Kamar</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Tipe</th>
                    <th>Kapasitas</th>
                    <th>Tarif / Malam</th>
                    <th>Fasilitas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roomTypes as $rt): ?>
                    <tr>
                        <td>
                            <strong><?= esc($rt['name']) ?></strong>
                            <?php if (! empty($rt['description'])): ?>
                                <div class="text-muted"><?= esc($rt['description']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($rt['capacity']) ?> tamu</td>
                        <td><?= format_rupiah($rt['price_per_night']) ?></td>
                        <td><?= esc($rt['facilities']) ?></td>
                        <td class="actions">
                            <a href="<?= site_url('admin/room-types/' . $rt['id'] . '/edit') ?>" class="btn btn-sm">Ubah</a>
                            <form action="<?= site_url('admin/room-types/' . $rt['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus tipe kamar ini?');">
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
