<?php

namespace App\Controllers;

use App\Models\NewsModel;
use App\Services\RouteSlug;
use CodeIgniter\Controller;
use Config\Database;

class Home extends Controller
{
    // Beranda: hero + pencarian + rute pilihan + cara kerja + statistik + berita
    public function index()
    {
        $db = Database::connect();

        $cities = $db->table('cities')
            ->orderBy('city_name', 'ASC')
            ->get()
            ->getResultArray();

        // Rute pilihan: urut berdasarkan jumlah jadwal, lalu urutan input
        $popularRoutes = $db->table('routes r')
            ->select('r.id, r.origin_city_id, r.destination_city_id, a.city_name AS origin, b.city_name AS destination, COUNT(s.id) AS total_jadwal')
            ->join('cities a', 'a.id = r.origin_city_id')
            ->join('cities b', 'b.id = r.destination_city_id')
            ->join('schedules s', 's.route_id = r.id', 'left')
            ->groupBy('r.id, r.origin_city_id, r.destination_city_id, a.city_name, b.city_name')
            ->orderBy('total_jadwal', 'DESC')
            ->orderBy('r.id', 'ASC')
            ->limit(6)
            ->get()
            ->getResultArray();

        // Kartu rute di beranda mengarah ke halaman rute statis.
        $slugs = new RouteSlug();
        foreach ($popularRoutes as &$route) {
            $route['url'] = site_url('rute/' . $slugs->make($route['origin'], $route['destination'], (int) $route['id']));
        }
        unset($route);

        // Isi bus tiap rute pilihan (operator termurah) dan arahkan ke halaman rute yang memuat peta dan jam.
        $catalog = config('RouteCatalog');
        foreach ($popularRoutes as &$route) {
            $route['buses'] = $db->query(
                "SELECT bo.operator_name AS operator, MIN(s.price) AS min_price
                 FROM schedules s
                 JOIN buses b ON b.id = s.bus_id
                 JOIN bus_operators bo ON bo.id = b.operator_id
                 WHERE s.route_id = ? AND b.bus_name NOT LIKE 'Armada Demo%'
                 GROUP BY bo.id, bo.operator_name
                 ORDER BY min_price ASC
                 LIMIT 4",
                [(int) $route['id']]
            )->getResultArray();

            $slug = strtolower($route['origin'] . '-' . $route['destination']);
            if ($slug === 'jakarta-malang') {
                $route['url'] = site_url('jakarta-malang');
            } elseif (isset($catalog->routes[$slug])) {
                $route['url'] = site_url('rute-bus/' . $slug);
            } else { // RM-KARTU
                $route['url'] = site_url('rute') . '?asal=' . urlencode($route['origin']) . '&tujuan=' . urlencode($route['destination']);
            }
        }
        unset($route);

        // Statistik dihitung langsung dari database
        $stats = [
            'routes'    => $db->table('routes')->countAll(),
            'operators' => $db->table('bus_operators')->countAll(),
            'buses'     => $db->table('buses')->countAll(),
            'schedules' => $db->table('schedules')->countAll(),
        ];

        $news = (new NewsModel())
            ->where('status', 'terbit')
            ->orderBy('created_at', 'DESC')
            ->limit(3)
            ->findAll();

        return view('home/index', [
            'title'         => 'RouteMate - Bandingkan Harga Tiket Bus',
            'pageClass'     => 'page-beranda',
            'cities'        => $cities,
            'popularRoutes' => $popularRoutes,
            'stats'         => $stats,
            'news'          => $news,
        ]);
    }
}