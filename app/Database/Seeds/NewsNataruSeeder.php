<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NewsNataruSeeder extends Seeder
{
    public function run()
    {
        $hasImage = $this->db->fieldExists('image', 'news');

        $items = [
            [
                'Diskon Tiket Nataru 2026/2027: Kereta dan Kapal Pelni 30 Persen, Pesawat 11-12 Persen',
                'Pemerintah menyiapkan stimulus Rp883,37 miliar untuk menurunkan tarif pesawat, kereta api, kapal Pelni, dan penyeberangan ASDP selama libur Natal 2026 dan Tahun Baru 2027.',
                'nataru-rp1.jpg',
                "Menjelang libur Natal 2026 dan Tahun Baru 2027, pemerintah memberi stimulus tarif transportasi dengan anggaran sekitar Rp883,37 miliar. Programnya mencakup empat moda: pesawat, kereta api, kapal laut, dan penyeberangan.\n\nKereta api kelas ekonomi komersial mendapat diskon 30 persen untuk perjalanan 22 Desember 2026 sampai 4 Januari 2027. Kapal Pelni kelas ekonomi dipotong 30 persen dari tarif dasar untuk keberangkatan 17 Desember 2026 sampai 10 Januari 2027. Tiket pesawat domestik kelas ekonomi diproyeksikan turun sekitar 11-12 persen untuk penerbangan 22 Desember 2026 sampai 10 Januari 2027. Penyeberangan ASDP mendapat pembebasan tarif jasa kepelabuhanan yang setara pengurangan tarif terpadu sekitar 21 persen pada periode 22 Desember 2026 sampai 10 Januari 2027.\n\nCatatan: angka diskon dihitung dari komponen tarif tertentu, jadi potongan yang tampil di tiket bisa berbeda tiap rute dan kelas. Cek harga akhir di kanal resmi sebelum membayar.\n\nSumber:\nhttps://journalarta.com/news/2026/12/10/diskon-tiket-nataru-2026/\nhttps://www.industry.co.id/read/160157/pemerintah-berikan-diskon-transportasi-nataru-20262027-tiket-pesawat-bebas-ppn-hingga-100-persen\nhttps://www.akurat.co/trend/914285/diskon-tiket-nataru-2026-2027-untuk-kereta-pesawat-dan-kapal-ada-potongan-hingga-30-persen",
                '2026-12-23 09:00:00',
            ],
            [
                'Tiket Pesawat Nataru 2026/2027 Turun 11-12 Persen, Tapi Bukan Potongan Langsung',
                'Penurunan harga berasal dari PPN ditanggung pemerintah dan potongan biaya jasa bandara, sehingga hasil akhirnya berbeda di tiap penerbangan.',
                'default.svg',
                "Kementerian Perhubungan memproyeksikan harga tiket pesawat domestik kelas ekonomi turun sekitar 11-12 persen untuk penerbangan 22 Desember 2026 sampai 10 Januari 2027. Pembelian tiket sudah dibuka sejak 20 Oktober 2026.\n\nPenurunan itu bukan diskon yang langsung dipotong dari harga tiket. Pemerintah menanggung 100 persen PPN atas tarif dasar dan biaya tambahan bahan bakar, serta memberi potongan 50 persen untuk komponen jasa penumpang dan jasa pendaratan pesawat. Karena hanya menyentuh komponen tertentu, penghematan nyata di struk bisa berbeda dari angka 11-12 persen.\n\nDiskon Nataru kali ini juga lebih kecil dibanding tahun lalu, ketika penurunan tarif tercatat sekitar 13-14 persen. Harga tiket tetap bergerak mengikuti permintaan, jadi memesan lebih awal masih jadi cara paling aman.\n\nSumber:\nhttps://periskop.id/nasional/20261118/diskon-tiket-pesawat-nataru-2026-11-12-persen\nhttps://www.metrotvnews.com/read/NLMCzwwR-promo-tiket-pesawat-nataru-2026-harga-bisa-turun-hingga-12-persen\nhttps://www.pewarta.co.id/2026/12/diskon-11-12-persen-tiket-pesawat-nataru-2026-2027-ini-periode-dan-cara-mendapatkannya.html",
                '2026-12-23 08:30:00',
            ],
            [
                'Penjualan Tiket Kereta Nataru Tembus 3 Juta, Diskon 30 Persen Masih Berlaku',
                'KAI mencatat lebih dari 3 juta tiket terjual hingga 23 Desember 2026, atau sekitar 84 persen dari kapasitas selama masa angkutan Nataru.',
                'kai-bus.jpg',
                "PT KAI mencatat 3.047.824 tiket kereta api terjual untuk masa angkutan Nataru hingga Rabu, 23 Desember 2026 pukul 07.00 WIB. Angka itu setara 84,15 persen dari kapasitas tempat duduk selama 18 hari angkutan, yaitu 17 Desember 2026 sampai 3 Januari 2027.\n\nPenjualan terdiri dari 2.592.877 tiket kereta jarak jauh dan 454.947 tiket kereta lokal. Khusus keberangkatan 23 Desember, tiket yang terjual mencapai 222.036. Beberapa hari sebelumnya, relasi Gambir-Yogyakarta tercatat sebagai yang paling diminati.\n\nKereta api ekonomi komersial mendapat diskon 30 persen dari harga tiket untuk perjalanan 22 Desember 2026 sampai 4 Januari 2027, setara sekitar 27 persen bila dihitung dari keseluruhan harga. KAI mengingatkan penumpang membeli lewat kanal resmi seperti aplikasi Access by KAI dan situs booking.kai.id.\n\nSumber:\nhttps://www.mediakompeten.co.id/kai-catat-penjualan-3-juta-tiket-nataru-2026\nhttps://radarbromo.jawapos.com/news/2612210020/tiket-kereta-nataru-2026-tembus-25-juta-kai-catat-kenaikan-penjualan-hampir-20-persen\nhttps://batampos.jawapos.com/nasional/2612200019/kai-catat-234-juta-tiket-terjual-jelang-nataru\nhttps://www.satumedia.id/news/37428/tiket-kereta-api-untuk-libur-nataru-terjual-19-juta-bandung-masuk-lima-besar-stasiun-tersibuk/",
                '2026-12-23 08:00:00',
            ],
            [
                'Tarif Kapal Saat Nataru: Pelni Diskon 30 Persen, Merak-Bakauheni Reguler Jadi Rp18.100',
                'Pelni memotong 30 persen tarif dasar kelas ekonomi, sementara ASDP membebaskan tarif jasa kepelabuhanan sehingga tiket penyeberangan lebih murah.',
                'default.svg',
                "PT Pelni memberi diskon 30 persen dari tarif dasar kapal penumpang kelas ekonomi untuk keberangkatan 17 Desember 2026 sampai 10 Januari 2027. Tiket bisa dibeli lewat PELNI Mobile, situs resmi Pelni, atau contact center 162.\n\nUntuk penyeberangan, ASDP membebaskan 100 persen tarif jasa kepelabuhanan pada 22 Desember 2026 sampai 10 Januari 2027. Efeknya, tarif terpadu turun sekitar 21 persen, karena yang dibebaskan hanya satu komponen, sedangkan tarif angkutan dan iuran wajib tetap dibayar.\n\nPada lintasan Merak-Bakauheni, penumpang pejalan kaki kelas reguler membayar Rp18.100 dari tarif normal Rp22.700, dan kelas ekspres Rp44.000 dari Rp84.800. Sepeda motor Rp46.400 (reguler) dan Rp83.616 (ekspres), sedangkan mobil pribadi Golongan IVA Rp431.200 (reguler) dan Rp550.937 (ekspres). Tarif belum termasuk biaya admin, dan pemesanan dilakukan lewat aplikasi Ferizy.\n\nSumber:\nhttps://travel.kompas.com/read/2026/11/13/150300227/diskon-tiket-kapal-merak-bakauheni-nataru-2026-ini-tarif-terbarunya\nhttps://lampung.idntimes.com/news/lampung/diskon-penyeberangan-bakauheni-merak-di-nataru-2026-2027-cek-tarifnya-00-5h6fh-dw7rm7\nhttps://www.akurat.co/riil/915437/kabar-baik-asdp-kasih-diskon-tarif-kapal-saat-libur-nataru",
                '2026-12-22 18:00:00',
            ],
            [
                'Jelang Nataru, Tiket Bus ALS Medan-Jakarta Masih Sekitar Rp700 Ribu',
                'Humas ALS menyebut penumpang belum melonjak dan harga tiket belum naik menjelang libur Natal 2026 dan Tahun Baru 2027.',
                'default.svg',
                "Jumlah penumpang bus Antar Lintas Sumatera (ALS) rute Medan-Jakarta belum melonjak menjelang Nataru 2026/2027. Menurut Humas ALS, Alwi Matondang, peningkatan penumpang mulai terlihat tetapi belum signifikan dibanding hari biasa.\n\nHarga tiket rute Medan-Jakarta masih di kisaran Rp700 ribu dan belum ada kenaikan menjelang libur akhir tahun. Perusahaan juga belum menyiapkan tambahan armada khusus.\n\nBerdasarkan pengalaman tahun-tahun sebelumnya, lonjakan penumpang saat Nataru biasanya didominasi perjalanan dari Jakarta menuju Sumatera.\n\nSumber:\nhttps://www.detik.com/sumut/berita/d-8810298/jelang-nataru-penumpang-bus-medan-jakarta-masih-normal-tiket-rp-700-ribuan",
                '2026-12-23 07:30:00',
            ],
            [
                'Pilihan Bus Medan-Padang Saat Nataru, Tiket Mulai Rp285 Ribu',
                'Tiga pilihan operator bus Medan-Padang untuk libur Nataru 2026/2027, dari kelas eksekutif hingga eksekutif 1+1.',
                'akap-jakarta.webp',
                "Untuk perjalanan Medan-Padang saat libur Nataru 2026/2027, tersedia beberapa pilihan bus dengan harga tiket mulai Rp285 ribu. Kelas eksekutif dijual Rp285 ribu, sedangkan Sutan Class Rp395 ribu. Ada pula layanan eksekutif lain seharga Rp325 ribu.\n\nPO Putra Simas menawarkan bus ukuran medium dengan konfigurasi kursi 1+1 pada kelas eksekutif seharga Rp500 ribu, lebih mahal dibanding pilihan lain karena kursinya lebih lapang.\n\nKarena jarak Medan-Padang cukup jauh, calon penumpang disarankan menyiapkan perjalanan lebih matang dan memesan tiket lebih awal.\n\nSumber:\nhttps://www.jawapos.com/travelling/2612220162/libur-nataru-ini-3-pilihan-bus-medan-padang-beserta-harga-tiket-dan-lokasi-keberangkatan",
                '2026-12-22 14:00:00',
            ],
            [
                'Tarif Bus AKAP di Terminal Patria Blitar Naik Selama Nataru, Waspadai Calo',
                'Kenaikan tarif resmi berlaku 17 Desember 2026 sampai 6 Januari 2027. Tujuan Jawa naik sekitar Rp15 ribu hingga Rp25 ribu per penumpang.',
                'terminal-tamanan.webp',
                "Tarif bus AKAP di Terminal Patria Kota Blitar disesuaikan selama masa angkutan Nataru, berlaku 17 Desember 2026 sampai 6 Januari 2027. Besarannya berbeda sesuai tujuan. Untuk tujuan Pulau Jawa, kenaikannya sekitar Rp15 ribu hingga Rp25 ribu per penumpang, sedangkan tujuan Bali juga mengalami perubahan harga.\n\nPengawas terminal, Bayu Kusumo Nugroho, menyebut kenaikan itu kebijakan resmi dan bukan kenaikan liar. Penumpang diimbau memastikan harga sebelum membayar dan berhati-hati terhadap calo.\n\nSumber:\nhttps://blitarkawentar.jawapos.com/kawentaran/2612210008/tarif-bus-akap-naik-hingga-21-persen-saat-nataru-2026-penumpang-blitar-diminta-waspada-calo",
                '2026-12-21 10:00:00',
            ],
        ];

        $added = 0;
        foreach ($items as $it) {
            $exists = $this->db->table('news')->where('title', $it[0])->countAllResults();
            if ($exists > 0) {
                continue;
            }

            $row = [
                'title'      => $it[0],
                'summary'    => $it[1],
                'content'    => $it[3],
                'status'     => 'terbit',
                'created_at' => $it[4],
                'updated_at' => $it[4],
            ];
            if ($hasImage) {
                $row['image'] = $it[2];
            }

            $this->db->table('news')->insert($row);
            $added++;
        }

        echo "Berita Nataru ditambahkan: {$added}\n";
    }
}