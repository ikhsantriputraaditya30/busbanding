<?php

namespace App\Controllers;

use Config\Database;

/**
 * Pencarian dari beranda: tampilkan pilihan platform (redBus, Traveloka, tiket.com)
 * untuk rute yang dipilih, plus tautan ke halaman rute RouteMate.
 */
class Cari extends BaseController
{
    public function index()
    {
        $originId = (int) $this->request->getGet('origin_city_id');
        $destId   = (int) $this->request->getGet('destination_city_id');
        $date     = trim((string) $this->request->getGet('departure_date'));

        $compareUrl = site_url('compare') . '?' . http_build_query($this->request->getGet() ?? []);

        if ($originId <= 0 || $destId <= 0) {
            return redirect()->to($compareUrl);
        }

        $db = Database::connect();
        $o  = $db->table('cities')->select('city_name')->where('id', $originId)->get()->getRowArray();
        $d  = $db->table('cities')->select('city_name')->where('id', $destId)->get()->getRowArray();

        if (! $o || ! $d) {
            return redirect()->to($compareUrl);
        }

        $origin = $o['city_name'];
        $dest   = $d['city_name'];
        $slug   = strtolower($origin . '-' . $dest);

        $dt        = \DateTime::createFromFormat('Y-m-d', $date);
        $dateValid = $dt && $dt->format('Y-m-d') === $date;
        $qs        = $dateValid ? '?date=' . $date : '';

        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $mons = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $dateLabel = $dateValid
            ? $days[(int) $dt->format('w')] . ', ' . (int) $dt->format('j') . ' ' . $mons[(int) $dt->format('n') - 1] . ' ' . $dt->format('Y')
            : '';

        $slugify = static fn (string $s): string => trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-');
        $so = $slugify($origin);
        $sd = $slugify($dest);

        $links = [
            'redbus'    => "https://www.redbus.id/tiket-bus/{$so}-ke-{$sd}",
            'traveloka' => "https://www.traveloka.com/id-id/bus-and-shuttle/route/{$so}.{$sd}",
            'tiket'     => "https://www.tiket.com/id-id/bus-travel/rute/{$so}-ke-{$sd}",
        ];
        $ours  = $compareUrl;
        $known = false;

        $catalog = config('RouteCatalog');
        if ($slug === 'jakarta-malang' && class_exists(\Config\JakartaMalang::class)) {
            $links = config('JakartaMalang')->routeLinks;
            $ours  = site_url('jakarta-malang') . $qs;
            $known = true;
        } elseif (isset($catalog->routes[$slug])) {
            $links = $catalog->routes[$slug]['routeLinks'];
            $ours  = site_url('rute-bus/' . $slug) . $qs;
            $known = true;
        }

        return view('cari/index', [
            'title'     => 'Cari ' . $origin . ' - ' . $dest . ' | RouteMate',
            'origin'    => $origin,
            'dest'      => $dest,
            'dateLabel' => $dateLabel,
            'links'     => $links,
            'ours'      => $ours,
            'known'     => $known,
            'loggedIn'  => (bool) session()->get('logged_in'),
        ]);
    }
}