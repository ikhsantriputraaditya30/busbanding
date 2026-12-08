<?php 
namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class Home extends Controller
{
    public function index()
    {
        $db = Database::connect();

        // Mengambil seluruh data kota
        $cities = $db->table('cities')
            ->orderBy('city_name', 'ASC')
            ->get()
            ->getResultArray();

        // Mengambil jadwal bus
        $schedules = $db->table('schedules s')
            ->select('
                s.id,
                s.departure_time,
                s.arrival_time,
                s.price,
                s.status AS schedule_status,
                b.bus_name,
                b.bus_type,
                bo.operator_name,
                c1.city_name AS origin_city,
                c2.city_name AS destination_city
            ')
            ->join('buses b', 'b.id = s.bus_id')
            ->join('bus_operators bo', 'bo.id = b.operator_id')
            ->join('routes r', 'r.id = s.route_id')
            ->join('cities c1', 'c1.id = r.origin_city_id')
            ->join('cities c2', 'c2.id = r.destination_city_id')
            ->where('s.status', 'tersedia')
            ->where('b.status', 'aktif')
            ->where('bo.status', 'aktif')
            ->where('s.departure_time >=', date('Y-m-d H:i:s'))
            ->orderBy('s.price', 'ASC')
            ->limit(10)
            ->get()
            ->getResultArray();

        $data = [
            'title' => 'BandingBus - Bandingkan Harga Tiket Bus',
            'cities' => $cities,
            'schedules' => $schedules
        ];

        return view('home/index', $data);
    }
}
