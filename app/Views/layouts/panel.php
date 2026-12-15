<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Panel Operasional Hotel') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<?php
$role = (string) session()->get('role');
$uri  = uri_string();
?>
<div class="panel-shell">
    <aside class="sidebar">
        <div>
            <div class="sidebar-header">
                <div class="sidebar-title">
                    HotelGo
                    <span class="sidebar-role"><?= esc($role) ?></span>
                </div>
                <button type="button" class="btn btn-sm nav-toggle" data-target="panel-nav-body" aria-expanded="false">Menu</button>
            </div>
            <div id="panel-nav-body" class="nav-collapse">
            <ul class="sidebar-nav">
                <?php if ($role === 'admin'): ?>
                    <li><a href="<?= site_url('admin/dashboard') ?>" class="<?= str_starts_with($uri, 'admin/dashboard') ? 'active' : '' ?>">Dashboard</a></li>
                    <li><a href="<?= site_url('admin/users') ?>" class="<?= str_starts_with($uri, 'admin/users') ? 'active' : '' ?>">Kelola Akun</a></li>
                    <li><a href="<?= site_url('admin/verifikasi') ?>" class="<?= str_starts_with($uri, 'admin/verifikasi') ? 'active' : '' ?>">Verifikasi Akun</a></li>
                    <li><a href="<?= site_url('admin/room-types') ?>" class="<?= str_starts_with($uri, 'admin/room-types') ? 'active' : '' ?>">Tipe Kamar</a></li>
                    <li><a href="<?= site_url('admin/rooms') ?>" class="<?= str_starts_with($uri, 'admin/rooms') ? 'active' : '' ?>">Data Kamar</a></li>
                    <li><a href="<?= site_url('admin/reservasi') ?>" class="<?= str_starts_with($uri, 'admin/reservasi') ? 'active' : '' ?>">Data Reservasi</a></li>
                    <li><a href="<?= site_url('admin/pembayaran') ?>" class="<?= str_starts_with($uri, 'admin/pembayaran') ? 'active' : '' ?>">Data Pembayaran</a></li>
                    <li><a href="<?= site_url('admin/requests') ?>" class="<?= str_starts_with($uri, 'admin/requests') ? 'active' : '' ?>">Permintaan Tamu</a></li>
                    <li><a href="<?= site_url('admin/laporan-harian') ?>" class="<?= str_starts_with($uri, 'admin/laporan-harian') ? 'active' : '' ?>">Laporan Harian</a></li>
                    <li><a href="<?= site_url('jadwal') ?>" class="<?= str_starts_with($uri, 'jadwal') ? 'active' : '' ?>">Jadwal Ketersediaan</a></li>
                <?php elseif ($role === 'karyawan'): ?>
                    <li><a href="<?= site_url('karyawan/dashboard') ?>" class="<?= str_starts_with($uri, 'karyawan/dashboard') ? 'active' : '' ?>">Dashboard</a></li>
                    <li><a href="<?= site_url('karyawan/reservasi') ?>" class="<?= str_starts_with($uri, 'karyawan/reservasi') ? 'active' : '' ?>">Daftar Reservasi</a></li>
                    <li><a href="<?= site_url('karyawan/requests') ?>" class="<?= str_starts_with($uri, 'karyawan/requests') ? 'active' : '' ?>">Permintaan Tamu</a></li>
                    <li><a href="<?= site_url('karyawan/verifikasi') ?>" class="<?= str_starts_with($uri, 'karyawan/verifikasi') ? 'active' : '' ?>">Verifikasi Akun</a></li>
                    <li><a href="<?= site_url('karyawan/laporan-harian') ?>" class="<?= str_starts_with($uri, 'karyawan/laporan-harian') ? 'active' : '' ?>">Laporan Harian</a></li>
                    <li><a href="<?= site_url('jadwal') ?>" class="<?= str_starts_with($uri, 'jadwal') ? 'active' : '' ?>">Jadwal Ketersediaan</a></li>
                <?php elseif ($role === 'manajer'): ?>
                    <li><a href="<?= site_url('manajer/dashboard') ?>" class="<?= str_starts_with($uri, 'manajer/dashboard') ? 'active' : '' ?>">Dashboard</a></li>
                    <li><a href="<?= site_url('manajer/pembayaran') ?>" class="<?= str_starts_with($uri, 'manajer/pembayaran') ? 'active' : '' ?>">Verifikasi Pembayaran</a></li>
                    <li><a href="<?= site_url('manajer/requests') ?>" class="<?= str_starts_with($uri, 'manajer/requests') ? 'active' : '' ?>">Permintaan Tamu</a></li>
                    <li><a href="<?= site_url('manajer/laporan-harian') ?>" class="<?= str_starts_with($uri, 'manajer/laporan-harian') ? 'active' : '' ?>">Verifikasi Laporan</a></li>
                    <li><a href="<?= site_url('manajer/laporan/harian') ?>" class="<?= str_starts_with($uri, 'manajer/laporan/harian') ? 'active' : '' ?>">Laporan Harian (Grafik)</a></li>
                    <li><a href="<?= site_url('manajer/laporan') ?>" class="<?= $uri === 'manajer/laporan' ? 'active' : '' ?>">Laporan Reservasi & Keuangan</a></li>
                    <li><a href="<?= site_url('jadwal') ?>" class="<?= str_starts_with($uri, 'jadwal') ? 'active' : '' ?>">Jadwal Ketersediaan</a></li>
                <?php endif; ?>
            </ul>
            </div>
        </div>
        <div class="sidebar-footer" id="panel-nav-footer">
            <div style="margin-bottom:8px;"><strong><?= esc(session()->get('full_name')) ?></strong></div>
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm" style="width:100%;">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="panel-main">
        <?= $this->include('partials/flash') ?>
        <?= $this->renderSection('content') ?>
    </main>
</div>

<script src="<?= base_url('js/app.js') ?>"></script>
</body>
</html>
