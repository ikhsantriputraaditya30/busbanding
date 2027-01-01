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

if (! function_exists('platform_logo')) {
    /**
     * Tampilan logo brand untuk tombol pemesanan (tanpa teks label).
     */
    function platform_logo(string $code, string $label = ''): string
    {
        $files = [
            'redbus'    => 'assets/images/brands/redbus.svg',
            'traveloka' => 'assets/images/brands/traveloka.png',
            'tiket'     => 'assets/images/brands/tiket.svg',
        ];
        $labels = [
            'redbus'    => 'redBus',
            'traveloka' => 'Traveloka',
            'tiket'     => 'tiket.com',
        ];

        $code = strtolower(trim($code));
        if (! isset($files[$code])) {
            return esc($label);
        }

        $name = trim($label) !== '' ? $label : ($labels[$code] ?? $code);

        return '<span class="platform-logo-chip">'
            . '<img src="' . esc(base_url($files[$code]), 'attr') . '" alt="' . esc($name, 'attr') . '" loading="lazy">'
            . '</span>';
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