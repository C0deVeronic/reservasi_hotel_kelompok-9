<?= $this->extend('layouts/tamu') ?>

<?= $this->section('content') ?>
<div class="box" style="max-width:600px;">
    <div class="box-header">
        <h1>Verifikasi Akun</h1>
        <a href="<?= site_url('tamu/reservasi') ?>" class="btn btn-sm">Kembali</a>
    </div>

    <table style="margin-bottom:14px;">
        <tr>
            <th style="width:180px;">Status Verifikasi</th>
            <td><span class="status-label"><?= esc(label_status($user['verification_status'] ?? 'belum')) ?></span></td>
        </tr>
        <?php if (! empty($user['id_number'])): ?>
            <tr>
                <th>Nomor Identitas (KTP/Paspor)</th>
                <td><?= esc(\App\Models\UserModel::maskIdNumber($user['id_number'])) ?></td>
            </tr>
        <?php endif; ?>
        <?php if (! empty($user['verified_at'])): ?>
            <tr>
                <th>Waktu Verifikasi</th>
                <td><?= format_datetime($user['verified_at']) ?></td>
            </tr>
        <?php endif; ?>
        <?php if (! empty($user['verification_note'])): ?>
            <tr>
                <th>Catatan Penolakan</th>
                <td><?= esc($user['verification_note']) ?></td>
            </tr>
        <?php endif; ?>
    </table>

    <?php if (in_array($user['verification_status'], ['belum', 'ditolak'], true)): ?>
        <form action="<?= site_url('tamu/verifikasi') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="id_number">Nomor Identitas (KTP / Paspor)</label>
                <input type="text" id="id_number" name="id_number" value="<?= old('id_number', $user['id_number'] ?? '') ?>" maxlength="30" required>
            </div>
            <div class="form-group">
                <label for="id_photo">Foto Identitas (JPG atau PNG, maks 2 MB)</label>
                <input type="file" id="id_photo" name="id_photo" accept=".jpg,.jpeg,.png" required>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Data Verifikasi</button>
        </form>
    <?php elseif ($user['verification_status'] === 'menunggu'): ?>
        <p class="text-muted">Data identitas Anda sedang diperiksa oleh staf resepsionis.</p>
    <?php else: ?>
        <p class="text-muted">Akun Anda telah terverifikasi dan dapat digunakan untuk memesan kamar.</p>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
