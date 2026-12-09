<?php

namespace App\Models;

use CodeIgniter\Model;

class RoomModel extends Model
{
    protected $table            = 'rooms';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'room_type_id',
        'room_number',
        'status',
        'image_path',
    ];

    public function getAllWithType(): array
    {
        return $this->select('rooms.*, room_types.name AS type_name, room_types.capacity, room_types.price_per_night, room_types.facilities')
            ->join('room_types', 'room_types.id = rooms.room_type_id')
            ->orderBy('rooms.room_number', 'ASC')
            ->findAll();
    }

    public function getWithType(int $roomId): ?array
    {
        return $this->select('rooms.*, room_types.name AS type_name, room_types.capacity, room_types.price_per_night, room_types.facilities, room_types.description')
            ->join('room_types', 'room_types.id = rooms.room_type_id')
            ->where('rooms.id', $roomId)
            ->first();
    }

    public function hasBookings(int $roomId): bool
    {
        return $this->db->table('bookings')->where('room_id', $roomId)->countAllResults() > 0;
    }

    /**
     * Mencari kamar berstatus 'tersedia' dengan kapasitas mencukupi
     * dan tidak bentrok dengan booking aktif pada rentang tanggal.
     */
    public function getAvailableRooms(string $checkIn, string $checkOut, int $guestCount, ?int $excludeBookingId = null): array
    {
        $sql = "SELECT r.*, rt.name AS type_name, rt.capacity, rt.price_per_night, rt.facilities, rt.description
                FROM rooms r
                INNER JOIN room_types rt ON rt.id = r.room_type_id
                WHERE r.status = 'tersedia'
                  AND rt.capacity >= ?
                  AND NOT EXISTS (
                      SELECT 1 FROM bookings b
                      WHERE b.room_id = r.id
                        AND b.status IN ('menunggu', 'dikonfirmasi', 'check_in')
                        AND ? < b.check_out
                        AND ? > b.check_in";

        $params = [$guestCount, $checkIn, $checkOut];
        if ($excludeBookingId !== null) {
            $sql .= " AND b.id != ?";
            $params[] = $excludeBookingId;
        }

        $sql .= ") ORDER BY rt.price_per_night ASC, r.room_number ASC";

        return $this->db->query($sql, $params)->getResultArray();
    }

    /**
     * Mengambil data jadwal ketersediaan kamar (dikonfirmasi / check_in) untuk bulan tertentu.
     */
    public function getScheduleGrid(int $year, int $month): array
    {
        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $daysInMonth = (int) date('t', strtotime($startDate));
        $endDate = sprintf('%04d-%02d-%02d', $year, $month, $daysInMonth);
        $nextMonthStart = date('Y-m-d', strtotime($startDate . ' +1 month'));

        $rooms = $this->getAllWithType();

        $bookings = $this->db->table('bookings b')
            ->select('b.id, b.room_id, b.check_in, b.check_out, b.status, u.full_name AS guest_name')
            ->join('users u', 'u.id = b.user_id')
            ->whereIn('b.status', ['dikonfirmasi', 'check_in'])
            ->where('b.check_in <', $nextMonthStart)
            ->where('b.check_out >', $startDate)
            ->get()
            ->getResultArray();

        $occupied = [];
        foreach ($bookings as $b) {
            $roomId = (int) $b['room_id'];
            $cur = max($startDate, $b['check_in']);
            $limit = min($nextMonthStart, $b['check_out']);
            while ($cur < $limit) {
                $day = (int) date('j', strtotime($cur));
                $occupied[$roomId][$day] = [
                    'booking_id' => $b['id'],
                    'status'     => $b['status'],
                    'guest_name' => $b['guest_name'],
                ];
                $cur = date('Y-m-d', strtotime($cur . ' +1 day'));
            }
        }

        return [
            'year'        => $year,
            'month'       => $month,
            'daysInMonth' => $daysInMonth,
            'rooms'       => $rooms,
            'occupied'    => $occupied,
        ];
    }
}
