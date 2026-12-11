<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public
$routes->get('/', 'Home::index');
$routes->get('unit', 'Units::index');
$routes->get('unit/(:num)', 'Units::show/$1');

// Auth
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);

// Guests (role user)
$routes->group('penyewaan', ['filter' => 'role:user'], static function ($routes) {
    $routes->get('/', 'Bookings::index');
    $routes->get('baru', 'Bookings::new');
    $routes->get('quote', 'Bookings::quote');
    $routes->post('/', 'Bookings::create');
    $routes->get('(:num)/bayar', 'Bookings::pay/$1');
    $routes->get('(:num)/status', 'Bookings::status/$1');
    $routes->post('(:num)/batal', 'Bookings::cancel/$1');
    $routes->get('(:num)/refund', 'Bookings::refund/$1');
    $routes->post('(:num)/refund', 'Bookings::requestRefund/$1');
});

// Midtrans HTTP notification (server to server, CSRF exempt, signature checked)
$routes->post('payment/notify', 'Payment::notify');

// Admin
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');

    $routes->get('penyewaan', 'Admin\Bookings::index');
    $routes->post('penyewaan/(:num)/status', 'Admin\Bookings::setStatus/$1');
    $routes->post('penyewaan/(:num)/refund', 'Admin\Bookings::setRefund/$1');

    $routes->get('unit', 'Admin\Units::index');
    $routes->get('unit/baru', 'Admin\Units::new');
    $routes->post('unit', 'Admin\Units::create');
    $routes->get('unit/(:num)/edit', 'Admin\Units::edit/$1');
    $routes->post('unit/(:num)', 'Admin\Units::update/$1');
    $routes->post('unit/(:num)/hapus', 'Admin\Units::delete/$1');

    $routes->get('kupon', 'Admin\Coupons::index');
    $routes->get('kupon/baru', 'Admin\Coupons::new');
    $routes->post('kupon', 'Admin\Coupons::create');
    $routes->get('kupon/(:num)/edit', 'Admin\Coupons::edit/$1');
    $routes->post('kupon/(:num)', 'Admin\Coupons::update/$1');
    $routes->post('kupon/(:num)/hapus', 'Admin\Coupons::delete/$1');
});
