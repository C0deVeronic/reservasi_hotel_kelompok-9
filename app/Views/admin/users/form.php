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

        <div class="role-profile-group" data-role="admin">
            <div class="form-group">
                <label for="kode_admin">Kode Admin</label>
                <input type="text" id="kode_admin" name="kode_admin" value="<?= old('kode_admin', $profile['kode_admin'] ?? '') ?>" placeholder="Contoh: ADM-001">
            </div>
        </div>

        <div class="role-profile-group" data-role="manajer">
            <div class="form-group">
                <label for="departemen">Departemen</label>
                <input type="text" id="departemen" name="departemen" value="<?= old('departemen', $profile['departemen'] ?? '') ?>" placeholder="Contoh: Operasional">
            </div>
        </div>

        <div class="role-profile-group" data-role="karyawan">
            <div class="grid-2">
                <div class="form-group">
                    <label for="nip">NIP</label>
                    <input type="text" id="nip" name="nip" value="<?= old('nip', $profile['nip'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="shift">Shift</label>
                    <input type="text" id="shift" name="shift" value="<?= old('shift', $profile['shift'] ?? '') ?>" placeholder="Contoh: Pagi / Malam">
                </div>
            </div>
        </div>

        <div class="role-profile-group" data-role="pengguna">
            <div class="form-group">
                <label for="no_ktp">No. KTP</label>
                <input type="text" id="no_ktp" name="no_ktp" value="<?= old('no_ktp', $profile['no_ktp'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2"><?= old('alamat', $profile['alamat'] ?? '') ?></textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var roleSelect = document.getElementById('role');
    var groups = document.querySelectorAll('.role-profile-group');
    function toggleRoleFields() {
        var val = roleSelect.value;
        groups.forEach(function (g) {
            g.style.display = (g.getAttribute('data-role') === val) ? 'block' : 'none';
        });
    }
    roleSelect.addEventListener('change', toggleRoleFields);
    toggleRoleFields();
});
</script>
<?= $this->endSection() ?>
