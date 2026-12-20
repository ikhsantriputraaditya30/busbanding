<?php

namespace App\Models;

use CodeIgniter\Model;

class ScheduleModel extends Model
{
    protected $table         = 'schedules';
    protected $returnType    = 'array';
    protected $allowedFields = ['bus_id', 'route_id', 'departure_time', 'arrival_time', 'price', 'price_max', 'status', 'source_code', 'source_url', 'scraped_at'];

    // Aktifkan jika tabel memiliki kolom created_at dan updated_at
    protected $useTimestamps = false;
}
