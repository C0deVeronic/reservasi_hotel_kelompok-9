<?= $this->extend('layouts/tamu') ?>

<?= $this->section('content') ?>
<div class="auth-wrap">
    <div class="box">
        <h1>Masuk</h1>
        <form action="<?= site_url('login') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= old('email') ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary">Masuk</button>
                <a href="<?= site_url('register') ?>" class="btn">Daftar Tamu Baru</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
