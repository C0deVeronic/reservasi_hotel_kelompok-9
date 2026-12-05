<?php

namespace App\Controllers\Karyawan;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Verifikasi extends BaseController
{
    private function baseRoute(): string
    {
        return session()->get('role') === 'admin' ? 'admin/verifikasi' : 'karyawan/verifikasi';
    }

    public function index()
    {
        $userModel = new UserModel();
        $status = $this->request->getGet('status');

        return view('karyawan/verifikasi/index', [
            'title'     => 'Verifikasi Akun Tamu',
            'users'     => $userModel->getVerifications($status ? (string) $status : null),
            'status'    => $status,
            'baseRoute' => $this->baseRoute(),
        ]);
    }

    public function detail(int $userId)
    {
        $userModel = new UserModel();
        $user = $userModel->getVerificationDetail($userId);
        if (! $user) {
            return redirect()->to($this->baseRoute())->with('error', 'Data pengguna tidak ditemukan.');
        }

        return view('karyawan/verifikasi/detail', [
            'title'     => 'Detail Verifikasi Akun',
            'user'      => $user,
            'baseRoute' => $this->baseRoute(),
        ]);
    }

    public function approve(int $userId)
    {
        $userModel = new UserModel();
        $user = $userModel->getVerificationDetail($userId);
        if (! $user) {
            return redirect()->to($this->baseRoute())->with('error', 'Data pengguna tidak ditemukan.');
        }

        $userModel->update($userId, [
            'verification_status' => 'terverifikasi',
            'verified_by'         => (int) session()->get('user_id'),
            'verified_at'         => date('Y-m-d H:i:s'),
            'verification_note'   => null,
        ]);

        return redirect()->to($this->baseRoute())->with('success', 'Akun tamu berhasil diverifikasi.');
    }

    public function reject(int $userId)
    {
        $userModel = new UserModel();
        $user = $userModel->getVerificationDetail($userId);
        if (! $user) {
            return redirect()->to($this->baseRoute())->with('error', 'Data pengguna tidak ditemukan.');
        }

        $note = trim((string) $this->request->getPost('verification_note'));
        if ($note === '') {
            return redirect()->back()->with('error', 'Catatan alasan penolakan wajib diisi.');
        }

        $userModel->update($userId, [
            'verification_status' => 'ditolak',
            'verified_by'         => (int) session()->get('user_id'),
            'verified_at'         => date('Y-m-d H:i:s'),
            'verification_note'   => mb_substr($note, 0, 200),
        ]);

        return redirect()->to($this->baseRoute())->with('success', 'Verifikasi akun ditolak dan catatan dikirim ke tamu.');
    }
}
