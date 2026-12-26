<?php

namespace App\Models;

use CodeIgniter\Model;

class CityModel extends Model
{
    protected $table         = 'cities';
    protected $returnType    = 'array';
    protected $allowedFields = ['city_name', 'latitude', 'longitude'];

    // Aktifkan jika tabel memiliki kolom created_at dan updated_at
    protected $useTimestamps = false;
}
