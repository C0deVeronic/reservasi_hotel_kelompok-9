<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImageToRoomsTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('rooms', [
            'image_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'status',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('rooms', 'image_path');
    }
}
