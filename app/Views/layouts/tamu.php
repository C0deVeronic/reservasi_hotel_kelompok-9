<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'HotelGo') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<?php $uri = uri_string(); ?>
<header class="topbar">
    <div class="topbar-inner">
        <div class="topbar-head">
            <a href="<?= site_url('/') ?>" class="brand">
                <span class="brand-mark">H</span>
                <span>HotelGo</span>
            </a>
            <button type="button" class="btn btn-sm nav-toggle" data-target="tamu-topnav" aria-expanded="false">Menu</button>
        </div>
        <nav id="tamu-topnav" class="topnav nav-collapse">
            <a href="<?= site_url('/') ?>" class="<?= $uri === '' ? 'active' : '' ?>">Tipe Kamar & Cari</a>
            <a href="<?= site_url('jadwal') ?>" class="<?= str_starts_with($uri, 'jadwal') ? 'active' : '' ?>">Jadwal Ketersediaan</a>
            <?php if (session()->get('isLoggedIn')): ?>
                <?php if (session()->get('role') === 'pengguna'): ?>
                    <a href="<?= site_url('tamu/reservasi') ?>" class="<?= str_starts_with($uri, 'tamu/reservasi') ? 'active' : '' ?>">Reservasi Saya</a>
                    <a href="<?= site_url('tamu/verifikasi') ?>" class="<?= str_starts_with($uri, 'tamu/verifikasi') ? 'active' : '' ?>">Verifikasi Akun</a>
                <?php else: ?>
                    <a href="<?= site_url('dashboard') ?>">Panel <?= esc(ucfirst((string) session()->get('role'))) ?></a>
                <?php endif; ?>
                <span class="text-muted"><?= esc(session()->get('full_name')) ?></span>
                <form action="<?= site_url('logout') ?>" method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm">Keluar</button>
                </form>
            <?php else: ?>
                <a href="<?= site_url('login') ?>" class="<?= $uri === 'login' ? 'active' : '' ?>">Masuk</a>
                <a href="<?= site_url('register') ?>" class="btn btn-primary btn-sm">Daftar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<?php $fullBleed = $this->renderSection('full_bleed'); ?>
<?php if (trim((string) $fullBleed) !== ''): ?>
    <?= $fullBleed ?>
<?php else: ?>
    <main class="container">
        <?= $this->include('partials/flash') ?>
        <?= $this->renderSection('content') ?>
    </main>
<?php endif; ?>

<footer class="site-footer">
    &copy; <?= date('Y') ?> HotelGo
</footer>

<script src="<?= base_url('js/app.js') ?>"></script>
</body>
</html>
