<?php

namespace App\Models;

use CodeIgniter\Model;

class RouteModel extends Model
{
    protected $table         = 'routes';
    protected $returnType    = 'array';
    protected $allowedFields = ['origin_city_id', 'destination_city_id'];

    // Aktifkan jika tabel memiliki kolom created_at dan updated_at
    protected $useTimestamps = false;
}
