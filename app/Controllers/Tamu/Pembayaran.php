<?php

namespace App\Controllers\Tamu;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\PaymentModel;

class Pembayaran extends BaseController
{
    public function form(int $bookingId)
    {
        $bookingModel = new BookingModel();
        $booking = $bookingModel->getDetail($bookingId);
        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/tamu/reservasi')->with('error', 'Reservasi tidak ditemukan.');
        }

        return view('tamu/pembayaran/form', [
            'title'   => 'Pembayaran Reservasi #' . $bookingId,
            'booking' => $booking,
        ]);
    }

    public function upload(int $bookingId)
    {
        $bookingModel = new BookingModel();
        $booking = $bookingModel->getDetail($bookingId);
        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/tamu/reservasi')->with('error', 'Reservasi tidak ditemukan.');
        }

        if ($booking['status'] !== 'menunggu' || ($booking['payment_status'] ?? 'menunggu') !== 'menunggu') {
            return redirect()->to('/tamu/reservasi/' . $bookingId)->with('error', 'Pembayaran untuk reservasi ini tidak dapat diubah.');
        }

        $rules = [
            'payment_method'        => 'required|in_list[Transfer Bank,QRIS,Kartu Debit/Kredit]',
            'transaction_reference' => 'permit_empty|max_length[100]',
            'proof'                 => 'uploaded[proof]|max_size[proof,2048]|ext_in[proof,jpg,jpeg,png,pdf]|mime_in[proof,image/jpeg,image/png,application/pdf]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('proof');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->with('error', 'Berkas bukti pembayaran tidak valid.');
        }

        $uploadDir = WRITEPATH . 'uploads/proofs';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $randomName = $file->getRandomName();
        $file->move($uploadDir, $randomName);

        $paymentModel = new PaymentModel();
        $payment = $paymentModel->getByBookingId($bookingId);
        $amountWithTax = round((float) $booking['total_price'] * (1 + BookingModel::TAX_RATE), 2);

        $payload = [
            'amount'                => $amountWithTax,
            'payment_method'        => (string) $this->request->getPost('payment_method'),
            'payment_date'          => date('Y-m-d H:i:s'),
            'status'                => 'menunggu',
            'transaction_reference' => trim((string) $this->request->getPost('transaction_reference')),
            'proof_path'            => $randomName,
            'note'                  => null, // Reset catatan perbaikan setelah unggah ulang
        ];

        if ($payment) {
            $paymentModel->update((int) $payment['id'], $payload);
        } else {
            $payload['booking_id'] = $bookingId;
            $paymentModel->insert($payload);
        }

        return redirect()->to('/tamu/reservasi/' . $bookingId)->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi Manajer.');
    }
}
