<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCityCoordinates extends Migration
{
    // Titik pusat kota (perkiraan), bukan lokasi terminal
    private array $coordinates = [
        'Jakarta'    => [-6.2088, 106.8456],
        'Bandung'    => [-6.9175, 107.6191],
        'Bogor'      => [-6.5971, 106.8060],
        'Serang'     => [-6.1103, 106.1640],
        'Semarang'   => [-6.9667, 110.4167],
        'Yogyakarta' => [-7.7956, 110.3695],
        'Solo'       => [-7.5755, 110.8243],
        'Wonosobo'   => [-7.3633, 109.9000],
        'Surabaya'   => [-7.2575, 112.7521],
        'Malang'     => [-7.9666, 112.6326],
        'Denpasar'   => [-8.6705, 115.2126],
        'Padang'     => [-0.9471, 100.4172],
        'Medan'      => [3.5952, 98.6722],
    ];

    public function up()
    {
        $this->forge->addColumn('cities', [
            'latitude'  => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
            'longitude' => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
        ]);

        foreach ($this->coordinates as $name => [$lat, $lng]) {
            $this->db->table('cities')->where('city_name', $name)
                ->update(['latitude' => $lat, 'longitude' => $lng]);
        }
    }

    public function down()
    {
        $this->forge->dropColumn('cities', ['latitude', 'longitude']);
    }
}
