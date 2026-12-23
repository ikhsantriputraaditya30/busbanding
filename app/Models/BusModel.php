<?php

namespace App\Models;

use CodeIgniter\Model;

class BusModel extends Model
{
    protected $table = 'buses';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'operator_id',
        'bus_name',
        'bus_type',
        'plate_number',
        'total_seats',
        'facilities',
        'image',
        'status'
    ];

    protected $useTimestamps = true;

    protected $dateFormat = 'datetime';

    protected $createdField = 'created_at';

    protected $updatedField = 'updated_at';
}
