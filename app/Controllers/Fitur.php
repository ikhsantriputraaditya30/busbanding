<?php

namespace App\Controllers;

/**
 * Halaman Fitur dipisahkan dari Home agar setiap halaman
 * memiliki controller sendiri (Beranda = Home, Fitur = Fitur, Berita = Berita).
 */
class Fitur extends BaseController
{
    public function index()
    {
        return view('home/fitur', [
            'title'     => 'Fitur - RouteMate',
            'pageClass' => 'page-fitur',
        ]);
    }
}
