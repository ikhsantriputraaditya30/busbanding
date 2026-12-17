<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RuteJakartaSeeder extends Seeder
{
    // Tambahkan created_at/updated_at hanya jika kolomnya ada di tabel
    private function withTime(string $table, array $data): array
    {
        $now = date('Y-m-d H:i:s');

        foreach (['created_at', 'updated_at'] as $col) {
            if ($this->db->fieldExists($col, $table)) {
                $data[$col] = $now;
            }
        }

        return $data;
    }

    public function run()
    {
        // Ambil id kota; kalau belum ada, dibuat dulu
        $cityId = function (string $name): int {
            $row = $this->db->table('cities')->where('city_name', $name)->get()->getRowArray();
            if ($row) {
                return (int) $row['id'];
            }

            $this->db->table('cities')->insert($this->withTime('cities', ['city_name' => $name]));

            return (int) $this->db->insertID();
        };

        $asal = $cityId('Jakarta');

        foreach (['Malang', 'Surabaya', 'Denpasar', 'Wonosobo', 'Padang', 'Medan'] as $tujuan) {
            $tujuanId = $cityId($tujuan);

            $ada = $this->db->table('routes')
                ->where('origin_city_id', $asal)
                ->where('destination_city_id', $tujuanId)
                ->countAllResults();

            if ($ada > 0) {
                echo "Rute Jakarta - $tujuan sudah ada, dilewati\n";
                continue;
            }

            $this->db->table('routes')->insert($this->withTime('routes', [
                'origin_city_id'      => $asal,
                'destination_city_id' => $tujuanId,
            ]));

            echo "Rute Jakarta - $tujuan ditambahkan\n";
        }
    }
}