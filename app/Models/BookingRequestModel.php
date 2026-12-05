<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingRequestModel extends Model
{
    protected $table            = 'booking_requests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'booking_id',
        'type',
        'new_check_in',
        'new_check_out',
        'new_room_id',
        'status',
        'note',
        'handled_by',
        'created_at',
    ];

    public function getAllWithDetails(?string $status = null): array
    {
        $builder = $this->db->table('booking_requests br')
            ->select('br.*, b.user_id, b.room_id, b.check_in, b.check_out, b.guest_count, b.total_price, b.status AS booking_status, u.full_name AS guest_name, r.room_number, rt.name AS type_name, nr.room_number AS new_room_number, h.full_name AS handler_name')
            ->join('bookings b', 'b.id = br.booking_id')
            ->join('users u', 'u.id = b.user_id')
            ->join('rooms r', 'r.id = b.room_id')
            ->join('room_types rt', 'rt.id = r.room_type_id')
            ->join('rooms nr', 'nr.id = br.new_room_id', 'left')
            ->join('users h', 'h.id = br.handled_by', 'left');

        if (! empty($status)) {
            $builder->where('br.status', $status);
        }

        return $builder->orderBy('br.id', 'DESC')->get()->getResultArray();
    }

    public function getByBooking(int $bookingId): array
    {
        return $this->db->table('booking_requests br')
            ->select('br.*, nr.room_number AS new_room_number, h.full_name AS handler_name')
            ->join('rooms nr', 'nr.id = br.new_room_id', 'left')
            ->join('users h', 'h.id = br.handled_by', 'left')
            ->where('br.booking_id', $bookingId)
            ->orderBy('br.id', 'DESC')
            ->get()
            ->getResultArray();
    }
}
