<?php

namespace App\Controllers;

use App\Services\RouteSlug;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;

class Feedback extends BaseController
{
    public function store()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to(site_url('login'))->with('error', 'Masuk dulu untuk memberi ulasan.');
        }

        $catalog = config('RouteCatalog');
        $allowed = array_merge(['jakarta-malang'], array_keys($catalog->routes));
        $key     = (string) $this->request->getPost('route_key');
        $db      = Database::connect();

        if (in_array($key, $allowed, true)) {
            $back = $key === 'jakarta-malang' ? site_url('jakarta-malang') : site_url('rute-bus/' . $key);
        } else {
            $slugs   = new RouteSlug();
            $routeId = $slugs->idFromSlug($key);
            if ($routeId === null) {
                throw PageNotFoundException::forPageNotFound();
            }

            $row = $db->table('routes r')
                ->select('a.city_name AS origin, b.city_name AS destination')
                ->join('cities a', 'a.id = r.origin_city_id')
                ->join('cities b', 'b.id = r.destination_city_id')
                ->where('r.id', $routeId)
                ->get()
                ->getRowArray();

            if ($row === null || $slugs->make($row['origin'], $row['destination'], $routeId) !== $key) {
                throw PageNotFoundException::forPageNotFound();
            }

            $back = site_url('rute/' . $key);
        }

        $rules = [
            'rating'  => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'comment' => 'required|min_length[5]|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to($back . '#ulasan')
                ->withInput()
                ->with('fb_error', 'Pilih bintang 1-5 dan tulis komentar minimal 5 karakter.');
        }

        $uid = (int) session()->get('user_id');
        $data = [
            'rating'  => (int) $this->request->getPost('rating'),
            'comment' => trim((string) $this->request->getPost('comment')),
        ];

        $existing = $db->table('route_feedback')
            ->where('route_key', $key)
            ->where('user_id', $uid)
            ->get()->getRowArray();

        if ($existing) {
            $db->table('route_feedback')->where('id', $existing['id'])->update($data);
            $msg = 'Ulasanmu diperbarui. Terima kasih!';
        } else {
            $db->table('route_feedback')->insert($data + [
                'user_id'    => $uid,
                'route_key'  => $key,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $msg = 'Ulasanmu terkirim. Terima kasih!';
        }

        return redirect()->to($back . '#ulasan')->with('fb_success', $msg);
    }
}