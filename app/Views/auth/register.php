<?= $this->extend('layouts/tamu') ?>

<?= $this->section('full_bleed') ?>
<div class="auth-backdrop auth-backdrop-stack" style="background-image: url('<?= base_url('uploads/rooms/room-deluxe.jpg') ?>');">
    <div class="auth-flash-wrap">
        <?= $this->include('partials/flash') ?>
    </div>
    <div class="auth-panel">
        <div class="auth-panel-visual" style="background-image: url('<?= base_url('uploads/rooms/room-standard.jpg') ?>');">
            <div class="auth-panel-visual-content">
                <span class="auth-badge">Tamu Baru</span>
                <h2>Mulai Perjalanan Anda</h2>
                <p>Buat akun tamu untuk memesan kamar pilihan, melihat jadwal ketersediaan, dan menikmati layanan hotel kami.</p>
            </div>
        </div>
        <div class="auth-panel-form">
            <h1>Daftar Akun Tamu</h1>
            <p class="auth-subtitle">Lengkapi data di bawah ini untuk membuat akun baru.</p>
            <form action="<?= site_url('register') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="full_name">Nama Lengkap</label>
                    <input type="text" id="full_name" name="full_name" value="<?= old('full_name') ?>" placeholder="Nama sesuai identitas" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= old('email') ?>" placeholder="nama@email.com" required>
                </div>
                <div class="form-group">
                    <label for="phone">Nomor Telepon</label>
                    <input type="text" id="phone" name="phone" value="<?= old('phone') ?>" placeholder="08xxxxxxxxxx" required>
                </div>
                <div class="form-group">
                    <label for="password">Kata Sandi (minimal 6 karakter)</label>
                    <input type="password" id="password" name="password" minlength="6" placeholder="Minimal 6 karakter" required>
                </div>
                <div class="actions" style="margin-top:16px;">
                    <button type="submit" class="btn btn-primary">Daftar</button>
                    <a href="<?= site_url('login') ?>" class="btn">Sudah Punya Akun</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
