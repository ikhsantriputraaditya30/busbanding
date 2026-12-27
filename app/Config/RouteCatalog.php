<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Katalog rute bus untuk halaman /rute-bus/{slug}.
 * Harga adalah perkiraan dari sumber publik, lokasi peta perkiraan.
 * source: 'platform' = jam dari daftar publik, 'contoh' = jam contoh.
 */
class RouteCatalog extends BaseConfig
{
    public array $terminals = [
        'pulo_gebang'      => ['name' => 'Terminal Pulo Gebang, Jakarta Timur',      'lat' => -6.2110, 'lng' => 106.9500],
        'pondok_pinang'    => ['name' => 'Terminal Pondok Pinang, Jakarta Selatan',  'lat' => -6.2755, 'lng' => 106.7780],
        'grogol'           => ['name' => 'Terminal Grogol, Jakarta Barat',           'lat' => -6.1670, 'lng' => 106.7905],
        'kalideres'        => ['name' => 'Terminal Kalideres, Jakarta Barat',        'lat' => -6.1550, 'lng' => 106.7060],
        'tanjung_priok'    => ['name' => 'Terminal Tanjung Priok, Jakarta Utara',    'lat' => -6.1150, 'lng' => 106.8780],
        'pasar_rebo'       => ['name' => 'Pool Pasar Rebo, Jakarta Timur',           'lat' => -6.3260, 'lng' => 106.8690],
        'lebak_bulus'      => ['name' => 'Lebak Bulus, Jakarta Selatan',             'lat' => -6.2890, 'lng' => 106.7740],
        'kebayoran_lama'   => ['name' => 'Pool Kebayoran Lama, Jakarta Selatan',     'lat' => -6.2430, 'lng' => 106.7830],
        'bungurasih'       => ['name' => 'Terminal Purabaya (Bungurasih), Sidoarjo', 'lat' => -7.3503, 'lng' => 112.7258],
        'surabaya_pool'    => ['name' => 'Pool operator, Surabaya (lokasi perkiraan)', 'lat' => -7.2575, 'lng' => 112.7521],
        'rungkut'          => ['name' => 'Rungkut, Surabaya',                        'lat' => -7.3300, 'lng' => 112.7650],
        'warugunung'       => ['name' => 'Gerbang Tol Warugunung, Sidoarjo',         'lat' => -7.3450, 'lng' => 112.7200],
        'kemayoran'        => ['name' => 'Kemayoran, Jakarta Pusat',                 'lat' => -6.1650, 'lng' => 106.8450],
        'medaeng'          => ['name' => 'Medaeng (Waru), Sidoarjo',                 'lat' => -7.3560, 'lng' => 112.7080],
        'giwangan'         => ['name' => 'Terminal Giwangan, Yogyakarta',            'lat' => -7.8320, 'lng' => 110.3920],
        'jombor'           => ['name' => 'Terminal Jombor, Sleman',                  'lat' => -7.7490, 'lng' => 110.3650],
    ];

