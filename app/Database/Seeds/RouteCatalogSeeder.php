<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RouteCatalogSeeder extends Seeder
{
    public function run()
    {
        $db        = \Config\Database::connect();
        $cfg       = config('RouteCatalog');
        $now       = date('Y-m-d H:i:s');
        $hasLinks  = $db->tableExists('schedule_platform_links');
        $platforms = ['redbus', 'traveloka', 'tiket'];
        $newSched  = 0;

        foreach ($cfg->routes as $slug => $route) {
            $originId = $this->cityId($db, $route['origin'], $now);
            $destId   = $this->cityId($db, $route['destination'], $now);

            $row = $db->table('routes')
                ->where('origin_city_id', $originId)
                ->where('destination_city_id', $destId)
                ->get()->getRowArray();

            if (! $row) {
                $data = [
                    'origin_city_id'      => $originId,
                    'destination_city_id' => $destId,
                    'distance_km'         => $route['distance_km'],
                    'duration_minutes'    => $route['minutes'],
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ];
                if ($db->fieldExists('estimated_duration', 'routes')) {
                    $data['estimated_duration'] = $route['duration'];
                }
                $db->table('routes')->insert($data);
                $routeId = (int) $db->insertID();
            } else {
                $routeId = (int) $row['id'];
            }

            foreach ($route['services'] as $svc) {
                $op = $db->table('bus_operators')->where('operator_name', $svc['operator'])->get()->getRowArray();
                if (! $op) {
                    $db->table('bus_operators')->insert(['operator_name' => $svc['operator'], 'status' => 'active']);
                    $operatorId = (int) $db->insertID();
                } else {
                    $operatorId = (int) $op['id'];
                }

                $busName = $cfg->busName($svc);
                $bus = $db->table('buses')->where('operator_id', $operatorId)->where('bus_name', $busName)->get()->getRowArray();
                if (! $bus) {
                    $db->table('buses')->insert(['operator_id' => $operatorId, 'bus_name' => $busName]);
                    $busId = (int) $db->insertID();
                } else {
                    $busId = (int) $bus['id'];
                }

                for ($day = 1; $day <= 7; $day++) {
                    $departure = date('Y-m-d', strtotime('+' . $day . ' day')) . ' ' . $svc['depart'] . ':00';
                    $arrival   = date('Y-m-d H:i:s', strtotime($departure . ' +' . $svc['minutes'] . ' minutes'));

                    $exists = $db->table('schedules')
                        ->where('bus_id', $busId)
                        ->where('route_id', $routeId)
                        ->where('departure_time', $departure)
                        ->get()->getRowArray();

                    if ($exists) {
                        $scheduleId = (int) $exists['id'];
                    } else {
                        $db->table('schedules')->insert([
                            'bus_id'         => $busId,
                            'route_id'       => $routeId,
                            'departure_time' => $departure,
                            'arrival_time'   => $arrival,
                            'price'          => $svc['price'],
                            'status'         => 'active',
                            'created_at'     => $now,
                            'updated_at'     => $now,
                        ]);
                        $scheduleId = (int) $db->insertID();
                        $newSched++;
                    }

                    if ($hasLinks) {
                        if (isset($svc['platforms'])) {
                            $db->table('schedule_platform_links')->where('schedule_id', $scheduleId)->whereNotIn('platform_code', $svc['platforms'])->delete();
                        }
                        foreach (array_intersect($platforms, $svc['platforms'] ?? $platforms) as $code) {
                            $url = $cfg->urlFor($svc, $code, $route);
                            $has = $db->table('schedule_platform_links')
                                ->where('schedule_id', $scheduleId)
                                ->where('platform_code', $code)
                                ->countAllResults();

                            if ($has === 0) {
                                $db->table('schedule_platform_links')->insert([
                                    'schedule_id'   => $scheduleId,
                                    'platform_code' => $code,
                                    'booking_url'   => $url,
                                    'created_at'    => $now,
                                    'updated_at'    => $now,
                                ]);
                            } else {
                                $db->table('schedule_platform_links')
                                    ->where('schedule_id', $scheduleId)
                                    ->where('platform_code', $code)
                                    ->update(['booking_url' => $url, 'updated_at' => $now]);
                            }
                        }
                    }
                }
            }
        }

        echo "Jadwal baru: {$newSched} (link platform ikut diperbarui)\n";
    }

    private function cityId($db, string $name, string $now): int
    {
        $row = $db->table('cities')->where('city_name', $name)->get()->getRowArray();
        if ($row) {
            return (int) $row['id'];
        }
        $db->table('cities')->insert(['city_name' => $name, 'created_at' => $now, 'updated_at' => $now]);

        return (int) $db->insertID();
    }
}