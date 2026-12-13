<?php

namespace App\Controllers;

use App\Models\CityModel;
use App\Models\RouteModel;
use CodeIgniter\Model;

class BusRoutes extends CrudController
{
    protected string $path  = 'admin/routes';
    protected string $label = 'Rute';

    protected function model(): Model
    {
        return new RouteModel();
    }

    protected function fields(): array
    {
        $cities = array_column((new CityModel())->orderBy('city_name')->findAll(), 'city_name', 'id');
        $rules  = 'required|is_natural_no_zero|is_not_unique[cities.id]';

        return [
            'origin_city_id'      => ['label' => 'Kota asal', 'type' => 'select', 'rules' => $rules, 'options' => $cities],
            'destination_city_id' => ['label' => 'Kota tujuan', 'type' => 'select', 'rules' => $rules, 'options' => $cities],
        ];
    }

    protected function table(): array
    {
        $list = $this->model()
            ->select('routes.id, a.city_name AS origin, b.city_name AS destination')
            ->join('cities a', 'a.id = routes.origin_city_id')
            ->join('cities b', 'b.id = routes.destination_city_id')
            ->orderBy('a.city_name')->orderBy('b.city_name')
            ->findAll();

        $rows = [];
        foreach ($list as $r) {
            $rows[$r['id']] = [$r['origin'], $r['destination']];
        }

        return [['Kota asal', 'Kota tujuan'], $rows];
    }

    protected function extraErrors(array $data, ?int $id): array
    {
        if ($data['origin_city_id'] === $data['destination_city_id']) {
            return ['Kota asal dan tujuan tidak boleh sama.'];
        }

        $query = $this->model()->where($data);
        if ($id !== null) {
            $query->where('id !=', $id);
        }

        return $query->first() ? ['Rute tersebut sudah ada.'] : [];
    }

    protected function usedBy(): array
    {
        return ['schedules' => ['route_id']];
    }
}
