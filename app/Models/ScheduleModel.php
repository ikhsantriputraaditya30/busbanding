<?php

namespace App\Models;

use CodeIgniter\Model;

class ScheduleModel extends Model
{
    protected $table         = 'schedules';
    protected $returnType    = 'array';
    protected $allowedFields = ['bus_id', 'route_id', 'departure_time', 'arrival_time', 'price', 'status'];

    // Aktifkan jika tabel memiliki kolom created_at dan updated_at
    protected $useTimestamps = false;
}
