<?= $this->extend('layouts/panel') ?>

<?= $this->section('content') ?>
<div class="box" style="max-width:640px;">
    <div class="box-header">
        <h1><?= esc($title) ?></h1>
        <a href="<?= site_url('admin/users') ?>" class="btn btn-sm">Kembali</a>
    </div>
    <form action="<?= $user ? site_url('admin/users/' . $user['id'] . '/update') : site_url('admin/users/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="grid-2">
            <div class="form-group">
                <label for="full_name">Nama Lengkap</label>
                <input type="text" id="full_name" name="full_name" value="<?= old('full_name', $user['full_name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= old('email', $user['email'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Telepon</label>
                <input type="text" id="phone" name="phone" value="<?= old('phone', $user['phone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <?php $selectedRole = old('role', $user['role'] ?? 'pengguna'); ?>
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= esc($r) ?>" <?= $selectedRole === $r ? 'selected' : '' ?>><?= esc(ucfirst($r)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="password">Kata Sandi <?= $user ? '(kosongkan jika tidak diubah)' : '' ?></label>
            <input type="password" id="password" name="password" <?= $user ? '' : 'required minlength="6"' ?>>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
<?= $this->endSection() ?>
