<?php

namespace App\Models;

use CodeIgniter\Model;

class RoomTypeModel extends Model
{
    protected $table            = 'room_types';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name',
        'description',
        'capacity',
        'facilities',
        'price_per_night',
    ];

    public function hasRooms(int $roomTypeId): bool
    {
        return $this->db->table('rooms')->where('room_type_id', $roomTypeId)->countAllResults() > 0;
    }
}
