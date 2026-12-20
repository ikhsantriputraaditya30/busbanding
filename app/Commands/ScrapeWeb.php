<?php

namespace App\Commands;

use App\Services\ScrapeImporter;
use App\Services\TravelokaScraper;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Scrape as ScrapeConfig;
use Throwable;

/**
 * Scrape rute/jadwal/operator langsung dari halaman web sumber, simpan hasil
 * mentah ke writable/scrape/, lalu impor lewat ScrapeImporter.
 *
 * Contoh:
 *   php spark scrape:web --dry-run
 *   php spark scrape:web --routes=jakarta.bandung,jakarta.yogyakarta --delay=2
 *   php spark scrape:web --max-routes=10 --source=traveloka
 */
class ScrapeWeb extends BaseCommand
{
    protected $group       = 'Scraping';
    protected $name        = 'scrape:web';
    protected $usage       = 'scrape:web [--source=traveloka] [--routes=slug1,slug2] [--max-routes=N] [--delay=detik] [--dry-run] [--no-operators] [--output=path]';
    protected $description = 'Scrape rute, jadwal, harga, dan operator bus dari situs web sumber lalu impor ke database.';

    protected $options = [
        '--source'       => 'Sumber web yang didukung: traveloka. Default: traveloka.',
        '--routes'       => 'Daftar slug rute dipisah koma, mis. jakarta.bandung,jakarta.yogyakarta. Boleh juga URL halaman rute.',
        '--max-routes'   => 'Batas jumlah rute dari halaman indeks. 0 = semua. Default mengikuti Config\\Scrape::$webMaxRoutes.',
        '--delay'        => 'Jeda antar request HTTP dalam detik. Default mengikuti Config\\Scrape::$webRequestDelay.',
        '--dry-run'      => 'Ambil dan validasi data tanpa menulis ke tabel produksi (tetap mencatat scrape_runs).',
        '--no-operators' => 'Lewati impor katalog operator (hanya impor jadwal).',
        '--output'       => 'Path file JSON hasil scraping. Default: writable/scrape/traveloka-<waktu>.json.',
    ];

    public function run(array $params)
    {
        /** @var ScrapeConfig $config */
        $config  = config('Scrape');
        $source  = strtolower(trim($this->optionValue('source', 'traveloka')));
        $dryRun  = $this->flag('dry-run');
        $noOps   = $this->flag('no-operators');

        if ($source !== 'traveloka') {
            CLI::error('Sumber web belum didukung: ' . $source . '. Pilihan: traveloka.');

            return 1;
        }

        $delay     = max(0.0, (float) $this->optionValue('delay', (string) $config->webRequestDelay));
        $maxRoutes = max(0, (int) $this->optionValue('max-routes', (string) $config->webMaxRoutes));

        $scraper = new TravelokaScraper($config, $delay);

        try {
            $routes = $this->resolveRoutes($scraper, $this->optionValue('routes', ''), $maxRoutes);
        } catch (Throwable $e) {
            CLI::error('Gagal menentukan daftar rute: ' . $e->getMessage());

            return 1;
        }

        if ($routes === []) {
            CLI::error('Tidak ada rute yang bisa di-scrape.');

            return 1;
        }

        CLI::write(sprintf(
            'Scrape web sumber=%s, %d rute, jeda=%.1fs, mode=%s',
            $source,
            count($routes),
            $delay,
            $dryRun ? 'dry-run' : 'live'
        ), 'yellow');
        CLI::newLine();

        $index   = 0;
        $total   = count($routes);
        $result  = $scraper->scrapeRoutes($routes, static function (array $route, ?array $parsed, ?Throwable $error) use (&$index, $total): void {
            $index++;
            $label = $route['slug'] ?? $route['url'] ?? '?';
            if ($error !== null) {
                CLI::write(sprintf('[%d/%d] %s: GAGAL (%s)', $index, $total, $label, $error->getMessage()), 'red');

                return;
            }

            CLI::write(sprintf(
                '[%d/%d] %s: %d jadwal, %d operator (tanggal %s)',
                $index,
                $total,
                $label,
                count($parsed['rows'] ?? []),
                count($parsed['operators'] ?? []),
                $parsed['date'] ?? '-'
            ));
        });

        $outPath  = $this->resolveOutputPath($this->optionValue('output', ''));
        $payload  = [
            'meta' => [
                'source'            => $source,
                'generated_at'      => date('c'),
                'base_url'          => $config->travelokaBaseUrl,
                'routes_requested'  => $total,
                'routes_scraped'    => count($result['routes']),
                'rows_collected'    => count($result['rows']),
                'operators_found'   => count($result['operators']),
                'route_errors'      => $result['errors'],
            ],
            'operators' => $result['operators'],
            'routes'    => $result['routes'],
            'rows'      => $result['rows'],
        ];

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            CLI::error('Gagal mengubah hasil scraping menjadi JSON.');

            return 1;
        }

        $dir = dirname($outPath);
        if (! is_dir($dir) && ! mkdir($dir, 0775, true) && ! is_dir($dir)) {
            CLI::error('Tidak bisa membuat folder output: ' . $dir);

            return 1;
        }
        if (file_put_contents($outPath, $json) === false) {
            CLI::error('Gagal menulis file hasil scraping: ' . $outPath);

            return 1;
        }

        CLI::newLine();
        CLI::write('File hasil scraping: ' . $outPath);
        CLI::newLine();

