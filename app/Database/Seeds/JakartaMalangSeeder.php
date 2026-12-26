<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JakartaMalangSeeder extends Seeder
{
    public function run()
    {
        $db  = \Config\Database::connect();
        $cfg = config('JakartaMalang');
        $now = date('Y-m-d H:i:s');

        $cityIds = [];
        foreach (['Jakarta', 'Malang'] as $name) {
            $row = $db->table('cities')->where('city_name', $name)->get()->getRowArray();
            if (! $row) {
                $db->table('cities')->insert(['city_name' => $name, 'created_at' => $now, 'updated_at' => $now]);
                $cityIds[$name] = (int) $db->insertID();
            } else {
                $cityIds[$name] = (int) $row['id'];
            }
        }

        $route = $db->table('routes')
            ->where('origin_city_id', $cityIds['Jakarta'])
            ->where('destination_city_id', $cityIds['Malang'])
            ->get()->getRowArray();

        if (! $route) {
            $data = [
                'origin_city_id'      => $cityIds['Jakarta'],
                'destination_city_id' => $cityIds['Malang'],
                'distance_km'         => 850,
                'duration_minutes'    => 780,
                'created_at'          => $now,
                'updated_at'          => $now,
            ];
            if ($db->fieldExists('estimated_duration', 'routes')) {
                $data['estimated_duration'] = '13 jam';
            }
            $db->table('routes')->insert($data);
            $routeId = (int) $db->insertID();
        } else {
            $routeId = (int) $route['id'];
        }

        $hasLinks = $db->tableExists('schedule_platform_links');
        $platforms = ['redbus', 'traveloka', 'tiket'];
        $newSchedules = 0;

        foreach ($cfg->services as $svc) {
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
                    $newSchedules++;
                }

                if ($hasLinks) {
                    foreach ($platforms as $code) {
                        $has = $db->table('schedule_platform_links')
                            ->where('schedule_id', $scheduleId)
                            ->where('platform_code', $code)
                            ->countAllResults();
                        if ($has === 0) {
                            $db->table('schedule_platform_links')->insert([
                                'schedule_id'   => $scheduleId,
                                'platform_code' => $code,
                                'booking_url'   => $svc['links'][$code] ?? $cfg->routeLinks[$code],
                                'created_at'    => $now,
                                'updated_at'    => $now,
                            ]);
                        }
                    }
                }
            }
        }

        echo "Jadwal Jakarta-Malang baru: {$newSchedules}\n";
    }
}