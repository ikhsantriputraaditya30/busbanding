<?php

namespace App\Controllers;

use Config\Database;

class TicketComparison extends BaseController
{
    /**
     * Halaman perbandingan jadwal. Setiap jadwal menyediakan tautan resmi
     * ke halaman pencarian bus masing-masing platform.
     */
    public function index()
    {
        $db = Database::connect();

        $originId      = $this->request->getGet('origin_city_id') ?: $this->request->getGet('origin');
        $destinationId = $this->request->getGet('destination_city_id') ?: $this->request->getGet('destination');
        $departureDate = $this->request->getGet('departure_date') ?: $this->request->getGet('date');
        $sortBy        = $this->request->getGet('sort') ?? 'price_asc';

        $cities = $db->table('cities')
            ->select('id, city_name AS city_label')
            ->orderBy('city_name', 'ASC')
            ->get()->getResultArray();

        $builder = $db->table('schedules s')
    ->select("s.id, s.departure_time, s.arrival_time, s.price, s.status,
          b.bus_name, bo.operator_name,
          r.distance_km, r.estimated_duration AS duration_text,
          COALESCE(NULLIF(bo.booking_url, ''), r.booking_url) AS booking_url,
          co.city_name AS origin_city, cd.city_name AS destination_city")
            ->join('routes r', 'r.id = s.route_id', 'left')
            ->join('cities co', 'co.id = r.origin_city_id', 'left')
            ->join('cities cd', 'cd.id = r.destination_city_id', 'left')
            ->join('buses b', 'b.id = s.bus_id', 'left')
            ->join('bus_operators bo', 'bo.id = b.operator_id', 'left')
            ->whereIn('s.status', ['tersedia', 'active']);

        if (! empty($originId)) {
            $builder->where('r.origin_city_id', (int) $originId);
        }
        if (! empty($destinationId)) {
            $builder->where('r.destination_city_id', (int) $destinationId);
        }
        if (! empty($departureDate)) {
            $builder->where('DATE(s.departure_time)', $departureDate);
        }

        if ($sortBy === 'departure_asc') {
            $builder->orderBy('s.departure_time', 'ASC');
        } else {
            $builder->orderBy('s.price', 'ASC');
        }

        $schedules = $builder->get()->getResultArray();

        // Tautan mengarah ke halaman resmi pencarian bus. Platform tetap
        // menentukan sendiri ketersediaan, harga, dan operator aktual.
        $platforms = [
            'redbus' => [
                'label' => 'redBus',
                'url'   => 'https://www.redbus.id/',
                'class' => 'btn-redbus',
            ],
            'traveloka' => [
                'label' => 'Traveloka',
                'url'   => 'https://www.traveloka.com/id-id/bus-and-shuttle',
                'class' => 'btn-traveloka',
            ],
            'tiket' => [
                'label' => 'tiket.com',
                'url'   => 'https://www.tiket.com/bus-travel',
                'class' => 'btn-tiket',
            ],
        ];

        foreach ($schedules as &$schedule) {
            $schedule['platform_links'] = $platforms;
        }
        unset($schedule);

        return view('tickets/comparison', [
            'schedules'     => $schedules,
            'cities'        => $cities,
            'originId'      => $originId,
            'destinationId' => $destinationId,
            'departureDate' => $departureDate,
            'sortBy'        => $sortBy,
        ]);
    }
}
