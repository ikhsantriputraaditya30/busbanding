<?php

namespace App\Services;

use Config\Scrape as ScrapeConfig;
use DateTimeImmutable;
use DOMDocument;
use DOMElement;
use DOMXPath;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

/**
 * Scraper halaman rute bus publik Traveloka (id-id).
 *
 * Hanya mengambil halaman yang diizinkan robots.txt, dengan jeda antar
 * request. Hasilnya berupa baris siap-impor untuk ScrapeImporter beserta
 * daftar operator yang ditemukan di halaman.
 */
class TravelokaScraper
{
    protected ScrapeConfig $config;
    protected string $baseUrl;
    protected float $delay;
    protected float $crawlDelay = 0.0;
    protected float $lastRequestAt = 0.0;

    /** @var array<string, RobotsTxt> */
    protected array $robotsByOrigin = [];

    public function __construct(?ScrapeConfig $config = null, ?float $delay = null)
    {
        $this->config  = $config ?? config('Scrape');
        $this->baseUrl = rtrim($this->config->travelokaBaseUrl, '/');
        $this->delay   = max(0.0, $delay ?? (float) $this->config->webRequestDelay);
    }

    public function indexUrl(): string
    {
        return $this->baseUrl . '/' . ltrim($this->config->travelokaIndexPath, '/');
    }

    public function routeUrl(string $slug): string
    {
        return $this->baseUrl . '/id-id/bus-and-shuttle/route/' . strtolower(trim($slug));
    }

    /**
     * @return array{slug: string, origin_slug: string, destination_slug: string, origin: string, destination: string, url: string}
     */
    public function routeEntryFromSlug(string $slug): array
    {
        $slug = strtolower(trim($slug, "/ \t\n\r\0\x0B"));
        if (! preg_match('/^([a-z0-9-]+)\.([a-z0-9-]+)$/', $slug, $matches)) {
            throw new InvalidArgumentException('Slug rute tidak valid: ' . $slug . ' (contoh: jakarta.bandung)');
        }

        return [
            'slug'             => $slug,
            'origin_slug'      => $matches[1],
            'destination_slug' => $matches[2],
            'origin'           => self::cityNameFromSlug($matches[1]),
            'destination'      => self::cityNameFromSlug($matches[2]),
            'url'              => $this->routeUrl($slug),
        ];
    }

    public static function cityNameFromSlug(string $slug): string
    {
        return mb_convert_case(str_replace('-', ' ', strtolower(trim($slug))), MB_CASE_TITLE, 'UTF-8');
    }

    /**
     * Ambil daftar tautan rute dari halaman indeks bus & shuttle.
     *
     * @return array<int, array{slug: string, origin_slug: string, destination_slug: string, origin: string, destination: string, url: string}>
     */
    public function discoverRoutes(int $maxRoutes = 0): array
    {
        $html    = $this->fetch($this->indexUrl());
        $entries = $this->extractRouteEntries($html);

        if ($maxRoutes > 0) {
            $entries = array_slice($entries, 0, $maxRoutes);
        }

        return $entries;
    }

    /**
     * @return array<int, array{slug: string, origin_slug: string, destination_slug: string, origin: string, destination: string, url: string}>
     */
    public function extractRouteEntries(string $html): array
    {
        $xpath   = new DOMXPath($this->loadDom($html));
        $entries = [];

        foreach ($xpath->query('//a[@href]') ?: [] as $anchor) {
            if (! $anchor instanceof DOMElement) {
                continue;
            }
            $href = $anchor->getAttribute('href');
            if (! preg_match('#/id-id/bus-and-shuttle/route/([a-z0-9-]+)\.([a-z0-9-]+)/?(?:[?\#].*)?$#i', $href, $matches)) {
                continue;
            }

            $slug = strtolower($matches[1] . '.' . $matches[2]);
            if (! isset($entries[$slug])) {
                $entries[$slug] = $this->routeEntryFromSlug($slug);
            }
        }

        return array_values($entries);
    }

