<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/register', 'Auth::register');
$routes->post('/register/process', 'Auth::registerProcess');
$routes->get('/login', 'Auth::login');
$routes->post('/login/process', 'Auth::loginProcess');
$routes->get('/logout', 'Auth::logout');

// Dashboard hanya untuk Admin
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'role:admin']);
$routes->group('admin', ['filter' => 'role:admin'], function($routes) {
    $routes->get('kupon', 'AdminKupon::index');
    $routes->get('kupon/create', 'AdminKupon::create');
    $routes->post('kupon/store', 'AdminKupon::store');
    $routes->get('kupon/edit/(:num)', 'AdminKupon::edit/$1');
    $routes->post('kupon/update/(:num)', 'AdminKupon::update/$1');
    $routes->get('kupon/delete/(:num)', 'AdminKupon::delete/$1');
    $routes->get('statistik', 'Admin\StatistikController::index');
    $routes->get('refund', 'Admin\Refund::index');
    $routes->get('penyewaan', 'Admin\Penyewaan::index');
    $routes->get('penyewaan/editRefund/(:num)', 'Admin\Penyewaan::editRefund/$1');
    $routes->post('penyewaan/updateRefund/(:num)', 'Admin\Penyewaan::updateRefund/$1');
});

// Penyewaan hanya untuk User
$routes->get('/penyewaan', 'Penyewaan::index', ['filter' => 'role:user']);
$routes->get('/penyewaan/create', 'Penyewaan::create', ['filter' => 'role:user']);
$routes->post('/penyewaan/store', 'Penyewaan::store', ['filter' => 'role:user']);
$routes->get('/penyewaan/bayar/(:num)', 'Penyewaan::bayar/$1', ['filter' => 'role:user']);
$routes->post('/penyewaan/delete/(:num)', 'Penyewaan::delete/$1', ['filter' => 'role:user']);
$routes->post('/penyewaan/updateStatus/(:num)', 'Penyewaan::updateStatus/$1');
$routes->get('/penyewaan/unit-tersedia', 'Penyewaan::getUnitTersedia', ['filter' => 'role:user']);
$routes->post('/penyewaan/get-unit-terpakai', 'Penyewaan::getUnitTerpakai', ['filter' => 'role:user']);
$routes->post('/penyewaan/cek-jadwal', 'Penyewaan::cekJadwal', ['filter' => 'role:user']);
$routes->get('/penyewaan/cek-bentrok', 'Penyewaan::cekBentrok', ['filter' => 'role:user']);
$routes->get('/penyewaan/cek-kupon', 'Penyewaan::cekKupon', ['filter' => 'role:user']);
$routes->get('/penyewaan/detail-unit/(:num)', 'Penyewaan::detailUnit/$1');
$routes->get('/penyewaan/refund/(:num)', 'Penyewaan::refund/$1', ['filter' => 'role:user']);
$routes->post('/penyewaan/refund/submit/(:num)', 'Penyewaan::submitRefund/$1', ['filter' => 'role:user']);


$routes->get('/galeri-unit', 'Unit::galeri');
$routes->get('/unit', 'Unit::index');                // Menampilkan galeri semua unit
$routes->get('/unit/(:num)', 'Unit::detail/$1');
$routes->get('/unit/create', 'Unit::create');
$routes->post('/unit/store', 'Unit::store');
$routes->get('/unit/edit/(:num)', 'Unit::edit/$1');
$routes->post('/unit/update/(:num)', 'Unit::update/$1');
$routes->post('/unit/delete/(:num)', 'Unit::delete/$1');



