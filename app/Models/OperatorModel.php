<?php

namespace App\Models;

use CodeIgniter\Model;

class OperatorModel extends Model
{
    protected $table         = 'bus_operators';
    protected $returnType    = 'array';
    protected $allowedFields = ['operator_name', 'status'];

    // Aktifkan jika tabel memiliki kolom created_at dan updated_at
    protected $useTimestamps = false;
}
