<?= $this->extend('layouts/tamu') ?>

<?= $this->section('full_bleed') ?>
<div class="auth-backdrop auth-backdrop-stack" style="background-image: url('<?= base_url('uploads/rooms/room-suite.jpg') ?>');">
    <div class="auth-flash-wrap">
        <?= $this->include('partials/flash') ?>
    </div>
    <div class="auth-panel">
        <div class="auth-panel-visual" style="background-image: url('<?= base_url('uploads/rooms/room-deluxe.jpg') ?>');">
            <div class="auth-panel-visual-content">
                <span class="auth-badge">HotelGo</span>
                <h2>Kenyamanan Menginap Terbaik</h2>
                <p>Masuk untuk mengelola reservasi kamar, unggah bukti pembayaran, dan pantau status pesanan Anda.</p>
            </div>
        </div>
        <div class="auth-panel-form">
            <h1>Masuk</h1>
            <p class="auth-subtitle">Silakan masuk menggunakan email dan kata sandi akun Anda.</p>
            <form action="<?= site_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= old('email') ?>" placeholder="nama@email.com" required>
                </div>
                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                </div>
                <div class="actions" style="margin-top:16px;">
                    <button type="submit" class="btn btn-primary">Masuk</button>
                    <a href="<?= site_url('register') ?>" class="btn">Daftar Tamu Baru</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
