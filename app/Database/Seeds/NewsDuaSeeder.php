<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NewsDuaSeeder extends Seeder
{
    public function run()
    {
        $items = [
            ['Biskita Bogor Disiapkan Jadi Enam Koridor pada 2027', '2026-12-28 18:07:00',
             'Empat koridor lama dan Koridor 3 dijadwalkan jalan 2 Januari 2027. Koridor 4 masih menyusul.',
             "Biskita Trans Pakuan Bogor akan diperluas menjadi enam koridor. Empat koridor yang sudah ada bersama Koridor 3 dijadwalkan beroperasi 2 Januari 2027, sedangkan Koridor 4 masih dalam penyesuaian. Tarif menjadi Rp5.000 mulai 1 Januari 2027.\n\nSumber: https://megapolitan.kompas.com/read/2026/12/28/18074301/enam-koridor-biskita-bogor-mulai-beroperasi-2-januari-2027-ini-rute-dan\nSumber: https://radarbogor.jawapos.com/kota-bogor/2612290075/tarif-biskita-naik-jadi-rp5-ribu-mulai-1-januari-2027-berlaku-semua-koridor-di-kota-bogor"],
            ['Cerita Penumpang: Terlalu Nyaman di Bus Rosalia Indah', '2026-12-29 07:23:00',
             'Pengalaman seorang penumpang yang tertidur pulas di perjalanan malam.',
             "Dalam tulisannya di Mojok, Sri Wanda Aprillia bercerita soal perjalanan mudik malam yang nyaman, lengkap dengan kursi lega, bantal, dan selimut. Saking pulasnya, ia tidak sadar bersandar di bahu penumpang sebelah. Pesannya: nikmati perjalanan, tapi tetap ingat ruang orang lain.\n\nSumber: https://mojok.co/otomojok/rosalia-indah-bus-yang-bikin-lupa-diri-dan-malu-sepanjang-perjalanan/"],
        ];

        foreach ($items as [$judul, $waktu, $ringkas, $isi]) {
            if ($this->db->table('news')->where('title', $judul)->countAllResults() > 0) {
                continue;
            }
            $this->db->table('news')->insert([
                'title' => $judul, 'summary' => $ringkas, 'image' => 'default.svg', 'content' => $isi,
                'status' => 'terbit', 'created_at' => $waktu, 'updated_at' => $waktu,
            ]);
        }
    }
}