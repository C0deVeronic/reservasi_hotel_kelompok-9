<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RoomModel;
use App\Models\RoomTypeModel;

class Rooms extends BaseController
{
    private const STATUSES       = ['tersedia', 'perawatan', 'tidak aktif'];
    private const SEEDED_IMAGES  = [
        'room-standard.jpg',
        'room-deluxe.jpg',
        'room-suite.jpg',
        'room-103.jpg',
        'room-104.jpg',
        'room-202.jpg',
        'room-203.jpg',
        'room-204.jpg',
        'room-302.jpg',
    ];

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

        $file      = $this->request->getFile('image');
        $hasUpload = $file && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasUpload) {
            $rules['image'] = 'uploaded[image]|is_image[image]|max_size[image,2048]|ext_in[image,jpg,jpeg,png,webp]|mime_in[image,image/jpeg,image/png,image/webp]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imagePath = null;
        if ($hasUpload) {
            $imagePath = $this->saveRoomImage($file);
            if ($imagePath === null) {
                return redirect()->back()->withInput()->with('error', 'Berkas gambar kamar tidak valid.');
            }
        }

        $roomModel = new RoomModel();
        $roomModel->insert([
            'room_type_id' => (int) $this->request->getPost('room_type_id'),
            'room_number'  => trim((string) $this->request->getPost('room_number')),
            'status'       => (string) $this->request->getPost('status'),
            'image_path'   => $imagePath,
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
        $room      = $roomModel->find($id);
        if (! $room) {
            return redirect()->to('/admin/rooms')->with('error', 'Kamar tidak ditemukan.');
        }

        $rules = [
            'room_type_id' => 'required|integer|is_not_unique[room_types.id]',
            'room_number'  => "required|max_length[20]|is_unique[rooms.room_number,id,{$id}]",
            'status'       => 'required|in_list[tersedia,perawatan,tidak aktif]',
        ];

        $file      = $this->request->getFile('image');
        $hasUpload = $file && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasUpload) {
            $rules['image'] = 'uploaded[image]|is_image[image]|max_size[image,2048]|ext_in[image,jpg,jpeg,png,webp]|mime_in[image,image/jpeg,image/png,image/webp]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'room_type_id' => (int) $this->request->getPost('room_type_id'),
            'room_number'  => trim((string) $this->request->getPost('room_number')),
            'status'       => (string) $this->request->getPost('status'),
        ];

        if ($hasUpload) {
            $newImagePath = $this->saveRoomImage($file);
            if ($newImagePath === null) {
                return redirect()->back()->withInput()->with('error', 'Berkas gambar kamar tidak valid.');
            }
            $this->deleteRoomImageIfCustom($room['image_path'] ?? null);
            $data['image_path'] = $newImagePath;
        }

        $roomModel->update($id, $data);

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
        $room      = $roomModel->find($id);
        if (! $room) {
            return redirect()->to('/admin/rooms')->with('error', 'Kamar tidak ditemukan.');
        }

        if ($roomModel->hasBookings($id)) {
            return redirect()->to('/admin/rooms')->with('error', 'Kamar sudah memiliki riwayat reservasi. Silakan nonaktifkan statusnya saja.');
        }

        $roomModel->delete($id);
        $this->deleteRoomImageIfCustom($room['image_path'] ?? null);
        return redirect()->to('/admin/rooms')->with('success', 'Kamar berhasil dihapus.');
    }

    private function saveRoomImage($file): ?string
    {
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $uploadDir = FCPATH . 'uploads/rooms';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $randomName = $file->getRandomName();
        $file->move($uploadDir, $randomName);

        return $randomName;
    }

    private function deleteRoomImageIfCustom(?string $imagePath): void
    {
        if (empty($imagePath)) {
            return;
        }
        $safeName = basename($imagePath);
        if (in_array($safeName, self::SEEDED_IMAGES, true)) {
            return;
        }
        $fullPath = FCPATH . 'uploads/rooms/' . $safeName;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