    /**
     * Scrape beberapa rute sekaligus. Kegagalan satu rute tidak menghentikan
     * rute lain; errornya dikumpulkan di key "errors".
     *
     * @param array<int, array<string, mixed>> $routes
     * @return array{
     *     rows: array<int, array<string, mixed>>,
     *     operators: array<int, string>,
     *     routes: array<int, array<string, mixed>>,
     *     errors: array<int, array{slug: string, url: string, message: string}>
     * }
     */
    public function scrapeRoutes(array $routes, ?callable $onRoute = null): array
    {
        $result    = ['rows' => [], 'operators' => [], 'routes' => [], 'errors' => []];
        $operators = [];

        foreach ($routes as $route) {
            $slug = (string) ($route['slug'] ?? '');
            $url  = (string) ($route['url'] ?? ($slug !== '' ? $this->routeUrl($slug) : ''));

            try {
                if ($url === '') {
                    throw new InvalidArgumentException('Rute tanpa URL/slug.');
                }
                $parsed = $this->parseRoutePage($this->fetch($url), $url);

                foreach ($parsed['operators'] as $name) {
                    $key = mb_strtolower($name);
                    if (! isset($operators[$key])) {
                        $operators[$key] = $name;
                    }
                }

                $result['rows'] = array_merge($result['rows'], $parsed['rows']);
                $result['routes'][] = [
                    'slug'      => $slug,
                    'url'       => $url,
                    'date'      => $parsed['date'],
                    'rows'      => count($parsed['rows']),
                    'operators' => count($parsed['operators']),
                ];

                if ($onRoute !== null) {
                    $onRoute($route, $parsed, null);
                }
            } catch (Throwable $e) {
                $result['errors'][] = [
                    'slug'    => $slug !== '' ? $slug : $url,
                    'url'     => $url,
                    'message' => $e->getMessage(),
                ];

                if ($onRoute !== null) {
                    $onRoute($route, null, $e);
                }
            }
        }

        $result['operators'] = array_values($operators);

        return $result;
    }

    /**
     * Parse satu halaman rute menjadi baris siap-impor + daftar operator.
     *
     * @return array{slug: string, origin: string, destination: string, date: string, rows: array<int, array<string, mixed>>, operators: array<int, string>}
     */
    public function parseRoutePage(string $html, string $url): array
    {
        $slug = $this->slugFromUrl($url);
        $meta = $this->routeEntryFromSlug($slug);
        $dom  = $this->loadDom($html);
        $xpath = new DOMXPath($dom);

        $date = null;
        foreach ($xpath->query('//section[@aria-label="Schedule table"]//div[@role="button"]') ?: [] as $node) {
            $parsedDate = $this->parseScheduleDate($this->cleanText($node->textContent));
            if ($parsedDate !== null) {
                $date = $parsedDate;
                break;
            }
        }
        $date ??= date('Y-m-d');

        $rows    = [];
        $table   = $xpath->query('//section[@aria-label="Schedule table"]//table')->item(0);
        $mapping = ['operator' => 0, 'departure' => 1, 'arrival' => 2, 'boarding' => 3, 'dropoff' => 4, 'price' => 5];
        $headerSeen = false;

        if ($table instanceof DOMElement) {
            foreach ($xpath->query('.//tr', $table) ?: [] as $tr) {
                $cells = $xpath->query('./th|./td', $tr);
                if ($cells === false || $cells->length === 0) {
                    continue;
                }

                $values = [];
                $hasHeaderCell = false;
                foreach ($cells as $cell) {
                    if ($cell instanceof DOMElement && strtolower($cell->nodeName) === 'th') {
                        $hasHeaderCell = true;
                    }
                    $values[] = $this->cleanText($cell->textContent);
                }

                if (! $headerSeen) {
                    $headerSeen = true;
                    if ($hasHeaderCell || str_contains(mb_strtolower($values[0] ?? ''), 'operator')) {
                        $mapping = $this->mapColumns($values) + $mapping;
                        continue;
                    }
                }

                $operator = trim($values[$mapping['operator']] ?? '');
                $depRaw   = $values[$mapping['departure']] ?? '';
                $arrRaw   = $values[$mapping['arrival']] ?? '';
                $priceRaw = trim($values[$mapping['price']] ?? '');

                if ($operator === '' || $depRaw === '' || $arrRaw === '' || ! preg_match('/\d/', $priceRaw)) {
                    continue;
                }

                $departure = $this->parseTime($depRaw);
                $arrival   = $this->parseTime($arrRaw);
                if ($departure === null || $arrival === null) {
                    continue;
                }

                $departureAt = $date . ' ' . $departure['time'];
                $arrivalAt   = (new DateTimeImmutable($date))
                    ->modify('+' . $arrival['day_offset'] . ' days')
                    ->format('Y-m-d') . ' ' . $arrival['time'];

                // Bus malam tanpa penanda "+1 hari" di halaman tetap dihitung tiba besok.
                if (strtotime($arrivalAt) <= strtotime($departureAt)) {
                    $arrivalAt = (new DateTimeImmutable($arrivalAt))->modify('+1 day')->format('Y-m-d H:i:s');
                }

                $minutes  = max(1, (int) round((strtotime($arrivalAt) - strtotime($departureAt)) / 60));
                $duration = $this->formatDuration($minutes);
                $lowerOp  = mb_strtolower($operator);
                $busType  = (str_contains($lowerOp, 'shuttle') || str_contains($lowerOp, 'travel') || str_contains($lowerOp, 'trans'))
                    ? 'Shuttle'
                    : 'Bus AKAP';

                $rows[] = [
                    'operator_name'    => $operator,
                    'origin'           => $meta['origin'],
                    'destination'      => $meta['destination'],
                    'departure_at'     => $departureAt,
                    'arrival_at'       => $arrivalAt,
                    'price'            => $priceRaw,
                    'platform_code'    => 'traveloka',
                    'booking_url'      => $url,
                    'source_url'       => $url,
                    'bus_name'         => $operator,
                    'bus_type'         => $busType,
                    'duration'         => $duration,
                    'boarding_point'   => $values[$mapping['boarding']] ?? null,
                    'drop_point'       => $values[$mapping['dropoff']] ?? null,
                ];
            }
        }

        $operators = [];
        foreach ($xpath->query('//section[@aria-label="Provider partners"]//a[@aria-label]') ?: [] as $anchor) {
            if (! $anchor instanceof DOMElement) {
                continue;
            }
            $name = $this->cleanText($anchor->getAttribute('aria-label'));
            if ($name === '') {
                $name = $this->cleanText($anchor->textContent);
            }
            $key = mb_strtolower($name);
            if ($name !== '' && ! isset($operators[$key])) {
                $operators[$key] = $name;
            }
        }

        return [
            'slug'        => $slug,
            'origin'      => $meta['origin'],
            'destination' => $meta['destination'],
            'date'        => $date,
            'rows'        => $rows,
            'operators'   => array_values($operators),
        ];
    }

