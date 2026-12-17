<?php

namespace App\Commands;

use App\Services\ScrapeImporter;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

/**
 * Cara pakai:
 *   php spark scrape:routes writable/scrape/routes.json --source partner-a --dry-run
 *   php spark scrape:routes writable/scrape/routes.csv --source partner-a --limit 100
 */
class ScrapeRoutes extends BaseCommand
{
    protected $group       = 'Scraping';
    protected $name        = 'scrape:routes';
    protected $usage       = 'scrape:routes [input] [--source=nama] [--limit=N] [--dry-run]';
    protected $description = 'Import data rute/jadwal hasil scraping lewat tabel staging, normalisasi, lalu upsert idempoten.';

    protected $arguments = [
        'input' => 'Path file .json, .jsonl, atau .csv berisi data hasil scraping.',
    ];

    protected $options = [
        '--source'  => 'Kode sumber data (contoh: partner-a). Default: manual.',
        '--limit'   => 'Batasi jumlah baris yang diproses. 0 = semua.',
        '--dry-run' => 'Validasi dan hitung perubahan tanpa menulis ke database.',
    ];

    public function run(array $params)
    {
        $input = $params[0] ?? null;
        if (! is_string($input) || $input === '') {
            CLI::error('Path file input wajib diisi. Contoh: php spark scrape:routes writable/scrape/routes.json');

            return 1;
        }

        $path = str_starts_with($input, DIRECTORY_SEPARATOR) || preg_match('/^[A-Za-z]:[\\\\\/]/', $input)
            ? $input
            : ROOTPATH . ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $input), DIRECTORY_SEPARATOR);

        if (! is_file($path)) {
            CLI::error('File tidak ditemukan: ' . $path);

            return 1;
        }

        try {
            $rows = $this->readRows($path);
        } catch (Throwable $e) {
            CLI::error('Gagal membaca input: ' . $e->getMessage());

            return 1;
        }

        if ($rows === []) {
            CLI::error('Tidak ada baris data di file input.');

            return 1;
        }

        $dryRun = CLI::getOption('dry-run') !== null;
        $source = $this->optionValue('source', 'manual');
        $limit  = (int) $this->optionValue('limit', '0');

        CLI::write(sprintf(
            'Memproses %d baris dari %s (sumber: %s, mode: %s)',
            count($rows),
            basename($path),
            $source,
            $dryRun ? 'dry-run' : 'live'
        ), 'yellow');
        CLI::newLine();

        $importer = new ScrapeImporter();
        $stats    = $importer->import($rows, [
            'source'    => $source,
            'limit'     => $limit,
            'dryRun'    => $dryRun,
            'inputFile' => $path,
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

        CLI::newLine();
        CLI::write('Selesai. Log ada di writable/logs/', 'green');

        return 0;
    }

    /**
     * CLI CI4 membaca opsi sebagai "--source nama", tapi ini juga menerima
     * bentuk "--source=nama" agar lebih akrab.
     */
    protected function optionValue(string $name, string $default): string
    {
        $value = CLI::getOption($name);
        if (is_string($value)) {
            return $value;
        }

        foreach (CLI::getOptions() as $key => $val) {
            if (is_string($key) && str_starts_with($key, $name . '=')) {
                return substr($key, strlen($name) + 1);
            }
        }

        return $default;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function readRows(string $path): array
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        if ($ext === 'json') {
            $raw = file_get_contents($path);
            if ($raw === false) {
                throw new RuntimeException('Gagal membaca file.');
            }
            $decoded = json_decode($raw, true);
            if (! is_array($decoded)) {
                throw new RuntimeException('JSON tidak valid.');
            }
            // Terima format [ {...}, ... ], {"rows": [...]}, atau {"data": [...]}
            if (isset($decoded['rows']) && is_array($decoded['rows'])) {
                $decoded = $decoded['rows'];
            } elseif (isset($decoded['data']) && is_array($decoded['data'])) {
                $decoded = $decoded['data'];
            }

            return array_values(array_filter($decoded, 'is_array'));
        }

        if ($ext === 'jsonl') {
            $rows = [];
            foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
                $decoded = json_decode($line, true);
                if (is_array($decoded)) {
                    $rows[] = $decoded;
                }
            }

            return $rows;
        }

        if ($ext === 'csv') {
            $handle = fopen($path, 'r');
            if ($handle === false) {
                throw new RuntimeException('Gagal membuka CSV.');
            }

            $headers = fgetcsv($handle);
            if ($headers === false) {
                fclose($handle);
                throw new RuntimeException('CSV tidak punya header.');
            }
            $headers = array_map(
                static fn ($h) => trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $h)),
                $headers
            );

            $rows = [];
            while (($line = fgetcsv($handle)) !== false) {
                if (count($line) === 1 && trim((string) $line[0]) === '') {
                    continue;
                }
                $row = [];
                foreach ($headers as $i => $header) {
                    if ($header !== '') {
                        $row[$header] = $line[$i] ?? null;
                    }
                }
                $rows[] = $row;
            }
            fclose($handle);

            return $rows;
        }

        throw new RuntimeException('Format tidak didukung. Gunakan .json, .jsonl, atau .csv.');
    }
}
