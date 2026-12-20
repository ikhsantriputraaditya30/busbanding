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

    /**
     * Kunci = bentuk kota sudah dinormalisasi (huruf kecil, tanpa tanda baca).
     * Nilai = nama kanonik dan provinsi yang dipakai di tabel cities.
     */
    public array $aliases = [
        'jakarta'         => ['name' => 'Jakarta', 'province' => 'DKI Jakarta'],
        'dk jakarta'      => ['name' => 'Jakarta', 'province' => 'DKI Jakarta'],
        'dki jakarta'     => ['name' => 'Jakarta', 'province' => 'DKI Jakarta'],
        'bandung'         => ['name' => 'Bandung', 'province' => 'Jawa Barat'],
        'yogyakarta'      => ['name' => 'Yogyakarta', 'province' => 'DI Yogyakarta'],
        'jogja'           => ['name' => 'Yogyakarta', 'province' => 'DI Yogyakarta'],
        'semarang'        => ['name' => 'Semarang', 'province' => 'Jawa Tengah'],
        'surabaya'        => ['name' => 'Surabaya', 'province' => 'Jawa Timur'],
        'medan'           => ['name' => 'Medan', 'province' => ''],
        'malang'          => ['name' => 'Malang', 'province' => 'Jawa Timur'],
        'solo'            => ['name' => 'Surakarta', 'province' => 'Jawa Tengah'],
        'surakarta'       => ['name' => 'Surakarta', 'province' => 'Jawa Tengah'],
        'cirebon'         => ['name' => 'Cirebon', 'province' => 'Jawa Barat'],
        'depok'           => ['name' => 'Depok', 'province' => 'Jawa Barat'],
        'bogor'           => ['name' => 'Bogor', 'province' => 'Jawa Barat'],
        'bekasi'          => ['name' => 'Bekasi', 'province' => 'Jawa Barat'],
        'tangerang'       => ['name' => 'Tangerang', 'province' => 'Banten'],
        'bandar lampung'  => ['name' => 'Bandar Lampung', 'province' => 'Lampung'],
        'lampung'         => ['name' => 'Bandar Lampung', 'province' => 'Lampung'],
        'palembang'       => ['name' => 'Palembang', 'province' => 'Sumatera Selatan'],
        'pekanbaru'       => ['name' => 'Pekanbaru', 'province' => 'Riau'],
        'padang'          => ['name' => 'Padang', 'province' => 'Sumatera Barat'],
        'makassar'        => ['name' => 'Makassar', 'province' => 'Sulawesi Selatan'],
        'ujung pandang'   => ['name' => 'Makassar', 'province' => 'Sulawesi Selatan'],
        'samarinda'       => ['name' => 'Samarinda', 'province' => 'Kalimantan Timur'],
        'balikpapan'      => ['name' => 'Balikpapan', 'province' => 'Kalimantan Timur'],
        'banjarmasin'     => ['name' => 'Banjarmasin', 'province' => 'Kalimantan Selatan'],
        'manado'          => ['name' => 'Manado', 'province' => 'Sulawesi Utara'],
        'denpasar'        => ['name' => 'Denpasar', 'province' => 'Bali'],
        'ambon'           => ['name' => 'Ambon', 'province' => 'Maluku'],
        'jayapura'        => ['name' => 'Jayapura', 'province' => 'Papua'],
        'kediri'          => ['name' => 'Kediri', 'province' => 'Jawa Timur'],
    ];
}
