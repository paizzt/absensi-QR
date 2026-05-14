<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SekolahModel;

class SekolahController extends BaseController
{
    protected $sekolahModel;

    public function __construct()
    {
        $this->sekolahModel = new SekolahModel();
    }

    // 1. Menampilkan Tabel Data Sekolah
    public function index()
    {
        $data = [
            'title' => 'Data Sekolah',
            'ctx' => 'sekolah',
            'sekolah' => $this->sekolahModel->findAll()
        ];
        return view('admin/sekolah/index', $data);
    }

    // 2. Menampilkan Form Tambah Sekolah
    public function create()
    {
        $data = [
            'title' => 'Tambah Data Sekolah',
            'ctx' => 'sekolah'
        ];
        return view('admin/sekolah/create', $data);
    }

    // 3. Proses Menyimpan Data Sekolah Baru
    public function store()
    {
        // Validasi inputan agar nama sekolah tidak boleh kosong
        $rules = [
            'nama_sekolah' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Nama sekolah harus diisi.',
                    'min_length' => 'Nama sekolah minimal 3 karakter.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan ke database
        $this->sekolahModel->save([
            'nama_sekolah' => $this->request->getPost('nama_sekolah'),
            'alamat'       => $this->request->getPost('alamat')
        ]);

        return redirect()->to('admin/sekolah')->with('message', 'Berhasil menambahkan data sekolah baru.');
    }

    // 4. Menampilkan Form Edit Sekolah
    public function edit($id)
    {
        $sekolah = $this->sekolahModel->find($id);

        if (!$sekolah) {
            return redirect()->to('admin/sekolah')->with('error', 'Data sekolah tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Data Sekolah',
            'ctx' => 'sekolah',
            'sekolah' => $sekolah
        ];
        return view('admin/sekolah/edit', $data);
    }

    // 5. Proses Memperbarui Data Sekolah
    public function update($id)
    {
        $rules = [
            'nama_sekolah' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Nama sekolah harus diisi.',
                    'min_length' => 'Nama sekolah minimal 3 karakter.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Update data di database
        $this->sekolahModel->update($id, [
            'nama_sekolah' => $this->request->getPost('nama_sekolah'),
            'alamat'       => $this->request->getPost('alamat')
        ]);

        return redirect()->to('admin/sekolah')->with('message', 'Data sekolah berhasil diperbarui.');
    }

    // 6. Proses Menghapus Data Sekolah
    public function delete($id)
    {
        $this->sekolahModel->delete($id);
        return redirect()->to('admin/sekolah')->with('message', 'Data sekolah berhasil dihapus.');
    }
}