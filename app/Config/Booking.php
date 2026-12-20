<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Pengaturan tautan pemesanan tiket ke platform eksternal.
 */
class Booking extends BaseConfig
{
    /** Base URL Traveloka untuk membangun tautan pencarian rute. */
    public string $travelokaBaseUrl = 'https://www.traveloka.com';

    /**
     * Daftar platform yang ditampilkan di halaman perbandingan.
     * Urutan array menentukan urutan tombol.
     */
    public array $platforms = [
        'redbus' => [
            'label' => 'redBus',
            'url'   => 'https://www.redbus.id/',
            'class' => 'btn-redbus',
        ],
        'traveloka' => [
            'label' => 'Traveloka',
            'url'   => 'https://www.traveloka.com/id-id/bus-and-shuttle',
            'class' => 'btn-traveloka',
        ],
        'tiket' => [
            'label' => 'tiket.com',
            'url'   => 'https://www.tiket.com/bus-travel',
            'class' => 'btn-tiket',
        ],
    ];

    /**
     * Kode lokasi Traveloka per kota (kunci = nama kota huruf kecil).
     * Dipakai untuk membuka halaman pencarian/pemesanan Traveloka langsung
     * pada rute dan tanggal yang dipilih, bukan halaman utama platform.
     *
     * `name` adalah nama lokasi versi Traveloka (mis. Surakarta -> Solo),
     * `slug` dipakai sebagai fallback URL halaman rute Traveloka.
     */
    public array $travelokaLocations = [
        'jakarta'     => ['code' => 'a102813', 'type' => 'CITY_GEO', 'name' => 'Jakarta', 'slug' => 'jakarta'],
        'bandung'     => ['code' => 'a103859', 'type' => 'CITY_GEO', 'name' => 'Bandung', 'slug' => 'bandung'],
        'yogyakarta'  => ['code' => 'a107442', 'type' => 'CITY_GEO', 'name' => 'Yogyakarta', 'slug' => 'yogyakarta'],
        'semarang'    => ['code' => 'a106587', 'type' => 'CITY_GEO', 'name' => 'Semarang', 'slug' => 'semarang'],
        'surabaya'    => ['code' => 'a103570', 'type' => 'CITY_GEO', 'name' => 'Surabaya', 'slug' => 'surabaya'],
        'denpasar'    => ['code' => 'a102747', 'type' => 'CITY_GEO', 'name' => 'Denpasar', 'slug' => 'denpasar'],
        'tangerang'   => ['code' => 'a100330', 'type' => 'CITY_GEO', 'name' => 'Tangerang', 'slug' => 'tangerang'],
        'bekasi'      => ['code' => 'a103896', 'type' => 'CITY_GEO', 'name' => 'Bekasi', 'slug' => 'bekasi'],
        'bogor'       => ['code' => 'a103909', 'type' => 'CITY_GEO', 'name' => 'Bogor', 'slug' => 'bogor'],
        'purwakarta'  => ['code' => 'a104750', 'type' => 'CITY_GEO', 'name' => 'Purwakarta', 'slug' => 'purwakarta'],
        'surakarta'   => ['code' => 'a106469', 'type' => 'CITY_GEO', 'name' => 'Solo', 'slug' => 'solo'],
        'sukabumi'    => ['code' => 'a103916', 'type' => 'CITY_GEO', 'name' => 'Sukabumi', 'slug' => 'sukabumi'],
        'kudus'       => ['code' => 'a106965', 'type' => 'CITY_GEO', 'name' => 'Kudus', 'slug' => 'kudus'],
        'garut'       => ['code' => 'a104524', 'type' => 'CITY_GEO', 'name' => 'Garut', 'slug' => 'garut'],
        'karawang'    => ['code' => 'a104307', 'type' => 'CITY_GEO', 'name' => 'Karawang', 'slug' => 'karawang'],
        'subang'      => ['code' => 'a104594', 'type' => 'CITY_GEO', 'name' => 'Subang', 'slug' => 'subang'],
        'serang'      => ['code' => 'a100344', 'type' => 'CITY_GEO', 'name' => 'Serang', 'slug' => 'serang'],
        'cilegon'     => ['code' => 'a100351', 'type' => 'CITY_GEO', 'name' => 'Cilegon', 'slug' => 'cilegon'],
        'malang'      => ['code' => 'a103760', 'type' => 'CITY_GEO', 'name' => 'Malang', 'slug' => 'malang'],
        'depok'       => ['code' => 'a103988', 'type' => 'CITY_GEO', 'name' => 'Depok', 'slug' => 'depok'],
        'medan'       => ['code' => 'a106161', 'type' => 'CITY_GEO', 'name' => 'Medan', 'slug' => 'medan'],
    ];
}