    public array $routes = [

        'jakarta-surabaya' => [
            'title'       => 'Bus Jakarta ke Surabaya',
            'origin'      => 'Jakarta',
            'destination' => 'Surabaya',
            'distance_km' => 780,
            'minutes'     => 720,
            'duration'    => '12 jam',
            'waypoints'   => [
                [-6.4146, 107.4593], [-6.7320, 108.5523], [-6.9932, 110.4203],
                [-7.4040, 111.4460], [-7.4726, 112.4338],
            ],
            'routeLinks'  => [
                'redbus'    => 'https://www.redbus.id/tiket-bus/jakarta-ke-surabaya',
                'traveloka' => 'https://www.traveloka.com/id-id/bus-and-shuttle/route/jakarta.surabaya',
                'tiket'     => 'https://www.tiket.com/id-id/bus-travel/rute/jakarta-ke-surabaya',
            ],
            'services'    => [
                ['operator' => 'DAMRI',        'class' => 'Executive', 'depart' => '09:00', 'from' => 'pulo_gebang',   'to' => 'bungurasih',    'minutes' => 660, 'price' => 237600, 'source' => 'platform'],
                ['operator' => 'Gunung Harta', 'class' => 'Executive', 'depart' => '10:00', 'from' => 'lebak_bulus',   'to' => 'surabaya_pool', 'minutes' => 930, 'price' => 410000, 'source' => 'platform'],
                ['operator' => 'DayTrans',     'class' => 'Executive', 'depart' => '10:00', 'from' => 'grogol',        'to' => 'rungkut',       'minutes' => 825, 'price' => 475000, 'source' => 'platform'],
                ['operator' => 'Pandawa 87',   'class' => 'Executive', 'depart' => '11:30', 'from' => 'kalideres',     'to' => 'bungurasih',    'minutes' => 810, 'price' => 490000, 'source' => 'platform'],
                ['operator' => 'Debe Trans',   'class' => 'Executive', 'depart' => '11:35', 'from' => 'pasar_rebo',    'to' => 'warugunung',    'minutes' => 805, 'price' => 400000, 'source' => 'platform'],
                ['operator' => 'Harapan Jaya', 'class' => 'Executive', 'depart' => '14:00', 'from' => 'kalideres',     'to' => 'bungurasih',    'minutes' => 720, 'price' => 232000, 'source' => 'platform'],
                ['operator' => 'Tiara Mas',    'class' => 'Executive', 'depart' => '15:30', 'from' => 'kalideres',     'to' => 'bungurasih',    'minutes' => 776, 'price' => 342000, 'source' => 'platform'],
                ['operator' => 'Mawar',        'class' => 'Executive', 'depart' => '16:30', 'from' => 'kalideres',     'to' => 'bungurasih',    'minutes' => 776, 'price' => 305000, 'source' => 'platform'],
                ['operator' => '27 Trans',     'class' => 'Executive', 'depart' => '05:45', 'from' => 'pasar_rebo',    'to' => 'surabaya_pool', 'minutes' => 630, 'price' => 375000, 'source' => 'platform'],
                ['operator' => 'Handoyo',      'class' => 'Executive', 'depart' => '17:00', 'from' => 'pondok_pinang', 'to' => 'surabaya_pool', 'minutes' => 780, 'price' => 235000, 'source' => 'contoh'],
                ['operator' => 'Sinar Jaya',   'class' => 'Executive', 'depart' => '16:00', 'from' => 'tanjung_priok', 'to' => 'bungurasih',    'minutes' => 780, 'price' => 320000, 'source' => 'contoh'],
                ['operator' => 'Agra Mas',     'class' => 'Sleeper',   'depart' => '17:00', 'from' => 'pulo_gebang',   'to' => 'bungurasih',    'minutes' => 780, 'price' => 450000, 'source' => 'contoh'],
                ['operator' => 'MTrans',       'class' => 'Executive', 'depart' => '08:30', 'from' => 'pasar_rebo',    'to' => 'surabaya_pool', 'minutes' => 720, 'price' => 420000, 'source' => 'contoh'],
                ['operator' => 'Pahala Kencana', 'class' => 'Executive', 'depart' => '15:00', 'from' => 'kalideres',   'to' => 'bungurasih',    'minutes' => 780, 'price' => 300000, 'source' => 'contoh'],
                ['operator' => 'Rosalia Indah',  'class' => 'First Class Double Decker', 'depart' => '08:00', 'from' => 'kalideres',    'to' => 'bungurasih', 'minutes' => 840, 'price' => 600000, 'source' => 'platform'],
                ['operator' => 'Rosalia Indah',  'class' => 'First Class Double Decker', 'depart' => '12:30', 'from' => 'kalideres',    'to' => 'bungurasih', 'minutes' => 840, 'price' => 600000, 'source' => 'platform'],
                ['operator' => 'Sinar Jaya',     'class' => 'Sleeper',                   'depart' => '07:00', 'from' => 'pulo_gebang',  'to' => 'bungurasih', 'minutes' => 780, 'price' => 575000, 'source' => 'platform'],
                ['operator' => 'Mutiara Express','class' => 'Sleeper',                   'depart' => '20:00', 'from' => 'kemayoran',    'to' => 'medaeng',    'minutes' => 840, 'price' => 475000, 'source' => 'contoh'],
                ['operator' => 'Juragan 99',     'class' => 'Sleeper',                   'depart' => '19:00', 'from' => 'pulo_gebang',  'to' => 'bungurasih', 'minutes' => 840, 'price' => 550000, 'source' => 'contoh'],
                ['operator' => 'Haryanto',       'class' => 'Executive',                 'depart' => '15:30', 'from' => 'pulo_gebang',  'to' => 'bungurasih', 'minutes' => 780, 'price' => 270000, 'source' => 'contoh'],
            ],
        ],

        'jakarta-yogyakarta' => [
            'title'       => 'Bus Jakarta ke Yogyakarta',
            'origin'      => 'Jakarta',
            'destination' => 'Yogyakarta',
            'distance_km' => 560,
            'minutes'     => 600,
            'duration'    => '10 jam',
            'waypoints'   => [
                [-6.4146, 107.4593], [-6.7320, 108.5523], [-6.8800, 109.1250],
                [-6.9932, 110.4203], [-7.5560, 110.8300],
            ],
            'routeLinks'  => [
                'redbus'    => 'https://www.redbus.id/tiket-bus/jakarta-ke-yogyakarta',
                'traveloka' => 'https://www.traveloka.com/id-id/bus-and-shuttle/route/jakarta.yogyakarta',
                'tiket'     => 'https://www.tiket.com/id-id/bus-travel/rute/jakarta-ke-yogyakarta',
            ],
            'services'    => [
                ['operator' => 'Safari Dharma Raya', 'class' => 'Executive',      'depart' => '07:00', 'from' => 'kebayoran_lama', 'to' => 'jombor',   'minutes' => 560, 'price' => 190000, 'source' => 'platform'],
                ['operator' => 'U Trans', 'class' => 'Executive', 'depart' => '07:10', 'from' => 'pulo_gebang', 'to' => 'jombor', 'minutes' => 570, 'price' => 300000, 'source' => 'platform', 'platforms' => ['redbus', 'traveloka', 'app'], 'note' => 'Titik naik: Terminal Poris, BSD, Gading Serpong, Terminal Grogol, Tanjung Priok, Pulo Gebang, Bekasi Timur, Cikarang. Dijual lewat Traveloka, redBus, dan aplikasi U Trans.'],
                ['operator' => 'U Trans', 'class' => 'Double Decker', 'depart' => '17:30', 'from' => 'grogol', 'to' => 'jombor', 'minutes' => 480, 'price' => 330000, 'source' => 'contoh', 'platforms' => ['redbus', 'traveloka', 'app'], 'note' => 'Titik naik: Terminal Poris, BSD, Gading Serpong, Terminal Grogol, Tanjung Priok, Pulo Gebang, Bekasi Timur, Cikarang. Dijual lewat Traveloka, redBus, dan aplikasi U Trans.'],
                ['operator' => 'BRAVE',              'class' => 'Executive',      'depart' => '07:20', 'from' => 'pulo_gebang',    'to' => 'giwangan', 'minutes' => 595, 'price' => 280000, 'source' => 'platform'],
                ['operator' => 'Adibuzz',            'class' => 'Executive',      'depart' => '07:30', 'from' => 'pulo_gebang',    'to' => 'jombor',   'minutes' => 600, 'price' => 230000, 'source' => 'contoh'],
                ['operator' => 'PO Santoso',         'class' => 'Patas',          'depart' => '14:00', 'from' => 'kalideres',      'to' => 'jombor',   'minutes' => 900, 'price' => 164000, 'source' => 'platform'],
                ['operator' => 'Handoyo',            'class' => 'Eksekutif',      'depart' => '15:00', 'from' => 'lebak_bulus',    'to' => 'jombor',   'minutes' => 570, 'price' => 236000, 'source' => 'platform'],
                ['operator' => 'Gunung Harta',       'class' => 'VIP',            'depart' => '15:30', 'from' => 'lebak_bulus',    'to' => 'giwangan', 'minutes' => 810, 'price' => 170000, 'source' => 'platform'],
                ['operator' => 'Pahala Kencana',     'class' => 'VIP',            'depart' => '15:55', 'from' => 'kalideres',      'to' => 'jombor',   'minutes' => 745, 'price' => 150000, 'source' => 'platform'],
                ['operator' => 'Sumber Alam',        'class' => 'Eksekutif',      'depart' => '18:25', 'from' => 'pondok_pinang',  'to' => 'giwangan', 'minutes' => 755, 'price' => 174000, 'source' => 'platform'],
                ['operator' => 'Transtar',           'class' => 'Executive Legrest', 'depart' => '18:25', 'from' => 'grogol',      'to' => 'giwangan', 'minutes' => 635, 'price' => 207000, 'source' => 'platform'],
                ['operator' => 'Royal Kencana',      'class' => 'Shuttle',        'depart' => '18:15', 'from' => 'grogol',         'to' => 'jombor',   'minutes' => 600, 'price' => 315000, 'source' => 'platform'],
                ['operator' => 'DAMRI',              'class' => 'Bisnis AC',      'depart' => '19:00', 'from' => 'pulo_gebang',    'to' => 'giwangan', 'minutes' => 870, 'price' => 207000, 'source' => 'platform'],
            ],
        ],
    ];

