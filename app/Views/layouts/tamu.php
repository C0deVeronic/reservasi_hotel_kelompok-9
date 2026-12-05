<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Sistem Reservasi Hotel') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a href="<?= site_url('/') ?>" class="brand">Sistem Reservasi Hotel</a>
        <nav class="topnav">
            <a href="<?= site_url('/') ?>">Tipe Kamar & Cari</a>
            <a href="<?= site_url('jadwal') ?>">Jadwal Ketersediaan</a>
            <?php if (session()->get('isLoggedIn')): ?>
                <?php if (session()->get('role') === 'pengguna'): ?>
                    <a href="<?= site_url('tamu/reservasi') ?>">Reservasi Saya</a>
                    <a href="<?= site_url('tamu/verifikasi') ?>">Verifikasi Akun</a>
                <?php else: ?>
                    <a href="<?= site_url('dashboard') ?>">Panel <?= esc(ucfirst((string) session()->get('role'))) ?></a>
                <?php endif; ?>
                <span class="text-muted"><?= esc(session()->get('full_name')) ?></span>
                <form action="<?= site_url('logout') ?>" method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm">Keluar</button>
                </form>
            <?php else: ?>
                <a href="<?= site_url('login') ?>">Masuk</a>
                <a href="<?= site_url('register') ?>" class="btn btn-primary btn-sm">Daftar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
</main>

<script src="<?= base_url('js/app.js') ?>"></script>
</body>
</html>
