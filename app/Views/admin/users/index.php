<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Kelola Akun</h1>
        <a href="<?= site_url('admin/users/create') ?>" class="btn btn-primary">Tambah Akun</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= esc($u['id']) ?></td>
                        <td><?= esc($u['full_name']) ?></td>
                        <td><?= esc($u['email']) ?></td>
                        <td><?= esc($u['phone'] ?: '-') ?></td>
                        <td><span class="status-label"><?= esc(ucfirst($u['role'])) ?></span></td>
                        <td class="actions">
                            <a href="<?= site_url('admin/users/' . $u['id'] . '/edit') ?>" class="btn btn-sm">Ubah</a>
                            <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                                <form action="<?= site_url('admin/users/' . $u['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus akun ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
