<?php

namespace App\Controllers;

use App\Services\RouteSlug;
use Config\Database;

/**
 * Sitemap dinamis: mengikuti rute dan berita yang ada di database.
 * URL: /sitemap.xml
 */
class Sitemap extends BaseController
{
    public function index()
    {
        $db      = Database::connect();
        $slugs   = new RouteSlug();
        $esc     = static fn (string $value): string => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $entries = [];

        $add = static function (string $path, ?string $lastmod, string $changefreq, string $priority) use (&$entries, $esc): void {
            $entries[] = [
                'loc'        => $esc(site_url($path)),
                'lastmod'    => $lastmod === null || $lastmod === '' ? null : substr($lastmod, 0, 10),
                'changefreq' => $changefreq,
                'priority'   => $priority,
            ];
        };

        $add('', date('Y-m-d H:i:s'), 'daily', '1.0');
        $add('rute', date('Y-m-d H:i:s'), 'daily', '0.9');
        $add('fitur', date('Y-m-d H:i:s'), 'monthly', '0.7');
        $add('berita', date('Y-m-d H:i:s'), 'daily', '0.8');

        $news = $db->table('news')
            ->select('id, updated_at, created_at')
            ->where('status', 'terbit')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($news as $item) {
            $add('berita/' . $item['id'], $item['updated_at'] ?: $item['created_at'], 'weekly', '0.6');
        }

        $routes = $db->table('routes r')
            ->select('r.id, a.city_name AS origin, b.city_name AS destination,
                r.updated_at, r.created_at, MAX(s.scraped_at) AS scraped_at')
            ->join('cities a', 'a.id = r.origin_city_id')
            ->join('cities b', 'b.id = r.destination_city_id')
            ->join('schedules s', 's.route_id = r.id', 'left')
            ->groupBy('r.id, a.city_name, b.city_name, r.updated_at, r.created_at')
            ->orderBy('r.id', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($routes as $route) {
            $slug = $slugs->make($route['origin'], $route['destination'], (int) $route['id']);

            $lastmod = $route['updated_at'] ?: $route['created_at'];
            if ($route['scraped_at'] !== null && ($lastmod === null || $route['scraped_at'] > $lastmod)) {
                $lastmod = $route['scraped_at'];
            }

            $add('rute/' . $slug, $lastmod, 'weekly', '0.7');
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($entries as $entry) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . $entry['loc'] . "</loc>\n";
            if ($entry['lastmod'] !== null) {
                $xml .= '    <lastmod>' . $entry['lastmod'] . "</lastmod>\n";
            }
            $xml .= '    <changefreq>' . $entry['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $entry['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>' . "\n";

        return service('response')
            ->setStatusCode(200)
            ->setHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->setHeader('Cache-Control', 'public, max-age=3600')
            ->setBody($xml);
    }

    /**
     * robots.txt dinamis supaya tautan Sitemap memakai domain produksi
     * yang sesuai dengan baseURL (tanpa perlu edit manual saat deploy).
     */
    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /logout',
            'Disallow: /compare',
            '',
            'Sitemap: ' . site_url('sitemap.xml'),
        ];

        return service('response')
            ->setStatusCode(200)
            ->setHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->setBody(implode("\n", $lines) . "\n");
    }
}
