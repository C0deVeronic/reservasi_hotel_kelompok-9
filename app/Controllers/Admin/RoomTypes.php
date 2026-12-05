<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RoomTypeModel;

class RoomTypes extends BaseController
{
    public function index()
    {
        $model = new RoomTypeModel();
        return view('admin/room_types/index', [
            'title'     => 'Data Tipe Kamar',
            'roomTypes' => $model->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/room_types/form', [
            'title'    => 'Tambah Tipe Kamar',
            'roomType' => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'name'            => 'required|min_length[2]|max_length[80]',
            'capacity'        => 'required|integer|greater_than[0]',
            'price_per_night' => 'required|numeric|greater_than[0]',
            'facilities'      => 'permit_empty',
            'description'     => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new RoomTypeModel();
        $model->insert([
            'name'            => trim((string) $this->request->getPost('name')),
            'capacity'        => (int) $this->request->getPost('capacity'),
            'price_per_night' => (float) $this->request->getPost('price_per_night'),
            'facilities'      => trim((string) $this->request->getPost('facilities')),
            'description'     => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()->to('/admin/room-types')->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $model = new RoomTypeModel();
        $roomType = $model->find($id);
        if (! $roomType) {
            return redirect()->to('/admin/room-types')->with('error', 'Tipe kamar tidak ditemukan.');
        }

        return view('admin/room_types/form', [
            'title'    => 'Ubah Tipe Kamar',
            'roomType' => $roomType,
        ]);
    }

    public function update(int $id)
    {
        $model = new RoomTypeModel();
        if (! $model->find($id)) {
            return redirect()->to('/admin/room-types')->with('error', 'Tipe kamar tidak ditemukan.');
        }

        $rules = [
            'name'            => 'required|min_length[2]|max_length[80]',
            'capacity'        => 'required|integer|greater_than[0]',
            'price_per_night' => 'required|numeric|greater_than[0]',
            'facilities'      => 'permit_empty',
            'description'     => 'permit_empty',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'name'            => trim((string) $this->request->getPost('name')),
            'capacity'        => (int) $this->request->getPost('capacity'),
            'price_per_night' => (float) $this->request->getPost('price_per_night'),
            'facilities'      => trim((string) $this->request->getPost('facilities')),
            'description'     => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()->to('/admin/room-types')->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = new RoomTypeModel();
        if (! $model->find($id)) {
            return redirect()->to('/admin/room-types')->with('error', 'Tipe kamar tidak ditemukan.');
        }

        if ($model->hasRooms($id)) {
            return redirect()->to('/admin/room-types')->with('error', 'Tipe kamar tidak dapat dihapus karena masih memiliki data kamar.');
        }

        $model->delete($id);
        return redirect()->to('/admin/room-types')->with('success', 'Tipe kamar berhasil dihapus.');
    }
}
