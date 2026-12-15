<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FillDefaultRoomImages extends Migration
{
    public function up()
    {
        $roomMap = [
            '101' => 'room-standard.jpg',
            '102' => 'room-standard.jpg',
            '103' => 'room-103.jpg',
            '104' => 'room-104.jpg',
            '201' => 'room-deluxe.jpg',
            '202' => 'room-202.jpg',
            '203' => 'room-203.jpg',
            '204' => 'room-204.jpg',
            '301' => 'room-suite.jpg',
            '302' => 'room-302.jpg',
        ];

        foreach ($roomMap as $roomNumber => $imagePath) {
            $this->db->table('rooms')
                ->where('room_number', $roomNumber)
                ->groupStart()
                    ->where('image_path IS NULL', null, false)
                    ->orWhere('image_path', '')
                ->groupEnd()
                ->update(['image_path' => $imagePath]);
        }

        // Fallback untuk kamar lain yang image_path-nya masih kosong berdasarkan tipe kamar
        $typeFallback = [
            1 => 'room-standard.jpg',
            2 => 'room-deluxe.jpg',
            3 => 'room-suite.jpg',
        ];
        foreach ($typeFallback as $typeId => $imagePath) {
            $this->db->table('rooms')
                ->where('room_type_id', $typeId)
                ->groupStart()
                    ->where('image_path IS NULL', null, false)
                    ->orWhere('image_path', '')
                ->groupEnd()
                ->update(['image_path' => $imagePath]);
        }
    }

    public function down()
    {
        // Tidak menghapus image_path yang sudah terisi agar aman saat rollback
    }
}
