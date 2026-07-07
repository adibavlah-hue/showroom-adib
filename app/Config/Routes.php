<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman Awal & Login
$routes->get('/', 'Auth::index');
$routes->post('auth/login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// Grup Admin (Akses penuh)
$routes->group('admin', ['filter' => 'authFilter'], function($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->post('tambah', 'KendaraanController::simpan');
    $routes->post('edit/(:num)', 'KendaraanController::update/$1');
    $routes->get('hapus/(:num)', 'KendaraanController::hapus/$1');
});

// Grup User (Hanya lihat)
$routes->group('user', ['filter' => 'authFilter'], function($routes) {
    $routes->get('/', 'UserController::index');
});