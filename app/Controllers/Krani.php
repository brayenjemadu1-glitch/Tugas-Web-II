<?php

namespace App\Controllers;

use App\Models\KraniModel;

class Krani extends BaseController
{
    protected $kraniModel;

    public function __construct()
    {
        $this->kraniModel = new KraniModel();
        helper(['form', 'url']);
    }

    // Tampilkan tabel krani
    public function index()
    {
        $data = [
            'title' => 'Master Data Krani',
            'krani' => $this->kraniModel->orderBy('Nama_Krani', 'ASC')->findAll(),
        ];
        return view('krani/index', $data);
    }

    // Tampilkan form tambah
    public function create()
    {
        return view('krani/create', ['title' => 'Tambah Krani Baru']);
    }

    // Proses simpan
    public function store()
    {
        $rules = [
            'Kode_Krani' => 'required|max_length[20]|is_unique[master_krani.Kode_Krani]',
            'Nama_Krani' => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kraniModel->insert([
            'Kode_Krani' => $this->request->getPost('Kode_Krani'),
            'Nama_Krani' => $this->request->getPost('Nama_Krani'),
        ]);

        return redirect()->to('/krani')->with('success', 'Data Krani berhasil ditambahkan.');
    }

    // Tampilkan form edit
    public function edit($kode)
    {
        $krani = $this->kraniModel->find($kode);

        if (!$krani) {
            return redirect()->to('/krani')->with('error', 'Krani tidak ditemukan.');
        }

        return view('krani/edit', [
            'title' => 'Edit Krani',
            'krani' => $krani,
        ]);
    }

    // Proses update
    public function update($kode)
    {
        $rules = [
            'Nama_Krani' => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kraniModel->update($kode, [
            'Nama_Krani' => $this->request->getPost('Nama_Krani'),
        ]);

        return redirect()->to('/krani')->with('success', 'Data Krani berhasil diperbarui.');
    }

    // Proses hapus
    public function delete($kode)
    {
        // Cek apakah krani masih dipakai di tiket_panen
        $db = \Config\Database::connect();
        $cek = $db->table('tiket_panen')->where('Kode_Krani', $kode)->countAllResults();

        if ($cek > 0) {
            return redirect()->to('/krani')->with('error', 'Tidak bisa menghapus krani karena sudah dipakai di data panen.');
        }

        $this->kraniModel->delete($kode);
        return redirect()->to('/krani')->with('success', 'Data Krani berhasil dihapus.');
    }
}