    public function parseScheduleDate(string $text): ?string
    {
        $months = [
            'jan' => 1, 'januari' => 1,
            'feb' => 2, 'februari' => 2,
            'mar' => 3, 'maret' => 3,
            'apr' => 4, 'april' => 4,
            'mei' => 5, 'may' => 5,
            'jun' => 6, 'juni' => 6,
            'jul' => 7, 'juli' => 7,
            'agu' => 8, 'ags' => 8, 'agt' => 8, 'agus' => 8, 'agustus' => 8, 'aug' => 8, 'august' => 8,
            'sep' => 9, 'sept' => 9, 'september' => 9,
            'okt' => 10, 'oct' => 10, 'oktober' => 10, 'october' => 10,
            'nov' => 11, 'november' => 11,
            'des' => 12, 'dec' => 12, 'desember' => 12, 'december' => 12,
        ];

        if (! preg_match('/(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/u', $text, $matches)) {
            return null;
        }

        $month = $months[strtolower($matches[2])] ?? null;
        if ($month === null) {
            return null;
        }

        $day = (int) $matches[1];
        if (! checkdate($month, $day, (int) $matches[3])) {
            return null;
        }

        return sprintf('%04d-%02d-%02d', (int) $matches[3], $month, $day);
    }

    /**
     * @return array{time: string, day_offset: int}|null
     */
    public function parseTime(string $text): ?array
    {
        if (! preg_match('/^\s*(\d{1,2})[:.](\d{2})(?:\s*\+\s*(\d+)\s*hari)?/iu', $text, $matches)) {
            return null;
        }

        $hour = (int) $matches[1];
        $min  = (int) $matches[2];
        if ($hour > 23 || $min > 59) {
            return null;
        }

        return [
            'time'       => sprintf('%02d:%02d:00', $hour, $min),
            'day_offset' => isset($matches[3]) ? (int) $matches[3] : 0,
        ];
    }

    public function fetch(string $url): string
    {
        $robots = $this->ensureRobots($url);
        $parts  = parse_url($url);
        $path   = ($parts['path'] ?? '/') . (isset($parts['query']) ? '?' . $parts['query'] : '');
        if (! $robots->isAllowed($path)) {
            throw new RuntimeException('Diblokir oleh robots.txt: ' . $url);
        }

        $response = $this->request($url);
        if ($response['error'] !== null || $response['status'] < 200 || $response['status'] >= 400) {
            $reason = $response['error'] ?? ('HTTP ' . $response['status']);
            throw new RuntimeException('Gagal mengambil ' . $url . ' (' . $reason . ')');
        }

        return $response['body'];
    }

