<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Data demo rute Jakarta-Malang. Harga adalah perkiraan dari sumber publik,
 * lokasi peta perkiraan. Dipakai oleh seeder dan halaman /jakarta-malang.
 */
class JakartaMalang extends BaseConfig
{
    public array $terminals = [
        'pulo_gebang'      => ['name' => 'Terminal Pulo Gebang, Jakarta Timur',      'lat' => -6.2110, 'lng' => 106.9500],
        'pondok_pinang'    => ['name' => 'Terminal Pondok Pinang, Jakarta Selatan',  'lat' => -6.2755, 'lng' => 106.7780],
        'grogol'           => ['name' => 'Terminal Grogol, Jakarta Barat',           'lat' => -6.1670, 'lng' => 106.7905],
        'kampung_rambutan' => ['name' => 'Terminal Kampung Rambutan, Jakarta Timur', 'lat' => -6.3100, 'lng' => 106.8830],
        'pasar_rebo'       => ['name' => 'Pool Pasar Rebo, Jakarta Timur',           'lat' => -6.3260, 'lng' => 106.8690],
        'lebak_bulus'      => ['name' => 'Lebak Bulus, Jakarta Selatan',             'lat' => -6.2890, 'lng' => 106.7740],
        'jakarta_pool'     => ['name' => 'Pool operator, Jakarta (lokasi perkiraan)', 'lat' => -6.2088, 'lng' => 106.8456],
        'arjosari'         => ['name' => 'Terminal Arjosari, Malang',                'lat' => -7.9370, 'lng' => 112.6590],
        'lawang'           => ['name' => 'Terminal Lawang, Malang',                  'lat' => -7.8340, 'lng' => 112.6950],
        'lowokwaru'        => ['name' => 'Lowokwaru, Malang',                        'lat' => -7.9440, 'lng' => 112.6140],
        'malang_pool'      => ['name' => 'Pool operator, Malang (lokasi perkiraan)', 'lat' => -7.9797, 'lng' => 112.6304],
    ];

    /** Titik-titik ilustrasi jalur Trans-Jawa (bukan rute jalan sebenarnya). */
    public array $waypoints = [
        [-6.4146, 107.4593], [-6.7320, 108.5523], [-6.9932, 110.4203],
        [-7.4040, 111.4460], [-7.4726, 112.4338], [-7.6510, 112.6860],
    ];

    /** Halaman rute Jakarta-Malang di tiap platform. */
    public array $routeLinks = [
        'redbus'    => 'https://www.redbus.id/tiket-bus/jakarta-ke-malang',
        'traveloka' => 'https://www.traveloka.com/id-id/bus-and-shuttle/route/jakarta.malang',
        'tiket'     => 'https://www.tiket.com/id-id/bus-travel/rute/jakarta-ke-malang',
    ];

    /**
     * source: 'platform' = jam dari daftar publik platform, 'contoh' = jam contoh.
     * links: halaman operator di platform (bila ada), selain itu pakai routeLinks.
     */
    public array $services = [
        ['operator' => '27 Trans',      'class' => 'President Class',        'depart' => '06:30', 'from' => 'pasar_rebo',       'to' => 'lawang',      'minutes' => 840, 'price' => 479000, 'source' => 'platform', 'links' => ['tiket' => 'https://www.tiket.com/bus-travel/po/27-trans']],
        ['operator' => '27 Trans',      'class' => 'President Class',        'depart' => '07:00', 'from' => 'kampung_rambutan', 'to' => 'lowokwaru',   'minutes' => 780, 'price' => 479000, 'source' => 'platform', 'links' => ['tiket' => 'https://www.tiket.com/bus-travel/po/27-trans']],
        ['operator' => 'Juragan 99',    'class' => 'Sleeper',                'depart' => '08:30', 'from' => 'jakarta_pool',     'to' => 'malang_pool', 'minutes' => 840, 'price' => 616000, 'source' => 'platform'],
        ['operator' => 'Sinar Jaya',    'class' => 'Suite Class',            'depart' => '07:50', 'from' => 'pulo_gebang',      'to' => 'arjosari',    'minutes' => 780, 'price' => 538000, 'source' => 'platform'],
        ['operator' => 'Harapan Jaya',  'class' => 'Sleeper',                'depart' => '18:00', 'from' => 'grogol',           'to' => 'arjosari',    'minutes' => 840, 'price' => 470000, 'source' => 'platform'],
        ['operator' => 'Handoyo',       'class' => 'VIP',                    'depart' => '14:30', 'from' => 'lebak_bulus',      'to' => 'malang_pool', 'minutes' => 930, 'price' => 330000, 'source' => 'platform'],
        ['operator' => 'Kramat Djati',  'class' => 'Executive',              'depart' => '14:00', 'from' => 'pulo_gebang',      'to' => 'malang_pool', 'minutes' => 840, 'price' => 360000, 'source' => 'platform'],
        ['operator' => 'DAMRI',         'class' => 'Executive',              'depart' => '08:00', 'from' => 'pulo_gebang',      'to' => 'arjosari',    'minutes' => 720, 'price' => 390000, 'source' => 'platform', 'links' => ['redbus' => 'https://www.redbus.id/en/bus-online/damri-jakarta-to-malang']],
        ['operator' => 'Agra Mas',      'class' => 'Executive',              'depart' => '14:30', 'from' => 'pulo_gebang',      'to' => 'arjosari',    'minutes' => 795, 'price' => 550000, 'source' => 'platform'],
        ['operator' => 'Cititrans',     'class' => 'Executive',              'depart' => '06:50', 'from' => 'pulo_gebang',      'to' => 'arjosari',    'minutes' => 790, 'price' => 305000, 'source' => 'platform'],
        ['operator' => 'Rosalia Indah', 'class' => 'First Class Double Decker', 'depart' => '16:00', 'from' => 'pulo_gebang',   'to' => 'arjosari',    'minutes' => 840, 'price' => 510000, 'source' => 'contoh'],
        ['operator' => 'Gunung Harta',  'class' => 'Super Executive',        'depart' => '15:00', 'from' => 'pondok_pinang',    'to' => 'lawang',      'minutes' => 840, 'price' => 450000, 'source' => 'contoh'],
        ['operator' => 'Medali Mas',    'class' => 'VIP',                    'depart' => '15:00', 'from' => 'pulo_gebang',      'to' => 'arjosari',    'minutes' => 840, 'price' => 320000, 'source' => 'contoh'],
        ['operator' => 'Tiara Mas',     'class' => 'Executive Plus',         'depart' => '15:30', 'from' => 'pulo_gebang',      'to' => 'arjosari',    'minutes' => 840, 'price' => 357000, 'source' => 'contoh'],
        ['operator' => 'Semeru Trans',  'class' => 'Executive',              'depart' => '17:00', 'from' => 'pondok_pinang',    'to' => 'arjosari',    'minutes' => 840, 'price' => 550000, 'source' => 'contoh', 'links' => ['redbus' => 'https://www.redbus.id/en/bus-online/semeru-trans-jakarta-to-malang']],
    ];

    public function discovered(string $operator, string $code): ?string
    {
        $file = WRITEPATH . 'jakarta_malang_links.json';
        if (! is_file($file)) {
            return null;
        }
        $data = json_decode((string) file_get_contents($file), true);

        return is_array($data) ? ($data[$operator][$code] ?? null) : null;
    }

    public function busName(array $svc): string
    {
        return $svc['operator'] . ' ' . $svc['class'] . ' ' . $svc['depart'];
    }
}