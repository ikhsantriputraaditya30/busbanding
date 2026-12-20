<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Pipeline scraping rute:
 * - scrape_runs  : catatan setiap eksekusi scraper
 * - scrape_raw   : data mentah + hasil validasi (quarantine untuk yang gagal)
 * - schedules    : kolom sumber + index pencarian/kunci alami
 */
class CreateScrapePipeline extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('scrape_runs')) {
            $this->db->query("CREATE TABLE scrape_runs (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                source_code VARCHAR(30) NOT NULL,
                mode ENUM('dry-run','live') NOT NULL DEFAULT 'live',
                input_file VARCHAR(500) NULL,
                started_at DATETIME NOT NULL,
                finished_at DATETIME NULL,
                rows_found INT UNSIGNED NOT NULL DEFAULT 0,
                rows_valid INT UNSIGNED NOT NULL DEFAULT 0,
                rows_invalid INT UNSIGNED NOT NULL DEFAULT 0,
                rows_processed INT UNSIGNED NOT NULL DEFAULT 0,
                rows_failed INT UNSIGNED NOT NULL DEFAULT 0,
                entities_created INT UNSIGNED NOT NULL DEFAULT 0,
                entities_updated INT UNSIGNED NOT NULL DEFAULT 0,
                notes TEXT NULL,
                PRIMARY KEY (id),
                KEY idx_run_source_time (source_code, started_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        }

        if (!$this->db->tableExists('scrape_raw')) {
            $this->db->query("CREATE TABLE scrape_raw (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                run_id INT UNSIGNED NULL,
                source_code VARCHAR(30) NOT NULL,
                source_url VARCHAR(1000) NULL,
                operator_name VARCHAR(150) NULL,
                origin_name VARCHAR(100) NULL,
                destination_name VARCHAR(100) NULL,
                departure_at DATETIME NULL,
                arrival_at DATETIME NULL,
                price_raw VARCHAR(60) NULL,
                price DECIMAL(12,2) UNSIGNED NULL,
                price_max DECIMAL(12,2) UNSIGNED NULL,
                currency CHAR(3) NOT NULL DEFAULT 'IDR',
                platform_code VARCHAR(30) NULL,
                booking_url VARCHAR(1000) NULL,
                bus_name VARCHAR(100) NULL,
                plate_number VARCHAR(20) NULL,
                payload TEXT NULL,
                status ENUM('pending','valid','processed','invalid','failed') NOT NULL DEFAULT 'pending',
                error_message TEXT NULL,
                scraped_at DATETIME NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                PRIMARY KEY (id),
                KEY idx_raw_status (status, source_code),
                KEY idx_raw_source_time (source_code, scraped_at),
                KEY idx_raw_natural (source_code, operator_name, origin_name, destination_name, departure_at),
                CONSTRAINT fk_raw_run FOREIGN KEY (run_id) REFERENCES scrape_runs(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        }

        // Kolom sumber pada jadwal, supaya UI bisa menampilkan "harga diperbarui ...".
        foreach ([
            'source_code' => "ALTER TABLE schedules ADD COLUMN source_code VARCHAR(30) NULL AFTER status",
            'source_url'  => "ALTER TABLE schedules ADD COLUMN source_url VARCHAR(1000) NULL AFTER source_code",
            'scraped_at'  => "ALTER TABLE schedules ADD COLUMN scraped_at DATETIME NULL AFTER source_url",
            'price_max'   => "ALTER TABLE schedules ADD COLUMN price_max DECIMAL(12,2) UNSIGNED NULL AFTER price",
        ] as $column => $sql) {
            if (!$this->db->fieldExists($column, 'schedules')) {
                $this->db->query($sql);
            }
        }

        // Kunci alami + index pencarian. Dijaga agar aman jika dijalankan ulang.
        $this->addUnique('routes', 'uq_routes_pair', ['origin_city_id', 'destination_city_id']);
        $this->addUnique('bus_operators', 'uq_operator_name', ['operator_name']);
        $this->addUnique('schedules', 'uq_schedule_natural', ['bus_id', 'route_id', 'departure_time']);
        $this->addIndex('schedules', 'idx_schedules_date', ['departure_time']);
        $this->addIndex('schedules', 'idx_schedules_source', ['source_code', 'scraped_at']);
    }

    public function down()
    {
        $this->dropIndex('schedules', 'idx_schedules_source');
        $this->dropIndex('schedules', 'idx_schedules_date');
        $this->dropIndex('schedules', 'uq_schedule_natural');
        $this->dropIndex('bus_operators', 'uq_operator_name');
        $this->dropIndex('routes', 'uq_routes_pair');

        foreach (['price_max', 'scraped_at', 'source_url', 'source_code'] as $column) {
            if ($this->db->fieldExists($column, 'schedules')) {
                $this->db->query("ALTER TABLE schedules DROP COLUMN $column");
            }
        }

        $this->db->query('DROP TABLE IF EXISTS scrape_raw');
        $this->db->query('DROP TABLE IF EXISTS scrape_runs');
    }

    private function hasIndex(string $table, string $index): bool
    {
        foreach ($this->db->query("SHOW INDEX FROM `$table`")->getResultArray() as $row) {
            if ($row['Key_name'] === $index) {
                return true;
            }
        }

        return false;
    }

    private function addUnique(string $table, string $index, array $columns): void
    {
        if (!$this->hasIndex($table, $index)) {
            $cols = implode(', ', $columns);
            $this->db->query("ALTER TABLE `$table` ADD UNIQUE KEY `$index` ($cols)");
        }
    }

    private function addIndex(string $table, string $index, array $columns): void
    {
        if (!$this->hasIndex($table, $index)) {
            $cols = implode(', ', $columns);
            $this->db->query("ALTER TABLE `$table` ADD KEY `$index` ($cols)");
        }
    }

    private function dropIndex(string $table, string $index): void
    {
        if ($this->hasIndex($table, $index)) {
            $this->db->query("ALTER TABLE `$table` DROP INDEX `$index`");
        }
    }
}