    protected function ensureRobots(string $url): RobotsTxt
    {
        $parts  = parse_url($url);
        $origin = strtolower(($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? ''))
            . (isset($parts['port']) ? ':' . $parts['port'] : '');

        if (isset($this->robotsByOrigin[$origin])) {
            return $this->robotsByOrigin[$origin];
        }

        $response = $this->request($origin . '/robots.txt');
        $content  = ($response['error'] === null && $response['status'] >= 200 && $response['status'] < 400)
            ? $response['body']
            : '';

        $robots = new RobotsTxt($content, $this->config->webUserAgent);
        $this->robotsByOrigin[$origin] = $robots;
        $this->crawlDelay = max($this->crawlDelay, (float) ($robots->crawlDelay() ?? 0.0));

        return $robots;
    }

    /**
     * @return array{body: string, status: int, error: ?string}
     */
    protected function request(string $url): array
    {
        $lastError  = null;
        $lastStatus = 0;
        $attempts   = 2;

        for ($attempt = 1; $attempt <= $attempts; $attempt++) {
            $this->throttle();
            $result        = $this->curlRequest($url);
            $this->lastRequestAt = microtime(true);
            $lastStatus    = $result['status'];
            $lastError     = $result['errno'] !== 0
                ? $result['error']
                : ($result['status'] >= 400 ? 'HTTP ' . $result['status'] : null);

            $shouldRetry = $result['errno'] !== 0 || $result['status'] === 429 || $result['status'] >= 500;
            if (! $shouldRetry) {
                return ['body' => $result['body'], 'status' => $result['status'], 'error' => null];
            }
        }

        return ['body' => '', 'status' => $lastStatus, 'error' => $lastError];
    }

    /**
     * @return array{body: string, status: int, errno: int, error: string}
     */
    protected function curlRequest(string $url): array
    {
        $curl = curl_init($url);
        if ($curl === false) {
            return ['body' => '', 'status' => 0, 'errno' => 1, 'error' => 'Gagal inisialisasi cURL'];
        }

        $timeout = max(5, (int) $this->config->webTimeout);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 3,
            CURLOPT_CONNECTTIMEOUT => min(10, $timeout),
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_USERAGENT      => $this->config->webUserAgent,
            CURLOPT_ENCODING       => '',
            CURLOPT_HTTPHEADER     => [
                'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language: id-ID,id;q=0.9,en;q=0.5',
            ],
        ]);

        $body   = curl_exec($curl);
        $errno  = curl_errno($curl);
        $error  = curl_error($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        curl_close($curl);

        return [
            'body'   => $body === false ? '' : (string) $body,
            'status' => $status,
            'errno'  => $errno,
            'error'  => $error,
        ];
    }

    protected function throttle(): void
    {
        if ($this->lastRequestAt <= 0) {
            return;
        }

        $required = max($this->delay, $this->crawlDelay);
        if ($required <= 0) {
            return;
        }

        $wait = ($this->lastRequestAt + $required) - microtime(true);
        if ($wait > 0) {
            usleep((int) round($wait * 1_000_000));
        }
    }

    protected function loadDom(string $html): DOMDocument
    {
        $previous = libxml_use_internal_errors(true);
        $dom      = new DOMDocument();
        $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $dom;
    }

    /**
     * @return array<string, int>
     */
    protected function mapColumns(array $labels): array
    {
        $map = [];
        foreach ($labels as $index => $label) {
            $label = mb_strtolower($label);
            if (str_contains($label, 'operator')) {
                $map['operator'] ??= $index;
            } elseif (str_contains($label, 'berangkat')) {
                $map['departure'] ??= $index;
            } elseif (str_contains($label, 'tiba')) {
                $map['arrival'] ??= $index;
            } elseif (str_contains($label, 'naik')) {
                $map['boarding'] ??= $index;
            } elseif (str_contains($label, 'turun')) {
                $map['dropoff'] ??= $index;
            } elseif (str_contains($label, 'harga')) {
                $map['price'] ??= $index;
            }
        }

        return $map;
    }

    protected function slugFromUrl(string $url): string
    {
        if (preg_match('#/bus-and-shuttle/route/([a-z0-9-]+\.[a-z0-9-]+)#i', $url, $matches)) {
            return strtolower($matches[1]);
        }

        throw new InvalidArgumentException('URL rute tidak dikenali: ' . $url);
    }

    protected function cleanText(string $text): string
    {
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return trim($text);
    }

    protected function formatDuration(int $minutes): string
    {
        $hours = intdiv($minutes, 60);
        $mins  = $minutes % 60;

        if ($hours > 0) {
            return $hours . ' jam' . ($mins > 0 ? ' ' . $mins . ' menit' : '');
        }

        return $mins . ' menit';
    }
}
