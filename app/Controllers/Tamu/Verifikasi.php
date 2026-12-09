<?php

namespace App\Controllers\Tamu;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Verifikasi extends BaseController
{
    public function index()
    {
        $userId = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if ($user) {
            session()->set('verification_status', $user['verification_status']);
        }

        return view('tamu/verifikasi', [
            'title' => 'Verifikasi Akun',
            'user'  => $user,
        ]);
    }

    public function submit()
    {
        $userId = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (! $user) {
            return redirect()->to('/login');
        }

        if ($user['verification_status'] === 'terverifikasi') {
            return redirect()->to('/tamu/verifikasi')->with('success', 'Akun Anda sudah terverifikasi.');
        }

        $rules = [
            'id_number' => 'required|min_length[6]|max_length[30]',
            'id_photo'  => 'uploaded[id_photo]|max_size[id_photo,2048]|ext_in[id_photo,jpg,jpeg,png]|mime_in[id_photo,image/jpeg,image/png]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('id_photo');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->with('error', 'Berkas foto identitas tidak valid.');
        }

        $uploadDir = WRITEPATH . 'uploads/identities';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $randomName = $file->getRandomName();
        $file->move($uploadDir, $randomName);

        $idNumber = trim((string) $this->request->getPost('id_number'));
        $userModel->update($userId, [
            'id_number'           => $idNumber,
            'id_photo_path'       => $randomName,
            'verification_status' => 'menunggu',
            'verification_note'   => null,
        ]);
        $userModel->syncRoleProfile($userId, 'pengguna', ['no_ktp' => $idNumber]);

        session()->set('verification_status', 'menunggu');

        return redirect()->to('/tamu/verifikasi')->with('success', 'Data verifikasi berhasil dikirim. Menunggu pemeriksaan staf.');
    }
}
