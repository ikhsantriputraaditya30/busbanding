<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMultiPlatformBooking extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS schedule_platform_links (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            schedule_id INT UNSIGNED NOT NULL,
            platform_code VARCHAR(30) NOT NULL,
            booking_url VARCHAR(1000) NOT NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            PRIMARY KEY (id),
            UNIQUE KEY uq_schedule_platform (schedule_id, platform_code),
            CONSTRAINT fk_platform_schedule FOREIGN KEY (schedule_id)
                REFERENCES schedules(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    public function down()
    {
        $this->db->query("DROP TABLE IF EXISTS schedule_platform_links");
    }
}
