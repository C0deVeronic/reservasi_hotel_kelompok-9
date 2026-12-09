<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $db = $this->db;
        $now = date('Y-m-d H:i:s');
        $passwordHash = password_hash('password123', PASSWORD_DEFAULT);

        // 1. Users: 1 admin, 1 manajer, 1 karyawan, 3 pengguna (terverifikasi, menunggu, belum)
        $users = [
            [
                'full_name'           => 'Administrator Hotel',
                'email'               => 'admin@hotel.test',
                'password_hash'       => $passwordHash,
                'phone'               => '08110000001',
                'role'                => 'admin',
                'verification_status' => 'terverifikasi',
                'id_number'           => null,
                'verified_by'         => null,
                'verified_at'         => $now,
                'created_at'          => $now,
            ],
            [
                'full_name'           => 'Manajer Operasional',
                'email'               => 'manajer@hotel.test',
                'password_hash'       => $passwordHash,
                'phone'               => '08110000002',
                'role'                => 'manajer',
                'verification_status' => 'terverifikasi',
                'id_number'           => null,
                'verified_by'         => null,
                'verified_at'         => $now,
                'created_at'          => $now,
            ],
            [
                'full_name'           => 'Staf Resepsionis',
                'email'               => 'karyawan@hotel.test',
                'password_hash'       => $passwordHash,
                'phone'               => '08110000003',
                'role'                => 'karyawan',
                'verification_status' => 'terverifikasi',
                'id_number'           => null,
                'verified_by'         => null,
                'verified_at'         => $now,
                'created_at'          => $now,
            ],
            [
                'full_name'           => 'Budi Santoso',
                'email'               => 'budi@tamu.test',
                'password_hash'       => $passwordHash,
                'phone'               => '081234567801',
                'role'                => 'pengguna',
                'verification_status' => 'terverifikasi',
                'id_number'           => '3174011205950012',
                'verified_by'         => 3,
                'verified_at'         => $now,
                'created_at'          => $now,
            ],
            [
                'full_name'           => 'Siti Rahmawati',
                'email'               => 'siti@tamu.test',
                'password_hash'       => $passwordHash,
                'phone'               => '081234567802',
                'role'                => 'pengguna',
                'verification_status' => 'menunggu',
                'id_number'           => '3275024508980004',
                'verified_by'         => null,
                'verified_at'         => null,
                'created_at'          => $now,
            ],
            [
                'full_name'           => 'Andi Pratama',
                'email'               => 'andi@tamu.test',
                'password_hash'       => $passwordHash,
                'phone'               => '081234567803',
                'role'                => 'pengguna',
                'verification_status' => 'belum',
                'id_number'           => null,
                'verified_by'         => null,
                'verified_at'         => null,
                'created_at'          => $now,
            ],
        ];
        $db->table('users')->insertBatch($users);

        $adminId    = 1;
        $manajerId  = 2;
        $karyawanId = 3;
        $budiId     = 4;
        $sitiId     = 5;
        $andiId     = 6;

        // 1b. Profil peran (admin, manager, karyawan, tamu)
        $db->table('admin')->insert([
            'user_id'    => $adminId,
            'kode_admin' => 'ADM-001',
        ]);
        $db->table('manager')->insert([
            'user_id'    => $manajerId,
            'departemen' => 'Operasional',
        ]);
        $db->table('karyawan')->insert([
            'user_id' => $karyawanId,
            'nip'     => '199001012020011001',
            'shift'   => 'Pagi',
        ]);
        $db->table('tamu')->insertBatch([
            ['user_id' => $budiId, 'no_ktp' => '3174011205950012', 'alamat' => 'Jl. Merdeka No. 10, Jakarta'],
            ['user_id' => $sitiId, 'no_ktp' => '3275024508980004', 'alamat' => 'Jl. Sudirman No. 25, Bekasi'],
            ['user_id' => $andiId, 'no_ktp' => null, 'alamat' => null],
        ]);

        // 2. Room Types (3 tipe kamar)
        $roomTypes = [
            [
                'name'            => 'Standard',
                'description'     => 'Kamar standar untuk perjalanan bisnis atau singgah singkat.',
                'capacity'        => 2,
                'facilities'      => 'AC, TV LED, Wi-Fi, Kamar Mandi Dalam, Meja Kerja',
                'price_per_night' => 350000,
            ],
            [
                'name'            => 'Deluxe',
                'description'     => 'Kamar lebih luas dengan area duduk tambahan.',
                'capacity'        => 3,
                'facilities'      => 'AC, TV LED 42", Wi-Fi, Kulkas Mini, Pembuat Kopi/Teh, Sofa',
                'price_per_night' => 550000,
            ],
            [
                'name'            => 'Suite',
                'description'     => 'Kamar keluarga dengan ruang tamu terpisah.',
                'capacity'        => 4,
                'facilities'      => 'AC, Smart TV, Wi-Fi, Ruang Tamu, Bathtub, Kulkas Mini, Sarapan',
                'price_per_night' => 950000,
            ],
        ];
        $db->table('room_types')->insertBatch($roomTypes);

        // 3. Rooms (10 kamar)
        $rooms = [
            ['room_type_id' => 1, 'room_number' => '101', 'status' => 'tersedia',   'image_path' => 'room-standard.jpg'],
            ['room_type_id' => 1, 'room_number' => '102', 'status' => 'tersedia',   'image_path' => 'room-standard.jpg'],
            ['room_type_id' => 1, 'room_number' => '103', 'status' => 'tersedia',   'image_path' => 'room-standard.jpg'],
            ['room_type_id' => 1, 'room_number' => '104', 'status' => 'perawatan',  'image_path' => 'room-standard.jpg'],
            ['room_type_id' => 2, 'room_number' => '201', 'status' => 'tersedia',   'image_path' => 'room-deluxe.jpg'],
            ['room_type_id' => 2, 'room_number' => '202', 'status' => 'tersedia',   'image_path' => 'room-deluxe.jpg'],
            ['room_type_id' => 2, 'room_number' => '203', 'status' => 'tersedia',   'image_path' => 'room-deluxe.jpg'],
            ['room_type_id' => 2, 'room_number' => '204', 'status' => 'tersedia',   'image_path' => 'room-deluxe.jpg'],
            ['room_type_id' => 3, 'room_number' => '301', 'status' => 'tersedia',   'image_path' => 'room-suite.jpg'],
            ['room_type_id' => 3, 'room_number' => '302', 'status' => 'tersedia',   'image_path' => 'room-suite.jpg'],
        ];
        $db->table('rooms')->insertBatch($rooms);

        // Helper tanggal relatif terhadap hari ini agar demo selalu relevan
        $d = static fn(int $offsetDays): string => date('Y-m-d', strtotime("{$offsetDays} days"));
        $dt = static fn(int $offsetDays, string $time = '10:00:00'): string => date('Y-m-d', strtotime("{$offsetDays} days")) . ' ' . $time;

        // 4. Bookings + Payments + Booking Logs selama 14 hari terakhir + mendatang
        // Pajak 10% dihitung pada payments.amount
        $sampleBookings = [
            // Selesai (12 hari lalu - 10 hari lalu) -> bayar berhasil 12 hari lalu
            [
                'user_id' => $budiId, 'room_id' => 1, 'check_in' => $d(-12), 'check_out' => $d(-10),
                'guest_count' => 2, 'total_price' => 700000, 'status' => 'selesai', 'created_at' => $dt(-13, '09:00:00'),
                'pay' => ['status' => 'berhasil', 'method' => 'Transfer Bank', 'date' => $dt(-12, '11:00:00'), 'ref' => 'TRX-001', 'ver_by' => $manajerId, 'ver_at' => $dt(-12, '12:00:00')],
            ],
            // Selesai (10 hari lalu - 8 hari lalu) -> bayar berhasil 10 hari lalu
            [
                'user_id' => $sitiId, 'room_id' => 5, 'check_in' => $d(-10), 'check_out' => $d(-8),
                'guest_count' => 2, 'total_price' => 1100000, 'status' => 'selesai', 'created_at' => $dt(-11, '14:00:00'),
                'pay' => ['status' => 'berhasil', 'method' => 'Transfer Bank', 'date' => $dt(-10, '10:30:00'), 'ref' => 'TRX-002', 'ver_by' => $manajerId, 'ver_at' => $dt(-10, '11:15:00')],
            ],
            // Dibatalkan + Refund (refund diproses 8 hari lalu)
            [
                'user_id' => $budiId, 'room_id' => 9, 'check_in' => $d(-3), 'check_out' => $d(-1),
                'guest_count' => 3, 'total_price' => 1900000, 'status' => 'dibatalkan', 'created_at' => $dt(-9, '08:00:00'),
                'pay' => ['status' => 'dikembalikan', 'method' => 'Transfer Bank', 'date' => $dt(-9, '09:00:00'), 'ref' => 'TRX-003', 'ver_by' => $manajerId, 'ver_at' => $dt(-9, '09:30:00'), 'refund_at' => $dt(-8, '15:00:00')],
            ],
            // Selesai (7 hari lalu - 5 hari lalu)
            [
                'user_id' => $sitiId, 'room_id' => 2, 'check_in' => $d(-7), 'check_out' => $d(-5),
                'guest_count' => 1, 'total_price' => 700000, 'status' => 'selesai', 'created_at' => $dt(-8, '13:00:00'),
                'pay' => ['status' => 'berhasil', 'method' => 'QRIS', 'date' => $dt(-7, '10:00:00'), 'ref' => 'TRX-004', 'ver_by' => $manajerId, 'ver_at' => $dt(-7, '10:20:00')],
            ],
            // Selesai (5 hari lalu - 3 hari lalu)
            [
                'user_id' => $budiId, 'room_id' => 6, 'check_in' => $d(-5), 'check_out' => $d(-3),
                'guest_count' => 3, 'total_price' => 1100000, 'status' => 'selesai', 'created_at' => $dt(-6, '16:00:00'),
                'pay' => ['status' => 'berhasil', 'method' => 'Transfer Bank', 'date' => $dt(-5, '09:30:00'), 'ref' => 'TRX-005', 'ver_by' => $manajerId, 'ver_at' => $dt(-5, '10:00:00')],
            ],
            // Ditolak (4 hari lalu)
            [
                'user_id' => $sitiId, 'room_id' => 3, 'check_in' => $d(-4), 'check_out' => $d(-2),
                'guest_count' => 2, 'total_price' => 700000, 'status' => 'ditolak', 'created_at' => $dt(-5, '17:00:00'),
                'pay' => ['status' => 'gagal', 'method' => 'Transfer Bank', 'date' => $dt(-4, '08:00:00'), 'ref' => 'TRX-006', 'ver_by' => $manajerId, 'ver_at' => $dt(-4, '09:00:00'), 'note' => 'Nominal transfer tidak sesuai.'],
            ],
            // Selesai (3 hari lalu - 1 hari lalu)
            [
                'user_id' => $budiId, 'room_id' => 9, 'check_in' => $d(-3), 'check_out' => $d(-1),
                'guest_count' => 4, 'total_price' => 1900000, 'status' => 'selesai', 'created_at' => $dt(-4, '11:00:00'),
                'pay' => ['status' => 'berhasil', 'method' => 'Transfer Bank', 'date' => $dt(-3, '12:00:00'), 'ref' => 'TRX-007', 'ver_by' => $manajerId, 'ver_at' => $dt(-3, '12:30:00')],
            ],
            // Dibatalkan + Refund (refund 2 hari lalu)
            [
                'user_id' => $sitiId, 'room_id' => 7, 'check_in' => $d(4), 'check_out' => $d(6),
                'guest_count' => 2, 'total_price' => 1100000, 'status' => 'dibatalkan', 'created_at' => $dt(-3, '14:00:00'),
                'pay' => ['status' => 'dikembalikan', 'method' => 'QRIS', 'date' => $dt(-3, '14:30:00'), 'ref' => 'TRX-008', 'ver_by' => $manajerId, 'ver_at' => $dt(-3, '15:00:00'), 'refund_at' => $dt(-2, '11:00:00')],
            ],
            // Check-In aktif (kemarin - besok)
            [
                'user_id' => $budiId, 'room_id' => 1, 'check_in' => $d(-1), 'check_out' => $d(1),
                'guest_count' => 2, 'total_price' => 700000, 'status' => 'check_in', 'created_at' => $dt(-2, '10:00:00'),
                'pay' => ['status' => 'berhasil', 'method' => 'Transfer Bank', 'date' => $dt(-1, '09:00:00'), 'ref' => 'TRX-009', 'ver_by' => $manajerId, 'ver_at' => $dt(-1, '09:30:00')],
            ],
            // Dikonfirmasi (hari ini - lusa)
            [
                'user_id' => $sitiId, 'room_id' => 5, 'check_in' => $d(0), 'check_out' => $d(2),
                'guest_count' => 2, 'total_price' => 1100000, 'status' => 'dikonfirmasi', 'created_at' => $dt(-1, '15:00:00'),
                'pay' => ['status' => 'berhasil', 'method' => 'Transfer Bank', 'date' => $dt(0, '08:30:00'), 'ref' => 'TRX-010', 'ver_by' => $manajerId, 'ver_at' => $dt(0, '09:00:00')],
            ],
            // Menunggu verifikasi (lusa - +4 hari)
            [
                'user_id' => $budiId, 'room_id' => 10, 'check_in' => $d(2), 'check_out' => $d(4),
                'guest_count' => 3, 'total_price' => 1900000, 'status' => 'menunggu', 'created_at' => $dt(0, '07:00:00'),
                'pay' => ['status' => 'menunggu', 'method' => 'Transfer Bank', 'date' => $dt(0, '07:15:00'), 'ref' => 'TRX-011', 'ver_by' => null, 'ver_at' => null],
            ],
        ];

        foreach ($sampleBookings as $item) {
            $pay = $item['pay'];
            unset($item['pay']);

            $db->table('bookings')->insert($item);
            $bookingId = (int) $db->insertID();

            $amountWithTax = round($item['total_price'] * 1.10, 2);
            $db->table('payments')->insert([
                'booking_id'            => $bookingId,
                'amount'                => $amountWithTax,
                'payment_method'        => $pay['method'],
                'payment_date'          => $pay['date'],
                'status'                => $pay['status'],
                'transaction_reference' => $pay['ref'],
                'proof_path'            => null,
                'verified_by'           => $pay['ver_by'],
                'verified_at'           => $pay['ver_at'],
                'refunded_at'           => $pay['refund_at'] ?? null,
                'note'                  => $pay['note'] ?? null,
            ]);

            // Log awal
            $db->table('booking_logs')->insert([
                'booking_id' => $bookingId,
                'old_status' => null,
                'new_status' => 'menunggu',
                'changed_by' => $item['user_id'],
                'created_at' => $item['created_at'],
            ]);

            if ($item['status'] !== 'menunggu') {
                if (in_array($item['status'], ['dikonfirmasi', 'check_in', 'selesai'], true)) {
                    $db->table('booking_logs')->insert([
                        'booking_id' => $bookingId,
                        'old_status' => 'menunggu',
                        'new_status' => 'dikonfirmasi',
                        'changed_by' => $manajerId,
                        'created_at' => $pay['ver_at'] ?? $item['created_at'],
                    ]);
                }
                if (in_array($item['status'], ['check_in', 'selesai'], true)) {
                    $db->table('booking_logs')->insert([
                        'booking_id' => $bookingId,
                        'old_status' => 'dikonfirmasi',
                        'new_status' => 'check_in',
                        'changed_by' => $karyawanId,
                        'created_at' => $item['check_in'] . ' 14:00:00',
                    ]);
                }
                if ($item['status'] === 'selesai') {
                    $db->table('booking_logs')->insert([
                        'booking_id' => $bookingId,
                        'old_status' => 'check_in',
                        'new_status' => 'selesai',
                        'changed_by' => $karyawanId,
                        'created_at' => $item['check_out'] . ' 11:30:00',
                    ]);
                }
                if (in_array($item['status'], ['dibatalkan', 'ditolak'], true)) {
                    $db->table('booking_logs')->insert([
                        'booking_id' => $bookingId,
                        'old_status' => 'menunggu',
                        'new_status' => $item['status'],
                        'changed_by' => $item['status'] === 'ditolak' ? $manajerId : $karyawanId,
                        'created_at' => $pay['refund_at'] ?? $pay['ver_at'] ?? $item['created_at'],
                    ]);
                }
            }
        }

        // 5. Booking Request contoh (1 disetujui pembatalan, 1 diajukan perubahan)
        $db->table('booking_requests')->insertBatch([
            [
                'booking_id'    => 3,
                'type'          => 'pembatalan',
                'new_check_in'  => null,
                'new_check_out' => null,
                'new_room_id'   => null,
                'status'        => 'disetujui',
                'note'          => 'Pembatalan diajukan H-5, memenuhi syarat refund penuh.',
                'handled_by'    => $karyawanId,
                'created_at'    => $dt(-8, '10:00:00'),
            ],
            [
                'booking_id'    => 10,
                'type'          => 'perubahan',
                'new_check_in'  => $d(1),
                'new_check_out' => $d(3),
                'new_room_id'   => 6,
                'status'        => 'diajukan',
                'note'          => 'Mohon geser tanggal check-in ke besok.',
                'handled_by'    => null,
                'created_at'    => $dt(0, '09:30:00'),
            ],
        ]);

        // 6. Daily Reports + Daily Expenses selama 14 hari terakhir
        $reportsSeed = [
            ['offset' => -12, 'ci' => 1, 'co' => 0, 'pay' => 770000,  'status' => 'benar',    'note' => 'Sesuai data sistem.', 'expenses' => [['Kebersihan', 'Detergen & perlengkapan laundry', 120000]]],
            ['offset' => -10, 'ci' => 1, 'co' => 1, 'pay' => 1210000, 'status' => 'benar',    'note' => 'Data cocok.', 'expenses' => [['Listrik & Air', 'Pengisian token listrik lobby', 250000], ['Perlengkapan', 'Sabun & sikat gigi tamu', 95000]]],
            ['offset' => -7,  'ci' => 1, 'co' => 0, 'pay' => 770000,  'status' => 'benar',    'note' => 'Terverifikasi.', 'expenses' => [['Pemeliharaan', 'Perbaikan kran kamar 104', 180000]]],
            ['offset' => -5,  'ci' => 1, 'co' => 1, 'pay' => 1210000, 'status' => 'benar',    'note' => 'Sesuai.', 'expenses' => [['Konsumsi', 'Kopi, teh, dan gula kamar', 150000]]],
            ['offset' => -3,  'ci' => 1, 'co' => 1, 'pay' => 2090000, 'status' => 'salah',    'note' => 'Mohon periksa kembali rincian biaya laundry.', 'expenses' => [['Kebersihan', 'Cuci sprei dan handuk eksternal', 220000]]],
            ['offset' => -1,  'ci' => 1, 'co' => 1, 'pay' => 770000,  'status' => 'diajukan', 'note' => null, 'expenses' => [['Operasional', 'Kertas struk dan ATK resepsionis', 85000]]],
        ];

        foreach ($reportsSeed as $rep) {
            $rDate = $d($rep['offset']);
            $db->table('daily_reports')->insert([
                'report_date'            => $rDate,
                'created_by'             => $karyawanId,
                'summary'                => 'Rekap operasional harian tanggal ' . date('d-m-Y', strtotime($rDate)) . '.',
                'total_checkin'          => $rep['ci'],
                'total_checkout'         => $rep['co'],
                'total_payment_received' => $rep['pay'],
                'status'                 => $rep['status'],
                'review_note'            => $rep['note'],
                'reviewed_by'            => $rep['status'] !== 'diajukan' ? $manajerId : null,
                'reviewed_at'            => $rep['status'] !== 'diajukan' ? $dt($rep['offset'], '21:00:00') : null,
                'created_at'             => $dt($rep['offset'], '20:00:00'),
            ]);
            $reportId = (int) $db->insertID();

            foreach ($rep['expenses'] as $exp) {
                $db->table('daily_expenses')->insert([
                    'report_id'   => $reportId,
                    'category'    => $exp[0],
                    'description' => $exp[1],
                    'amount'      => $exp[2],
                    'created_at'  => $dt($rep['offset'], '20:00:00'),
                ]);
            }
        }
    }
}
