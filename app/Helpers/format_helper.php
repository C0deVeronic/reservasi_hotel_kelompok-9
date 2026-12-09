<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('format_rupiah_singkat')) {
    function format_rupiah_singkat($angka): string
    {
        $val = (float) $angka;
        if (abs($val) >= 1000000) {
            return str_replace('.', ',', (string) round($val / 1000000, 1)) . ' jt';
        }
        if (abs($val) >= 1000) {
            return round($val / 1000) . ' rb';
        }
        return (string) round($val);
    }
}

if (! function_exists('format_tanggal')) {
    function format_tanggal(?string $date): string
    {
        if (empty($date)) {
            return '-';
        }
        $ts = strtotime($date);
        return $ts ? date('d-m-Y', $ts) : '-';
    }
}

if (! function_exists('format_datetime')) {
    function format_datetime(?string $datetime): string
    {
        if (empty($datetime)) {
            return '-';
        }
        $ts = strtotime($datetime);
        return $ts ? date('d-m-Y H:i', $ts) : '-';
    }
}

if (! function_exists('label_status')) {
    function label_status(string $status): string
    {
        $map = [
            'menunggu'     => 'Menunggu',
            'dikonfirmasi' => 'Dikonfirmasi',
            'check_in'     => 'Check-In',
            'selesai'      => 'Selesai',
            'dibatalkan'   => 'Dibatalkan',
            'ditolak'      => 'Ditolak',
            'berhasil'     => 'Berhasil',
            'gagal'        => 'Gagal',
            'dikembalikan' => 'Dikembalikan',
            'perbaikan'    => 'Perlu Perbaikan',
            'diajukan'     => 'Diajukan',
            'disetujui'    => 'Disetujui',
            'benar'        => 'Benar',
            'salah'        => 'Salah',
            'tersedia'      => 'Tersedia',
            'perawatan'     => 'Perawatan',
            'tidak aktif'   => 'Tidak Aktif',
            'belum'         => 'Belum Terverifikasi',
            'terverifikasi' => 'Terverifikasi',
        ];
        return $map[$status] ?? ucfirst($status);
    }
}

if (! function_exists('room_image_url')) {
    function room_image_url(?string $imagePath): ?string
    {
        if (empty($imagePath)) {
            return null;
        }
        $safeName = basename($imagePath);
        if (! is_file(FCPATH . 'uploads/rooms/' . $safeName)) {
            return null;
        }
        return base_url('uploads/rooms/' . $safeName);
    }
}
