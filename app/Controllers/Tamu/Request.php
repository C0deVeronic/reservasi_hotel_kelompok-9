<?php

namespace App\Controllers\Tamu;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\BookingRequestModel;

class Request extends BaseController
{
    public function store(int $bookingId)
    {
        $bookingModel = new BookingModel();
        $booking = $bookingModel->find($bookingId);
        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/tamu/reservasi')->with('error', 'Reservasi tidak ditemukan.');
        }

        if (! in_array($booking['status'], ['menunggu', 'dikonfirmasi'], true)) {
            return redirect()->to('/tamu/reservasi/' . $bookingId)->with('error', 'Pengajuan hanya berlaku untuk reservasi berstatus menunggu atau dikonfirmasi.');
        }

        $type = (string) $this->request->getPost('type');
        $rules = [
            'type' => 'required|in_list[pembatalan,perubahan]',
            'note' => 'permit_empty|max_length[500]',
        ];

        if ($type === 'perubahan') {
            $rules['new_check_in']  = 'required|valid_date[Y-m-d]';
            $rules['new_check_out'] = 'required|valid_date[Y-m-d]';
            $rules['new_room_id']   = 'permit_empty|integer';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $newCheckIn  = $type === 'perubahan' ? (string) $this->request->getPost('new_check_in') : null;
        $newCheckOut = $type === 'perubahan' ? (string) $this->request->getPost('new_check_out') : null;
        if ($type === 'perubahan' && $newCheckOut <= $newCheckIn) {
            return redirect()->back()->withInput()->with('error', 'Tanggal check-out baru harus setelah check-in baru.');
        }

        $requestModel = new BookingRequestModel();
        $requestModel->insert([
            'booking_id'    => $bookingId,
            'type'          => $type,
            'new_check_in'  => $newCheckIn,
            'new_check_out' => $newCheckOut,
            'new_room_id'   => $type === 'perubahan' && $this->request->getPost('new_room_id') ? (int) $this->request->getPost('new_room_id') : null,
            'status'        => 'diajukan',
            'note'          => trim((string) $this->request->getPost('note')),
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/tamu/reservasi/' . $bookingId)->with('success', 'Permintaan ' . $type . ' berhasil diajukan ke staf.');
    }
}
