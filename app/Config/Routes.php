
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman utama
$routes->get('/', 'Home::index');

// Register
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::processRegister');

// Login
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::processLogin');

// Logout
$routes->get('logout', 'Auth::logout');
