<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingLogModel extends Model
{
    protected $table            = 'booking_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'booking_id',
        'old_status',
        'new_status',
        'changed_by',
        'created_at',
    ];

    public function getByBooking(int $bookingId): array
    {
        return $this->db->table('booking_logs bl')
            ->select('bl.*, u.full_name AS actor_name, u.role AS actor_role')
            ->join('users u', 'u.id = bl.changed_by')
            ->where('bl.booking_id', $bookingId)
            ->orderBy('bl.id', 'ASC')
            ->get()
            ->getResultArray();
    }
}
