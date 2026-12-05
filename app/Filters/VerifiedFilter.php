<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class VerifiedFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            session()->set('redirect_url', current_url());
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $userId = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->select('verification_status')->find($userId);

        $status = $user['verification_status'] ?? 'belum';
        session()->set('verification_status', $status);

        if ($status !== 'terverifikasi') {
            return redirect()->to('/tamu/verifikasi')
                ->with('error', 'Akun Anda belum terverifikasi. Lengkapi verifikasi akun untuk melakukan pemesanan.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
