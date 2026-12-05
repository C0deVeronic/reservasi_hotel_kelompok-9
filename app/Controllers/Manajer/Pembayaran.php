<?php

namespace App\Controllers\Manajer;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\PaymentModel;

class Pembayaran extends BaseController
{
    public function index()
    {
        $paymentModel = new PaymentModel();
        return view('manajer/pembayaran/index', [
            'title'    => 'Verifikasi Pembayaran',
            'payments' => $paymentModel->getPendingVerification(),
        ]);
    }

    public function verify(int $paymentId)
    {
        $paymentModel = new PaymentModel();
        $bookingModel = new BookingModel();

        $payment = $paymentModel->find($paymentId);
        if (! $payment || $payment['status'] !== 'menunggu') {
            return redirect()->to('/manajer/pembayaran')->with('error', 'Pembayaran tidak ditemukan atau sudah diverifikasi.');
        }

        $action    = (string) $this->request->getPost('action');
        $note      = trim((string) $this->request->getPost('note'));
        $managerId = (int) session()->get('user_id');
        $now       = date('Y-m-d H:i:s');

        if ($action === 'valid') {
            $db = db_connect();
            $db->transStart();

            $paymentModel->update($paymentId, [
                'status'      => 'berhasil',
                'verified_by' => $managerId,
                'verified_at' => $now,
                'note'        => $note !== '' ? $note : null,
            ]);
            $bookingModel->updateStatusWithLog((int) $payment['booking_id'], 'dikonfirmasi', $managerId);

            $db->transComplete();
            return redirect()->to('/manajer/pembayaran')->with('success', 'Pembayaran disetujui dan reservasi dikonfirmasi.');
        }

        if ($action === 'revisi') {
            if ($note === '') {
                return redirect()->to('/manajer/pembayaran')->with('error', 'Catatan perbaikan wajib diisi saat meminta unggah ulang.');
            }
            $paymentModel->update($paymentId, [
                'status' => 'menunggu',
                'note'   => $note,
            ]);
            return redirect()->to('/manajer/pembayaran')->with('success', 'Permintaan perbaikan bukti telah dikirim ke tamu.');
        }

        if ($action === 'tolak') {
            if ($note === '') {
                return redirect()->to('/manajer/pembayaran')->with('error', 'Alasan penolakan wajib diisi.');
            }
            $db = db_connect();
            $db->transStart();

            $paymentModel->update($paymentId, [
                'status'      => 'gagal',
                'verified_by' => $managerId,
                'verified_at' => $now,
                'note'        => $note,
            ]);
            $bookingModel->updateStatusWithLog((int) $payment['booking_id'], 'ditolak', $managerId);

            $db->transComplete();
            return redirect()->to('/manajer/pembayaran')->with('success', 'Pembayaran dinyatakan gagal dan reservasi ditolak.');
        }

        return redirect()->to('/manajer/pembayaran')->with('error', 'Aksi tidak valid.');
    }
}
