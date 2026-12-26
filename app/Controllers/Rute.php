<?php

namespace App\Controllers;

use App\Services\RouteSlug;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;

/**
 * Halaman rute statis untuk SEO.
 * URL: /rute, /rute/jakarta-yogyakarta-2
 */
class Rute extends BaseController
{
    private RouteSlug $slugs;

    public function __construct()
    {
        $this->slugs = new RouteSlug();
    }

    public function index()
    {
        $db      = Database::connect();
        $perPage = 12;
        $page    = max(1, (int) ($this->request->getGet('page') ?? 1));
        $keyword = trim((string) ($this->request->getGet('q') ?? ''));

        $builder = $db->table('routes r')
            ->select('r.id, r.origin_city_id, r.destination_city_id, r.distance_km,
                r.estimated_duration, COALESCE(r.updated_at, r.created_at) AS last_update,
                a.city_name AS origin, b.city_name AS destination,
                COUNT(s.id) AS total_schedules, MIN(s.price) AS min_price,
                MAX(s.scraped_at) AS scraped_at')
            ->join('cities a', 'a.id = r.origin_city_id')
            ->join('cities b', 'b.id = r.destination_city_id')
            ->join('schedules s', 's.route_id = r.id', 'left')
            ->groupBy('r.id, r.origin_city_id, r.destination_city_id, r.distance_km,
                r.estimated_duration, r.updated_at, r.created_at, a.city_name, b.city_name');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('a.city_name', $keyword)
                ->orLike('b.city_name', $keyword)
                ->groupEnd();
        }

        $countBuilder = clone $builder;
        $total        = $countBuilder->countAllResults(false);

        $routes = $builder
            ->orderBy('total_schedules', 'DESC')
            ->orderBy('a.city_name', 'ASC')
            ->orderBy('b.city_name', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)
            ->get()
            ->getResultArray();

        foreach ($routes as &$route) {
            $route['url']        = site_url('rute/' . $this->slugs->make($route['origin'], $route['destination'], (int) $route['id']));
            $route['price_label'] = $route['min_price'] === null
                ? 'Belum ada harga'
                : 'Mulai Rp ' . number_format((float) $route['min_price'], 0, ',', '.');
        }
        unset($route);

        $pager = service('pager')->makeLinks($page, $perPage, $total);

        return view('rute/index', [
            'title'     => 'Daftar Rute Bus - RouteMate',
            'pageClass' => 'page-rute',
            'metaDescription' => 'Jelajahi semua rute bus populer. Lihat jadwal, harga tiket, dan operator bus dalam satu tempat.',
            'canonicalUrl'    => site_url('rute'),
            'routes'    => $routes,
            'keyword'   => $keyword,
            'total'     => (int) $total,
            'pager'     => $pager,
        ]);
    }

    public function show(string $slug)
    {
        $routeId = $this->slugs->idFromSlug($slug);

        if ($routeId === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $db    = Database::connect();
        $route = $this->findRoute($db, $routeId);

        if ($route === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $canonical = $this->slugs->make($route['origin'], $route['destination'], $routeId);
        if ($slug !== $canonical) {
            return redirect()->to(site_url('rute/' . $canonical), 301);
        }

        $schedules = $db->table('schedules s')
            ->select('s.id, s.departure_time, s.arrival_time, s.price, s.price_max, s.status,
                b.bus_name, b.bus_type, b.total_seats, bo.operator_name,
                (SELECT COUNT(*) FROM schedule_platform_links pl WHERE pl.schedule_id = s.id) AS platform_count')
            ->join('buses b', 'b.id = s.bus_id')
            ->join('bus_operators bo', 'bo.id = b.operator_id')
            ->where('s.route_id', $routeId)
            ->whereIn('s.status', ['tersedia', 'active'])
            ->whereIn('b.status', ['aktif', 'active'])
            ->whereIn('bo.status', ['aktif', 'active'])
            ->where('s.departure_time >=', date('Y-m-d H:i:s'))
            ->orderBy('s.departure_time', 'ASC')
            ->orderBy('s.price', 'ASC')
            ->limit(10)
            ->get()
            ->getResultArray();
        $operators = $db->table('schedules s')
    ->select('bo.id, bo.operator_name, bo.booking_url, COUNT(s.id) AS total_schedules, MIN(s.price) AS min_price')
    ->join('buses b', 'b.id = s.bus_id', 'left')
    ->join('bus_operators bo', 'bo.id = b.operator_id', 'left')
    ->groupBy('bo.id, bo.operator_name, bo.booking_url')
    ->get()
    ->getResultArray();
        $related = $db->table('routes r')
            ->select('r.id, a.city_name AS origin, b.city_name AS destination,
                COUNT(s.id) AS total_schedules, MIN(s.price) AS min_price')
            ->join('cities a', 'a.id = r.origin_city_id')
            ->join('cities b', 'b.id = r.destination_city_id')
            ->join('schedules s', 's.route_id = r.id', 'left')
            ->where('r.id !=', $routeId)
            ->groupStart()
                ->where('r.origin_city_id', $route['origin_city_id'])
                ->orWhere('r.destination_city_id', $route['destination_city_id'])
            ->groupEnd()
            ->groupBy('r.id, a.city_name, b.city_name')
            ->orderBy('total_schedules', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        foreach ($related as &$item) {
            $item['url'] = site_url('rute/' . $this->slugs->make($item['origin'], $item['destination'], (int) $item['id']));
        }
        unset($item);

        $cities = $db->table('cities')
            ->select('id, city_name')
            ->orderBy('city_name', 'ASC')
            ->get()
            ->getResultArray();

        $origin      = $route['origin'];
        $destination = $route['destination'];
        $total       = (int) $route['total_schedules'];
        $minPrice    = $route['min_price'] === null ? null : (float) $route['min_price'];
        $maxPrice    = $route['max_price'] === null ? null : (float) $route['max_price'];
        $priceText   = $minPrice === null
            ? 'belum tersedia'
            : 'mulai Rp ' . number_format($minPrice, 0, ',', '.') . ($maxPrice > $minPrice ? ' sampai Rp ' . number_format($maxPrice, 0, ',', '.') : '');

        $metaDescription = $total > 0
            ? sprintf('Bandingkan %d jadwal bus %s ke %s, harga %s. Lihat operator, jam berangkat, dan fasilitasnya.', $total, $origin, $destination, $priceText)
            : sprintf('Informasi rute bus %s ke %s. Cek jadwal dan harga tiket terbaru dari berbagai operator di RouteMate.', $origin, $destination);

        $searchDate = isset($schedules[0]['departure_time'])
            ? substr($schedules[0]['departure_time'], 0, 10)
            : date('Y-m-d', strtotime('+1 day'));

        $faq = [
            [
                'question' => 'Berapa harga tiket bus ' . $origin . ' - ' . $destination . '?',
                'answer'   => $total > 0
                    ? 'Harga tiket pada rute ini ' . $priceText . '. Harga dapat berubah mengikuti operator dan tanggal keberangkatan, jadi bandingkan beberapa pilihan sebelum memesan.'
                    : 'Belum ada harga terverifikasi untuk rute ini. Harga akan muncul setelah jadwal dari operator tersedia.',
            ],
            [
                'question' => 'Jam berapa bus dari ' . $origin . ' ke ' . $destination . ' berangkat?',
                'answer'   => $schedules !== []
                    ? 'Beberapa jadwal terdekat: ' . implode(', ', array_map(static fn ($s) => date('H:i', strtotime($s['departure_time'])) . ' WIB', array_slice($schedules, 0, 3))) . '. Buka hasil pencarian untuk melihat jadwal lengkap.'
                    : 'Jadwal terdekat belum tersedia. Coba cek tanggal lain melalui form pencarian.',
            ],
            [
                'question' => 'Operator bus apa saja yang melayani rute ini?',
                'answer'   => $operators !== []
                    ? implode(', ', array_column($operators, 'operator_name')) . '. Setiap operator memiliki fasilitas dan kebijakan harga yang berbeda.'
                    : 'Belum ada operator terverifikasi untuk rute ini.',
            ],
        ];

        return view('rute/show', [
            'title'           => $origin . ' - ' . $destination . ': Jadwal & Harga Tiket Bus | RouteMate',
            'pageClass'       => 'page-rute',
            'metaDescription' => $metaDescription,
            'canonicalUrl'    => site_url('rute/' . $canonical),
            'ogType'          => 'article',
            'route'           => $route,
            'canonical'       => $canonical,
            'schedules'       => $schedules,
            'operators'       => $operators,
            'related'         => $related,
            'cities'          => $cities,
            'faq'             => $faq,
            'priceText'       => $priceText,
            'searchUrl'       => site_url('compare') . '?' . http_build_query([
                'origin_city_id'      => $route['origin_city_id'],
                'destination_city_id' => $route['destination_city_id'],
                'departure_date'      => $searchDate,
            ]),
        ]);
    }

    private function findRoute($db, int $routeId): ?array
    {
        return $db->table('routes r')
            ->select('r.id, r.origin_city_id, r.destination_city_id, r.distance_km,
                r.estimated_duration, COALESCE(r.updated_at, r.created_at) AS last_update,
                a.city_name AS origin, b.city_name AS destination,
                a.latitude AS origin_lat, a.longitude AS origin_lng,
                b.latitude AS destination_lat, b.longitude AS destination_lng,
                COUNT(s.id) AS total_schedules, MIN(s.price) AS min_price,
                MAX(s.price) AS max_price, MAX(s.scraped_at) AS scraped_at')
            ->join('cities a', 'a.id = r.origin_city_id')
            ->join('cities b', 'b.id = r.destination_city_id')
            ->join('schedules s', 's.route_id = r.id', 'left')
            ->where('r.id', $routeId)
            ->groupBy('r.id, r.origin_city_id, r.destination_city_id, r.distance_km,
                r.estimated_duration, r.updated_at, r.created_at, a.city_name, b.city_name,
                a.latitude, a.longitude, b.latitude, b.longitude')
            ->get()
            ->getRowArray();
    }
}
