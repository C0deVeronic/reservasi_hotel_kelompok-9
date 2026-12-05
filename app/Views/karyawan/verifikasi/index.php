<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box">
    <div class="box-header">
        <h1>Verifikasi Akun Tamu</h1>
        <form action="<?= site_url($baseRoute) ?>" method="get" class="form-inline">
            <select name="status" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <?php foreach (['menunggu', 'ditolak', 'belum', 'terverifikasi'] as $st): ?>
                    <option value="<?= esc($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= esc(label_status($st)) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>No. Identitas (Sebagian)</th>
                    <th>Status</th>
                    <th>Diverifikasi Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="7" class="text-center text-muted">Tidak ada data pengguna.</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>#<?= esc($u['id']) ?></td>
                            <td><?= esc($u['full_name']) ?></td>
                            <td><?= esc($u['email']) ?></td>
                            <td><?= esc(\App\Models\UserModel::maskIdNumber($u['id_number'] ?? null)) ?></td>
                            <td><span class="status-label"><?= esc(label_status($u['verification_status'] ?? 'belum')) ?></span></td>
                            <td><?= esc($u['verifier_name'] ?: '-') ?></td>
                            <td>
                                <a href="<?= site_url($baseRoute . '/' . $u['id']) ?>" class="btn btn-primary btn-sm">Periksa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
