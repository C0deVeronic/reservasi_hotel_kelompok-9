<?php

namespace App\Controllers\Manajer;

use App\Controllers\BaseController;
use App\Models\BookingRequestModel;

class Request extends BaseController
{
    public function index()
    {
        $requestModel = new BookingRequestModel();
        $status = $this->request->getGet('status');

        return view('monitoring/requests', [
            'title'    => 'Permintaan Pembatalan & Perubahan (Hanya Baca)',
            'baseUrl'  => site_url('manajer/requests'),
            'requests' => $requestModel->getAllWithDetails($status ? (string) $status : null),
            'status'   => $status,
        ]);
    }
}
