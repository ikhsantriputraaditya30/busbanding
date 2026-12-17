<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NewsTravelSeeder extends Seeder
{
    public function run()
    {
        $items = [
            [
                'Tips Packing Ringkas untuk Liburan Singkat',
                'Bawa secukupnya agar perjalanan lebih ringan dan tidak repot.',
                "Mulai dengan membuat daftar barang sebelum mengemas. Pilih pakaian yang mudah dipadupadankan dan bahan yang cepat kering.\n\nSimpan barang kecil dalam pouch terpisah, dan sisakan sedikit ruang di tas untuk oleh-oleh.",
            ],
            [
                'Cara Menyusun Itinerary Liburan Akhir Pekan',
                'Rencana yang tidak terlalu padat membuat liburan singkat tetap santai.',
                "Pilih dua atau tiga tujuan utama saja per hari, lalu atur urutannya berdasarkan lokasi yang berdekatan agar waktu tidak habis di jalan.\n\nSisakan waktu kosong untuk istirahat atau menikmati hal tak terduga di sekitar tujuan.",
            ],
            [
                'Mengenal Pilihan Transportasi Antarkota: Bus, Kereta, dan Travel',
                'Setiap moda punya kelebihan. Sesuaikan dengan kebutuhan dan anggaranmu.',
                "Bus umumnya punya banyak pilihan rute dan jadwal. Kereta api dikenal dengan jadwal yang teratur, sedangkan travel menawarkan layanan yang lebih fleksibel pada rute tertentu.\n\nBandingkan harga, waktu tempuh, dan kenyamanan sebelum memutuskan.",
            ],
            [
                'Tips Aman Bepergian Sendirian',
                'Bepergian solo menyenangkan jika kamu menyiapkan langkah keselamatan dasar.',
                "Bagikan rencana perjalananmu kepada keluarga atau teman, termasuk tempat menginap dan jadwal kepulangan.\n\nSimpan nomor penting di ponsel, jaga baterai tetap terisi, dan tetap waspada terhadap barang bawaanmu di tempat ramai.",
            ],
            [
                'Cara Menyimpan Uang dan Barang Berharga Saat Bepergian',
                'Jangan simpan semuanya di satu tempat agar risiko kehilangan lebih kecil.',
                "Pisahkan uang tunai, kartu, dan dokumen ke beberapa tempat yang berbeda. Sebagian bisa disimpan di tas kecil yang selalu dekat dengan badan.\n\nBuat salinan foto dokumen penting dan simpan di ponsel atau penyimpanan daring.",
            ],
            [
                'Tips Liburan Hemat dengan Anggaran Terbatas',
                'Liburan seru tidak harus mahal. Atur anggaran sejak sebelum berangkat.',
                "Tentukan batas pengeluaran untuk transportasi, penginapan, makan, dan hiburan. Catat pengeluaran harian agar tidak melebihi rencana.\n\nPilih waktu berlibur di luar musim ramai bila memungkinkan, dan manfaatkan makanan lokal yang terjangkau.",
            ],
            [
                'Menjaga Stamina dan Kesehatan Selama Liburan',
                'Tubuh yang bugar membuat kamu lebih menikmati setiap tempat yang dikunjungi.',
                "Tidur cukup, minum air putih, dan jangan melewatkan jam makan meski jadwal padat.\n\nBawa obat pribadi yang biasa kamu gunakan, dan beristirahatlah sejenak jika tubuh mulai terasa lelah.",
            ],
            [
                'Tips Memotret Momen Perjalanan dengan Ponsel',
                'Kamera ponsel sudah cukup untuk mengabadikan liburan dengan hasil menarik.',
                "Bersihkan lensa sebelum memotret dan manfaatkan cahaya alami, terutama pagi dan sore hari.\n\nCoba variasikan sudut pengambilan, dan jangan lupa menikmati momen langsung tanpa terlalu sibuk memotret.",
            ],
            [
                'Bepergian Bersama Anak: Persiapan agar Perjalanan Lancar',
                'Anak yang nyaman membuat perjalanan keluarga lebih menyenangkan.',
                "Siapkan camilan, air minum, pakaian ganti, dan hiburan ringan seperti buku atau mainan kecil.\n\nPerhatikan jam tidur anak dan beri waktu istirahat yang cukup di sela perjalanan.",
            ],
            [
                'Etika Berwisata: Menjaga Kebersihan dan Menghormati Warga Lokal',
                'Wisatawan yang baik meninggalkan kesan baik di tempat yang dikunjungi.',
                "Bawa kembali sampahmu atau buang pada tempatnya, dan ikuti aturan yang berlaku di tiap lokasi wisata.\n\nHormati adat dan kebiasaan setempat, serta minta izin sebelum memotret warga.",
            ],
        ];

        $now  = time();
        $rows = [];

        foreach ($items as $i => $item) {
            $time   = date('Y-m-d H:i:s', $now - ($i + 12) * 86400);
            $rows[] = [
                'title'      => $item[0],
                'summary'    => $item[1],
                'content'    => $item[2],
                'status'     => 'terbit',
                'created_at' => $time,
                'updated_at' => $time,
            ];
        }

        $this->db->table('news')->insertBatch($rows);
    }
}