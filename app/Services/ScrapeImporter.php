<?php

namespace App\Services;

use Config\Scrape as ScrapeConfig;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use DateTimeImmutable;
use InvalidArgumentException;
use Throwable;

/**
 * Menyerap data hasil scraping ke tabel staging, lalu menormalisasi dan
 * melakukan upsert dengan kunci alami. Aman dijalankan berulang (idempoten).
 */
class ScrapeImporter
{
    protected BaseConnection $db;
    protected ScrapeConfig $config;
    protected bool $dryRun = false;
    protected ?int $runId = null;
    protected array $stats = [];

    public function __construct(?BaseConnection $db = null, ?ScrapeConfig $config = null)
    {
        $this->db     = $db ?? Database::connect();
        $this->config = $config ?? config('Scrape');
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     */
    public function import(array $rows, array $options = []): array
    {
        $source    = (string) ($options['source'] ?? $this->config->defaultSource);
        $this->dryRun = (bool) ($options['dryRun'] ?? false);

        $limit = (int) ($options['limit'] ?? 0);
        if ($limit > 0) {
            $rows = array_slice($rows, 0, $limit);
        }

        $this->stats = [
            'found'        => count($rows),
            'valid'        => 0,
            'invalid'      => 0,
            'processed'    => 0,
            'failed'       => 0,
            'would_create' => 0,
            'would_update' => 0,
            'created'      => 0,
            'updated'      => 0,
            'entities'     => ['city' => 0, 'operator' => 0, 'bus' => 0, 'route' => 0, 'schedule' => 0, 'link' => 0],
            'errors'       => [],
        ];

        $this->runId = $this->startRun($source, $options['inputFile'] ?? null);

        foreach (array_values($rows) as $index => $row) {
            if (! is_array($row)) {
                $this->stats['invalid']++;
                $this->addError($index + 1, 'Baris bukan array.');
                continue;
            }

            $check = $this->validate($row);
            if (! $check['ok']) {
                $this->stats['invalid']++;
                $this->addError($index + 1, $check['error']);
                if (! $this->dryRun) {
                    $this->storeRaw($source, $row, null, 'invalid', $check['error']);
                }
                continue;
            }

            $data = $check['data'];

            if ($this->dryRun) {
                // process() tidak menulis apa pun saat dry-run.
                $this->process($data, $source);
                $this->stats['valid']++;
                continue;
            }

            $this->stats['valid']++;
            $rawId = $this->storeRaw($source, $row, $data, 'valid');

            try {
                $this->process($data, $source);
                $this->db->table('scrape_raw')->where('id', $rawId)->update([
                    'status'       => 'processed',
                    'updated_at'   => date('Y-m-d H:i:s'),
                ]);
                $this->stats['processed']++;
            } catch (Throwable $e) {
                $this->stats['failed']++;
                $this->addError($index + 1, $e->getMessage());
                $this->db->table('scrape_raw')->where('id', $rawId)->update([
                    'status'       => 'failed',
                    'error_message' => $e->getMessage(),
                    'updated_at'   => date('Y-m-d H:i:s'),
                ]);
            }
        }

        $this->finishRun();

        log_message('info', sprintf(
            'scrape:routes source=%s mode=%s found=%d valid=%d invalid=%d processed=%d failed=%d created=%d updated=%d',
            $source,
            $this->dryRun ? 'dry-run' : 'live',
            $this->stats['found'],
            $this->stats['valid'],
            $this->stats['invalid'],
            $this->stats['processed'],
            $this->stats['failed'],
            $this->dryRun ? $this->stats['would_create'] : $this->stats['created'],
            $this->dryRun ? $this->stats['would_update'] : $this->stats['updated']
        ));

        return $this->stats;
    }

    /**
     * Impor katalog nama operator saja (tanpa jadwal), misalnya dari daftar
     * provider di halaman sumber. Idempoten berdasarkan nama operator.
     *
     * @param array<int, string|array<string, mixed>> $operators
     * @return array{found: int, created: int, would_create: int, existing: int, invalid: int}
     */
    public function importOperators(array $operators, array $options = []): array
    {
        $source = (string) ($options['source'] ?? $this->config->defaultSource);
        $dryRun = (bool) ($options['dryRun'] ?? false);

        $names   = [];
        $invalid = 0;

        foreach ($operators as $item) {
            $raw  = is_array($item) ? ($item['name'] ?? $item['operator_name'] ?? '') : $item;
            $name = $this->normalizeOperator((string) $raw);
            if ($name === '') {
                $invalid++;
                continue;
            }
            $name = mb_substr($name, 0, 150);
            $key  = mb_strtolower($name);
            if (! isset($names[$key])) {
                $names[$key] = $name;
            }
        }
        $names = array_values($names);

        $existing = [];
        foreach ($this->db->table('bus_operators')->select('operator_name')->get()->getResultArray() as $row) {
            $existing[mb_strtolower(trim((string) $row['operator_name']))] = true;
        }

        $now         = date('Y-m-d H:i:s');
        $created     = 0;
        $wouldCreate = 0;
        $existingCnt = 0;

        $ok    = $this->db->table('scrape_runs')->insert([
            'source_code' => $source,
            'mode'        => $dryRun ? 'dry-run' : 'live',
            'input_file'  => $this->toNullableString($options['inputFile'] ?? null, 500),
            'started_at'  => $now,
        ]);
        $runId = $ok ? (int) $this->db->insertID() : null;

        foreach ($names as $name) {
            $key = mb_strtolower($name);
            if (isset($existing[$key])) {
                $existingCnt++;
                continue;
            }

            if ($dryRun) {
                $wouldCreate++;
                continue;
            }

            $this->db->table('bus_operators')->insert([
                'operator_name' => $name,
                'status'        => 'aktif',
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
            $existing[$key] = true;
            $created++;
        }

        if ($runId !== null) {
            $this->db->table('scrape_runs')->where('id', $runId)->update([
                'finished_at'      => date('Y-m-d H:i:s'),
                'rows_found'       => count($names),
                'rows_valid'       => count($names),
                'rows_invalid'     => $invalid,
                'rows_processed'   => $dryRun ? 0 : $created,
                'rows_failed'      => 0,
                'entities_created' => $dryRun ? $wouldCreate : $created,
                'entities_updated' => 0,
                'notes'            => 'katalog operator (tanpa jadwal)',
            ]);
        }

        log_message('info', sprintf(
            'scrape:operators source=%s mode=%s found=%d created=%d existing=%d',
            $source,
            $dryRun ? 'dry-run' : 'live',
            count($names),
            $dryRun ? $wouldCreate : $created,
            $existingCnt
        ));

        return [
            'found'        => count($names),
            'created'      => $created,
            'would_create' => $wouldCreate,
            'existing'     => $existingCnt,
            'invalid'      => $invalid,
        ];
    }

    // ---------------------------------------------------------------------
    // Validasi & normalisasi
    // ---------------------------------------------------------------------

    protected function validate(array $row): array
    {
        $operator = trim((string) ($this->pick($row, ['operator_name', 'operator', 'bus_operator', 'po']) ?? ''));
        $origin   = trim((string) ($this->pick($row, ['origin_city', 'origin', 'from', 'kota_asal']) ?? ''));
        $dest     = trim((string) ($this->pick($row, ['destination_city', 'destination', 'to', 'kota_tujuan']) ?? ''));

        $departure = $this->parseDateTime($this->pick($row, ['departure_at', 'departure_time', 'departure', 'berangkat']));
        $arrival   = $this->parseDateTime($this->pick($row, ['arrival_at', 'arrival_time', 'arrival', 'tiba']));

        $priceRaw = $this->pick($row, ['price', 'price_raw', 'harga', 'tarif']);
        $price    = $this->parsePrice($priceRaw);
        $priceMax = $this->parsePrice($this->pick($row, ['price_max', 'harga_max']));

        if ($operator === '') {
            return $this->error('Nama operator kosong.');
        }
        $operator = $this->normalizeOperator($operator);
        if ($origin === '' || $dest === '') {
            return $this->error('Kota asal atau tujuan kosong.');
        }
        if ($this->cityKey($origin) === $this->cityKey($dest)) {
            return $this->error('Kota asal dan tujuan sama.');
        }
        if ($departure === null) {
            return $this->error('Tanggal/jam berangkat tidak bisa dibaca.');
        }
        if ($price === null || $price <= 0) {
            return $this->error('Harga tidak valid: ' . var_export($priceRaw, true));
        }

        $today = new DateTimeImmutable('today');
        $depart = new DateTimeImmutable($departure);
        if ($depart < $today->modify('-2 days')) {
            return $this->error('Jadwal terlalu lama (lebih dari 2 hari yang lalu).');
        }
        if ($depart > $today->modify('+' . $this->config->maxAdvanceDays . ' days')) {
            return $this->error('Jadwal terlalu jauh (lebih dari ' . $this->config->maxAdvanceDays . ' hari).');
        }
        if ($arrival !== null && (new DateTimeImmutable($arrival)) < $depart) {
            $arrival = null;
        }

        $facilities = $this->pick($row, ['facilities', 'fasilitas']);
        if (is_array($facilities)) {
            $facilities = implode(', ', array_map('strval', $facilities));
        }
        if ($facilities !== null) {
            $facilities = mb_substr(trim((string) $facilities), 0, 1000);
        }

        $status = strtolower(trim((string) ($this->pick($row, ['status']) ?? 'tersedia')));
        if (! in_array($status, ['tersedia', 'penuh', 'dibatalkan'], true)) {
            $status = 'tersedia';
        }

        $data = [
            'source_url'         => $this->toNullableString($this->pick($row, ['source_url', 'url', 'link'])),
            'operator_name'      => mb_substr($operator, 0, 150),
            'origin_name'        => mb_substr($origin, 0, 100),
            'origin_province'    => $this->toNullableString($this->pick($row, ['origin_province', 'provinsi_asal'])),
            'destination_name'   => mb_substr($dest, 0, 100),
            'destination_province' => $this->toNullableString($this->pick($row, ['destination_province', 'provinsi_tujuan'])),
            'departure_at'       => $departure,
            'arrival_at'         => $arrival,
            'price_raw'          => $this->toNullableString($priceRaw, 60),
            'price'              => $price,
            'price_max'          => $priceMax,
            'currency'           => strtoupper((string) ($this->pick($row, ['currency', 'mata_uang']) ?? $this->config->defaultCurrency)),
            'platform_code'      => $this->toNullableString($this->pick($row, ['platform_code', 'platform']) ?? $this->config->defaultPlatform, 30),
            'booking_url'        => $this->toNullableString($this->pick($row, ['booking_url', 'booking_link', 'checkout_url']), 1000),
            'bus_name'           => $this->toNullableString($this->pick($row, ['bus_name', 'bus', 'armada']), 100),
            'bus_type'           => $this->toNullableString($this->pick($row, ['bus_type', 'tipe_bus']), 100),
            'plate_number'       => $this->toNullableString($this->pick($row, ['plate_number', 'nopol', 'plat']), 20),
            'total_seats'        => (int) ($this->pick($row, ['total_seats', 'kursi']) ?? $this->config->defaultSeats),
            'facilities'         => $facilities,
            'status'             => $status,
            'duration'           => $this->toNullableString($this->pick($row, ['duration', 'estimated_duration', 'durasi']), 50),
            'distance_km'        => is_numeric($this->pick($row, ['distance_km', 'jarak'])) ? (float) $this->pick($row, ['distance_km', 'jarak']) : null,
            'scraped_at'         => $this->parseDateTime($this->pick($row, ['scraped_at', 'scraped'])) ?? date('Y-m-d H:i:s'),
        ];

        return ['ok' => true, 'data' => $data];
    }

    /** @return array{ok: false, error: string} */
    protected function error(string $message): array
    {
        return ['ok' => false, 'error' => $message];
    }

    protected function pick(array $row, array $keys): mixed
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $row) && $row[$key] !== null && $row[$key] !== '') {
                return $row[$key];
            }
        }