    public array $moreTerminals = [
        'kampung_rambutan' => ['name' => 'Terminal Kampung Rambutan, Jakarta Timur', 'lat' => -6.3100, 'lng' => 106.8830],
        'anak_air'         => ['name' => 'Terminal Anak Air, Padang',                'lat' => -0.8900, 'lng' => 100.3700],
        'padang_pool'      => ['name' => 'Pool operator, Padang (lokasi perkiraan)', 'lat' => -0.9492, 'lng' => 100.3543],
    ];

    public array $moreRoutes = [
        'jakarta-padang' => [
            'title'       => 'Bus Jakarta ke Padang',
            'origin'      => 'Jakarta',
            'destination' => 'Padang',
            'distance_km' => 1300,
            'minutes'     => 2160,
            'duration'    => '36 jam',
            'waypoints'   => [
                [-5.9300, 106.0100], [-5.8700, 105.7500], [-5.4300, 105.2600],
                [-2.9760, 104.7750], [-1.6100, 103.6100], [-0.7900, 100.6500],
            ],
            'routeLinks'  => [
                'redbus'    => 'https://www.redbus.id/tiket-bus/jakarta-ke-padang',
                'traveloka' => 'https://www.traveloka.com/id-id/bus-and-shuttle/route/jakarta.padang',
                'tiket'     => 'https://www.tiket.com/id-id/bus-travel/rute/jakarta-ke-padang',
            ],
            'services'    => [
                ['operator' => 'ANS',                   'class' => 'Executive',       'depart' => '08:30', 'from' => 'kampung_rambutan', 'to' => 'padang_pool', 'minutes' => 2160, 'price' => 650000, 'source' => 'platform'],
                ['operator' => 'ANS',                   'class' => 'Executive',       'depart' => '11:00', 'from' => 'kampung_rambutan', 'to' => 'padang_pool', 'minutes' => 2160, 'price' => 650000, 'source' => 'platform'],
                ['operator' => 'NPM',                   'class' => 'Executive',       'depart' => '10:00', 'from' => 'pulo_gebang',      'to' => 'padang_pool', 'minutes' => 2195, 'price' => 500000, 'source' => 'platform'],
                ['operator' => 'NPM',                   'class' => 'Sutan Class',     'depart' => '08:30', 'from' => 'pulo_gebang',      'to' => 'padang_pool', 'minutes' => 2195, 'price' => 675000, 'source' => 'platform'],
                ['operator' => 'Palala',                'class' => 'Super Executive', 'depart' => '09:10', 'from' => 'pondok_pinang',    'to' => 'anak_air',    'minutes' => 1980, 'price' => 710000, 'source' => 'platform'],
                ['operator' => 'Sembodo',               'class' => 'Executive',       'depart' => '08:00', 'from' => 'pulo_gebang',      'to' => 'padang_pool', 'minutes' => 2160, 'price' => 785000, 'source' => 'platform'],
                ['operator' => 'MPM',                   'class' => 'Executive',       'depart' => '08:30', 'from' => 'pulo_gebang',      'to' => 'anak_air',    'minutes' => 2100, 'price' => 643750, 'source' => 'platform'],
                ['operator' => 'Transport Express Jaya','class' => 'Executive',       'depart' => '09:20', 'from' => 'kalideres',        'to' => 'anak_air',    'minutes' => 2100, 'price' => 490000, 'source' => 'platform'],
                ['operator' => 'Tunas Antarnusa Muda',  'class' => 'Executive',       'depart' => '07:05', 'from' => 'pulo_gebang',      'to' => 'anak_air',    'minutes' => 2100, 'price' => 728000, 'source' => 'platform'],
                ['operator' => 'Gumarang Jaya',         'class' => 'Executive',       'depart' => '10:30', 'from' => 'pulo_gebang',      'to' => 'anak_air',    'minutes' => 2160, 'price' => 675000, 'source' => 'contoh'],
                ['operator' => 'Al Hijrah',             'class' => 'Executive',       'depart' => '10:00', 'from' => 'pulo_gebang',      'to' => 'anak_air',    'minutes' => 2160, 'price' => 600000, 'source' => 'contoh'],
            ],
        ],
    ];

