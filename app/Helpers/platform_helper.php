<?php

if (! function_exists('platform_slug')) {
    /**
     * Ubah nama kota jadi slug URL, mis. "Surakarta" -> "solo".
     */
    function platform_slug(?string $city): string
    {
        $city = strtolower(trim((string) $city));
        $alias = ['surakarta' => 'solo'];
        $city = $alias[$city] ?? $city;

        return trim((string) preg_replace('/[^a-z0-9]+/', '-', $city), '-');
    }
}

if (! function_exists('platform_url_for')) {
    /**
     * redBus dibuka langsung ke halaman rute (asal-to-tujuan).
     * Platform lain memakai URL yang sudah disiapkan controller.
     */
    function platform_url_for(array $platform, array $item): string
    {
        $url = (string) ($platform['url'] ?? '#');

        if (strtolower((string) ($platform['label'] ?? '')) !== 'redbus') {
            return $url;
        }

        $origin      = platform_slug($item['origin_city'] ?? '');
        $destination = platform_slug($item['destination_city'] ?? '');

        if ($origin === '' || $destination === '' || $origin === $destination) {
            return $url;
        }

        return 'https://www.redbus.id/en/bus-tickets/' . $origin . '-to-' . $destination;
    }
}