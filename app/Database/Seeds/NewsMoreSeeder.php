<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NewsMoreSeeder extends Seeder
{
    public function run()
    {
        $items = [
            [
                'Tips Menjaga Kesehatan Selama Perjalanan Bus Jarak Jauh',
                'Duduk lama di bus bisa melelahkan. Ini kebiasaan sederhana agar tubuh tetap nyaman.',
                "Selama perjalanan jauh, usahakan minum air putih secukupnya dan hindari makan terlalu berat sebelum berangkat.\n\nGerakkan kaki dan peregangkan badan saat bus berhenti di rest area. Gunakan pakaian yang nyaman agar tubuh tidak cepat lelah.",
            ],
            [
                'Mengenal Fasilitas Bus: AC, Reclining Seat, Toilet, dan Colokan',
                'Fasilitas bus berbeda-beda di tiap operator. Pahami dulu supaya sesuai harapan.',
                "Beberapa bus menyediakan pendingin udara, kursi yang bisa disandarkan, toilet, hingga colokan listrik. Namun ketersediaannya bergantung pada operator dan kelas bus.\n\nCek informasi fasilitas di halaman detail bus sebelum membeli tiket supaya tidak kecewa di perjalanan.",
            ],
            [
                'Kapan Waktu yang Tepat untuk Membeli Tiket Bus?',
                'Membeli tiket lebih awal biasanya memberi lebih banyak pilihan jadwal dan kursi.',
                "Pada musim liburan atau akhir pekan panjang, tiket cenderung lebih cepat habis. Karena itu, merencanakan perjalanan dan membeli tiket lebih awal membantu kamu mendapat jadwal yang diinginkan.\n\nBandingkan beberapa operator terlebih dahulu sebelum memutuskan.",
            ],
            [
                'Cara Memilih Kursi yang Nyaman di Dalam Bus',
                'Posisi kursi memengaruhi kenyamanan. Kenali kelebihan tiap posisi duduk.',
                "Kursi dekat jendela cocok untuk yang ingin bersandar dan menikmati pemandangan. Kursi dekat lorong memudahkan kamu keluar masuk dan meluruskan kaki.\n\nKursi di bagian tengah bus umumnya terasa lebih stabil dibanding bagian paling belakang.",
            ],
            [
                'Barang yang Sebaiknya Tidak Dimasukkan ke Bagasi',
                'Simpan barang penting tetap bersamamu selama perjalanan.',
                "Dokumen, dompet, ponsel, obat pribadi, dan barang elektronik sebaiknya dibawa di tas kabin dekat tempat dudukmu.\n\nBarang yang mudah pecah atau berharga juga lebih aman tidak ditaruh di bagasi. Beri label nama pada tas besar agar mudah dikenali.",
            ],
            [
                'Tips Menghemat Biaya Perjalanan Antarkota dengan Bus',
                'Hemat bukan berarti mengorbankan kenyamanan. Atur rencana dengan cermat.',
                "Bandingkan harga tiket dari beberapa operator, lalu sesuaikan dengan fasilitas yang kamu butuhkan. Pilih jadwal di luar jam sibuk jika memungkinkan.\n\nBawa bekal dan air minum sendiri juga membantu mengurangi pengeluaran selama di perjalanan.",
            ],
            [
                'Etika Berpenumpang: Menjaga Kenyamanan Bersama di Dalam Bus',
                'Perjalanan jadi menyenangkan kalau sesama penumpang saling menghargai.',
                "Gunakan headset saat mendengarkan musik atau menonton video, dan hindari berbicara terlalu keras terutama pada perjalanan malam.\n\nSandarkan kursi secukupnya, jaga kebersihan area tempat dudukmu, dan bawa kembali sampahmu.",
            ],
            [
                'Mengatasi Mabuk Perjalanan Saat Naik Bus',
                'Mabuk perjalanan bisa mengganggu. Beberapa kebiasaan ini sering membantu.',
                "Pilih kursi di bagian depan atau dekat jendela, pandang lurus ke depan, dan hindari membaca atau bermain ponsel terlalu lama.\n\nJangan berangkat dalam keadaan perut terlalu penuh atau kosong. Jika sering mengalami keluhan berat, konsultasikan dengan tenaga kesehatan.",
            ],
        ];

        $now  = time();
        $rows = [];

        foreach ($items as $i => $item) {
            $time   = date('Y-m-d H:i:s', $now - ($i + 4) * 86400);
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