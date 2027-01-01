<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;

class RouteBus extends BaseController
{
    public function index()
    {
        $cfg   = config('RouteCatalog');
        $cards = [
            ['url' => 'jakarta-malang', 'title' => 'Jakarta - Malang', 'note' => '15 operator, peta, jam, dan link platform'],
        ];
        foreach ($cfg->routes as $slug => $route) {
            $cards[] = [
                'url'   => 'rute-bus/' . $slug,
                'title' => $route['origin'] . ' - ' . $route['destination'],
                'note'  => count($route['services']) . ' layanan, peta, jam, dan link platform',
            ];
        }

        return view('bus_route/list', ['title' => 'Rute Bus | RouteMate', 'cards' => $cards]);
    }

    public function show(string $slug)
    {
        $cfg   = config('RouteCatalog');
        $route = $cfg->routes[$slug] ?? null;
        if ($route === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $db = Database::connect();

        $row = $db->query(
            "SELECT r.id FROM routes r
             JOIN cities o ON o.id = r.origin_city_id
             JOIN cities d ON d.id = r.destination_city_id
             WHERE o.city_name = ? AND d.city_name = ?
             LIMIT 1",
            [$route['origin'], $route['destination']]
        )->getRowArray();

        $dates = [];
        if ($row) {
            $found = $db->query(
                "SELECT DISTINCT DATE(s.departure_time) AS d
                 FROM schedules s
                 JOIN buses b ON b.id = s.bus_id
                 WHERE s.route_id = ? AND b.bus_name NOT LIKE 'Armada Demo%' AND DATE(s.departure_time) >= ?
                 ORDER BY d ASC LIMIT 7",
                [(int) $row['id'], date('Y-m-d')]
            )->getResultArray();
            $dates = array_column($found, 'd');
        }

        $requested = (string) $this->request->getGet('date');
        $selected  = in_array($requested, $dates, true) ? $requested : ($dates[0] ?? null);

        $services = [];
        foreach ($route['services'] as $svc) {
            $services[$cfg->busName($svc)] = $svc;
        }

        $schedules = [];
        if ($row && $selected) {
            $schedules = $db->query(
                "SELECT s.id, s.departure_time, s.arrival_time, s.price, b.bus_name, bo.operator_name
                 FROM schedules s
                 JOIN buses b ON b.id = s.bus_id
                 JOIN bus_operators bo ON bo.id = b.operator_id
                 WHERE s.route_id = ? AND DATE(s.departure_time) = ? AND b.bus_name NOT LIKE 'Armada Demo%'
                 ORDER BY s.departure_time ASC",
                [(int) $row['id'], $selected]
            )->getResultArray();
        }

        $ids    = array_map(static fn ($r) => (int) $r['id'], $schedules);
        $stored = [];
        if ($ids !== [] && $db->tableExists('schedule_platform_links')) {
            $links = $db->table('schedule_platform_links')
                ->select('schedule_id, platform_code, booking_url')
                ->whereIn('schedule_id', $ids)
                ->get()->getResultArray();
            foreach ($links as $l) {
                $stored[(int) $l['schedule_id']][$l['platform_code']] = (string) $l['booking_url'];
            }
        }

        $platforms = [
            'redbus'    => ['label' => 'redBus',    'class' => 'jm-redbus'],
            'traveloka' => ['label' => 'Traveloka', 'class' => 'jm-traveloka'],
            'tiket'     => ['label' => 'tiket.com', 'class' => 'jm-tiket'],
        ];

        $items       = [];
        $mapSchedule = [];
        $usedPoints  = [];
        $minPrice    = null;

        foreach ($schedules as $s) {
            $svc = $services[$s['bus_name']] ?? null;
            if ($svc === null) {
                continue;
            }

            $dep     = strtotime($s['departure_time']);
            $arr     = strtotime($s['arrival_time']);
            $min     = (int) round(($arr - $dep) / 60);
            $dayDiff = (int) round((strtotime(date('Y-m-d', $arr)) - strtotime(date('Y-m-d', $dep))) / 86400);

            $buttons = [];
            foreach ($platforms as $code => $p) {
                if (! in_array($code, $svc['platforms'] ?? ['redbus', 'traveloka', 'tiket'], true)) {
                    continue;
                }
                $url = $stored[(int) $s['id']][$code] ?? $cfg->urlFor($svc, $code, $route);
                if (strpos($url, 'https://') !== 0) {
                    $url = $route['routeLinks'][$code];
                }
                $buttons[] = ['code' => $code, 'label' => $p['label'], 'class' => $p['class'], 'url' => $url];
            }

if (in_array('app', $svc['platforms'] ?? [], true)) {
                $appUrl = $cfg->discovered($svc['operator'], 'app');
                if ($appUrl !== null && strpos($appUrl, 'https://') === 0) {
                    $buttons[] = ['code' => 'app', 'label' => 'Aplikasi ' . $svc['operator'], 'class' => 'jm-app', 'url' => $appUrl];
                }
            }

            $price    = (float) $s['price'];
            $minPrice = $minPrice === null ? $price : min($minPrice, $price);

            $items[] = [
                'id'       => (int) $s['id'],
                'operator' => $s['operator_name'],
                'class'    => $svc['class'],
                'dep'      => date('H:i', $dep),
                'arr'      => date('H:i', $arr),
                'day_diff' => $dayDiff,
                'duration' => intdiv($min, 60) . ' jam' . ($min % 60 ? ' ' . ($min % 60) . ' mnt' : ''),
                'from'     => $cfg->terminals[$svc['from']]['name'] ?? $svc['from'],
                'to'       => $cfg->terminals[$svc['to']]['name'] ?? $svc['to'],
                'price'    => $price,
                'example'  => ($svc['source'] ?? '') === 'contoh',
                'buttons'  => $buttons,
                'note'     => (string) ($svc['note'] ?? ''),
            ];

            $mapSchedule[(int) $s['id']] = ['from' => $svc['from'], 'to' => $svc['to']];
            $usedPoints[$svc['from']]    = true;
            $usedPoints[$svc['to']]      = true;
        }

        foreach ($items as &$it) {
            $it['cheapest'] = $minPrice !== null && $it['price'] === $minPrice;
        }
        unset($it);

        $guest       = ! session()->get('logged_in');
        $hiddenCount = 0;
        if ($guest) {
            $hiddenCount = max(0, count($items) - 3);
            $items       = array_slice($items, 0, 3);
            foreach ($items as &$gi) {
                $gi['buttons'] = [];
            }
            unset($gi);
        }

        $terminals = [];
        foreach (array_keys($usedPoints) as $key) {
            if (isset($cfg->terminals[$key])) {
                $terminals[$key] = $cfg->terminals[$key];
            }
        }

        return view('bus_route/index', [
            'title'       => $route['title'] . ' | RouteMate',
            'heading'     => $route['title'],
            'routeKey'    => $slug,
            'guest'       => $guest,
            'hiddenCount' => $hiddenCount,
            'origin'      => $route['origin'],
            'destination' => $route['destination'],
            'items'       => $items,
            'dates'       => $dates,
            'selected'    => $selected,
            'mapData'     => [
                'terminals' => $terminals,
                'schedules' => $mapSchedule,
                'waypoints' => $route['waypoints'],
            ],
        ]);
    }
}