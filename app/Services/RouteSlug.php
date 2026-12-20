<?php

namespace App\Services;

/**
 * Slug URL untuk halaman rute statis.
 *
 * Format: {kota-asal}-{kota-tujuan}-{id-rute}
 * ID disertakan supaya dua kota dengan nama sama (beda provinsi) tetap
 * punya halaman unik, dan slug tidak berubah saat data lain diperbarui.
 */
class RouteSlug
{
    public function make(string $origin, string $destination, int $routeId): string
    {
        $base = trim($this->normalize($origin) . '-' . $this->normalize($destination), '-');

        if ($base === '') {
            $base = 'rute';
        }

        return $base . '-' . $routeId;
    }

    public function idFromSlug(string $slug): ?int
    {
        if (! preg_match('/-([1-9][0-9]*)$/', $slug, $match)) {
            return null;
        }

        return (int) $match[1];
    }

    private function normalize(string $value): string
    {
        $value = trim($value);

        if (function_exists('iconv')) {
            $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
            if ($ascii !== false) {
                $value = $ascii;
            }
        }

        $value = preg_replace('/[^a-zA-Z0-9]+/', '-', $value) ?? '';

        return trim(strtolower($value), '-');
    }
}
