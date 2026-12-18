<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Auth Routes
$routes->get('login', 'Auth::index');
$routes->post('login/process', 'Auth::process');
$routes->get('logout', 'Auth::logout');

// Group with Auth Filter
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    // Shared / Kasir Accessible
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    // Transaksi Pembayaran & Cetak Struk (Kasir, Admin & Owner)
    $routes->get('pembayaran', 'Pembayaran::index');
    $routes->get('pembayaran/create', 'Pembayaran::create');
    $routes->post('pembayaran/store', 'Pembayaran::store');
    $routes->get('pembayaran/get_total/(:num)', 'Pembayaran::getTotalTagihan/$1');
    $routes->get('pembayaran/cetak/(:num)', 'Pembayaran::cetakStruk/$1');
    $routes->get('pembayaran/edit/(:num)', 'Pembayaran::edit/$1');
    $routes->post('pembayaran/update/(:num)', 'Pembayaran::update/$1');
    $routes->post('pembayaran/delete/(:num)', 'Pembayaran::delete/$1');

    // Hanya Admin & Owner
    $routes->group('', ['filter' => 'auth:admin|owner'], static function ($routes) {

        // Klien (pemilik hewan)
        $routes->get('klien', 'Klien::index');
        $routes->get('klien/create', 'Klien::create');
        $routes->post('klien/store', 'Klien::store');
        $routes->get('klien/edit/(:num)', 'Klien::edit/$1');
        $routes->post('klien/update/(:num)', 'Klien::update/$1');
        $routes->post('klien/delete/(:num)', 'Klien::delete/$1');

        // Hewan (pasien)
        $routes->get('hewan', 'Hewan::index');
        $routes->get('hewan/create', 'Hewan::create');
        $routes->post('hewan/store', 'Hewan::store');
        $routes->get('hewan/edit/(:num)', 'Hewan::edit/$1');
        $routes->post('hewan/update/(:num)', 'Hewan::update/$1');
        $routes->post('hewan/delete/(:num)', 'Hewan::delete/$1');

        // Pemeriksaan (kunjungan + resep obat)
        $routes->get('pemeriksaan', 'Pemeriksaan::index');
        $routes->get('pemeriksaan/create', 'Pemeriksaan::create');
        $routes->post('pemeriksaan/store', 'Pemeriksaan::store');
        $routes->get('pemeriksaan/detail/(:num)', 'Pemeriksaan::detail/$1');
        $routes->get('pemeriksaan/edit/(:num)', 'Pemeriksaan::edit/$1');
        $routes->post('pemeriksaan/update/(:num)', 'Pemeriksaan::update/$1');
        $routes->post('pemeriksaan/delete/(:num)', 'Pemeriksaan::delete/$1');

        // Obat & Stok
        $routes->get('obat', 'Obat::index');
        $routes->get('obat/create', 'Obat::create');
        $routes->post('obat/store', 'Obat::store');
        $routes->get('obat/edit/(:num)', 'Obat::edit/$1');
        $routes->post('obat/update/(:num)', 'Obat::update/$1');
        $routes->post('obat/delete/(:num)', 'Obat::delete/$1');

        // Dokter
        $routes->get('dokter', 'Dokter::index');
        $routes->get('dokter/create', 'Dokter::create');
        $routes->post('dokter/store', 'Dokter::store');
        $routes->get('dokter/edit/(:num)', 'Dokter::edit/$1');
        $routes->post('dokter/update/(:num)', 'Dokter::update/$1');
        $routes->post('dokter/delete/(:num)', 'Dokter::delete/$1');

        // Pengaturan User
        $routes->get('users', 'Users::index');
        $routes->get('users/create', 'Users::create');
        $routes->post('users/store', 'Users::store');
        $routes->get('users/edit/(:num)', 'Users::edit/$1');
        $routes->post('users/update/(:num)', 'Users::update/$1');
        $routes->post('users/delete/(:num)', 'Users::delete/$1');

        // Laporan (export Excel)
        $routes->get('laporan', 'Laporan::index');
        $routes->get('laporan/export', 'Laporan::exportExcel');
    });
});
