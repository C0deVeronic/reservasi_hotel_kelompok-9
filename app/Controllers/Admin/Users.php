<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    private const ROLES = ['admin', 'manajer', 'karyawan', 'pengguna'];

    public function index()
    {
        $userModel = new UserModel();
        return view('admin/users/index', [
            'title' => 'Kelola Akun',
            'users' => $userModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/users/form', [
            'title'   => 'Tambah Akun',
            'user'    => null,
            'profile' => [],
            'roles'   => self::ROLES,
        ]);
    }

    public function store()
    {
        $rules = [
            'full_name' => 'required|min_length[3]|max_length[100]',
            'email'     => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'phone'     => 'permit_empty|max_length[20]',
            'role'      => 'required|in_list[admin,manajer,karyawan,pengguna]',
            'password'  => 'required|min_length[6]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $role = (string) $this->request->getPost('role');
        $userModel = new UserModel();
        $userId = $userModel->insert([
            'full_name'           => trim((string) $this->request->getPost('full_name')),
            'email'               => trim((string) $this->request->getPost('email')),
            'phone'               => trim((string) $this->request->getPost('phone')),
            'role'                => $role,
            'verification_status' => $role === 'pengguna' ? 'belum' : 'terverifikasi',
            'password_hash'       => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'created_at'          => date('Y-m-d H:i:s'),
        ], true);

        $userModel->syncRoleProfile((int) $userId, $role, $this->extractProfileInput());

        return redirect()->to('/admin/users')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Akun tidak ditemukan.');
        }

        return view('admin/users/form', [
            'title'   => 'Ubah Akun',
            'user'    => $user,
            'profile' => $userModel->getRoleProfile($id, (string) $user['role']),
            'roles'   => self::ROLES,
        ]);
    }

    public function update(int $id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Akun tidak ditemukan.');
        }

        $rules = [
            'full_name' => 'required|min_length[3]|max_length[100]',
            'email'     => "required|valid_email|max_length[150]|is_unique[users.email,id,{$id}]",
            'phone'     => 'permit_empty|max_length[20]',
            'role'      => 'required|in_list[admin,manajer,karyawan,pengguna]',
            'password'  => 'permit_empty|min_length[6]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'email'     => trim((string) $this->request->getPost('email')),
            'phone'     => trim((string) $this->request->getPost('phone')),
            'role'      => (string) $this->request->getPost('role'),
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $data['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $data);
        $userModel->syncRoleProfile($id, $data['role'], $this->extractProfileInput());
        return redirect()->to('/admin/users')->with('success', 'Akun berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }

        $userModel = new UserModel();
        if (! $userModel->find($id)) {
            return redirect()->to('/admin/users')->with('error', 'Akun tidak ditemukan.');
        }

        if ($userModel->hasRelatedData($id)) {
            return redirect()->to('/admin/users')->with('error', 'Akun tidak dapat dihapus karena memiliki data transaksi/aktivitas.');
        }

        $userModel->delete($id);
        return redirect()->to('/admin/users')->with('success', 'Akun berhasil dihapus.');
    }

    private function extractProfileInput(): array
    {
        return [
            'kode_admin' => $this->request->getPost('kode_admin'),
            'departemen' => $this->request->getPost('departemen'),
            'nip'        => $this->request->getPost('nip'),
            'shift'      => $this->request->getPost('shift'),
            'no_ktp'     => $this->request->getPost('no_ktp'),
            'alamat'     => $this->request->getPost('alamat'),
        ];
    }
}
