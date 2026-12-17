<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Berita bus & perjalanan terkini (14-16 Desember 2026).
 * Ringkasan ditulis ulang dengan menyertakan tautan sumber di akhir isi.
 */
class NewsBeritaTerkiniSeeder extends Seeder
{
    public function run()
    {
        $items = [
            [
                'title'   => 'Nataru 2026: Transportasi Umum Jakarta Tarif Rp1 di Empat Hari Libur',
                'image'   => 'nataru-rp1.jpg',
                'summary' => 'Pemprov DKI menetapkan tarif Rp1 untuk transportasi publik pada 24, 25, 31 Desember 2026 dan 1 Januari 2027, juga bagi warga luar Jakarta.',
                'content' => "Pemprov DKI Jakarta memberlakukan tarif khusus Rp1 untuk seluruh layanan transportasi publik pada 24, 25, dan 31 Desember 2026 serta 1 Januari 2027. Kebijakan ini tidak hanya untuk warga Jakarta, tetapi juga pengunjung dari daerah lain.\n\nSelama libur akhir tahun, wisatawan juga bisa memanfaatkan skema integrasi antarmoda TransJakarta, MRT, dan LRT dengan tarif maksimal Rp10.000 dalam durasi tiga jam. Rencanakan perjalanan lebih awal agar tetap nyaman saat arus Nataru.\n\nSumber: https://www.cnnindonesia.com/gaya-hidup/20261216200348-269-1439733/libur-nataru-bisa-keliling-jakarta-naik-transportasi-umum-cuma-rp1",
                'created_at' => '2026-12-16 20:03:00',
            ],
            [
                'title'   => 'KAI Siapkan 9 Bus untuk 435 Penumpang KA Bogor–Sukabumi',
                'image'   => 'kai-bus.jpg',
                'summary' => 'Longsor di petak Cicurug–Parungkuda mengganggu perjalanan KA Pangrango. KAI mengerahkan sembilan bus sebagai transportasi alternatif bagi 435 pelanggan.',
                'content' => "PT Kereta Api Indonesia mengerahkan sembilan unit bus untuk mengangkut 435 pelanggan KA Pangrango relasi Bogor–Sukabumi yang terdampak longsor di petak jalan Cicurug–Parungkuda.\n\nPelanggan yang mendapat transportasi alternatif terdiri dari 54 penumpang kelas eksekutif dan 381 penumpang kelas ekonomi. KAI juga membatalkan dua perjalanan kereta dan memberikan layanan pemulihan sesuai ketentuan.\n\nBagi perjalanan akhir tahun, selalu cek informasi terbaru jadwal moda transportasi sebelum berangkat.\n\nSumber: https://economy.okezone.com/read/2026/12/16/320/3260293/kai-kerahkan-9-bus-angkut-435-penumpang-ka-bogor-sukabumi",
                'created_at' => '2026-12-16 17:26:00',
            ],
            [
                'title'   => 'BisKita Trans Depok Koridor 2 Mulai Melayani Terminal Depok–Bojongsari',
                'image'   => 'biskita-depok.jpg',
                'summary' => 'Koridor K.02 beroperasi dengan delapan bus utama dan satu cadangan. Headway sekitar 15 menit dan rute terintegrasi di aplikasi MitraDarat.',
                'content' => "BisKita Trans Depok Koridor 2 resmi beroperasi Senin (14/12/2026) menghubungkan Terminal Depok, Terminal Sawangan, hingga kawasan Bojongsari. Dinas Perhubungan Kota Depok menyiapkan delapan bus operasional dan satu unit cadangan.\n\nTarget waktu tunggu antarbus sekitar 15 menit agar penumpang lebih mudah memperkirakan jadwal. Informasi rute dan halte juga sudah terintegrasi dalam aplikasi MitraDarat Kementerian Perhubungan.\n\nSetelah masa uji coba gratis 14–16 Desember, tarif umum ditetapkan Rp6.000, sementara pelajar, lansia, dan penyandang disabilitas dikenakan Rp2.000.\n\nSumber: https://depok.tribunnews.com/news/54068/melintas-tiap-15-menit-ini-titik-pemberhentian-dan-cara-cek-jadwal-biskita-trans-depok-koridor-2\nFoto: ANTARA FOTO/Yulius Satria Wijaya via detik.com",
                'created_at' => '2026-12-16 10:00:00',
            ],
            [
                'title'   => 'DAMRI Buka Trayek Baru Samarinda–Wahau–Kombeng 20 Desember',
                'image'   => 'damri-samarinda.jpg',
                'summary' => 'Bus DAMRI berangkat pukul 08.10 WITA setiap hari dengan tarif Rp200.000. Armada ber-AC dan dilengkapi kursi yang bisa disandarkan.',
                'content' => "Perum DAMRI Cabang Samarinda mulai mengoperasikan trayek Samarinda–Wahau–Kombeng pulang-pergi pada 20 Desember 2026. Layanan berjalan setiap hari dengan keberangkatan pukul 08.10 WITA dari kedua arah.\n\nTarif satu perjalanan Rp200.000. Bus yang digunakan berukuran besar, berpendingin udara, dan dilengkapi kursi bersandar untuk menunjang kenyamanan penumpang.\n\nTrayek baru ini menambah pilihan mobilitas menjelang libur akhir tahun sekaligus memperluas jaringan DAMRI di Kalimantan Timur dan Kalimantan Utara.\n\nSumber: https://prudensi.com/mulai-20-desember-damri-layani-rute-samarinda-wahau-kombeng/",
                'created_at' => '2026-12-15 15:00:00',
            ],
            [
                'title'   => 'Nataru 2026: Arus Bus AKAP ke Jakarta Turun, Terminal Priok Ramai',
                'image'   => 'akap-jakarta.webp',
                'summary' => 'Dishub DKI mencatat jumlah bus masuk Jakarta turun 12,84 persen. Aktivitas Kampung Rambutan turun, sementara Tanjung Priok dan Grogol naik.',
                'content' => "Dinas Perhubungan Provinsi DKI Jakarta mencatat tren penurunan jumlah bus antarkota yang masuk Jakarta menjelang Nataru 2026/2027. Berdasarkan evaluasi dua tahun terakhir, jumlah bus turun 12,84 persen dari 12.294 menjadi 10.715 unit.\n\nPola kepadatan penumpang juga bergeser: aktivitas di Terminal Kampung Rambutan turun 39,57 persen, sementara Terminal Tanjung Priok naik 38,78 persen dan Terminal Grogol naik 16,52 persen.\n\nKementerian Perhubungan memperkirakan 127,78 juta orang melakukan perjalanan secara nasional selama libur Nataru, sehingga pemantauan terminal dan jalan terus diperkuat.\n\nSumber: https://otodriver.com/mobility/bus/2026/ada-tren-penurunan-penumpang-bus-akap-di-jakarta-saat-nataru-adaegahbaru",
                'created_at' => '2026-12-15 12:00:00',
            ],
            [
                'title'   => 'Trans Banjarbakula Catat 2,1 Juta Penumpang Sepanjang 2026',
                'image'   => 'trans-banjarbakula.webp',
                'summary' => 'Penumpang angkutan umum di Kalimantan Selatan naik dari 1,9 juta menjadi 2,1 juta orang, dipicu tarif terintegrasi dan program gratis.',
                'content' => "Dinas Perhubungan Kalimantan Selatan mencatat penumpang Trans Banjarbakula sepanjang 2026 telah melampaui 2,1 juta orang, naik dibandingkan 1,9 juta pada tahun sebelumnya.\n\nKepala Dishub Kalsel Fitri Hernadi menyebutkan peningkatan didorong antusiasme masyarakat, penerapan tarif terintegrasi sejak Oktober, serta program angkutan umum gratis Pemprov Kalsel.\n\nLonjakan pengguna juga terlihat saat program gratis lima hari momentum 5 Rajab Sekumpul, dengan kenaikan lebih dari 5 persen dibanding bulan November.\n\nSumber: https://banjarmasin.tribunnews.com/kalsel/1387711/dishub-kalsel-catat-penumpang-trans-banjarbakula-sepanjang-2026-capai-21-juta-orang\nFoto: RRI.co.id",
                'created_at' => '2026-12-15 09:00:00',
            ],
            [
                'title'   => 'Jelang Nataru, Terminal Tamanan Kediri Catat 31.826 Pergerakan Penumpang',
                'image'   => 'terminal-tamanan.webp',
                'summary' => 'Dalam delapan hari awal Desember, terminal mencatat puluhan ribu penumpang. Ramp check juga menemukan sejumlah komponen bus yang perlu diperbaiki.',
                'content' => "Terminal Tipe A Tamanan Kota Kediri mencatat 31.826 pergerakan penumpang pada 1–8 Desember 2026, terdiri dari 15.030 penumpang datang dan 16.796 berangkat. Puncak aktivitas terjadi pada 6 Desember dengan 6.452 pergerakan.\n\nPengelola terminal menyiapkan layanan, pengamanan, dan antisipasi penumpukan saat puncak arus libur. Pemeriksaan kendaraan atau ramp check pada 8 Desember menemukan sejumlah temuan seperti ban belakang tipis, ketiadaan alat pemadam kebakaran, dan lampu belakang yang tidak berfungsi.\n\nPenumpang tetap disarankan memeriksa kondisi bus dan jadwal sebelum berangkat.\n\nSumber: https://radarkediri.jawapos.com/ekonomi/2612140041/jelang-nataru-penumpang-bus-membludak-kai-tambah-rute-dan-siagakan-ratusan-petugas",
                'created_at' => '2026-12-14 17:33:00',
            ],
        ];

        // Hindari duplikat: perbarui gambar pada berita yang sudah ada.
        $rows = [];

        foreach ($items as $item) {
            $existing = $this->db->table('news')
                ->select('id, image')
                ->where('title', $item['title'])
                ->get()
                ->getRowArray();

            if ($existing) {
                if ($existing['image'] !== $item['image']) {
                    $this->db->table('news')->where('id', $existing['id'])->update([
                        'image'      => $item['image'],
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }
                continue;
            }

            $rows[] = [
                'title'      => $item['title'],
                'summary'    => $item['summary'],
                'image'      => $item['image'],
                'content'    => $item['content'],
                'status'     => 'terbit',
                'created_at' => $item['created_at'],
                'updated_at' => $item['created_at'],
            ];
        }

        if ($rows !== []) {
            $this->db->table('news')->insertBatch($rows);
        }
    }
}
