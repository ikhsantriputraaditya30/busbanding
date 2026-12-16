<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Controller;
use Config\Database;

class Home extends Controller
{
    // Beranda: hero + form pencarian + berita + CTA
    public function index()
    {
        $cities = Database::connect()
            ->table('cities')
            ->orderBy('city_name', 'ASC')
            ->get()
            ->getResultArray();

        $news = (new NewsModel())
            ->where('status', 'terbit')
            ->orderBy('created_at', 'DESC')
            ->limit(3)
            ->findAll();

        return view('home/index', [
            'title'  => 'BandingBus - Bandingkan Harga Tiket Bus',
            'cities' => $cities,
            'news'   => $news,
        ]);
    }

    // Halaman Fitur (Kenapa BANDingBUS?)
    public function fitur()
    {
        return view('home/fitur', [
            'title' => 'Fitur - BandingBus'
        ]);
    }
}