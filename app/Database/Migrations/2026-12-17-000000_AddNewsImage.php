<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNewsImage extends Migration
{
    public function up()
    {
        $this->forge->addColumn('news', [
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'summary',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('news', 'image');
    }
}
