<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ============================================
// 1. HALAMAN PUBLIK (TANPA LOGIN)
// ============================================
$routes->get('/', 'Landing::index');

// Halaman statis
$routes->get('halaman/tentang',   'Halaman::tentang');
$routes->get('halaman/produk',    'Halaman::produk');
$routes->get('halaman/program',   'Halaman::program');
$routes->get('halaman/karier',    'Halaman::karier');
$routes->get('halaman/berita',    'Halaman::berita');
$routes->get('halaman/testimoni', 'Halaman::testimoni');

// Autentikasi
$routes->get('login',  'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');


// ============================================
// 2. AREA TERPROTEKSI (WAJIB LOGIN)
// ============================================
$routes->group('', ['filter' => 'auth'], function ($routes) {
    
    // --- DASHBOARD ---
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('home', 'Home::index');

    // --- FITUR PANEN (Sesuai Panen.php) ---
    $routes->get('panen', 'Panen::index');
    $routes->get('panen/create', 'Panen::create');
    $routes->post('panen/store', 'Panen::store');
    $routes->get('panen/edit/(:segment)', 'Panen::edit/$1'); // Gunakan :segment untuk ID 'T001'
    $routes->post('panen/update/(:segment)', 'Panen::update/$1');
    $routes->get('panen/delete/(:segment)', 'Panen::delete/$1');

    // --- FITUR KRANI (Sesuai Krani.php) ---
    $routes->get('krani', 'Krani::index');
    $routes->get('krani/create', 'Krani::create');
    $routes->post('krani/store', 'Krani::store');
    $routes->get('krani/edit/(:segment)', 'Krani::edit/$1'); // Gunakan :segment (Kode_Krani)
    $routes->post('krani/update/(:segment)', 'Krani::update/$1');
    $routes->get('krani/delete/(:segment)', 'Krani::delete/$1');

    // --- FITUR PEMANEN (Sesuai Pemanen.php) ---
    $routes->get('pemanen', 'Pemanen::index');
    $routes->get('pemanen/create', 'Pemanen::create');
    $routes->post('pemanen/store', 'Pemanen::store');
    $routes->get('pemanen/edit/(:segment)', 'Pemanen::edit/$1'); // Gunakan :segment (Kode_Pemanen)
    $routes->post('pemanen/update/(:segment)', 'Pemanen::update/$1');
    $routes->get('pemanen/delete/(:segment)', 'Pemanen::delete/$1');

    // --- FITUR KEBUN (Ternyata ada di dalam Laporan.php!) ---
    $routes->get('kebun', 'Laporan::kebun'); // ✅ Perbaikan: Memanggil method kebun() di Laporan
    $routes->get('kebun/create', 'Laporan::kebunCreate'); // ✅ Memanggil kebunCreate()
    $routes->post('kebun/store', 'Laporan::kebunStore'); // ✅ Memanggil kebunStore()
    $routes->get('kebun/delete/(:segment)', 'Laporan::deleteKebun/$1'); // ✅ Memanggil deleteKebun()

    // --- FITUR LAPORAN (Sesuai Laporan.php) ---
    $routes->get('laporan', 'Laporan::index');
    $routes->get('laporan/gaji', 'Laporan::gaji');

        // --- FITUR SLIP GAJI ---
    $routes->get('laporan/slip/(:segment)', 'Laporan::slipGaji/$1');

    // --- FITUR USER & PROFIL (Sesuai Users.php & Profil.php) ---
    $routes->get('user', 'Users::index');
    $routes->get('user/create', 'Users::create');
    $routes->post('user/store', 'Users::store');
    $routes->get('user/edit/(:num)', 'Users::edit/$1'); // ID user pakai angka (:num)
    $routes->post('user/update/(:num)', 'Users::update/$1');
    $routes->get('user/delete/(:num)', 'Users::delete/$1');
    
    $routes->get('profil', 'Profil::index'); // Sesuai nama class Profil (P besar)
    $routes->post('profil/update', 'Profil::update');

    // --- FITUR EXPORT (Sesuai Export.php) ---
    $routes->get('export/excel', 'Export::excel');
    $routes->get('export/pdf', 'Export::pdf');

    // --- FITUR BACKUP (Sesuai Backup.php) ---
    $routes->get('backup', 'Backup::index');
    
});