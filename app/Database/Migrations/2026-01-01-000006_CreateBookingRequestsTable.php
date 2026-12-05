<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookingRequestsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'booking_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'type' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'new_check_in' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'new_check_out' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'new_room_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'diajukan',
            ],
            'note' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'handled_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('new_room_id', 'rooms', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->addForeignKey('handled_by', 'users', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->createTable('booking_requests', true, [
            'ENGINE'          => 'InnoDB',
            'DEFAULT CHARSET' => 'utf8mb4',
            'COLLATE'         => 'utf8mb4_general_ci',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('booking_requests', true);
    }
}
