<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run()
    {
        $now = time();

        $this->db->table('news')->insertBatch([
            [
                'title'      => 'Mengenal Kelas Bus: Ekonomi, Bisnis, dan Eksekutif',
                'summary'    => 'Setiap kelas bus punya fasilitas dan kenyamanan berbeda. Kenali dulu sebelum membeli tiket.',
                'content'    => "Bus antarkota umumnya dibagi menjadi beberapa kelas, misalnya ekonomi, bisnis, dan eksekutif.\n\nKelas ekonomi biasanya lebih terjangkau dengan susunan kursi yang lebih rapat. Kelas bisnis dan eksekutif umumnya menawarkan kursi yang lebih lega, pendingin udara, dan fasilitas tambahan.\n\nFasilitas tiap operator bisa berbeda, jadi selalu cek detail bus sebelum memesan.",
                'status'     => 'terbit',
                'created_at' => date('Y-m-d H:i:s', $now - 3 * 86400),
                'updated_at' => date('Y-m-d H:i:s', $now - 3 * 86400),
            ],
            [
                'title'      => 'Cara Membandingkan Harga Tiket Bus dengan Cerdas',
                'summary'    => 'Harga murah belum tentu paling cocok. Perhatikan juga jadwal dan fasilitasnya.',
                'content'    => "Saat membandingkan tiket bus, jangan hanya melihat harga. Perhatikan juga jam keberangkatan, lama perjalanan, dan fasilitas yang didapat.\n\nHarga tiket dapat berubah mengikuti musim liburan dan permintaan, sehingga membandingkan beberapa operator sekaligus membantu kamu mendapat pilihan yang paling sesuai.",
                'status'     => 'terbit',
                'created_at' => date('Y-m-d H:i:s', $now - 2 * 86400),
                'updated_at' => date('Y-m-d H:i:s', $now - 2 * 86400),
            ],
            [
                'title'      => 'Hal yang Perlu Disiapkan Sebelum Naik Bus Malam',
                'summary'    => 'Perjalanan malam lebih nyaman kalau barang bawaanmu sudah disiapkan dari awal.',
                'content'    => "Untuk perjalanan malam, siapkan jaket atau selimut tipis, air minum, dan pengisi daya ponsel. Bantal leher juga membantu kamu beristirahat selama di perjalanan.\n\nPastikan barang berharga selalu ada di tas yang kamu bawa ke kursi, dan datang ke terminal lebih awal agar tidak terburu-buru.",
                'status'     => 'terbit',
                'created_at' => date('Y-m-d H:i:s', $now - 1 * 86400),
                'updated_at' => date('Y-m-d H:i:s', $now - 1 * 86400),
            ],
            [
                'title'      => 'Tips Memilih Jadwal Bus agar Perjalanan Lebih Nyaman',
                'summary'    => 'Pilih jam berangkat yang sesuai dengan kebutuhan dan kondisi tubuhmu.',
                'content'    => "Jadwal keberangkatan memengaruhi kenyamanan perjalanan. Berangkat pagi cocok untuk kamu yang ingin tiba sebelum malam, sedangkan berangkat malam cocok untuk kamu yang ingin tidur selama di perjalanan.\n\nSesuaikan juga dengan jam kedatangan di kota tujuan supaya tidak kesulitan mencari transportasi lanjutan.",
                'status'     => 'terbit',
                'created_at' => date('Y-m-d H:i:s', $now),
                'updated_at' => date('Y-m-d H:i:s', $now),
            ],
        ]);
    }
}