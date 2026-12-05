<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RoomModel;
use App\Models\RoomTypeModel;

class Rooms extends BaseController
{
    private const STATUSES = ['tersedia', 'perawatan', 'tidak aktif'];

    public function index()
    {
        $roomModel = new RoomModel();
        return view('admin/rooms/index', [
            'title' => 'Data Kamar',
            'rooms' => $roomModel->getAllWithType(),
        ]);
    }

    public function create()
    {
        $roomTypeModel = new RoomTypeModel();
        return view('admin/rooms/form', [
            'title'     => 'Tambah Kamar',
            'room'      => null,
            'roomTypes' => $roomTypeModel->orderBy('name', 'ASC')->findAll(),
            'statuses'  => self::STATUSES,
        ]);
    }

    public function store()
    {
        $rules = [
            'room_type_id' => 'required|integer|is_not_unique[room_types.id]',
            'room_number'  => 'required|max_length[20]|is_unique[rooms.room_number]',
            'status'       => 'required|in_list[tersedia,perawatan,tidak aktif]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roomModel = new RoomModel();
        $roomModel->insert([
            'room_type_id' => (int) $this->request->getPost('room_type_id'),
            'room_number'  => trim((string) $this->request->getPost('room_number')),
            'status'       => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/rooms')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $roomModel     = new RoomModel();
        $roomTypeModel = new RoomTypeModel();

        $room = $roomModel->find($id);
        if (! $room) {
            return redirect()->to('/admin/rooms')->with('error', 'Kamar tidak ditemukan.');
        }

        return view('admin/rooms/form', [
            'title'     => 'Ubah Kamar',
            'room'      => $room,
            'roomTypes' => $roomTypeModel->orderBy('name', 'ASC')->findAll(),
            'statuses'  => self::STATUSES,
        ]);
    }

    public function update(int $id)
    {
        $roomModel = new RoomModel();
        if (! $roomModel->find($id)) {
            return redirect()->to('/admin/rooms')->with('error', 'Kamar tidak ditemukan.');
        }

        $rules = [
            'room_type_id' => 'required|integer|is_not_unique[room_types.id]',
            'room_number'  => "required|max_length[20]|is_unique[rooms.room_number,id,{$id}]",
            'status'       => 'required|in_list[tersedia,perawatan,tidak aktif]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roomModel->update($id, [
            'room_type_id' => (int) $this->request->getPost('room_type_id'),
            'room_number'  => trim((string) $this->request->getPost('room_number')),
            'status'       => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/rooms')->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function deactivate(int $id)
    {
        $roomModel = new RoomModel();
        if (! $roomModel->find($id)) {
            return redirect()->to('/admin/rooms')->with('error', 'Kamar tidak ditemukan.');
        }

        $roomModel->update($id, ['status' => 'tidak aktif']);
        return redirect()->to('/admin/rooms')->with('success', 'Kamar berhasil dinonaktifkan.');
    }

    public function delete(int $id)
    {
        $roomModel = new RoomModel();
        if (! $roomModel->find($id)) {
            return redirect()->to('/admin/rooms')->with('error', 'Kamar tidak ditemukan.');
        }

        if ($roomModel->hasBookings($id)) {
            return redirect()->to('/admin/rooms')->with('error', 'Kamar sudah memiliki riwayat reservasi. Silakan nonaktifkan statusnya saja.');
        }

        $roomModel->delete($id);
        return redirect()->to('/admin/rooms')->with('success', 'Kamar berhasil dihapus.');
    }
}
