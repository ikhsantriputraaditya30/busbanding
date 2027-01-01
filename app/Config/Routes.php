
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman utama
$routes->get('/', 'Home::index');
$routes->get('fitur', 'Fitur::index');
$routes->get('berita', 'Berita::index');
$routes->get('berita/(:num)', 'Berita::show/$1');

// Halaman rute statis untuk SEO
$routes->get('rute', 'Rute::index');
$routes->get('rute/(:segment)', 'Rute::show/$1');

// Sitemap & robots dinamis
$routes->get('sitemap.xml', 'Sitemap::index');
$routes->get('robots.txt', 'Sitemap::robots');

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

// Halaman detail bus (publik)
$routes->get('bus/detail/(:num)', 'BusDetail::show/$1');

// Pengelolaan data (khusus admin, dilindungi CSRF)
$routes->group('admin', ['filter' => ['admin', 'csrf']], static function ($routes) {
    // Manajemen Bus
    $routes->get('bus', 'ManajemenBus::index');
    $routes->get('bus/create', 'ManajemenBus::create');
    $routes->post('bus/store', 'ManajemenBus::store');
    $routes->get('bus/edit/(:num)', 'ManajemenBus::edit/$1');
    $routes->post('bus/update/(:num)', 'ManajemenBus::update/$1');
    $routes->post('bus/delete/(:num)', 'ManajemenBus::delete/$1');

    // Operator, kota, rute, dan jadwal
    foreach (['operators' => 'Operators', 'cities' => 'Cities', 'routes' => 'BusRoutes', 'schedules' => 'Schedules', 'berita' => 'AdminBerita'] as $path => $controller) {
        $routes->get($path, "$controller::index");
        $routes->get("$path/create", "$controller::create");
        $routes->post("$path/store", "$controller::store");
        $routes->get("$path/edit/(:num)", "$controller::edit/$1");
        $routes->post("$path/update/(:num)", "$controller::update/$1");
        $routes->post("$path/delete/(:num)", "$controller::delete/$1");
    }
});

$routes->get('compare', 'TicketComparison::index');

// Halaman bus Jakarta-Malang (peta, jam, tombol platform)
$routes->get('jakarta-malang', 'JakartaMalang::index');
// Halaman bus per rute (Surabaya, Yogyakarta)
$routes->get('rute-bus', 'RouteBus::index');
$routes->get('rute-bus/(:segment)', 'RouteBus::show/$1');
// Ulasan rute (hanya untuk user yang login)
$routes->post('feedback', 'Feedback::store');
// Pencarian dari beranda -> halaman rute (peta + tombol platform)
$routes->get('cari', 'Cari::index');
$routes->get('ulasan', 'Ulasan::index');
$routes->post('ulasan', 'Ulasan::simpan');

$routes->get('akun-info', 'AkunInfo::index');
