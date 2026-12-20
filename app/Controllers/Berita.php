<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Berita extends BaseController
{
    public function index()
    {
        $news = (new NewsModel())
            ->where('status', 'terbit')
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('berita/index', [
            'title'     => 'Berita Bus - RouteMate',
            'pageClass' => 'page-berita',
            'news'      => $news,
        ]);
    }

    public function show(int $id)
    {
        $item = (new NewsModel())->where('status', 'terbit')->find($id);

        if (!$item) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('berita/show', [
            'title'     => $item['title'] . ' - RouteMate',
            'pageClass' => 'page-berita',
            'item'      => $item,
        ]);
    }
}