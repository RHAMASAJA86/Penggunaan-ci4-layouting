<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/beranda', 'Home::index');
$routes->get('/dosen', 'Dosen::index');
$routes->get('/mata-kuliah', 'MataKuliah::index');
$routes->get('/tentang', 'Home::tentang');
$routes->get('login', 'Auth::login');
$routes->post('proses-login', 'Auth::prosesLogin');
$routes->get('logout', 'Auth::logout');

// Seluruh halaman CRUD mahasiswa hanya dapat diakses setelah login.
$routes->group('mahasiswa', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Mahasiswa::index');
    $routes->get('create', 'Mahasiswa::create');
    $routes->post('store', 'Mahasiswa::store');
    $routes->get('edit/(:num)', 'Mahasiswa::edit/$1');
    $routes->post('update/(:num)', 'Mahasiswa::update/$1');
    $routes->post('delete/(:num)', 'Mahasiswa::delete/$1');
});

// Seluruh halaman CRUD dosen hanya dapat diakses setelah login.
$routes->group('dosen', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Dosen::index');
    $routes->get('create', 'Dosen::create');
    $routes->post('store', 'Dosen::store');
    $routes->get('edit/(:num)', 'Dosen::edit/$1');
    $routes->post('update/(:num)', 'Dosen::update/$1');
    $routes->post('delete/(:num)', 'Dosen::delete/$1');
});

// Seluruh halaman CRUD mata kuliah hanya dapat diakses setelah login.
$routes->group('mata-kuliah', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'MataKuliah::index');
    $routes->get('create', 'MataKuliah::create');
    $routes->post('store', 'MataKuliah::store');
    $routes->get('edit/(:segment)', 'MataKuliah::edit/$1');
    $routes->post('update/(:segment)', 'MataKuliah::update/$1');
    $routes->post('delete/(:segment)', 'MataKuliah::delete/$1');
});