        if ($result['rows'] === []) {
            CLI::write('Tidak ada jadwal yang berhasil diambil.', 'yellow');
        } else {
            $importer = new ScrapeImporter();
            $stats    = $importer->import($result['rows'], [
                'source'    => $source,
                'limit'     => 0,
                'dryRun'    => $dryRun,
                'inputFile' => $outPath,
            ]);

            $createdLabel = $dryRun ? 'Akan dibuat' : 'Dibuat';
            $updatedLabel = $dryRun ? 'Akan diubah' : 'Diubah';

            $lines = [
                ['Baris dibaca', $stats['found']],
                ['Valid', $stats['valid']],
                ['Tidak valid', $stats['invalid']],
                [$dryRun ? 'Akan diproses' : 'Diproses', $dryRun ? $stats['valid'] : $stats['processed']],
                ['Gagal', $stats['failed']],
                [$createdLabel, $dryRun ? $stats['would_create'] : $stats['created']],
                [$updatedLabel, $dryRun ? $stats['would_update'] : $stats['updated']],
            ];

            foreach ($lines as [$label, $value]) {
                CLI::write(str_pad($label, 18) . ': ' . $value);
            }

            if (! $dryRun) {
                CLI::newLine();
                CLI::write('Rincian entitas:');
                foreach ($stats['entities'] as $entity => $count) {
                    CLI::write('  ' . str_pad($entity, 10) . ': ' . $count);
                }
            }

            if ($stats['errors'] !== []) {
                CLI::newLine();
                CLI::write('Contoh masalah (maks. 10):', 'yellow');
                foreach (array_slice($stats['errors'], 0, 10) as $error) {
                    CLI::write('  Baris ' . $error['row'] . ': ' . $error['message'], 'red');
                }
            }
        }

        if (! $noOps && $result['operators'] !== []) {
            $importer      = $importer ?? new ScrapeImporter();
            $operatorStats = $importer->importOperators($result['operators'], [
                'source'    => $source,
                'dryRun'    => $dryRun,
                'inputFile' => $outPath,
            ]);

            CLI::newLine();
            CLI::write('Katalog operator:');
            CLI::write('  ' . str_pad('Ditemukan', 16) . ': ' . $operatorStats['found']);
            CLI::write('  ' . str_pad($dryRun ? 'Akan dibuat' : 'Baru dibuat', 16) . ': '
                . ($dryRun ? $operatorStats['would_create'] : $operatorStats['created']));
            CLI::write('  ' . str_pad('Sudah ada', 16) . ': ' . $operatorStats['existing']);
        }

        if ($result['errors'] !== []) {
            CLI::newLine();
            CLI::write(sprintf('%d rute gagal di-scrape.', count($result['errors'])), 'yellow');
        }

        CLI::newLine();
        $success = count($result['routes']) > 0;
        CLI::write($success ? 'Selesai. Log ada di writable/logs/' : 'Selesai tanpa rute yang berhasil.', $success ? 'green' : 'red');

        return $success ? 0 : 1;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function resolveRoutes(TravelokaScraper $scraper, string $routeOption, int $maxRoutes): array
    {
        $routeOption = trim($routeOption);

        if ($routeOption !== '') {
            $routes = [];
            foreach (explode(',', $routeOption) as $part) {
                $part = trim($part);
                if ($part === '') {
                    continue;
                }

                if (preg_match('#/route/([a-z0-9-]+\.[a-z0-9-]+)#i', $part, $matches)) {
                    $slug = strtolower($matches[1]);
                } else {
                    $slug = strtolower(trim($part, "/ \t\n\r\0\x0B"));
                }

                try {
                    $entry = $scraper->routeEntryFromSlug($slug);
                } catch (Throwable $e) {
                    CLI::write('Lewati rute tidak valid "' . $part . '": ' . $e->getMessage(), 'yellow');
                    continue;
                }
                $routes[$entry['slug']] = $entry;
            }

            return array_values($routes);
        }

        CLI::write('Mengambil daftar rute dari halaman indeks...', 'yellow');
        $routes = $scraper->discoverRoutes($maxRoutes);
        CLI::write(sprintf('Ditemukan %d rute dari indeks.', count($routes)));

        return $routes;
    }

    protected function resolveOutputPath(string $option): string
    {
        $option = trim($option);
        if ($option === '') {
            return WRITEPATH . 'scrape' . DIRECTORY_SEPARATOR . 'traveloka-' . date('Ymd-His') . '.json';
        }

        if (str_starts_with($option, DIRECTORY_SEPARATOR) || preg_match('/^[A-Za-z]:[\\\\\/]/', $option)) {
            return $option;
        }

        return ROOTPATH . ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $option), DIRECTORY_SEPARATOR);
    }

    protected function flag(string $name): bool
    {
        $value = CLI::getOption($name);
        if ($value !== null) {
            if (is_string($value) && in_array(strtolower($value), ['0', 'false', 'no', 'off'], true)) {
                return false;
            }

            return true;
        }

        foreach (CLI::getOptions() as $key => $val) {
            if ($key === $name) {
                return true;
            }
            if (is_string($key) && str_starts_with($key, $name . '=')) {
                return ! in_array(strtolower(substr($key, strlen($name) + 1)), ['0', 'false', 'no', 'off'], true);
            }
        }

        return false;
    }

    protected function optionValue(string $name, string $default): string
    {
        $value = CLI::getOption($name);
        if (is_string($value) && $value !== '') {
            return $value;
        }
        if (is_numeric($value)) {
            return (string) $value;
        }

        foreach (CLI::getOptions() as $key => $val) {
            if (is_string($key) && str_starts_with($key, $name . '=')) {
                return substr($key, strlen($name) + 1);
            }
        }

        return $default;
    }
}
