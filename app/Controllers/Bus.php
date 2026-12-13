<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class Bus extends Controller
{
    /**
     * Pencarian jadwal bus + perbandingan harga.
     * URL: /bus/search?origin=1&destination=2&date=2026-12-20&sort=price_asc
     */
    public function search()
    {
        $db = Database::connect();

        // Daftar kota untuk dropdown
        $cities = $db->table('cities')
            ->orderBy('city_name', 'ASC')
            ->get()
            ->getResultArray();

        // Ambil input pencarian
        $origin      = (int) $this->request->getGet('origin');
        $destination = (int) $this->request->getGet('destination');
        $date        = trim((string) $this->request->getGet('date'));
        $sort        = (string) $this->request->getGet('sort');

        // Urutan yang diperbolehkan (whitelist)
        $sortOptions = [
            'price_asc'  => 'Harga termurah',
            'price_desc' => 'Harga termahal',
            'time_asc'   => 'Jam berangkat paling awal',
        ];

        if (!array_key_exists($sort, $sortOptions)) {
            $sort = 'price_asc';
        }

        $data = [
            'title'       => 'Hasil Pencarian Bus - BandingBus',
            'cities'      => $cities,
            'origin'      => $origin,
            'destination' => $destination,
            'date'        => $date,
            'sort'        => $sort,
            'sortOptions' => $sortOptions,
            'searched'    => false,
            'errors'      => [],
            'schedules'   => [],
            'stats'       => null,
            'originName'  => '',
            'destName'    => '',
        ];

        // Kalau halaman dibuka tanpa pencarian, tampilkan form saja
        if ($origin === 0 && $destination === 0 && $date === '') {
            return view('bus/search', $data);
        }

        $data['searched'] = true;

        // Validasi input
        $errors = [];

        if ($origin === 0) {
            $errors[] = 'Pilih kota asal.';
        }

        if ($destination === 0) {
            $errors[] = 'Pilih kota tujuan.';
        }

        if ($origin !== 0 && $origin === $destination) {
            $errors[] = 'Kota asal dan kota tujuan tidak boleh sama.';
        }

        $dateObj = \DateTime::createFromFormat('Y-m-d', $date);

        if ($date === '') {
            $errors[] = 'Pilih tanggal keberangkatan.';
        } elseif (!$dateObj || $dateObj->format('Y-m-d') !== $date) {
            $errors[] = 'Format tanggal tidak valid.';
        } elseif ($date < date('Y-m-d')) {
            $errors[] = 'Tanggal keberangkatan tidak boleh sebelum hari ini.';
        }

        if (!empty($errors)) {
            $data['errors'] = $errors;
            return view('bus/search', $data);
        }

        // Nama kota untuk judul hasil
        foreach ($cities as $city) {
            if ((int) $city['id'] === $origin) {
                $data['originName'] = $city['city_name'];
            }
            if ((int) $city['id'] === $destination) {
                $data['destName'] = $city['city_name'];
            }
        }

        // Query jadwal sesuai kota asal, kota tujuan, dan tanggal
        $builder = $db->table('schedules s')
            ->select('
                s.id,
                s.departure_time,
                s.arrival_time,
                s.price,
                b.bus_name,
                b.bus_type,
                b.facilities,
                b.total_seats,
                bo.operator_name,
                c1.city_name AS origin_city,
                c2.city_name AS destination_city
            ')
            ->join('buses b', 'b.id = s.bus_id')
            ->join('bus_operators bo', 'bo.id = b.operator_id')
            ->join('routes r', 'r.id = s.route_id')
            ->join('cities c1', 'c1.id = r.origin_city_id')
            ->join('cities c2', 'c2.id = r.destination_city_id')
            ->where('r.origin_city_id', $origin)
            ->where('r.destination_city_id', $destination)
            ->where('s.status', 'tersedia')
            ->where('b.status', 'aktif')
            ->where('bo.status', 'aktif')
            ->where('s.departure_time >=', $date . ' 00:00:00')
            ->where('s.departure_time <=', $date . ' 23:59:59')
            ->where('s.departure_time >=', date('Y-m-d H:i:s'));

        // Pengurutan hasil
        if ($sort === 'price_desc') {
            $builder->orderBy('s.price', 'DESC')->orderBy('s.departure_time', 'ASC');
        } elseif ($sort === 'time_asc') {
            $builder->orderBy('s.departure_time', 'ASC')->orderBy('s.price', 'ASC');
        } else {
            $builder->orderBy('s.price', 'ASC')->orderBy('s.departure_time', 'ASC');
        }

        $schedules = $builder->get()->getResultArray();

        // Hitung perbandingan harga
        if (!empty($schedules)) {
            $prices = array_map(static fn ($row) => (float) $row['price'], $schedules);

            $min = min($prices);
            $max = max($prices);

            $data['stats'] = [
                'count' => count($prices),
                'min'   => $min,
                'max'   => $max,
                'avg'   => array_sum($prices) / count($prices),
                'range' => $max - $min,
            ];

            foreach ($schedules as &$row) {
                $row['diff']        = (float) $row['price'] - $min;
                $row['is_cheapest'] = ((float) $row['price'] === $min);
            }
            unset($row);
        }

        $data['schedules'] = $schedules;

        return view('bus/search', $data);
    }
}
