<?= $this->extend('layouts/tamu') ?>

<?= $this->section('content') ?>
<div class="auth-wrap">
    <div class="box">
        <h1>Daftar Akun Tamu</h1>
        <form action="<?= site_url('register') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="full_name">Nama Lengkap</label>
                <input type="text" id="full_name" name="full_name" value="<?= old('full_name') ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= old('email') ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Nomor Telepon</label>
                <input type="text" id="phone" name="phone" value="<?= old('phone') ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Kata Sandi (minimal 6 karakter)</label>
                <input type="password" id="password" name="password" minlength="6" required>
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary">Daftar</button>
                <a href="<?= site_url('login') ?>" class="btn">Sudah Punya Akun</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
