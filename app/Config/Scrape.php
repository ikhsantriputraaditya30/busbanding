<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Pengaturan pipeline scraping rute.
 * Tambahkan alias kota baru di sini bila sumber data memakai ejaan berbeda.
 */
class Scrape extends BaseConfig
{
    /** Kode sumber default bila opsi --source tidak diisi. */
    public string $defaultSource = 'manual';

    /** Platform booking default bila tidak ada kolom platform di data. */
    public string $defaultPlatform = 'manual';

    public string $defaultCurrency = 'IDR';

    /** Dipakai hanya bila kota baru tidak punya provinsi di peta alias. */
    public string $defaultProvince = '-';

    public string $defaultBusType = 'Bus AKAP';

    /** total_seats wajib di tabel buses; nilai untuk bus tanpa data kursi. */
    public int $defaultSeats = 40;

    /** Jadwal lebih dari N hari ke depan dianggap tidak wajar. */
    public int $maxAdvanceDays = 365;

    /** User-Agent untuk scraper web. Cantumkan identitas/kontak bila perlu. */
    public string $webUserAgent = 'RouteMateBot/1.0 (+https://localhost/bandingbus; scraper rute bus)';

    /** Jeda antar request ke situs sumber (detik) agar tidak membebani server. */
    public float $webRequestDelay = 2.0;

    /** Batas jumlah rute yang diambil per eksekusi scrape:web. 0 = semua. */
    public int $webMaxRoutes = 20;

    /** Timeout request HTTP (detik). */
    public int $webTimeout = 30;

    /** Halaman indeks rute bus Traveloka (tautan rute diambil dari sini). */
    public string $travelokaIndexPath = '/id-id/bus-and-shuttle';

    /** Base URL situs sumber web. */
    public string $travelokaBaseUrl = 'https://www.traveloka.com';

    /**
     * Alias nama operator (huruf kecil, spasi dirapikan) => nama kanonik.
     * Mencegah duplikat seperti "Harapan Jaya" dan "PO Harapan Jaya".
     */
    public array $operatorAliases = [
        'harapan jaya'  => 'PO Harapan Jaya',
        'rosalia indah' => 'PO Rosalia Indah',
        'ztrans'        => 'Z TRANS',
        'z trans'       => 'Z TRANS',
    ];

