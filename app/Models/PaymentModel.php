<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'booking_id',
        'amount',
        'payment_method',
        'payment_date',
        'status',
        'transaction_reference',
        'proof_path',
        'verified_by',
        'verified_at',
        'refunded_at',
        'note',
    ];

    public function getByBookingId(int $bookingId): ?array
    {
        return $this->where('booking_id', $bookingId)->first();
    }

    public function getPendingVerification(): array
    {
        return $this->db->table('payments p')
            ->select('p.*, b.check_in, b.check_out, b.total_price, b.status AS booking_status, u.full_name AS guest_name, u.email AS guest_email, r.room_number, rt.name AS type_name')
            ->join('bookings b', 'b.id = p.booking_id')
            ->join('users u', 'u.id = b.user_id')
            ->join('rooms r', 'r.id = b.room_id')
            ->join('room_types rt', 'rt.id = r.room_type_id')
            ->where('p.status', 'menunggu')
            ->where('p.proof_path IS NOT NULL')
            ->orderBy('p.payment_date', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getAllWithDetails(?string $status = null, ?string $startDate = null, ?string $endDate = null): array
    {
        $builder = $this->db->table('payments p')
            ->select('p.*, b.check_in, b.check_out, b.total_price, b.status AS booking_status, u.full_name AS guest_name, r.room_number, rt.name AS type_name, v.full_name AS verifier_name')
            ->join('bookings b', 'b.id = p.booking_id')
            ->join('users u', 'u.id = b.user_id')
            ->join('rooms r', 'r.id = b.room_id')
            ->join('room_types rt', 'rt.id = r.room_type_id')
            ->join('users v', 'v.id = p.verified_by', 'left');

        if (! empty($status)) {
            $builder->where('p.status', $status);
        }
        if (! empty($startDate)) {
            $builder->where('DATE(p.payment_date) >=', $startDate);
        }
        if (! empty($endDate)) {
            $builder->where('DATE(p.payment_date) <=', $endDate);
        }

        return $builder->orderBy('p.id', 'DESC')->get()->getResultArray();
    }
}
