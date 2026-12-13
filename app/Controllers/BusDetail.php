<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;

class BusDetail extends BaseController
{
    // $id adalah id jadwal, sesuai tautan "Lihat Detail" di beranda
    public function show(int $id)
    {
        $db = Database::connect();

        $schedule = $db->table('schedules s')
            ->select('s.*, b.bus_name, b.bus_type, b.plate_number, b.total_seats, b.facilities, b.image,
                o.operator_name, a.city_name AS origin_city, c.city_name AS destination_city')
            ->join('buses b', 'b.id = s.bus_id')
            ->join('bus_operators o', 'o.id = b.operator_id')
            ->join('routes r', 'r.id = s.route_id')
            ->join('cities a', 'a.id = r.origin_city_id')
            ->join('cities c', 'c.id = r.destination_city_id')
            ->where('s.id', $id)
            ->where('b.status', 'aktif')
            ->where('o.status', 'aktif')
            ->get()
            ->getRowArray();

        if (!$schedule) {
            throw PageNotFoundException::forPageNotFound('Jadwal bus tidak ditemukan.');
        }

        $others = $db->table('schedules s')
            ->select('s.id, s.departure_time, s.price, a.city_name AS origin_city, c.city_name AS destination_city')
            ->join('routes r', 'r.id = s.route_id')
            ->join('cities a', 'a.id = r.origin_city_id')
            ->join('cities c', 'c.id = r.destination_city_id')
            ->where('s.bus_id', $schedule['bus_id'])
            ->where('s.id !=', $id)
            ->where('s.status', 'tersedia')
            ->where('s.departure_time >=', date('Y-m-d H:i:s'))
            ->orderBy('s.departure_time')
            ->limit(5)
            ->get()
            ->getResultArray();

        return view('bus/detail', [
            'title'    => $schedule['bus_name'] . ' - BandingBus',
            'schedule' => $schedule,
            'others'   => $others,
        ]);
    }
}
