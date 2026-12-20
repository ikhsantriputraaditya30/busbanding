<?php

namespace App\Controllers;

use App\Models\ScheduleModel;
use CodeIgniter\Model;
use Config\Database;

class Schedules extends CrudController
{
    protected string $path  = 'admin/schedules';
    protected string $label = 'Jadwal';

    protected function model(): Model
    {
        return new ScheduleModel();
    }

    protected function fields(): array
    {
        $db = Database::connect();

        $buses = [];
        foreach ($db->table('buses b')->select('b.id, b.bus_name, b.status, o.operator_name')
            ->join('bus_operators o', 'o.id = b.operator_id')
            ->orderBy('o.operator_name')->get()->getResultArray() as $b) {
            $buses[$b['id']] = $b['operator_name'] . ', ' . $b['bus_name']
                . ($b['status'] === 'aktif' ? '' : ' (nonaktif)');
        }

        $routes = [];
        foreach ($db->table('routes r')->select('r.id, a.city_name AS origin, c.city_name AS destination')
            ->join('cities a', 'a.id = r.origin_city_id')
            ->join('cities c', 'c.id = r.destination_city_id')
            ->orderBy('a.city_name')->get()->getResultArray() as $r) {
            $routes[$r['id']] = $r['origin'] . ' ke ' . $r['destination'];
        }

        $statuses = $this->statuses();

        return [
            'bus_id'         => ['label' => 'Bus', 'type' => 'select', 'options' => $buses,
                'rules' => 'required|is_natural_no_zero|is_not_unique[buses.id]'],
            'route_id'       => ['label' => 'Rute', 'type' => 'select', 'options' => $routes,
                'rules' => 'required|is_natural_no_zero|is_not_unique[routes.id]'],
            'departure_time' => ['label' => 'Waktu berangkat', 'type' => 'datetime-local',
                'rules' => 'required|valid_date[Y-m-d\TH:i]'],
            'arrival_time'   => ['label' => 'Waktu tiba', 'type' => 'datetime-local',
                'rules' => 'required|valid_date[Y-m-d\TH:i]'],
            'price'          => ['label' => 'Harga (Rp)', 'type' => 'number',
                'rules' => 'required|is_natural_no_zero'],
            'status'         => ['label' => 'Status', 'type' => 'select',
                'options' => array_combine($statuses, array_map(static fn ($s) => ucfirst(str_replace('_', ' ', $s)), $statuses)),
                'rules' => 'required|in_list[' . implode(',', $statuses) . ']'],
        ];
    }

    // Ikuti pilihan ENUM di database agar nilai yang disimpan pasti diterima
    private function statuses(): array
    {
        $db = Database::connect();

        if ($db->DBDriver === 'MySQLi') {
            $column = $db->query("SHOW COLUMNS FROM " . $db->prefixTable('schedules') . " LIKE 'status'")->getRowArray();

            if ($column && preg_match_all("/'([^']+)'/", $column['Type'], $match)) {
                return $match[1];
            }
        }

        return ['tersedia', 'penuh', 'dibatalkan'];
    }

    protected function table(): array
    {
        $options = $this->fields();
        $rows    = [];

        foreach ($this->model()->orderBy('departure_time', 'DESC')->findAll() as $s) {
            $rows[$s['id']] = [
                $options['bus_id']['options'][$s['bus_id']] ?? '-',
                $options['route_id']['options'][$s['route_id']] ?? '-',
                date('d/m/Y H:i', strtotime($s['departure_time'])),
                date('d/m/Y H:i', strtotime($s['arrival_time'])),
                'Rp ' . number_format((float) $s['price'], 0, ',', '.'),
                $options['status']['options'][$s['status']] ?? $s['status'],
            ];
        }

        return [['Bus', 'Rute', 'Berangkat', 'Tiba', 'Harga', 'Status'], $rows];
    }

    protected function extraErrors(array $data, ?int $id): array
    {
        if (strtotime($data['arrival_time']) <= strtotime($data['departure_time'])) {
            return ['Waktu tiba harus setelah waktu berangkat.'];
        }

        // Satu bus tidak boleh punya dua perjalanan yang waktunya bertabrakan
        $query = $this->model()
            ->where('bus_id', $data['bus_id'])
            ->where('departure_time <', date('Y-m-d H:i:s', strtotime($data['arrival_time'])))
            ->where('arrival_time >', date('Y-m-d H:i:s', strtotime($data['departure_time'])));
        if ($id !== null) {
            $query->where('id !=', $id);
        }

        return $query->first() ? ['Bus ini sudah memiliki jadwal pada rentang waktu tersebut.'] : [];
    }
}
