<?php

namespace App\Controllers;

use App\Models\PemanenModel;

class Pemanen extends BaseController
{
    protected $pemanenModel;

    public function __construct()
    {
        $this->pemanenModel = new PemanenModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'title'   => 'Master Data Pemanen',
            'pemanen' => $this->pemanenModel->orderBy('Nama_Pemanen', 'ASC')->findAll(),
        ];
        return view('pemanen/index', $data);
    }

    public function create()
    {
        return view('pemanen/create', ['title' => 'Tambah Pemanen Baru']);
    }

    public function store()
    {
        $rules = [
            'Kode_Pemanen' => 'required|max_length[25]|is_unique[master_pemanen.Kode_Pemanen]',
            'Nama_Pemanen' => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->pemanenModel->insert([
            'Kode_Pemanen' => $this->request->getPost('Kode_Pemanen'),
            'Nama_Pemanen' => $this->request->getPost('Nama_Pemanen'),
        ]);

        return redirect()->to('/pemanen')->with('success', 'Data Pemanen berhasil ditambahkan.');
    }

    public function edit($kode)
    {
        $pemanen = $this->pemanenModel->find($kode);

        if (!$pemanen) {
            return redirect()->to('/pemanen')->with('error', 'Pemanen tidak ditemukan.');
        }

        return view('pemanen/edit', [
            'title'   => 'Edit Pemanen',
            'pemanen' => $pemanen,
        ]);
    }

    public function update($kode)
    {
        $rules = [
            'Nama_Pemanen' => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->pemanenModel->update($kode, [
            'Nama_Pemanen' => $this->request->getPost('Nama_Pemanen'),
        ]);

        return redirect()->to('/pemanen')->with('success', 'Data Pemanen berhasil diperbarui.');
    }

    public function delete($kode)
    {
        $db = \Config\Database::connect();
        $cek = $db->table('tiket_panen')->where('Kode_Pemanen', $kode)->countAllResults();

        if ($cek > 0) {
            return redirect()->to('/pemanen')->with('error', 'Tidak bisa menghapus pemanen karena sudah dipakai di data panen.');
        }

        $this->pemanenModel->delete($kode);
        return redirect()->to('/pemanen')->with('success', 'Data Pemanen berhasil dihapus.');
    }
}