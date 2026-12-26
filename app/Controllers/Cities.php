<?php

namespace App\Controllers;

use App\Models\CityModel;
use CodeIgniter\Model;

class Cities extends CrudController
{
    protected string $path  = 'admin/cities';
    protected string $label = 'Kota';

    protected function model(): Model
    {
        return new CityModel();
    }

    protected function fields(): array
    {
        return [
            'city_name' => ['label' => 'Nama kota', 'type' => 'text', 'rules' => 'required|max_length[100]'],
            'latitude'  => ['label' => 'Latitude (mis. -6.2088)', 'type' => 'text', 'rules' => 'permit_empty|decimal|greater_than_equal_to[-90]|less_than_equal_to[90]'],
            'longitude' => ['label' => 'Longitude (mis. 106.8456)', 'type' => 'text', 'rules' => 'permit_empty|decimal|greater_than_equal_to[-180]|less_than_equal_to[180]'],
        ];
    }

    protected function table(): array
    {
        $rows = [];
        foreach ($this->model()->orderBy('city_name')->findAll() as $c) {
            $rows[$c['id']] = [$c['city_name'], isset($c['latitude'], $c['longitude']) ? $c['latitude'] . ', ' . $c['longitude'] : '-'];
        }

        return [['Nama kota', 'Koordinat'], $rows];
    }

    protected function extraErrors(array $data, ?int $id): array
    {
        $query = $this->model()->where('city_name', $data['city_name']);
        if ($id !== null) {
            $query->where('id !=', $id);
        }

        return $query->first() ? ['Nama kota sudah terdaftar.'] : [];
    }

    protected function usedBy(): array
    {
        return ['routes' => ['origin_city_id', 'destination_city_id']];
    }
}
