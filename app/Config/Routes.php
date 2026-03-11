<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login'); 
$routes->post('login', 'Auth::loginPost');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::registerPost');
$routes->get('logout', 'Auth::logout');
$routes->get('dashboard', 'Dashboard::index');
$routes->get('debug/session', 'Debug::session');

// Dashboard per role
$routes->get('superadmin/dashboard', 'Superadmin\DashboardSuperadmin');
$routes->get('admin/dashboard', 'Admin\DashboardAdmin');

// Routes untuk superadmin events
$routes->get('superadmin/events', 'Superadmin\EventController::index');
$routes->get('superadmin/events/create', 'Superadmin\EventController::create');
$routes->post('superadmin/events/store', 'Superadmin\EventController::store');
$routes->get('superadmin/events/edit/(:any)', 'Superadmin\EventController::edit/$1');
$routes->post('superadmin/events/update/(:any)', 'Superadmin\EventController::update/$1');
$routes->get('superadmin/events/delete/(:any)', 'Superadmin\EventController::delete/$1');

// Routes untuk categories
$routes->get('superadmin/categories', 'Superadmin\CategoryController::index');
$routes->get('superadmin/categories/create', 'Superadmin\CategoryController::create');
$routes->post('superadmin/categories/store', 'Superadmin\CategoryController::store');
$routes->get('superadmin/categories/edit/(:any)', 'Superadmin\CategoryController::edit/$1');
$routes->post('superadmin/categories/update/(:any)', 'Superadmin\CategoryController::update/$1');
$routes->get('superadmin/categories/delete/(:any)', 'Superadmin\CategoryController::delete/$1');

// Routes untuk admin akun
$routes->get('superadmin/admin_akun', 'Superadmin\AdminController::index');
$routes->get('superadmin/admin_akun/create', 'Superadmin\AdminController::create');
$routes->post('superadmin/admin_akun/store', 'Superadmin\AdminController::store');
$routes->get('superadmin/admin_akun/edit/(:any)', 'Superadmin\AdminController::edit/$1');
$routes->post('superadmin/admin_akun/update/(:any)', 'Superadmin\AdminController::update/$1');
$routes->get('superadmin/admin_akun/delete/(:any)', 'Superadmin\AdminController::delete/$1');

// Routes untuk mahasiswa akun
$routes->get('superadmin/mahasiswa_akun', 'Superadmin\MahasiswaController::index');
$routes->get('superadmin/mahasiswa_akun/create', 'Superadmin\MahasiswaController::create');
$routes->post('superadmin/mahasiswa_akun/store', 'Superadmin\MahasiswaController::store');
$routes->get('superadmin/mahasiswa_akun/edit/(:segment)', 'Superadmin\MahasiswaController::edit/$1');
$routes->post('superadmin/mahasiswa_akun/update/(:segment)', 'Superadmin\MahasiswaController::update/$1');
$routes->get('superadmin/mahasiswa_akun/delete/(:segment)', 'Superadmin\MahasiswaController::delete/$1');

// Routes untuk pesanan superadmin
$routes->get('superadmin/pesanan', 'Superadmin\KelolaPesanan::index');
$routes->get('superadmin/pesanan/verifikasi/(:any)/(:alpha)', 'Superadmin\KelolaPesanan::verifikasi/$1/$2');

// Admin Event Management
$routes->group('admin/events', function($routes) {
    $routes->get('/', 'Admin\EventController::index');
    $routes->get('create', 'Admin\EventController::create');
    $routes->post('store', 'Admin\EventController::store');
    $routes->get('edit/(:any)', 'Admin\EventController::edit/$1');
    $routes->post('update/(:any)', 'Admin\EventController::update/$1');
    $routes->get('delete/(:any)', 'Admin\EventController::delete/$1');
});

// Admin Category Management
$routes->group('admin/categories', function($routes) {
    $routes->get('/', 'Admin\CategoryController::index');
    $routes->get('create', 'Admin\CategoryController::create');
    $routes->post('store', 'Admin\CategoryController::store');
    $routes->get('edit/(:any)', 'Admin\CategoryController::edit/$1');
    $routes->post('update/(:any)', 'Admin\CategoryController::update/$1');
    $routes->get('delete/(:any)', 'Admin\CategoryController::delete/$1');
});

// Admin Pesanan Management
$routes->group('admin/pesanan', function($routes) {
    $routes->get('/', 'Admin\KelolaPesanan::index');
    $routes->get('verifikasi/(:any)/(:alpha)', 'Admin\KelolaPesanan::verifikasi/$1/$2');
});


// Dashboard Mahasiswa
$routes->get('mahasiswa/dashboard', 'Mahasiswa\Dashboard::index');

// Mahasiswa Event Management - Menggunakan Group untuk konsistensi
$routes->group('mahasiswa', function($routes) {
    // Dashboard
    $routes->get('dashboard', 'Mahasiswa\Dashboard::index');
    
    // Event Registration Routes
    $routes->get('registrasi', 'Mahasiswa\Registrasi::index');
    $routes->get('registrasi/daftar/(:any)', 'Mahasiswa\Registrasi::daftar/$1');
    $routes->post('registrasi/simpan', 'Mahasiswa\Registrasi::simpan');
    $routes->post('registrasi/store', 'Mahasiswa\Registrasi::store');
    $routes->get('registrasi/status', 'Mahasiswa\Registrasi::status');
    $routes->get('registrasi/tiket/(:any)', 'Mahasiswa\Registrasi::tiket/$1');
    
    // Profile Management
    $routes->get('profile', 'Mahasiswa\Profile::index');
    $routes->post('profile/update', 'Mahasiswa\Profile::update');
});

// Alternative routes (untuk backward compatibility)
$routes->get('mahasiswa/registrasi', 'Mahasiswa\Registrasi::index');
$routes->get('mahasiswa/registrasi/daftar/(:any)', 'Mahasiswa\Registrasi::daftar/$1');
$routes->post('mahasiswa/registrasi/simpan', 'Mahasiswa\Registrasi::simpan');
$routes->get('mahasiswa/registrasi/status', 'Mahasiswa\Registrasi::status');
$routes->get('mahasiswa/registrasi/tiket/(:any)', 'Mahasiswa\Registrasi::tiket/$1');

