<?php

namespace App\Controllers;

class Ulasan extends BaseController
{
    private function db()
    {
        $db = \Config\Database::connect();
        $db->query('CREATE TABLE IF NOT EXISTS ulasan (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(30) NOT NULL, bintang TINYINT NOT NULL, komentar VARCHAR(300) NOT NULL, dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP)');
        return $db;
    }

    public function index()
    {
        $db = $this->db();
        $ringkas = $db->query('SELECT COUNT(*) AS total, AVG(bintang) AS rata FROM ulasan')->getRowArray();
        $ringkas['user'] = session()->get('logged_in') ? session()->get('name') : null;
        $ringkas['data'] = $db->query('SELECT nama, bintang, komentar FROM ulasan ORDER BY id DESC LIMIT 5')->getResultArray();
        return $this->response->setJSON($ringkas);
    }

    public function simpan()
    {
        $nama = session()->get('logged_in') ? mb_substr(trim((string) session()->get('name')), 0, 30) : '';
        $komentar = trim((string) $this->request->getPost('komentar'));
        $bintang = (int) $this->request->getPost('bintang');

        if (! $this->request->isAJAX() || $nama === '' || $komentar === '' || mb_strlen($nama) > 30 || mb_strlen($komentar) > 300 || $bintang < 1 || $bintang > 5) {
            return $this->response->setStatusCode(400);
        }
        if (! service('throttler')->check('ulasan-' . md5($this->request->getIPAddress()), 5, MINUTE)) {
            return $this->response->setStatusCode(429);
        }

        $this->db()->table('ulasan')->insert(['nama' => $nama, 'bintang' => $bintang, 'komentar' => $komentar]);
        return $this->response->setJSON(['ok' => true]);
    }
}