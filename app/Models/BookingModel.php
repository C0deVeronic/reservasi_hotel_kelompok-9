<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table            = 'bookings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'user_id',
        'room_id',
        'check_in',
        'check_out',
        'guest_count',
        'total_price',
        'status',
        'created_at',
    ];

    public const ACTIVE_STATUSES = ['menunggu', 'dikonfirmasi', 'check_in'];
    public const TAX_RATE = 0.10;

    public function hasConflict(int $roomId, string $checkIn, string $checkOut, ?int $excludeBookingId = null): bool
    {
        $builder = $this->db->table('bookings')
            ->where('room_id', $roomId)
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->where('check_in <', $checkOut)
            ->where('check_out >', $checkIn);

        if ($excludeBookingId !== null) {
            $builder->where('id !=', $excludeBookingId);
        }

        return $builder->countAllResults() > 0;
    }

    /**
     * Membuat reservasi baru secara atomik dengan transaksi dan row lock (SELECT ... FOR UPDATE)
     * untuk mencegah double booking.
     *
     * @return array{ok: bool, message: string, booking_id?: int}
     */
    public function createBookingWithLock(int $userId, int $roomId, string $checkIn, string $checkOut, int $guestCount): array
    {
        $nights = (int) ((strtotime($checkOut) - strtotime($checkIn)) / 86400);
        if ($nights <= 0) {
            return ['ok' => false, 'message' => 'Tanggal check-out harus setelah check-in.'];
        }

        $db = $this->db;
        $db->transBegin();

        try {
            // Pastikan akun pengguna sudah terverifikasi di database
            $userRow = $db->table('users')
                ->select('id, verification_status')
                ->where('id', $userId)
                ->get()
                ->getRowArray();

            if (! $userRow || $userRow['verification_status'] !== 'terverifikasi') {
                $db->transRollback();
                return ['ok' => false, 'message' => 'Akun Anda belum terverifikasi. Selesaikan verifikasi akun terlebih dahulu.'];
            }

            // Kunci baris kamar agar transaksi lain menunggu hingga transaksi ini selesai
            $roomSql = "SELECT r.*, rt.capacity, rt.price_per_night, rt.name AS type_name
                        FROM rooms r
                        INNER JOIN room_types rt ON rt.id = r.room_type_id
                        WHERE r.id = ?
                        FOR UPDATE";
            $room = $db->query($roomSql, [$roomId])->getRowArray();

            if (! $room) {
                $db->transRollback();
                return ['ok' => false, 'message' => 'Kamar tidak ditemukan.'];
            }

            if ($room['status'] !== 'tersedia') {
                $db->transRollback();
                return ['ok' => false, 'message' => 'Kamar sedang tidak tersedia untuk dipesan.'];
            }

            if ($guestCount > (int) $room['capacity']) {
                $db->transRollback();
                return ['ok' => false, 'message' => 'Jumlah tamu melebihi kapasitas maksimal tipe kamar (' . $room['capacity'] . ' orang).'];
            }

            // Kunci baris booking aktif pada kamar tersebut untuk mencegah race condition
            $conflictSql = "SELECT id FROM bookings
                            WHERE room_id = ?
                              AND status IN ('menunggu', 'dikonfirmasi', 'check_in')
                              AND ? < check_out
                              AND ? > check_in
                            FOR UPDATE";
            $conflicts = $db->query($conflictSql, [$roomId, $checkIn, $checkOut])->getResultArray();

            if (! empty($conflicts)) {
                $db->transRollback();
                return ['ok' => false, 'message' => 'Kamar tidak tersedia pada tanggal ini karena sudah dipesan tamu lain.'];
            }

            $totalPrice = round($nights * (float) $room['price_per_night'], 2);
            $now = date('Y-m-d H:i:s');

            $db->table('bookings')->insert([
                'user_id'     => $userId,
                'room_id'     => $roomId,
                'check_in'    => $checkIn,
                'check_out'   => $checkOut,
                'guest_count' => $guestCount,
                'total_price' => $totalPrice,
                'status'      => 'menunggu',
                'created_at'  => $now,
            ]);
            $bookingId = (int) $db->insertID();

            // Buat catatan pembayaran awal (status menunggu) dengan pajak 10%
            $amountWithTax = round($totalPrice * (1 + self::TAX_RATE), 2);
            $db->table('payments')->insert([
                'booking_id' => $bookingId,
                'amount'     => $amountWithTax,
                'status'     => 'menunggu',
            ]);

            // Catat ke booking_logs
            $db->table('booking_logs')->insert([
                'booking_id' => $bookingId,
                'old_status' => null,
                'new_status' => 'menunggu',
                'changed_by' => $userId,
                'created_at' => $now,
            ]);

            $db->transCommit();
            return ['ok' => true, 'message' => 'Reservasi berhasil dibuat.', 'booking_id' => $bookingId];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['ok' => false, 'message' => 'Terjadi kesalahan saat menyimpan reservasi.'];
        }
    }

    public function updateStatusWithLog(int $bookingId, string $newStatus, int $changedBy): bool
    {
        $booking = $this->find($bookingId);
        if (! $booking) {
            return false;
        }

        $oldStatus = $booking['status'];
        $db = $this->db;
        $db->transStart();

        $db->table('bookings')->where('id', $bookingId)->update(['status' => $newStatus]);
        $db->table('booking_logs')->insert([
            'booking_id' => $bookingId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => $changedBy,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $db->transComplete();
        return $db->transStatus();
    }

    public function getByUser(int $userId): array
    {
        return $this->db->table('bookings b')
            ->select('b.*, r.room_number, rt.name AS type_name, rt.price_per_night, p.status AS payment_status, p.amount AS payment_amount, p.proof_path, p.note AS payment_note')
            ->join('rooms r', 'r.id = b.room_id')
            ->join('room_types rt', 'rt.id = r.room_type_id')
            ->join('payments p', 'p.booking_id = b.id', 'left')
            ->where('b.user_id', $userId)
            ->orderBy('b.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getDetail(int $bookingId): ?array
    {
        return $this->db->table('bookings b')
            ->select('b.*, u.full_name AS guest_name, u.email AS guest_email, u.phone AS guest_phone, u.id_number AS guest_id_number, u.verification_status AS guest_verification_status, r.room_number, r.status AS room_status, rt.name AS type_name, rt.capacity, rt.price_per_night, rt.facilities, p.id AS payment_id, p.amount AS payment_amount, p.payment_method, p.payment_date, p.status AS payment_status, p.transaction_reference, p.proof_path, p.note AS payment_note, p.verified_at, p.refunded_at')
            ->join('users u', 'u.id = b.user_id')
            ->join('rooms r', 'r.id = b.room_id')
            ->join('room_types rt', 'rt.id = r.room_type_id')
            ->join('payments p', 'p.booking_id = b.id', 'left')
            ->where('b.id', $bookingId)
            ->get()
            ->getRowArray();
    }

    public function getAllWithDetails(?string $status = null, ?string $startDate = null, ?string $endDate = null): array
    {
        $builder = $this->db->table('bookings b')
            ->select('b.*, u.full_name AS guest_name, u.email AS guest_email, r.room_number, rt.name AS type_name, p.status AS payment_status, p.amount AS payment_amount, p.payment_date, p.payment_method')
            ->join('users u', 'u.id = b.user_id')
            ->join('rooms r', 'r.id = b.room_id')
            ->join('room_types rt', 'rt.id = r.room_type_id')
            ->join('payments p', 'p.booking_id = b.id', 'left');

        if (! empty($status)) {
            $builder->where('b.status', $status);
        }
        if (! empty($startDate)) {
            $builder->where('b.check_in >=', $startDate);
        }
        if (! empty($endDate)) {
            $builder->where('b.check_in <=', $endDate);
        }

        return $builder->orderBy('b.id', 'DESC')->get()->getResultArray();
    }

    /**
     * Cek apakah pembatalan berhak mendapat refund penuh (minimal H-3 sebelum check_in).
     */
    public function isRefundEligible(string $checkInDate, ?string $referenceDate = null): bool
    {
        $ref = $referenceDate ? strtotime(date('Y-m-d', strtotime($referenceDate))) : strtotime(date('Y-m-d'));
        $checkInTs = strtotime($checkInDate);
        $diffDays = ($checkInTs - $ref) / 86400;
        return $diffDays >= 3;
    }
}
