
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman utama
$routes->get('/', 'Home::index');

// Pencarian dan perbandingan bus
$routes->get('bus/search', 'Bus::search');

// Register
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::processRegister');

// Login
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::processLogin');

// Logout
$routes->get('logout', 'Auth::logout');
$routes->get('admin', 'Admin::index');

// Manajemen Bus
$routes->get('admin/bus', 'ManajemenBus::index');
$routes->get('admin/bus/create', 'ManajemenBus::create');
$routes->post('admin/bus/store', 'ManajemenBus::store');
$routes->get('admin/bus/edit/(:num)', 'ManajemenBus::edit/$1');
$routes->post('admin/bus/update/(:num)', 'ManajemenBus::update/$1');
$routes->post('admin/bus/delete/(:num)', 'ManajemenBus::delete/$1');