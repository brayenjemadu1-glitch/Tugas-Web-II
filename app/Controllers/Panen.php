<?php

namespace App\Controllers;

use App\Models\TiketPanenModel;
use App\Models\PemanenModel;
use App\Models\KraniModel;
use App\Models\TphModel;

class Panen extends BaseController
{
    protected $tiketModel;

    public function __construct()
    {
        $this->tiketModel = new TiketPanenModel();
        helper(['form', 'url']);
    }

    // 1. Tampilkan Tabel Data Panen (DENGAN FILTER & PENCARIAN)
    public function index()
    {
        // Ambil parameter filter dari URL
        $keyword = $this->request->getGet('q');
        $dari    = $this->request->getGet('dari');
        $sampai  = $this->request->getGet('sampai');

        // Mulai query dengan JOIN relasi
        $builder = $this->tiketModel->getPanenWithRelations();

        // Filter berdasarkan keyword (No Doket atau Nama Pemanen)
        if (!empty($keyword)) {
            $builder->groupStart()
                    ->like('tiket_panen.No_Doket', $keyword)
                    ->orLike('master_pemanen.Nama_Pemanen', $keyword)
                    ->groupEnd();
        }

        // Filter berdasarkan rentang tanggal
        if (!empty($dari)) {
            $builder->where('tiket_panen.Tanggal >=', $dari);
        }
        if (!empty($sampai)) {
            $builder->where('tiket_panen.Tanggal <=', $sampai);
        }

        $data = [
            'title'   => 'Data Tiket Panen',
            'panen'   => $builder->orderBy('tiket_panen.Tanggal', 'DESC')->findAll(),
            'keyword' => $keyword,
            'dari'    => $dari,
            'sampai'  => $sampai,
        ];

        return view('panen/index', $data);
    }

    // 2. Tampilkan Form Tambah Data
    public function create()
    {
        $pemanenModel = new PemanenModel();
        $kraniModel   = new KraniModel();
        $tphModel     = new TphModel();

        $data = [
            'title'   => 'Tambah Tiket Panen',
            'pemanen' => $pemanenModel->findAll(),
            'krani'   => $kraniModel->findAll(),
            'tph'     => $tphModel->findAll(),
        ];

        return view('panen/create', $data);
    }

    // 3. Proses Simpan Data Baru
    public function store()
    {
        $rules = [
            // ✅ Menambahkan is_unique agar tidak error merah saat No_Doket ganda
            'No_Doket'     => 'required|is_unique[tiket_panen.No_Doket]',
            'Tanggal'      => 'required',
            'Kode_TPH'     => 'required',
            'Kode_Krani'   => 'required',
            'Kode_Pemanen' => 'required',
        ];

        // Jika validasi gagal, kembalikan ke form dengan pesan error
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Generate ID Tiket otomatis (contoh: T008)
        $lastTiket = $this->tiketModel->orderBy('ID_Tiket', 'DESC')->first();
        $lastId = $lastTiket ? (int) substr($lastTiket['ID_Tiket'], 1) : 0;
        $newId = 'T' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        $this->tiketModel->save([
            'ID_Tiket'      => $newId,
            'No_Doket'      => $this->request->getPost('No_Doket'),
            'Tanggal'       => $this->request->getPost('Tanggal'),
            'Status'        => 'Non Certified',
            'Kode_TPH'      => $this->request->getPost('Kode_TPH'),
            'Kode_Krani'    => $this->request->getPost('Kode_Krani'),
            'Kode_Pemanen'  => $this->request->getPost('Kode_Pemanen'),
            'Janjang'       => $this->request->getPost('Janjang') ?? 0,
            'Brondolan_KG'  => $this->request->getPost('Brondolan_KG') ?? 0,
            'Janjang_Kosong'=> $this->request->getPost('Janjang_Kosong') ?? 0,
            'Mentah'        => $this->request->getPost('Mentah') ?? 0,
            'Busuk'         => $this->request->getPost('Busuk') ?? 0,
            'T_Panjang'     => $this->request->getPost('T_Panjang') ?? 0,
            'Note'          => $this->request->getPost('Note'),
        ]);

        return redirect()->to('/panen')->with('success', 'Tiket Panen berhasil ditambahkan.');
    }

    // 4. Tampilkan Form Edit Data
    public function edit($id)
    {
        $pemanenModel = new PemanenModel();
        $kraniModel   = new KraniModel();
        $tphModel     = new TphModel();

        $data = [
            'title'   => 'Edit Tiket Panen',
            'tiket'   => $this->tiketModel->find($id),
            'pemanen' => $pemanenModel->findAll(),
            'krani'   => $kraniModel->findAll(),
            'tph'     => $tphModel->findAll(),
        ];

        if (empty($data['tiket'])) {
            return redirect()->to('/panen')->with('error', 'Data tidak ditemukan.');
        }

        return view('panen/edit', $data);
    }

    // 5. Proses Update Data
    public function update($id)
    {
        // Cari data lama untuk mengecek apakah No_Doket diubah
        $tiketLama = $this->tiketModel->find($id);
        $noDoketLama = $tiketLama ? $tiketLama['No_Doket'] : '';
        
        $noDoketBaru = $this->request->getPost('No_Doket');

        $rules = [
            'Tanggal'      => 'required',
            'Kode_TPH'     => 'required',
            'Kode_Krani'   => 'required',
            'Kode_Pemanen' => 'required',
        ];

        // Jika user mengubah No_Doket, pastikan yang baru belum dipakai di data lain
        if ($noDoketBaru !== $noDoketLama) {
            $rules['No_Doket'] = 'required|is_unique[tiket_panen.No_Doket]';
        } else {
            $rules['No_Doket'] = 'required';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->tiketModel->update($id, [
            'No_Doket'      => $noDoketBaru,
            'Tanggal'       => $this->request->getPost('Tanggal'),
            'Kode_TPH'      => $this->request->getPost('Kode_TPH'),
            'Kode_Krani'    => $this->request->getPost('Kode_Krani'),
            'Kode_Pemanen'  => $this->request->getPost('Kode_Pemanen'),
            'Janjang'       => $this->request->getPost('Janjang') ?? 0,
            'Brondolan_KG'  => $this->request->getPost('Brondolan_KG') ?? 0,
            'Janjang_Kosong'=> $this->request->getPost('Janjang_Kosong') ?? 0,
            'Mentah'        => $this->request->getPost('Mentah') ?? 0,
            'Busuk'         => $this->request->getPost('Busuk') ?? 0,
            'T_Panjang'     => $this->request->getPost('T_Panjang') ?? 0,
            'Note'          => $this->request->getPost('Note'),
        ]);

        return redirect()->to('/panen')->with('success', 'Tiket Panen berhasil diperbarui.');
    }

    // 6. Proses Hapus Data
    public function delete($id)
    {
        $tiket = $this->tiketModel->find($id);
        
        if (!$tiket) {
            return redirect()->to('/panen')->with('error', 'Data tidak ditemukan.');
        }

        $this->tiketModel->delete($id);
        return redirect()->to('/panen')->with('success', 'Tiket Panen berhasil dihapus.');
    }
}