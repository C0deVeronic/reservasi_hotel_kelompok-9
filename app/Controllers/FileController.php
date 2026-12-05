<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PaymentModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class FileController extends BaseController
{
    public function proof(int $paymentId)
    {
        $paymentModel = new PaymentModel();
        $payment = $paymentModel->find($paymentId);
        if (! $payment || empty($payment['proof_path'])) {
            throw PageNotFoundException::forPageNotFound('Bukti pembayaran tidak ditemukan.');
        }

        $bookingModel = new BookingModel();
        $booking = $bookingModel->find((int) $payment['booking_id']);
        if (! $booking) {
            throw PageNotFoundException::forPageNotFound();
        }

        $role   = (string) session()->get('role');
        $userId = (int) session()->get('user_id');

        // Hanya pemilik booking atau staf (admin, manajer, karyawan) yang boleh mengakses
        if ($role === 'pengguna' && (int) $booking['user_id'] !== $userId) {
            return $this->response->setStatusCode(403, 'Akses ditolak.');
        }
        if (! in_array($role, ['pengguna', 'admin', 'manajer', 'karyawan'], true)) {
            return $this->response->setStatusCode(403, 'Akses ditolak.');
        }

        $safeName = basename($payment['proof_path']);
        $fullPath = WRITEPATH . 'uploads/proofs/' . $safeName;
        if (! is_file($fullPath)) {
            throw PageNotFoundException::forPageNotFound('Berkas tidak ditemukan di server.');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = $finfo ? finfo_file($finfo, $fullPath) : 'application/octet-stream';
        if ($finfo) {
            finfo_close($finfo);
        }

        return $this->response
            ->setHeader('Content-Type', (string) $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . $safeName . '"')
            ->setBody((string) file_get_contents($fullPath));
    }

    public function identity(int $userId)
    {
        $role     = (string) session()->get('role');
        $loggedId = (int) session()->get('user_id');

        // Hanya Karyawan, Admin, atau pemilik akun itu sendiri yang boleh mengakses foto identitas
        $allowed = in_array($role, ['karyawan', 'admin'], true) || ($role === 'pengguna' && $loggedId === $userId);
        if (! $allowed) {
            return $this->response->setStatusCode(403, 'Akses ditolak.');
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);
        if (! $user || empty($user['id_photo_path'])) {
            throw PageNotFoundException::forPageNotFound('Foto identitas tidak ditemukan.');
        }

        $safeName = basename($user['id_photo_path']);
        $fullPath = WRITEPATH . 'uploads/identities/' . $safeName;
        if (! is_file($fullPath)) {
            throw PageNotFoundException::forPageNotFound('Berkas tidak ditemukan di server.');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = $finfo ? finfo_file($finfo, $fullPath) : 'application/octet-stream';
        if ($finfo) {
            finfo_close($finfo);
        }

        return $this->response
            ->setHeader('Content-Type', (string) $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . $safeName . '"')
            ->setBody((string) file_get_contents($fullPath));
    }
}
