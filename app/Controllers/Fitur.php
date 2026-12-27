<?php

namespace App\Controllers;

use App\Models\NewsModel;
use Config\Database;

/**
 * Halaman Fitur: tiap kartu fitur membuka jendela berisi data asli dari database.
 */
class Fitur extends BaseController
{
    public function index()
    {
        $db      = Database::connect();
        $catalog = config('RouteCatalog');

        $routeUrl = static function (string $origin, string $destination) use ($catalog): string {
            $slug = strtolower($origin . '-' . $destination);
            if ($slug === 'jakarta-malang') {
                return site_url('jakarta-malang');
            }
            if (isset($catalog->routes[$slug])) {
                return site_url('rute-bus/' . $slug);
            }

            return site_url('rute');
        };

        // Perbandingan harga per rute
        $prices = $db->query(
            "SELECT r.id, a.city_name AS origin, b.city_name AS destination,
                    COUNT(DISTINCT bo.id) AS operators, MIN(s.price) AS min_price, MAX(s.price) AS max_price
             FROM routes r
             JOIN cities a ON a.id = r.origin_city_id
             JOIN cities b ON b.id = r.destination_city_id
             JOIN schedules s ON s.route_id = r.id
             JOIN buses bu ON bu.id = s.bus_id
             JOIN bus_operators bo ON bo.id = bu.operator_id
             WHERE bu.bus_name NOT LIKE 'Armada Demo%' AND s.departure_time >= NOW()
             GROUP BY r.id, a.city_name, b.city_name
             ORDER BY operators DESC, r.id ASC"
        )->getResultArray();

        foreach ($prices as &$p) {
            $cheap = $db->query(
                "SELECT bo.operator_name AS operator
                 FROM schedules s
                 JOIN buses bu ON bu.id = s.bus_id
                 JOIN bus_operators bo ON bo.id = bu.operator_id
                 WHERE s.route_id = ? AND bu.bus_name NOT LIKE 'Armada Demo%' AND s.departure_time >= NOW()
                 ORDER BY s.price ASC LIMIT 1",
                [(int) $p['id']]
            )->getRowArray();
            $p['cheapest_operator'] = $cheap['operator'] ?? '-';
            $p['url']               = $routeUrl($p['origin'], $p['destination']);
        }
        unset($p);

        // Keberangkatan terdekat
        $departures = $db->query(
            "SELECT s.departure_time, s.price, a.city_name AS origin, b.city_name AS destination, bo.operator_name AS operator
             FROM schedules s
             JOIN routes r ON r.id = s.route_id
             JOIN cities a ON a.id = r.origin_city_id
             JOIN cities b ON b.id = r.destination_city_id
             JOIN buses bu ON bu.id = s.bus_id
             JOIN bus_operators bo ON bo.id = bu.operator_id
             WHERE bu.bus_name NOT LIKE 'Armada Demo%' AND s.departure_time >= NOW()
             ORDER BY s.departure_time ASC
             LIMIT 8"
        )->getResultArray();

        foreach ($departures as &$d) {
            $d['url'] = $routeUrl($d['origin'], $d['destination']);
        }
        unset($d);

        // Informasi terpusat: berita terbaru
        $news = (new NewsModel())
            ->where('status', 'terbit')
            ->orderBy('created_at', 'DESC')
            ->limit(4)
            ->findAll();

        $guest = ! session()->get('logged_in');
        if ($guest) {
            $prices     = array_slice($prices, 0, 3);
            $departures = array_slice($departures, 0, 3);
            $news       = array_slice($news, 0, 2);
        }

        return view('home/fitur', [
            'guest'      => $guest,
            'title'      => 'Fitur - RouteMate',
            'pageClass'  => 'page-fitur',
            'prices'     => $prices,
            'departures' => $departures,
            'news'       => $news,
        ]);
    }
}