<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole((string) session()->get('role'));
        }

        return view('auth/login', ['title' => 'Masuk - HotelGo']);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi salah.');
        }

        session()->regenerate(true);
        session()->set([
            'isLoggedIn'          => true,
            'user_id'             => (int) $user['id'],
            'full_name'           => $user['full_name'],
            'email'               => $user['email'],
            'role'                => $user['role'],
            'verification_status' => $user['verification_status'] ?? 'belum',
        ]);

        $redirectUrl = session()->get('redirect_url');
        if ($redirectUrl) {
            session()->remove('redirect_url');
            return redirect()->to($redirectUrl);
        }

        return $this->redirectByRole($user['role']);
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole((string) session()->get('role'));
        }

        return view('auth/register', ['title' => 'Daftar Akun Tamu']);
    }

    public function attemptRegister()
    {
        $rules = [
            'full_name' => 'required|min_length[3]|max_length[100]',
            'email'     => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'phone'     => 'required|min_length[8]|max_length[20]',
            'password'  => 'required|min_length[6]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userId = $userModel->insert([
            'full_name'           => trim((string) $this->request->getPost('full_name')),
            'email'               => trim((string) $this->request->getPost('email')),
            'phone'               => trim((string) $this->request->getPost('phone')),
            'password_hash'       => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'                => 'pengguna',
            'verification_status' => 'belum',
            'created_at'          => date('Y-m-d H:i:s'),
        ], true);

        $userModel->syncRoleProfile((int) $userId, 'pengguna');

        session()->regenerate(true);
        session()->set([
            'isLoggedIn'          => true,
            'user_id'             => (int) $userId,
            'full_name'           => trim((string) $this->request->getPost('full_name')),
            'email'               => trim((string) $this->request->getPost('email')),
            'role'                => 'pengguna',
            'verification_status' => 'belum',
        ]);

        $redirectUrl = session()->get('redirect_url');
        if ($redirectUrl) {
            session()->remove('redirect_url');
            return redirect()->to($redirectUrl);
        }

        return redirect()->to('/tamu/reservasi')->with('success', 'Pendaftaran berhasil.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar.');
    }

    public function dashboard()
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        return $this->redirectByRole((string) session()->get('role'));
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin'    => redirect()->to('/admin/dashboard'),
            'manajer'  => redirect()->to('/manajer/dashboard'),
            'karyawan' => redirect()->to('/karyawan/dashboard'),
            default    => redirect()->to('/tamu/reservasi'),
        };
    }
}
