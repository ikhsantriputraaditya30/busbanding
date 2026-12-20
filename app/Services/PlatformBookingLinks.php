<?php

namespace App\Services;

use Config\Booking as BookingConfig;

/**
 * Menyusun tautan pemesanan tiket per jadwal.
 *
 * Untuk Traveloka, tautan diarahkan ke halaman pencarian rute + tanggal
 * (mis. Jakarta -> Garut) agar pengguna tidak mendarat di halaman utama
 * platform. Jika kode lokasi belum tersedia, dipakai halaman rute Traveloka
 * atau tautan tersimpan yang spesifik.
 */
class PlatformBookingLinks
{
    protected BookingConfig $config;

    public function __construct(?BookingConfig $config = null)
    {
        $this->config = $config ?? config('Booking');
    }

    /**
     * @param array<string, mixed> $schedule    minimal: origin_city, destination_city, departure_time
     * @param array<string, string> $storedLinks platform_code => booking_url
     * @return array<string, array{label: string, url: string, class: string}>
     */
    public function forSchedule(array $schedule, array $storedLinks = []): array
    {
        $origin      = $this->text($schedule['origin_city'] ?? $schedule['origin'] ?? $schedule['origin_name'] ?? '');
        $destination = $this->text($schedule['destination_city'] ?? $schedule['destination'] ?? $schedule['destination_name'] ?? '');
        $departure   = (string) ($schedule['departure_time'] ?? $schedule['departure_at'] ?? '');

        $links = [];

        foreach (($this->config->platforms ?? []) as $code => $platform) {
            $stored = trim((string) ($storedLinks[$code] ?? ''));
            $url    = $code === 'traveloka'
                ? $this->travelokaUrl($origin, $destination, $departure, $stored)
                : $this->storedOrFallback($stored, (string) ($platform['url'] ?? ''));

            if ($url === '') {
                continue;
            }

            $links[$code] = [
                'label' => (string) ($platform['label'] ?? $code),
                'url'   => $url,
                'class' => (string) ($platform['class'] ?? 'btn-book-platform'),
            ];
        }

        return $links;
    }

    protected function travelokaUrl(string $origin, string $destination, string $departure, string $stored): string
    {
        $base       = rtrim($this->config->travelokaBaseUrl, '/');
        $stored     = trim($stored);
        $originLoc  = $this->travelokaLocation($origin);
        $destLoc    = $this->travelokaLocation($destination);
        $hasCodes   = isset($originLoc['code'], $destLoc['code'], $originLoc['type'], $destLoc['type']);
        $isRouteUrl = $stored !== '' && preg_match('#/bus-and-shuttle/route/#i', $stored) === 1;

        // Tautan tersimpan yang benar-benar spesifik (bukan halaman utama atau
        // halaman rute generik) dihormati apa adanya.
        if ($stored !== '' && ! $this->isGenericUrl($stored) && ! $isRouteUrl) {
            return $stored;
        }

        if ($hasCodes) {
            $date = $this->travelokaDate($departure);
            $params = [
                'st'         => $originLoc['code'] . '.' . $destLoc['code'],
                'stt'        => $originLoc['type'] . '.' . $destLoc['type'],
                'stn'        => ($originLoc['name'] ?? $origin) . '.' . ($destLoc['name'] ?? $destination),
                'dt'         => $date . '.null',
                'ps'         => '1',
                'tab'        => 'BUS',
                'pd'         => 'EXTRANET',
                'initialTab' => 'BUS',
                'entry'      => 'BUS',
                'action'     => 'SEARCH_FORM',
            ];

            return $base . '/id-id/bus-and-shuttle/search?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
        }

        if ($isRouteUrl) {
            return $stored;
        }

        if ($origin !== '' && $destination !== '') {
            $originSlug = $originLoc['slug'] ?? $this->slug($origin);
            $destSlug   = $destLoc['slug'] ?? $this->slug($destination);
            if ($originSlug !== '' && $destSlug !== '') {
                return $base . '/id-id/bus-and-shuttle/route/' . $originSlug . '.' . $destSlug;
            }
        }

        return (string) ($this->config->platforms['traveloka']['url'] ?? $base . '/id-id/bus-and-shuttle');
    }

    protected function storedOrFallback(string $stored, string $fallback): string
    {
        if ($stored !== '' && ! $this->isGenericUrl($stored)) {
            return $stored;
        }

        return $fallback;
    }

    protected function travelokaLocation(string $city): array
    {
        $key = $this->cityKey($city);

        return $key !== '' ? ($this->config->travelokaLocations[$key] ?? []) : [];
    }

    protected function travelokaDate(string $departure): string
    {
        $timestamp = $departure !== '' ? strtotime($departure) : false;
        if ($timestamp === false) {
            $timestamp = time();
        }

        return date('d-m-Y', $timestamp);
    }

    protected function isGenericUrl(string $url): bool
    {
        $parts = parse_url($url);
        if ($parts === false || empty($parts['host'])) {
            return true;
        }

        $path = trim((string) ($parts['path'] ?? ''), '/');

        return in_array($path, [
            '',
            'id-id/bus-and-shuttle',
            'id-id/bus-and-shuttle/search',
            'en-id/tiket-bus-travel',
        ], true) && empty($parts['query']);
    }

    protected function cityKey(string $city): string
    {
        $city = strtolower(trim($city));
        $city = preg_replace('/[^a-z0-9]+/', ' ', $city) ?? $city;

        return trim($city);
    }

    protected function slug(string $city): string
    {
        return str_replace(' ', '-', $this->cityKey($city));
    }

    protected function text(mixed $value): string
    {
        $value = trim((string) $value);
        $value = preg_replace('/\s+/u', ' ', $value) ?? $value;

        return $value;
    }
}
