<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BusDemo80Seeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $routeSpecs = [
            ['Jakarta', 'Malang', 850, 780],
            ['Jakarta', 'Yogyakarta', 560, 510],
            ['Jakarta', 'Surabaya', 780, 690],
            ['Jakarta', 'Denpasar', 1180, 1080],
        ];
        $operators = ['Sinar Jaya', 'Rosalia Indah', 'PO Haryanto', 'Agra Mas', 'Harapan Jaya', 'Gunung Harta', 'Kramat Djati', 'Pahala Kencana', 'Lorena', 'DAMRI', 'Efisiensi', 'Sumber Alam', 'Nusantara', 'MTrans', 'Safari Dharma Raya', 'Putra Remaja', 'Eka', 'Mira', 'Medali Mas', '27Trans'];

        $cityIds = [];
        foreach (['Jakarta', 'Malang', 'Yogyakarta', 'Surabaya', 'Denpasar'] as $cityName) {
            $row = $db->table('cities')->where('city_name', $cityName)->get()->getRowArray();
            if (! $row) {
                $db->table('cities')->insert(['city_name' => $cityName, 'created_at' => $now, 'updated_at' => $now]);
                $cityIds[$cityName] = (int) $db->insertID();
            } else {
                $cityIds[$cityName] = (int) $row['id'];
            }
        }

        $operatorIds = [];
        foreach ($operators as $operatorName) {
            $row = $db->table('bus_operators')->where('operator_name', $operatorName)->get()->getRowArray();
            if (! $row) {
                $db->table('bus_operators')->insert(['operator_name' => $operatorName, 'status' => 'active']);
                $operatorIds[] = (int) $db->insertID();
            } else {
                $operatorIds[] = (int) $row['id'];
            }
        }

        $busCounter = 0;
        foreach ($routeSpecs as $routeIndex => $spec) {
            [$origin, $destination, $distance, $duration] = $spec;
            $route = $db->table('routes')
                ->where('origin_city_id', $cityIds[$origin])
                ->where('destination_city_id', $cityIds[$destination])
                ->get()->getRowArray();

            if (! $route) {
                $db->table('routes')->insert([
                    'origin_city_id' => $cityIds[$origin],
                    'destination_city_id' => $cityIds[$destination],
                    'distance_km' => $distance,
                    'duration_minutes' => $duration,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $routeId = (int) $db->insertID();
            } else {
                $routeId = (int) $route['id'];
            }

            for ($i = 0; $i < 20; $i++) {
                $busCounter++;
                $operatorId = $operatorIds[($routeIndex * 5 + $i) % count($operatorIds)];
                $busName = 'Armada Demo ' . str_pad((string) $busCounter, 2, '0', STR_PAD_LEFT);

                $bus = $db->table('buses')->where('operator_id', $operatorId)->where('bus_name', $busName)->get()->getRowArray();
                if (! $bus) {
                    $db->table('buses')->insert(['operator_id' => $operatorId, 'bus_name' => $busName]);
                    $busId = (int) $db->insertID();
                } else {
                    $busId = (int) $bus['id'];
                }

                $departure = date('Y-m-d', strtotime('+7 days')) . ' ' . sprintf('%02d:%02d:00', 5 + ($i % 15), ($i * 7) % 60);
                $arrival = date('Y-m-d H:i:s', strtotime($departure . ' +' . $duration . ' minutes'));
                $exists = $db->table('schedules')
                    ->where('bus_id', $busId)->where('route_id', $routeId)
                    ->where('departure_time', $departure)->get()->getRowArray();

                if (! $exists) {
                    // Harga adalah angka simulasi untuk demonstrasi UAS, bukan harga live platform.
                    $base = [320000, 210000, 290000, 520000][$routeIndex];
                    $price = $base + (($i % 5) * 15000);
                    $db->table('schedules')->insert([
                        'bus_id' => $busId,
                        'route_id' => $routeId,
                        'departure_time' => $departure,
                        'arrival_time' => $arrival,
                        'price' => $price,
                        'status' => 'active',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }
}
