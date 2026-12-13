<?php

namespace App\Controllers;

use App\Models\OperatorModel;
use CodeIgniter\Model;

class Operators extends CrudController
{
    protected string $path  = 'admin/operators';
    protected string $label = 'Operator';

    protected function model(): Model
    {
        return new OperatorModel();
    }

    protected function fields(): array
    {
        return [
            'operator_name' => ['label' => 'Nama operator', 'type' => 'text', 'rules' => 'required|max_length[100]'],
            'status'        => ['label' => 'Status', 'type' => 'select', 'rules' => 'required|in_list[aktif,nonaktif]',
                'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']],
        ];
    }

    protected function table(): array
    {
        $rows = [];
        foreach ($this->model()->orderBy('operator_name')->findAll() as $o) {
            $rows[$o['id']] = [$o['operator_name'], ucfirst($o['status'])];
        }

        return [['Nama operator', 'Status'], $rows];
    }

    protected function extraErrors(array $data, ?int $id): array
    {
        $query = $this->model()->where('operator_name', $data['operator_name']);
        if ($id !== null) {
            $query->where('id !=', $id);
        }

        return $query->first() ? ['Nama operator sudah terdaftar.'] : [];
    }

    protected function usedBy(): array
    {
        return ['buses' => ['operator_id']];
    }
}
