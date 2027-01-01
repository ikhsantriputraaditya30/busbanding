<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NewsTambahanSeeder extends Seeder
{
    public function run()
    {
        $items = [
            ['1.416 Bus Tidak Boleh Beroperasi Jelang Nataru', '2026-12-07 16:54:00',
             'Kementerian Perhubungan melarang 1.416 bus AKAP dan pariwisata beroperasi setelah pemeriksaan keselamatan.',
             'Dari pemeriksaan 9.087 armada antara 10 November dan 6 Desember 2026, sebanyak 1.416 bus belum boleh beroperasi. Bus tersebut harus diperbaiki dulu sebelum mengangkut penumpang lagi.',
             'https://nasional.kontan.co.id/news/jelang-nataru-20262027-kemenhub-larang-1416-bus-akap-dan-pariwisata-beroperasi'],
            ['Terminal Leuwipanjang Bandung Siapkan 518 Bus', '2026-12-07 10:00:00',
             'Sebanyak 518 bus AKAP dan AKDP disiapkan untuk libur Natal dan Tahun Baru.',
             'Terminal Leuwipanjang menyiapkan 518 bus untuk melayani penumpang selama Nataru. Pemeriksaan kendaraan dan pengemudi juga dilakukan sebelum bus berangkat.',
             'https://prfmnews.pikiran-rakyat.com/bandung-raya/pr-1310600948/jelang-nataru-202627-terminal-leuwipanjang-siapkan-518-bus-dan-periksa-127-sopir'],
            ['Tarif Bus AKAP dari Blitar Naik Selama Nataru', '2026-12-21 10:24:00',
             'Penyesuaian tarif berlaku 17 Desember 2026 sampai 6 Januari 2027. Penumpang diminta waspada calo.',
             'Tarif bus AKAP di Terminal Patria Blitar disesuaikan selama masa Nataru, dengan besaran berbeda tergantung tujuan. Cek harga sebelum membayar dan hindari calo.',
             'https://blitarkawentar.jawapos.com/kawentaran/2612210008/tarif-bus-akap-naik-hingga-21-persen-saat-nataru-2026-penumpang-blitar-diminta-waspada-calo'],
            ['Penumpang Terminal Kertajaya Mojokerto Naik Dua Kali Lipat', '2026-12-23 10:31:00',
             'Jumlah penumpang naik 100 persen menjelang Nataru.',
             'Terminal Kertajaya Mojokerto mencatat kenaikan penumpang 100 persen menjelang libur akhir tahun. Puncak perjalanan sebelumnya diperkirakan pada 25 sampai 27 Desember.',
             'https://beritajatim.com/penumpang-terminal-kertajaya-mojokerto-naik-100-persen-jelang-nataru-2026'],
        ];

        foreach ($items as [$judul, $waktu, $ringkas, $isi, $sumber]) {
            if ($this->db->table('news')->where('title', $judul)->countAllResults() > 0) {
                continue;
            }
            $this->db->table('news')->insert([
                'title'      => $judul,
                'summary'    => $ringkas,
                'image'      => 'default.svg',
                'content'    => $isi . "\n\nSumber: " . $sumber,
                'status'     => 'terbit',
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ]);
        }
    }
}