    public array $extraTerminals = [
        'cibinong'      => ['name' => 'Pool Gunung Harta Cibinong, Bogor',         'lat' => -6.4817, 'lng' => 106.8540],
        'pluit'         => ['name' => 'Pool Pluit, Jakarta Utara',                  'lat' => -6.1270, 'lng' => 106.7900],
        'seloaji'       => ['name' => 'Terminal Seloaji, Ponorogo',                 'lat' => -7.8650, 'lng' => 111.4700],
        'ponorogo_pool' => ['name' => 'Pool operator, Ponorogo (lokasi perkiraan)', 'lat' => -7.8714, 'lng' => 111.4624],
        'mengwi'        => ['name' => 'Terminal Mengwi, Badung, Bali',              'lat' => -8.5694, 'lng' => 115.1695],
        'ubung'         => ['name' => 'Terminal Ubung, Denpasar',                   'lat' => -8.6230, 'lng' => 115.2000],
        'denpasar_pool' => ['name' => 'Pool operator, Denpasar (lokasi perkiraan)', 'lat' => -8.6500, 'lng' => 115.2167],
    ];

    public array $extraRoutes = [

        'jakarta-ponorogo' => [
            'title'       => 'Bus Jakarta ke Ponorogo',
            'origin'      => 'Jakarta',
            'destination' => 'Ponorogo',
            'distance_km' => 600,
            'minutes'     => 600,
            'duration'    => '10 jam',
            'waypoints'   => [
                [-6.4146, 107.4593], [-6.7320, 108.5523], [-6.9932, 110.4203],
                [-7.5560, 110.8300], [-7.6300, 111.5230],
            ],
            'routeLinks'  => [
                'redbus'    => 'https://www.redbus.id/tiket-bus/jakarta-ke-ponorogo',
                'traveloka' => 'https://www.traveloka.com/id-id/bus-and-shuttle/to/ponorogo',
                'tiket'     => 'https://www.tiket.com/id-id/bus-travel/rute/jakarta-ke-ponorogo',
            ],
            'services'    => [
                ['operator' => 'Harapan Jaya',  'class' => 'Executive', 'depart' => '07:00', 'from' => 'pasar_rebo',    'to' => 'seloaji',       'minutes' => 540, 'price' => 335000, 'source' => 'platform'],
                ['operator' => 'Harapan Jaya',  'class' => 'VIP',       'depart' => '07:30', 'from' => 'pasar_rebo',    'to' => 'seloaji',       'minutes' => 540, 'price' => 285000, 'source' => 'platform'],
                ['operator' => 'Harapan Jaya',  'class' => 'VIP',       'depart' => '15:00', 'from' => 'pasar_rebo',    'to' => 'seloaji',       'minutes' => 540, 'price' => 285000, 'source' => 'platform'],
                ['operator' => 'Gunung Harta',  'class' => 'Executive', 'depart' => '06:00', 'from' => 'cibinong',      'to' => 'ponorogo_pool', 'minutes' => 780, 'price' => 270000, 'source' => 'platform'],
                ['operator' => 'Garuda Mas',    'class' => 'Executive', 'depart' => '14:00', 'from' => 'kalideres',     'to' => 'seloaji',       'minutes' => 870, 'price' => 220000, 'source' => 'platform'],
                ['operator' => 'Kramat Djati',  'class' => 'Executive', 'depart' => '15:00', 'from' => 'pondok_pinang', 'to' => 'seloaji',       'minutes' => 870, 'price' => 260000, 'source' => 'platform'],
                ['operator' => 'Pahala Kencana','class' => 'Executive', 'depart' => '14:25', 'from' => 'pulo_gebang',   'to' => 'seloaji',       'minutes' => 600, 'price' => 190000, 'source' => 'platform'],
                ['operator' => 'Haryanto',      'class' => 'Executive', 'depart' => '17:00', 'from' => 'pluit',         'to' => 'seloaji',       'minutes' => 570, 'price' => 315000, 'source' => 'platform'],
                ['operator' => 'Agra Mas',      'class' => 'Executive', 'depart' => '05:00', 'from' => 'pulo_gebang',   'to' => 'seloaji',       'minutes' => 495, 'price' => 250000, 'source' => 'contoh'],
                ['operator' => 'Mayora Trans',  'class' => 'Executive', 'depart' => '17:00', 'from' => 'lebak_bulus',   'to' => 'seloaji',       'minutes' => 600, 'price' => 305000, 'source' => 'contoh'],
                ['operator' => 'Rosalia Indah', 'class' => 'Executive', 'depart' => '15:30', 'from' => 'pulo_gebang',   'to' => 'seloaji',       'minutes' => 600, 'price' => 330000, 'source' => 'contoh'],
                ['operator' => 'Sinar Jaya',    'class' => 'Executive', 'depart' => '16:00', 'from' => 'tanjung_priok', 'to' => 'seloaji',       'minutes' => 630, 'price' => 300000, 'source' => 'contoh'],
            ],
        ],

        'jakarta-denpasar' => [
            'title'       => 'Bus Jakarta ke Bali (Denpasar)',
            'origin'      => 'Jakarta',
            'destination' => 'Denpasar',
            'distance_km' => 1150,
            'minutes'     => 1560,
            'duration'    => '26 jam',
            'waypoints'   => [
                [-6.4146, 107.4593], [-6.7320, 108.5523], [-6.9932, 110.4203],
                [-7.2575, 112.7521], [-7.7500, 113.2200], [-8.1500, 114.3700], [-8.1700, 114.4400],
            ],
            'routeLinks'  => [
                'redbus'    => 'https://www.redbus.id/tiket-bus/jakarta-ke-denpasar',
                'traveloka' => 'https://www.traveloka.com/id-id/bus-and-shuttle/route/jakarta.denpasar',
                'tiket'     => 'https://www.tiket.com/id-id/bus-travel/rute/jakarta-ke-denpasar',
            ],
            'services'    => [
                ['operator' => 'Kramat Djati',   'class' => 'Executive', 'depart' => '11:00', 'from' => 'pondok_pinang',    'to' => 'mengwi',        'minutes' => 1620, 'price' => 575000, 'source' => 'platform'],
                ['operator' => 'Sinar Jaya',     'class' => 'Executive', 'depart' => '10:30', 'from' => 'kampung_rambutan', 'to' => 'ubung',         'minutes' => 1405, 'price' => 630000, 'source' => 'platform'],
                ['operator' => 'Gunung Harta',   'class' => 'Executive', 'depart' => '10:30', 'from' => 'pasar_rebo',       'to' => 'denpasar_pool', 'minutes' => 1560, 'price' => 610000, 'source' => 'platform'],
                ['operator' => 'Madu Kismo',     'class' => 'Executive', 'depart' => '11:30', 'from' => 'kampung_rambutan', 'to' => 'denpasar_pool', 'minutes' => 1655, 'price' => 560000, 'source' => 'platform'],
                ['operator' => 'Pahala Kencana', 'class' => 'Executive', 'depart' => '14:00', 'from' => 'pasar_rebo',       'to' => 'mengwi',        'minutes' => 1560, 'price' => 560000, 'source' => 'platform'],
                ['operator' => 'Wafaa Holiday',  'class' => 'Executive', 'depart' => '13:15', 'from' => 'pulo_gebang',      'to' => 'mengwi',        'minutes' => 1470, 'price' => 545000, 'source' => 'platform'],
                ['operator' => 'Tiara Mas',      'class' => 'Executive', 'depart' => '18:00', 'from' => 'pulo_gebang',      'to' => 'mengwi',        'minutes' => 1470, 'price' => 560000, 'source' => 'platform'],
                ['operator' => 'Lorena',         'class' => 'Executive', 'depart' => '13:30', 'from' => 'pulo_gebang',      'to' => 'mengwi',        'minutes' => 1500, 'price' => 665000, 'source' => 'platform'],
                ['operator' => 'Nusa Bali',      'class' => 'Executive', 'depart' => '14:30', 'from' => 'pulo_gebang',      'to' => 'mengwi',        'minutes' => 1500, 'price' => 580000, 'source' => 'contoh'],
                ['operator' => 'Sari Indah',     'class' => 'Executive', 'depart' => '19:30', 'from' => 'pulo_gebang',      'to' => 'mengwi',        'minutes' => 1500, 'price' => 480000, 'source' => 'contoh'],
            ],
        ],
    ];

    public function __construct()
    {
        parent::__construct();
        $this->terminals = array_merge($this->terminals, $this->moreTerminals, $this->extraTerminals);
        $this->routes    = array_merge($this->routes, $this->moreRoutes, $this->extraRoutes);
    }

    public function busName(array $svc): string
    {
        return $svc['operator'] . ' ' . $svc['class'] . ' ' . $svc['depart'];
    }

    /** Link operator hasil pengecekan, dibaca dari writable/*.json bila ada. */
    public function discovered(string $operator, string $code): ?string
    {
        foreach (['bus_links.json', 'jakarta_malang_links.json'] as $name) {
            $file = WRITEPATH . $name;
            if (! is_file($file)) {
                continue;
            }
            $data = json_decode((string) file_get_contents($file), true);
            if (is_array($data) && isset($data[$operator][$code])) {
                return (string) $data[$operator][$code];
            }
        }

        return null;
    }

    public function urlFor(array $svc, string $code, array $route): string
    {
        return $svc['links'][$code]
            ?? $this->discovered($svc['operator'], $code)
            ?? $route['routeLinks'][$code];
    }
}