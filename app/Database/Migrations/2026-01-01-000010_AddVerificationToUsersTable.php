<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVerificationToUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'verification_status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'belum',
                'after'      => 'role',
            ],
            'id_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
                'after'      => 'verification_status',
            ],
            'id_photo_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'id_number',
            ],
            'verified_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id_photo_path',
            ],
            'verified_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'verified_by',
            ],
            'verification_note' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
                'after'      => 'verified_at',
            ],
        ]);

        $this->db->query(
            'ALTER TABLE `users` ADD CONSTRAINT `users_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE RESTRICT'
        );
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `users` DROP FOREIGN KEY `users_verified_by_foreign`');
        $this->forge->dropColumn('users', [
            'verification_status',
            'id_number',
            'id_photo_path',
            'verified_by',
            'verified_at',
            'verification_note',
        ]);
    }
}