        return null;
    }

    protected function toNullableString(mixed $value, int $max = 1000): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return mb_substr(trim((string) $value), 0, $max);
    }

    protected function parsePrice(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        $s = strtoupper(trim((string) $value));
        $s = preg_replace('/[^0-9.,]/', '', $s) ?? '';
        if ($s === '') {
            return null;
        }

        if (strpos($s, ',') !== false && strpos($s, '.') !== false) {
            $s = str_replace('.', '', $s);
            $s = str_replace(',', '.', $s);
        } elseif (strpos($s, ',') !== false) {
            $s = strlen(substr(strrchr($s, ','), 1)) <= 2
                ? str_replace(',', '.', $s)
                : str_replace(',', '', $s);
        } elseif (strpos($s, '.') !== false) {
            $s = strlen(substr(strrchr($s, '.'), 1)) <= 2
                ? $s
                : str_replace('.', '', $s);
        }

        return is_numeric($s) ? (float) $s : null;
    }

    protected function parseDateTime(mixed $value): ?string
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }
        if ($value === null || $value === '') {
            return null;
        }

        $s = trim((string) $value);

        $months = [
            'jan' => '01', 'feb' => '02', 'mar' => '03', 'apr' => '04',
            'mei' => '05', 'jun' => '06', 'jul' => '07', 'agu' => '08',
            'ags' => '08', 'aug' => '08', 'sep' => '09', 'sept' => '09',
            'okt' => '10', 'nov' => '11', 'des' => '12',
        ];
        $s = preg_replace_callback('/\b(jan|feb|mar|apr|mei|jun|jul|agu|ags|aug|sep|sept|okt|nov|des)\b/i',
            static fn ($m) => $months[strtolower($m[1])], $s) ?? $s;

        // "14.12.2026 08.10" -> format yang dikenal strtotime
        $s = preg_replace_callback('/(\d{1,2})\.(\d{2})(?:\.(\d{2}))?/',
            static fn ($m) => $m[1] . ':' . $m[2] . (isset($m[3]) ? ':' . $m[3] : ''), $s) ?? $s;

        // "14/12/2026" di PHP dibaca MM/DD, jadi ubah ke YYYY-MM-DD
        $s = preg_replace_callback('/(\d{1,2})\/(\d{1,2})\/(\d{4})/',
            static fn ($m) => $m[3] . '-' . str_pad($m[2], 2, '0', STR_PAD_LEFT) . '-' . str_pad($m[1], 2, '0', STR_PAD_LEFT), $s) ?? $s;

        // Format eksplisit lebih aman daripada menebak lewat strtotime().
        foreach (['Y-m-d H:i:s', 'Y-m-d H:i', 'j n Y H:i:s', 'j n Y H:i', 'd/m/Y H:i:s', 'd/m/Y H:i'] as $format) {
            $obj = \DateTime::createFromFormat('!' . $format, $s);
            if ($obj !== false) {
                return $obj->format('Y-m-d H:i:s');
            }
        }

        $ts = strtotime($s);

        return $ts === false ? null : date('Y-m-d H:i:s', $ts);
    }

    protected function parseDurationHours(?string $value): ?float
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $hours = 0.0;
        $found = false;

        if (preg_match('/(\d+(?:[.,]\d+)?)\s*(jam|hour|h)\b/i', $value, $m)) {
            $hours  += (float) str_replace(',', '.', $m[1]);
            $found   = true;
        }
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*(menit|minute|min)\b/i', $value, $m)) {
            $hours  += ((float) str_replace(',', '.', $m[1])) / 60;
            $found   = true;
        }

        return $found ? $hours : null;
    }

    /**
     * Rapikan nama operator dan petakan alias (mis. "Harapan Jaya" ->
     * "PO Harapan Jaya") agar tidak membuat entitas ganda.
     */
    protected function normalizeOperator(string $name): string
    {
        $clean = trim(preg_replace('/\s+/u', ' ', $name) ?? $name);
        $key   = mb_strtolower($clean);
        $map   = $this->config->operatorAliases ?? [];

        return $map[$key] ?? $clean;
    }

    protected function cityKey(string $name): string
    {
        $s = strtolower(trim($name));
        $s = preg_replace('/\b(terminal|kota|kabupaten|city of)\b/i', ' ', $s) ?? $s;
        $s = preg_replace('/[^a-z0-9 ]/', ' ', $s) ?? $s;

        return trim(preg_replace('/\s+/', ' ', $s) ?? '');
    }

    /** @return array{0: string, 1: string} */
    protected function canonicalCity(string $name, ?string $province): array
    {
        $key   = $this->cityKey($name);
        $alias = $this->config->aliases[$key] ?? null;

        if ($alias !== null) {
            return [$alias['name'], $province ?? $alias['province']];
        }

        $pretty = mb_convert_case(trim($name), MB_CASE_TITLE, 'UTF-8');

        return [$pretty, $province ?? $this->config->defaultProvince];
    }

    // ---------------------------------------------------------------------
    // Normalisasi & upsert
    // ---------------------------------------------------------------------

    protected function process(array $n, string $source): void
    {
        $now = date('Y-m-d H:i:s');

        $origin = $this->resolveCity($n['origin_name'], $n['origin_province'], $now);
        $dest   = $this->resolveCity($n['destination_name'], $n['destination_province'], $now);

        if ($origin['id'] !== null && $origin['id'] === $dest['id']) {
            throw new InvalidArgumentException('Kota asal dan tujuan sama setelah normalisasi.');
        }

        $route    = $this->resolveRoute((int) $origin['id'], (int) $dest['id'], $n, $now);
        $operator = $this->resolveOperator($n['operator_name'], $now);
        $bus      = $this->resolveBus((int) $operator['id'], $n, $now);
        $schedule = $this->resolveSchedule((int) $bus['id'], (int) $route['id'], $n, $source, $route, $now);

        $this->upsertLink((int) $schedule['id'], $n, $now);
    }

    protected function resolveCity(string $name, ?string $province, string $now): array
    {
        [$candidate, $prov] = $this->canonicalCity($name, $province);

        $row = $this->db->table('cities')
            ->select('id, city_name')
            ->where('LOWER(city_name)', strtolower($candidate))
            ->get()
            ->getRowArray();

        if ($row !== null) {
            return ['id' => (int) $row['id'], 'name' => $row['city_name'], 'created' => false];
        }

        if ($this->dryRun) {
            $this->markCreated('city');

            return ['id' => null, 'name' => $candidate, 'created' => true];
        }

        $this->db->table('cities')->insert([
            'city_name'  => $candidate,
            'province'   => $prov,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->markCreated('city');

        return ['id' => (int) $this->db->insertID(), 'name' => $candidate, 'created' => true];
    }

    protected function resolveOperator(string $name, string $now): array
    {
        $row = $this->db->table('bus_operators')
            ->select('id, operator_name')
            ->where('operator_name', $name)
            ->get()
            ->getRowArray();

        if ($row !== null) {
            return ['id' => (int) $row['id'], 'name' => $row['operator_name'], 'created' => false];
        }

        if ($this->dryRun) {
            $this->markCreated('operator');

            return ['id' => null, 'name' => $name, 'created' => true];
        }

        $this->db->table('bus_operators')->insert([
            'operator_name' => $name,
            'status'        => 'aktif',
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        $this->markCreated('operator');

        return ['id' => (int) $this->db->insertID(), 'name' => $name, 'created' => true];
    }

    protected function resolveBus(int $operatorId, array $n, string $now): array
    {
        $name = $n['bus_name'] ?? ($n['operator_name'] . ' Reguler');

        $row = $this->db->table('buses')
            ->select('id, bus_name')
            ->where('operator_id', $operatorId)
            ->where('bus_name', $name)
            ->get()
            ->getRowArray();

        if ($row !== null) {
            return ['id' => (int) $row['id'], 'name' => $row['bus_name'], 'created' => false];
        }

        if ($this->dryRun) {
            $this->markCreated('bus');

            return ['id' => null, 'name' => $name, 'created' => true];
        }

        $plate = $n['plate_number'];
        if ($plate !== null && $this->db->table('buses')->where('plate_number', $plate)->countAllResults() > 0) {
            $plate = null; // plat sama untuk operator lain -> jangan bentrok dengan UNIQUE
        }

        $this->db->table('buses')->insert([
            'operator_id'  => $operatorId,
            'bus_name'     => $name,
            'bus_type'     => $n['bus_type'] ?? $this->config->defaultBusType,
            'plate_number' => $plate,
            'total_seats'  => max(1, $n['total_seats'] ?? $this->config->defaultSeats),
            'facilities'   => $n['facilities'],
            'status'       => 'aktif',
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        $this->markCreated('bus');

        return ['id' => (int) $this->db->insertID(), 'name' => $name, 'created' => true];
    }

    protected function resolveRoute(int $originId, int $destId, array $n, string $now): array
    {
        $row = $this->db->table('routes')
            ->select('id, estimated_duration')
            ->where('origin_city_id', $originId)
            ->where('destination_city_id', $destId)
            ->get()
            ->getRowArray();

        if ($row !== null) {
            return ['id' => (int) $row['id'], 'estimated_duration' => $row['estimated_duration'], 'created' => false];
        }

        if ($this->dryRun) {
            $this->markCreated('route');

            return ['id' => null, 'estimated_duration' => $n['duration'], 'created' => true];
        }

        $this->db->table('routes')->insert([
            'origin_city_id'      => $originId,
            'destination_city_id' => $destId,
            'distance_km'         => $n['distance_km'],
            'estimated_duration'  => $n['duration'],
            'created_at'          => $now,
            'updated_at'          => $now,
        ]);

        $this->markCreated('route');

        return [
            'id'                 => (int) $this->db->insertID(),
            'estimated_duration' => $n['duration'],
            'created'            => true,
        ];
    }

    protected function resolveSchedule(int $busId, int $routeId, array $n, string $source, array $route, string $now): array
    {
        $arrival = $n['arrival_at'] ?? $this->computeArrival($n['departure_at'], $route['estimated_duration'] ?? null);

        $data = [
            'bus_id'         => $busId,
            'route_id'       => $routeId,
            'departure_time' => $n['departure_at'],
            'arrival_time'   => $arrival,
            'price'          => $n['price'],
            'price_max'      => $n['price_max'],
            'status'         => $n['status'],
            'source_code'    => $source,
            'source_url'     => $n['source_url'],
            'scraped_at'     => $n['scraped_at'] ?? $now,
            'updated_at'     => $now,
        ];

        $existing = $this->db->table('schedules')
            ->select('id, arrival_time, price, price_max, status, source_code, source_url')
            ->where('bus_id', $busId)
            ->where('route_id', $routeId)
            ->where('departure_time', $n['departure_at'])
            ->get()
            ->getRowArray();

        if ($existing !== null) {
            $existingMax = $existing['price_max'] === null ? null : (float) $existing['price_max'];
            $newMax      = $n['price_max'] === null ? null : (float) $n['price_max'];

            $changed = (float) $existing['price'] !== $n['price']
                || $existingMax !== $newMax
                || $existing['arrival_time'] !== $arrival
                || $existing['status'] !== $n['status']
                || $existing['source_code'] !== $source
                || $existing['source_url'] !== $n['source_url'];

            // Selalu segarkan scraped_at agar UI bisa menunjukkan kesegaran data.
            if (! $this->dryRun) {
                $this->db->table('schedules')->where('id', $existing['id'])->update($data);
            }
            if ($changed) {
                $this->markUpdated('schedule');
            }

            return ['id' => (int) $existing['id'], 'created' => false, 'changed' => $changed];
        }

        if ($this->dryRun) {
            $this->markCreated('schedule');

            return ['id' => null, 'created' => true];
        }

        $data['created_at'] = $now;
        $this->db->table('schedules')->insert($data);
        $this->markCreated('schedule');

        return ['id' => (int) $this->db->insertID(), 'created' => true];
    }

    protected function upsertLink(int $scheduleId, array $n, string $now): void
    {
        if ($scheduleId === 0 || $n['platform_code'] === null || $n['booking_url'] === null) {
            return;
        }

        $existing = $this->db->table('schedule_platform_links')
            ->select('id, booking_url')
            ->where('schedule_id', $scheduleId)
            ->where('platform_code', $n['platform_code'])
            ->get()
            ->getRowArray();

        if ($existing !== null) {
            if ($existing['booking_url'] !== $n['booking_url'] && ! $this->dryRun) {
                $this->db->table('schedule_platform_links')->where('id', $existing['id'])->update([
                    'booking_url' => $n['booking_url'],
                    'updated_at'  => $now,
                ]);
                $this->markUpdated('link');
            }

            return;
        }

        if (! $this->dryRun) {
            $this->db->table('schedule_platform_links')->insert([
                'schedule_id'   => $scheduleId,
                'platform_code' => $n['platform_code'],
                'booking_url'   => $n['booking_url'],
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }
        $this->markCreated('link');
    }

    protected function computeArrival(string $departure, ?string $duration): string
    {
        $hours = $this->parseDurationHours($duration) ?? 1.0;
        $minutes = max(1, (int) round($hours * 60));

        return (new DateTimeImmutable($departure))
            ->modify('+' . $minutes . ' minutes')
            ->format('Y-m-d H:i:s');
    }

    // ---------------------------------------------------------------------
    // Staging & catatan eksekusi
    // ---------------------------------------------------------------------

    protected function startRun(string $source, ?string $inputFile): ?int
    {
        $ok = $this->db->table('scrape_runs')->insert([
            'source_code' => $source,
            'mode'        => $this->dryRun ? 'dry-run' : 'live',
            'input_file'  => $this->toNullableString($inputFile, 500),
            'started_at'  => date('Y-m-d H:i:s'),
        ]);

        return $ok ? (int) $this->db->insertID() : null;
    }

    protected function finishRun(): void
    {
        if ($this->runId === null) {
            return;
        }

        $notes = array_slice(array_column($this->stats['errors'], 'message'), 0, 5);

        $this->db->table('scrape_runs')->where('id', $this->runId)->update([
            'finished_at'      => date('Y-m-d H:i:s'),
            'rows_found'       => $this->stats['found'],
            'rows_valid'       => $this->stats['valid'],
            'rows_invalid'     => $this->stats['invalid'],
            'rows_processed'   => $this->stats['processed'],
            'rows_failed'      => $this->stats['failed'],
            'entities_created' => $this->dryRun ? $this->stats['would_create'] : $this->stats['created'],
            'entities_updated' => $this->dryRun ? $this->stats['would_update'] : $this->stats['updated'],
            'notes'            => $notes === [] ? null : implode(' | ', $notes),
        ]);
    }

    protected function storeRaw(string $source, array $original, ?array $n, string $status, ?string $error = null): int
    {
        $now = date('Y-m-d H:i:s');

        $data = [
            'run_id'             => $this->runId,
            'source_code'        => $source,
            'source_url'         => $n['source_url'] ?? $this->toNullableString($this->pick($original, ['source_url', 'url', 'link']), 1000),
            'operator_name'      => $n['operator_name'] ?? $this->toNullableString($this->pick($original, ['operator_name', 'operator', 'po']), 150),
            'origin_name'        => $n['origin_name'] ?? $this->toNullableString($this->pick($original, ['origin_city', 'origin', 'from']), 100),
            'destination_name'   => $n['destination_name'] ?? $this->toNullableString($this->pick($original, ['destination_city', 'destination', 'to']), 100),
            'departure_at'       => $n['departure_at'] ?? null,
            'arrival_at'         => $n['arrival_at'] ?? null,
            'price_raw'          => $n['price_raw'] ?? $this->toNullableString($this->pick($original, ['price', 'harga', 'tarif']), 60),
            'price'              => $n['price'] ?? null,
            'price_max'          => $n['price_max'] ?? null,
            'currency'           => $n['currency'] ?? $this->config->defaultCurrency,
            'platform_code'      => $n['platform_code'] ?? null,
            'booking_url'        => $n['booking_url'] ?? null,
            'bus_name'           => $n['bus_name'] ?? null,
            'plate_number'       => $n['plate_number'] ?? null,
            'payload'            => json_encode($original, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'status'             => $status,
            'error_message'      => $error,
            'scraped_at'         => $n['scraped_at'] ?? $now,
            'created_at'         => $now,
            'updated_at'         => $now,
        ];

        $this->db->table('scrape_raw')->insert($data);

        return (int) $this->db->insertID();
    }

    protected function addError(int $row, string $message): void
    {
        if (count($this->stats['errors']) < 100) {
            $this->stats['errors'][] = ['row' => $row, 'message' => $message];
        }
    }

    protected function markCreated(string $entity): void
    {
        if ($this->dryRun) {
            $this->stats['would_create']++;

            return;
        }

        $this->stats['created']++;
        if (isset($this->stats['entities'][$entity])) {
            $this->stats['entities'][$entity]++;
        }
    }

    protected function markUpdated(string $entity): void
    {
        if ($this->dryRun) {
            $this->stats['would_update']++;

            return;
        }

        $this->stats['updated']++;
        if (isset($this->stats['entities'][$entity])) {
            $this->stats['entities'][$entity]++;
        }
    }
}
