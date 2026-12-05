<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Publik
$routes->get('/', 'Home::index');
$routes->get('jadwal', 'Home::jadwal');

// Auth
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);
$routes->get('dashboard', 'Auth::dashboard', ['filter' => 'auth']);

// Berkas bukti pembayaran & foto identitas (dilindungi auth & dicek hak akses di FileController)
$routes->get('file/proof/(:num)', 'FileController::proof/$1', ['filter' => 'auth']);
$routes->get('file/identity/(:num)', 'FileController::identity/$1', ['filter' => 'auth']);

// Tamu (role: pengguna) - halaman riwayat & verifikasi akun
$routes->group('tamu', ['filter' => ['auth', 'role:pengguna'], 'namespace' => 'App\Controllers\Tamu'], static function ($routes) {
    $routes->get('reservasi', 'Reservasi::index');
    $routes->get('reservasi/(:num)', 'Reservasi::detail/$1');

    $routes->get('verifikasi', 'Verifikasi::index');
    $routes->post('verifikasi', 'Verifikasi::submit');
});

// Tamu terverifikasi (wajib AuthFilter + RoleFilter + VerifiedFilter)
$routes->group('tamu', ['filter' => ['auth', 'role:pengguna', 'verified'], 'namespace' => 'App\Controllers\Tamu'], static function ($routes) {
    $routes->get('reservasi/create', 'Reservasi::create');
    $routes->post('reservasi/store', 'Reservasi::store');
    $routes->post('reservasi/(:num)/request', 'Request::store/$1');

    $routes->get('pembayaran/(:num)', 'Pembayaran::form/$1');
    $routes->post('pembayaran/(:num)/upload', 'Pembayaran::upload/$1');
});

// Karyawan (role: karyawan)
$routes->group('karyawan', ['filter' => ['auth', 'role:karyawan'], 'namespace' => 'App\Controllers\Karyawan'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('reservasi', 'Reservasi::index');
    $routes->get('reservasi/(:num)', 'Reservasi::detail/$1');
    $routes->post('reservasi/(:num)/checkin', 'Reservasi::checkin/$1');
    $routes->post('reservasi/(:num)/checkout', 'Reservasi::checkout/$1');

    $routes->get('requests', 'Request::index');
    $routes->post('requests/(:num)/approve', 'Request::approve/$1');
    $routes->post('requests/(:num)/reject', 'Request::reject/$1');

    $routes->get('laporan-harian', 'LaporanHarian::index');
    $routes->get('laporan-harian/create', 'LaporanHarian::create');
    $routes->post('laporan-harian/store', 'LaporanHarian::store');
    $routes->get('laporan-harian/(:num)/edit', 'LaporanHarian::edit/$1');
    $routes->post('laporan-harian/(:num)/update', 'LaporanHarian::update/$1');

    $routes->get('verifikasi', 'Verifikasi::index');
    $routes->get('verifikasi/(:num)', 'Verifikasi::detail/$1');
    $routes->post('verifikasi/(:num)/approve', 'Verifikasi::approve/$1');
    $routes->post('verifikasi/(:num)/reject', 'Verifikasi::reject/$1');
});

// Manajer (role: manajer)
$routes->group('manajer', ['filter' => ['auth', 'role:manajer'], 'namespace' => 'App\Controllers\Manajer'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('pembayaran', 'Pembayaran::index');
    $routes->post('pembayaran/(:num)/verify', 'Pembayaran::verify/$1');

    $routes->get('laporan-harian', 'LaporanHarian::index');
    $routes->get('laporan-harian/(:num)', 'LaporanHarian::detail/$1');
    $routes->post('laporan-harian/(:num)/verify', 'LaporanHarian::verify/$1');

    $routes->get('laporan', 'Laporan::index');
    $routes->get('laporan/harian', 'Laporan::harian');
    $routes->get('requests', 'Request::index');
});

// Admin (role: admin)
$routes->group('admin', ['filter' => ['auth', 'role:admin'], 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('users', 'Users::index');
    $routes->get('users/create', 'Users::create');
    $routes->post('users/store', 'Users::store');
    $routes->get('users/(:num)/edit', 'Users::edit/$1');
    $routes->post('users/(:num)/update', 'Users::update/$1');
    $routes->post('users/(:num)/delete', 'Users::delete/$1');

    $routes->get('room-types', 'RoomTypes::index');
    $routes->get('room-types/create', 'RoomTypes::create');
    $routes->post('room-types/store', 'RoomTypes::store');
    $routes->get('room-types/(:num)/edit', 'RoomTypes::edit/$1');
    $routes->post('room-types/(:num)/update', 'RoomTypes::update/$1');
    $routes->post('room-types/(:num)/delete', 'RoomTypes::delete/$1');

    $routes->get('rooms', 'Rooms::index');
    $routes->get('rooms/create', 'Rooms::create');
    $routes->post('rooms/store', 'Rooms::store');
    $routes->get('rooms/(:num)/edit', 'Rooms::edit/$1');
    $routes->post('rooms/(:num)/update', 'Rooms::update/$1');
    $routes->post('rooms/(:num)/deactivate', 'Rooms::deactivate/$1');
    $routes->post('rooms/(:num)/delete', 'Rooms::delete/$1');

    $routes->get('reservasi', 'Monitoring::bookings');
    $routes->get('pembayaran', 'Monitoring::payments');
    $routes->get('requests', 'Monitoring::requests');
    $routes->get('laporan-harian', 'Laporan::harian');

    $routes->get('verifikasi', '\App\Controllers\Karyawan\Verifikasi::index');
    $routes->get('verifikasi/(:num)', '\App\Controllers\Karyawan\Verifikasi::detail/$1');
    $routes->post('verifikasi/(:num)/approve', '\App\Controllers\Karyawan\Verifikasi::approve/$1');
    $routes->post('verifikasi/(:num)/reject', '\App\Controllers\Karyawan\Verifikasi::reject/$1');
});
