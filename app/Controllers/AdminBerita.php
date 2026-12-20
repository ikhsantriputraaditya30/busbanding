<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Model;

class AdminBerita extends CrudController
{
    protected string $path  = 'admin/berita';
    protected string $label = 'Berita';

    protected function model(): Model
    {
        return new NewsModel();
    }

    protected function fields(): array
    {
        return [
            'title'   => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|max_length[150]'],
            'summary' => ['label' => 'Ringkasan singkat', 'type' => 'text', 'rules' => 'required|max_length[255]'],
            'image'   => ['label' => 'Gambar (nama file di assets/images/news)', 'type' => 'text', 'rules' => 'permit_empty|max_length[255]'],
            'content' => ['label' => 'Isi berita', 'type' => 'textarea', 'rules' => 'required'],
            'status'  => ['label' => 'Status', 'type' => 'select', 'rules' => 'required|in_list[terbit,draf]',
                'options' => ['terbit' => 'Terbit', 'draf' => 'Draf']],
        ];
    }

    protected function table(): array
    {
        $rows = [];
        foreach ($this->model()->orderBy('created_at', 'DESC')->findAll() as $n) {
            $rows[$n['id']] = [$n['title'], ucfirst($n['status']), date('d-m-Y', strtotime($n['created_at']))];
        }

        return [['Judul', 'Status', 'Dibuat'], $rows];
    }
}