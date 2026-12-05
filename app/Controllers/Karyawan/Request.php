<?php

namespace App\Controllers\Karyawan;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\BookingRequestModel;
use App\Models\PaymentModel;
use App\Models\RoomModel;

class Request extends BaseController
{
    public function index()
    {
        $requestModel = new BookingRequestModel();
        $status = $this->request->getGet('status');

        return view('karyawan/requests/index', [
            'title'    => 'Permintaan Pembatalan & Perubahan',
            'requests' => $requestModel->getAllWithDetails($status ? (string) $status : null),
            'status'   => $status,
        ]);
    }

    public function approve(int $id)
    {
        $requestModel = new BookingRequestModel();
        $bookingModel = new BookingModel();
        $paymentModel = new PaymentModel();
        $roomModel    = new RoomModel();

        $req = $requestModel->find($id);
        if (! $req || $req['status'] !== 'diajukan') {
            return redirect()->to('/karyawan/requests')->with('error', 'Permintaan tidak ditemukan atau sudah diproses.');
        }

        $booking = $bookingModel->find((int) $req['booking_id']);
        if (! $booking || ! in_array($booking['status'], ['menunggu', 'dikonfirmasi'], true)) {
            return redirect()->to('/karyawan/requests')->with('error', 'Status reservasi tidak valid untuk perubahan/pembatalan.');
        }

        $staffId = (int) session()->get('user_id');
        $note    = trim((string) $this->request->getPost('note'));

        if ($req['type'] === 'pembatalan') {
            $db = db_connect();
            $db->transStart();

            $bookingModel->updateStatusWithLog((int) $booking['id'], 'dibatalkan', $staffId);

            $refundEligible = $bookingModel->isRefundEligible($booking['check_in'], $req['created_at']);
            $payment = $paymentModel->getByBookingId((int) $booking['id']);
            $refundInfo = 'Pembatalan disetujui tanpa refund (< H-3).';

            if ($refundEligible && $payment && $payment['status'] === 'berhasil') {
                $paymentModel->update((int) $payment['id'], [
                    'status'      => 'dikembalikan',
                    'refunded_at' => date('Y-m-d H:i:s'),
                    'note'        => 'Refund penuh sesuai kebijakan H-3.',
                ]);
                $refundInfo = 'Pembatalan disetujui dengan refund penuh (H-3).';
            }

            $requestModel->update($id, [
                'status'     => 'disetujui',
                'handled_by' => $staffId,
                'note'       => $note !== '' ? $note : $refundInfo,
            ]);

            $db->transComplete();
            return redirect()->to('/karyawan/requests')->with('success', $refundInfo);
        }

        // Perubahan jadwal / kamar
        $newRoomId  = $req['new_room_id'] ? (int) $req['new_room_id'] : (int) $booking['room_id'];
        $newCheckIn = $req['new_check_in'] ?: $booking['check_in'];
        $newCheckOut = $req['new_check_out'] ?: $booking['check_out'];

        if ($newCheckOut <= $newCheckIn) {
            return redirect()->to('/karyawan/requests')->with('error', 'Tanggal check-out baru harus setelah check-in.');
        }

        $room = $roomModel->getWithType($newRoomId);
        if (! $room || $room['status'] !== 'tersedia') {
            return redirect()->to('/karyawan/requests')->with('error', 'Kamar pengganti tidak tersedia / sedang perawatan.');
        }

        if ((int) $booking['guest_count'] > (int) $room['capacity']) {
            return redirect()->to('/karyawan/requests')->with('error', 'Kapasitas kamar pengganti tidak mencukupi jumlah tamu.');
        }

        if ($bookingModel->hasConflict($newRoomId, $newCheckIn, $newCheckOut, (int) $booking['id'])) {
            return redirect()->to('/karyawan/requests')->with('error', 'Kamar pengganti tidak tersedia (bentrok jadwal) pada tanggal baru.');
        }

        $nights     = (int) ((strtotime($newCheckOut) - strtotime($newCheckIn)) / 86400);
        $totalPrice = round($nights * (float) $room['price_per_night'], 2);

        $db = db_connect();
        $db->transStart();

        $bookingModel->update((int) $booking['id'], [
            'room_id'     => $newRoomId,
            'check_in'    => $newCheckIn,
            'check_out'   => $newCheckOut,
            'total_price' => $totalPrice,
        ]);

        $payment = $paymentModel->getByBookingId((int) $booking['id']);
        if ($payment && $payment['status'] === 'menunggu') {
            $paymentModel->update((int) $payment['id'], [
                'amount' => round($totalPrice * (1 + BookingModel::TAX_RATE), 2),
            ]);
        }

        $requestModel->update($id, [
            'status'     => 'disetujui',
            'handled_by' => $staffId,
            'note'       => $note !== '' ? $note : 'Perubahan reservasi disetujui dan biaya dihitung ulang.',
        ]);

        $db->transComplete();
        return redirect()->to('/karyawan/requests')->with('success', 'Perubahan reservasi disetujui dan biaya berhasil dihitung ulang.');
    }

    public function reject(int $id)
    {
        $requestModel = new BookingRequestModel();
        $req = $requestModel->find($id);
        if (! $req || $req['status'] !== 'diajukan') {
            return redirect()->to('/karyawan/requests')->with('error', 'Permintaan tidak ditemukan atau sudah diproses.');
        }

        $note = trim((string) $this->request->getPost('note'));
        if ($note === '') {
            return redirect()->to('/karyawan/requests')->with('error', 'Keterangan penolakan wajib diisi.');
        }

        $requestModel->update($id, [
            'status'     => 'ditolak',
            'handled_by' => (int) session()->get('user_id'),
            'note'       => $note,
        ]);

        return redirect()->to('/karyawan/requests')->with('success', 'Permintaan ditolak.');
    }
}
