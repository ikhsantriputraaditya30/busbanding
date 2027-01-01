<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Koordinat pusat kota (perkiraan) untuk peta rute bus.
 * Kota yang belum punya kolom lintang/bujur di tabel routes memakai data ini.
 */
class CityCoordinates extends BaseConfig
{
    /** @var array<string, array{0: float, 1: float}> nama kota huruf kecil => [lintang, bujur] */
    public array $cities = [
        'jakarta'     => [-6.2088, 106.8456],
        'bandung'     => [-6.9175, 107.6191],
        'yogyakarta'  => [-7.7956, 110.3695],
        'semarang'    => [-6.9667, 110.4167],
        'surabaya'    => [-7.2575, 112.7521],
        'medan'       => [3.5952, 98.6722],
        'denpasar'    => [-8.6500, 115.2167],
        'tangerang'   => [-6.1783, 106.6319],
        'bekasi'      => [-6.2383, 106.9756],
        'bogor'       => [-6.5971, 106.8060],
        'purwakarta'  => [-6.5569, 107.4433],
        'surakarta'   => [-7.5755, 110.8243],
        'sukabumi'    => [-6.9277, 106.9300],
        'kudus'       => [-6.8048, 110.8405],
        'garut'       => [-7.2148, 107.9020],
        'karawang'    => [-6.3227, 107.3376],
        'subang'      => [-6.5715, 107.7586],
        'serang'      => [-6.1200, 106.1503],
        'cilegon'     => [-6.0027, 106.0114],
        'malang'      => [-7.9666, 112.6326],
        'cikarang'    => [-6.3782, 107.1722],
        'depok'       => [-6.4025, 106.7942],
        'padang'      => [-0.9471, 100.4172],
        'ponorogo'    => [-7.8659, 111.4677],
    ];
}
