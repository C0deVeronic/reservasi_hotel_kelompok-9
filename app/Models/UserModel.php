<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'full_name',
        'email',
        'password_hash',
        'phone',
        'role',
        'verification_status',
        'id_number',
        'id_photo_path',
        'verified_by',
        'verified_at',
        'verification_note',
        'created_at',
    ];

    public function findByEmail(string $email): ?array
    {
        return $this->where('email', $email)->first();
    }

    public function isVerified(int $userId): bool
    {
        $user = $this->select('verification_status')->find($userId);
        return $user !== null && $user['verification_status'] === 'terverifikasi';
    }

    public function getVerifications(?string $status = null): array
    {
        $builder = $this->db->table('users u')
            ->select('u.*, v.full_name AS verifier_name')
            ->join('users v', 'v.id = u.verified_by', 'left')
            ->where('u.role', 'pengguna');

        if (! empty($status)) {
            $builder->where('u.verification_status', $status);
        }

        return $builder->orderBy("FIELD(u.verification_status, 'menunggu', 'ditolak', 'belum', 'terverifikasi')", '', false)
            ->orderBy('u.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getVerificationDetail(int $userId): ?array
    {
        return $this->db->table('users u')
            ->select('u.*, v.full_name AS verifier_name')
            ->join('users v', 'v.id = u.verified_by', 'left')
            ->where('u.id', $userId)
            ->where('u.role', 'pengguna')
            ->get()
            ->getRowArray();
    }

    public static function maskIdNumber(?string $idNumber): string
    {
        if (empty($idNumber)) {
            return '-';
        }
        $len = strlen($idNumber);
        if ($len <= 6) {
            return str_repeat('•', $len);
        }
        return substr($idNumber, 0, 4) . str_repeat('•', $len - 8) . substr($idNumber, -4);
    }

    public function hasRelatedData(int $userId): bool
    {
        $db = $this->db;
        if ($db->table('bookings')->where('user_id', $userId)->countAllResults() > 0) {
            return true;
        }
        if ($db->table('daily_reports')->where('created_by', $userId)->countAllResults() > 0) {
            return true;
        }
        if ($db->table('booking_logs')->where('changed_by', $userId)->countAllResults() > 0) {
            return true;
        }
        return false;
    }

    /**
     * Mengambil data profil peran dari tabel admin/manager/karyawan/tamu sesuai role.
     */
    public function getRoleProfile(int $userId, string $role): array
    {
        $tableMap = [
            'admin'    => 'admin',
            'manajer'  => 'manager',
            'karyawan' => 'karyawan',
            'pengguna' => 'tamu',
        ];
        $table = $tableMap[$role] ?? null;
        if ($table === null || ! $this->db->tableExists($table)) {
            return [];
        }

        return $this->db->table($table)->where('user_id', $userId)->get()->getRowArray() ?? [];
    }

    /**
     * Menyinkronkan baris profil peran di tabel admin/manager/karyawan/tamu saat user dibuat/diubah.
     */
    public function syncRoleProfile(int $userId, string $role, array $profileData = []): void
    {
        $tableMap = [
            'admin'    => ['table' => 'admin',    'fields' => ['kode_admin']],
            'manajer'  => ['table' => 'manager',  'fields' => ['departemen']],
            'karyawan' => ['table' => 'karyawan', 'fields' => ['nip', 'shift']],
            'pengguna' => ['table' => 'tamu',     'fields' => ['no_ktp', 'alamat']],
        ];

        if (! isset($tableMap[$role])) {
            return;
        }

        // Hapus baris di tabel peran lain jika role berubah
        foreach ($tableMap as $r => $cfg) {
            if ($r !== $role && $this->db->tableExists($cfg['table'])) {
                $this->db->table($cfg['table'])->where('user_id', $userId)->delete();
            }
        }

        $targetTable = $tableMap[$role]['table'];
        if (! $this->db->tableExists($targetTable)) {
            return;
        }

        $payload = [];
        foreach ($tableMap[$role]['fields'] as $field) {
            if (array_key_exists($field, $profileData)) {
                $val = trim((string) $profileData[$field]);
                $payload[$field] = $val !== '' ? $val : null;
            }
        }

        $existing = $this->db->table($targetTable)->where('user_id', $userId)->get()->getRowArray();
        if ($existing) {
            if (! empty($payload)) {
                $this->db->table($targetTable)->where('user_id', $userId)->update($payload);
            }
        } else {
            $payload['user_id'] = $userId;
            $this->db->table($targetTable)->insert($payload);
        }
    }
}
