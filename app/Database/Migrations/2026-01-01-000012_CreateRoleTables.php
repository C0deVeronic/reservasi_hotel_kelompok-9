<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRoleTables extends Migration
{
    public function up()
    {
        $attributes = [
            'ENGINE'          => 'InnoDB',
            'DEFAULT CHARSET' => 'utf8mb4',
            'COLLATE'         => 'utf8mb4_general_ci',
        ];

        // 1. Tabel admin
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'unique'     => true,
            ],
            'kode_admin' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('admin', true, $attributes);

        // 2. Tabel manager
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'unique'     => true,
            ],
            'departemen' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('manager', true, $attributes);

        // 3. Tabel karyawan
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'unique'     => true,
            ],
            'nip' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ],
            'shift' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('karyawan', true, $attributes);

        // 4. Tabel tamu
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'unique'     => true,
            ],
            'no_ktp' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'alamat' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('tamu', true, $attributes);

        // Backfill data user yang sudah ada ke tabel peran masing-masing
        $this->db->query("
            INSERT INTO `admin` (`user_id`, `kode_admin`)
            SELECT u.id, CONCAT('ADM-', LPAD(u.id, 3, '0'))
            FROM `users` u
            WHERE u.role = 'admin'
              AND NOT EXISTS (SELECT 1 FROM `admin` a WHERE a.user_id = u.id)
        ");

        $this->db->query("
            INSERT INTO `manager` (`user_id`, `departemen`)
            SELECT u.id, 'Operasional'
            FROM `users` u
            WHERE u.role = 'manajer'
              AND NOT EXISTS (SELECT 1 FROM `manager` m WHERE m.user_id = u.id)
        ");

        $this->db->query("
            INSERT INTO `karyawan` (`user_id`)
            SELECT u.id
            FROM `users` u
            WHERE u.role = 'karyawan'
              AND NOT EXISTS (SELECT 1 FROM `karyawan` k WHERE k.user_id = u.id)
        ");

        $this->db->query("
            INSERT INTO `tamu` (`user_id`, `no_ktp`)
            SELECT u.id, u.id_number
            FROM `users` u
            WHERE u.role = 'pengguna'
              AND NOT EXISTS (SELECT 1 FROM `tamu` t WHERE t.user_id = u.id)
        ");
    }

    public function down()
    {
        $this->forge->dropTable('tamu', true);
        $this->forge->dropTable('karyawan', true);
        $this->forge->dropTable('manager', true);
        $this->forge->dropTable('admin', true);
    }
}
