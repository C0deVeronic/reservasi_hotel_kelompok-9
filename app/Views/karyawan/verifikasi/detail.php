<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box" style="max-width:720px;">
    <div class="box-header">
        <h1>Detail Verifikasi Akun</h1>
        <a href="<?= site_url($baseRoute) ?>" class="btn btn-sm">Kembali</a>
    </div>

    <table style="margin-bottom:16px;">
        <tr><th style="width:200px;">Nama Lengkap</th><td><?= esc($user['full_name']) ?></td></tr>
        <tr><th>Email</th><td><?= esc($user['email']) ?></td></tr>
        <tr><th>Telepon</th><td><?= esc($user['phone'] ?: '-') ?></td></tr>
        <tr><th>Nomor Identitas (Penuh)</th><td><strong><?= esc($user['id_number'] ?: '-') ?></strong></td></tr>
        <tr><th>Status Saat Ini</th><td><span class="status-label"><?= esc(label_status($user['verification_status'] ?? 'belum')) ?></span></td></tr>
        <?php if (! empty($user['verifier_name'])): ?>
            <tr><th>Terakhir Diproses Oleh</th><td><?= esc($user['verifier_name']) ?> (<?= format_datetime($user['verified_at']) ?>)</td></tr>
        <?php endif; ?>
        <?php if (! empty($user['verification_note'])): ?>
            <tr><th>Catatan</th><td><?= esc($user['verification_note']) ?></td></tr>
        <?php endif; ?>
        <tr>
            <th>Foto Identitas</th>
            <td>
                <?php if (! empty($user['id_photo_path'])): ?>
                    <a href="<?= site_url('file/identity/' . $user['id']) ?>" target="_blank">
                        <img src="<?= site_url('file/identity/' . $user['id']) ?>" alt="Foto Identitas" style="max-width:280px;max-height:200px;border:1px solid #d8dce2;border-radius:3px;">
                    </a>
                <?php else: ?>
                    <span class="text-muted">Belum diunggah</span>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <?php if (in_array($user['verification_status'], ['menunggu', 'ditolak'], true)): ?>
        <div class="grid-2">
            <form action="<?= site_url($baseRoute . '/' . $user['id'] . '/approve') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-primary">Setujui Verifikasi</button>
            </form>
            <form action="<?= site_url($baseRoute . '/' . $user['id'] . '/reject') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="verification_note">Alasan Penolakan (wajib jika ditolak)</label>
                    <input type="text" id="verification_note" name="verification_note" maxlength="200" required>
                </div>
                <button type="submit" class="btn btn-danger">Tolak Verifikasi</button>
            </form>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