    /**
     * Kunci = bentuk kota sudah dinormalisasi (huruf kecil, tanpa tanda baca).
     * Nilai = nama kanonik dan provinsi yang dipakai di tabel cities.
     */
    public array $aliases = [
        'ambon'              => ['name' => 'Ambon', 'province' => 'Maluku'],
        'balikpapan'         => ['name' => 'Balikpapan', 'province' => 'Kalimantan Timur'],
        'bandar lampung'     => ['name' => 'Bandar Lampung', 'province' => 'Lampung'],
        'bandung'            => ['name' => 'Bandung', 'province' => 'Jawa Barat'],
        'banjarmasin'        => ['name' => 'Banjarmasin', 'province' => 'Kalimantan Selatan'],
        'bekasi'             => ['name' => 'Bekasi', 'province' => 'Jawa Barat'],
        'bogor'              => ['name' => 'Bogor', 'province' => 'Jawa Barat'],
        'cianjur'            => ['name' => 'Cianjur', 'province' => 'Jawa Barat'],
        'cikarang'           => ['name' => 'Cikarang', 'province' => 'Jawa Barat'],
        'cilegon'            => ['name' => 'Cilegon', 'province' => 'Banten'],
        'cirebon'            => ['name' => 'Cirebon', 'province' => 'Jawa Barat'],
        'denpasar'           => ['name' => 'Denpasar', 'province' => 'Bali'],
        'depok'              => ['name' => 'Depok', 'province' => 'Jawa Barat'],
        'dk jakarta'         => ['name' => 'Jakarta', 'province' => 'DKI Jakarta'],
        'dki jakarta'        => ['name' => 'Jakarta', 'province' => 'DKI Jakarta'],
        'garut'              => ['name' => 'Garut', 'province' => 'Jawa Barat'],
        'jakarta'            => ['name' => 'Jakarta', 'province' => 'DKI Jakarta'],
        'jatinangor'         => ['name' => 'Jatinangor', 'province' => 'Jawa Barat'],
        'jayapura'           => ['name' => 'Jayapura', 'province' => 'Papua'],
        'jepara'             => ['name' => 'Jepara', 'province' => 'Jawa Tengah'],
        'jogja'              => ['name' => 'Yogyakarta', 'province' => 'DI Yogyakarta'],
        'karawang'           => ['name' => 'Karawang', 'province' => 'Jawa Barat'],
        'kediri'             => ['name' => 'Kediri', 'province' => 'Jawa Timur'],
        'kudus'              => ['name' => 'Kudus', 'province' => 'Jawa Tengah'],
        'kuningan'           => ['name' => 'Kuningan', 'province' => 'Jawa Barat'],
        'lampung'            => ['name' => 'Bandar Lampung', 'province' => 'Lampung'],
        'magelang'           => ['name' => 'Magelang', 'province' => 'Jawa Tengah'],
        'makassar'           => ['name' => 'Makassar', 'province' => 'Sulawesi Selatan'],
        'malang'             => ['name' => 'Malang', 'province' => 'Jawa Timur'],
        'manado'             => ['name' => 'Manado', 'province' => 'Sulawesi Utara'],
        'medan'              => ['name' => 'Medan', 'province' => 'Sumatera Utara'],
        'merak'              => ['name' => 'Merak', 'province' => 'Banten'],
        'padang'             => ['name' => 'Padang', 'province' => 'Sumatera Barat'],
        'palembang'          => ['name' => 'Palembang', 'province' => 'Sumatera Selatan'],
        'pekanbaru'          => ['name' => 'Pekanbaru', 'province' => 'Riau'],
        'purwakarta'         => ['name' => 'Purwakarta', 'province' => 'Jawa Barat'],
        'purworejo'          => ['name' => 'Purworejo', 'province' => 'Jawa Tengah'],
        'salatiga'           => ['name' => 'Salatiga', 'province' => 'Jawa Tengah'],
        'samarinda'          => ['name' => 'Samarinda', 'province' => 'Kalimantan Timur'],
        'semarang'           => ['name' => 'Semarang', 'province' => 'Jawa Tengah'],
        'serang'             => ['name' => 'Serang', 'province' => 'Banten'],
        'solo'               => ['name' => 'Surakarta', 'province' => 'Jawa Tengah'],
        'subang'             => ['name' => 'Subang', 'province' => 'Jawa Barat'],
        'sukabumi'           => ['name' => 'Sukabumi', 'province' => 'Jawa Barat'],
        'sumedang'           => ['name' => 'Sumedang', 'province' => 'Jawa Barat'],
        'surabaya'           => ['name' => 'Surabaya', 'province' => 'Jawa Timur'],
        'surakarta'          => ['name' => 'Surakarta', 'province' => 'Jawa Tengah'],
        'tangerang'          => ['name' => 'Tangerang', 'province' => 'Banten'],
        'tangerang selatan'  => ['name' => 'Tangerang Selatan', 'province' => 'Banten'],
        'tasikmalaya'        => ['name' => 'Tasikmalaya', 'province' => 'Jawa Barat'],
        'tegal'              => ['name' => 'Tegal', 'province' => 'Jawa Tengah'],
        'temanggung'         => ['name' => 'Temanggung', 'province' => 'Jawa Tengah'],
        'ujung pandang'      => ['name' => 'Makassar', 'province' => 'Sulawesi Selatan'],
        'wonosobo'           => ['name' => 'Wonosobo', 'province' => 'Jawa Tengah'],
        'yogyakarta'         => ['name' => 'Yogyakarta', 'province' => 'DI Yogyakarta'],
    ];
}
