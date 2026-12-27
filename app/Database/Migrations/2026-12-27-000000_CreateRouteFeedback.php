<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRouteFeedback extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS route_feedback (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id INT UNSIGNED NOT NULL,
            route_key VARCHAR(60) NOT NULL,
            rating TINYINT UNSIGNED NOT NULL,
            comment VARCHAR(500) NOT NULL,
            created_at DATETIME NULL,
            PRIMARY KEY (id),
            KEY idx_feedback_route (route_key),
            CONSTRAINT fk_feedback_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    public function down()
    {
        $this->forge->dropTable('route_feedback', true);
    }
}