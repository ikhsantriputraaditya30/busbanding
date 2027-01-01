<?php

namespace App\Controllers;

use Config\Database;

class JakartaMalang extends BaseController
{
    public function index()
    {
        $cfg = config('JakartaMalang');
        $db  = Database::connect();

        $route = $db->query(
            "SELECT r.id FROM routes r
             JOIN cities o ON o.id = r.origin_city_id
             JOIN cities d ON d.id = r.destination_city_id
             WHERE o.city_name = 'Jakarta' AND d.city_name = 'Malang'
             LIMIT 1"
        )->getRowArray();

        $dates = [];
        if ($route) {
            $rows = $db->query(
                "SELECT DISTINCT DATE(s.departure_time) AS d
                 FROM schedules s
                 JOIN buses b ON b.id = s.bus_id
                 WHERE s.route_id = ? AND b.bus_name NOT LIKE 'Armada Demo%' AND DATE(s.departure_time) >= ?
                 ORDER BY d ASC LIMIT 7",
                [(int) $route['id'], date('Y-m-d')]
            )->getResultArray();
            $dates = array_column($rows, 'd');
        }

        $requested = (string) $this->request->getGet('date');
        $selected  = in_array($requested, $dates, true) ? $requested : ($dates[0] ?? null);

        $services = [];
        foreach ($cfg->services as $svc) {
            $services[$cfg->busName($svc)] = $svc;
        }

        $schedules = [];
        if ($route && $selected) {
            $schedules = $db->query(
                "SELECT s.id, s.departure_time, s.arrival_time, s.price, b.bus_name, bo.operator_name
                 FROM schedules s
                 JOIN buses b ON b.id = s.bus_id
                 JOIN bus_operators bo ON bo.id = b.operator_id
                 WHERE s.route_id = ? AND DATE(s.departure_time) = ? AND b.bus_name NOT LIKE 'Armada Demo%'
                 ORDER BY s.departure_time ASC",
                [(int) $route['id'], $selected]
            )->getResultArray();
        }

        $ids = array_map(static fn ($r) => (int) $r['id'], $schedules);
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

        foreach ($schedules as $row) {
            $svc = $services[$row['bus_name']] ?? null;
            if ($svc === null) {
                continue;
            }

            $dep = strtotime($row['departure_time']);
            $arr = strtotime($row['arrival_time']);
            $min = (int) round(($arr - $dep) / 60);
            $dayDiff = (int) round((strtotime(date('Y-m-d', $arr)) - strtotime(date('Y-m-d', $dep))) / 86400);

            $buttons = [];
            foreach ($platforms as $code => $p) {
                $url = $stored[(int) $row['id']][$code] ?? ($svc['links'][$code] ?? $cfg->routeLinks[$code]);
                if (strpos($url, 'https://') !== 0) {
                    $url = $cfg->routeLinks[$code];
                }
                $buttons[] = ['code' => $code, 'label' => $p['label'], 'class' => $p['class'], 'url' => $url];
            }

            $price = (float) $row['price'];
            $minPrice = $minPrice === null ? $price : min($minPrice, $price);

            $items[] = [
                'id'       => (int) $row['id'],
                'operator' => $row['operator_name'],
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
            ];

            $mapSchedule[(int) $row['id']] = ['from' => $svc['from'], 'to' => $svc['to']];
            $usedPoints[$svc['from']] = true;
            $usedPoints[$svc['to']]   = true;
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

        return view('jakarta_malang/index', [
            'routeKey' => 'jakarta-malang',
            'guest'       => $guest,
            'hiddenCount' => $hiddenCount,
            'title'    => 'Bus Jakarta - Malang | RouteMate',
            'items'    => $items,
            'dates'    => $dates,
            'selected' => $selected,
            'mapData'  => [
                'terminals' => $terminals,
                'schedules' => $mapSchedule,
                'waypoints' => $cfg->waypoints,
            ],
        ]);
    }
}