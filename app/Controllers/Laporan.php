<?php

namespace App\Controllers;

use App\Models\TphModel;

class Laporan extends BaseController
{
    // ==========================================
    // 1. Halaman Rekap Bulanan
    // ==========================================
    public function index()
    {
        $db = \Config\Database::connect();
        
        $query = $db->query("
            SELECT 
                DATE_FORMAT(Tanggal, '%Y-%m') as periode,
                DATE_FORMAT(Tanggal, '%M %Y') as nama_bulan,
                COUNT(ID_Tiket) as total_transaksi,
                SUM(Janjang) as total_janjang,
                SUM(Brondolan_KG) as total_brondolan
            FROM tiket_panen 
            GROUP BY DATE_FORMAT(Tanggal, '%Y-%m')
            ORDER BY periode DESC
        ");
        
        $data = [
            'title'   => 'Laporan Rekap Bulanan',
            'laporan' => $query->getResultArray()
        ];

        return view('laporan/index', $data);
    }

    // ==========================================
    // 2. Halaman Laporan Gaji Pemanen (SISTEM HYBRID)
    // ==========================================
    public function gaji()
    {
        $dari   = $this->request->getGet('dari') ?? date('Y-m-01');
        $sampai = $this->request->getGet('sampai') ?? date('Y-m-t');
        
        // 🔥 Ambil 2 tarif dari form (Default: 15.000/janjang & 1.000/kg)
        $tarif_janjang   = $this->request->getGet('tarif_janjang') ?? 15000; 
        $tarif_brondolan = $this->request->getGet('tarif_brondolan') ?? 1000; 

        $db = \Config\Database::connect();
        
        // Query rekap gaji per pemanen
        $query = $db->query("
            SELECT 
                mp.Kode_Pemanen,
                mp.Nama_Pemanen,
                COUNT(tp.ID_Tiket) as total_tiket,
                COALESCE(SUM(tp.Janjang), 0) as total_janjang,
                COALESCE(SUM(tp.Brondolan_KG), 0) as total_brondolan
            FROM master_pemanen mp
            LEFT JOIN tiket_panen tp ON tp.Kode_Pemanen = mp.Kode_Pemanen 
                AND tp.Tanggal >= ? 
                AND tp.Tanggal <= ?
            GROUP BY mp.Kode_Pemanen, mp.Nama_Pemanen
            ORDER BY total_janjang DESC
        ", [$dari, $sampai]);
        
        $dataGaji = [];
        $total_keseluruhan = 0;

        // Proses perhitungan hybrid untuk setiap baris data
        foreach ($query->getResultArray() as $row) {
            $upah_janjang   = $row['total_janjang'] * $tarif_janjang;
            $upah_brondolan = $row['total_brondolan'] * $tarif_brondolan;
            
            // Simpan hasil hitungan ke dalam array baris
            $row['total_upah'] = $upah_janjang + $upah_brondolan;
            
            // Tambahkan ke grand total
            $total_keseluruhan += $row['total_upah'];
            
            $dataGaji[] = $row;
        }
        
        $data = [
            'title'           => 'Laporan Gaji Pemanen',
            'gaji'            => $dataGaji,
            'dari'            => $dari,
            'sampai'          => $sampai,
            'tarif_janjang'   => $tarif_janjang,
            'tarif_brondolan' => $tarif_brondolan,
            'total_keseluruhan' => $total_keseluruhan
        ];

        return view('laporan/gaji', $data);
    }

        // ==========================================
    // 7. Halaman Cetak Slip Gaji Pemanen
    // ==========================================
    public function slipGaji($kode_pemanen)
    {
        // Ambil data pemanen
        $db = \Config\Database::connect();
        $pemanen = $db->table('master_pemanen')->where('Kode_Pemanen', $kode_pemanen)->get()->getRowArray();

        if (!$pemanen) {
            return redirect()->to('/laporan/gaji')->with('error', 'Data pemanen tidak ditemukan.');
        }

        // Ambil parameter tanggal dari URL (jika ada)
        $dari   = $this->request->getGet('dari') ?? date('Y-m-01');
        $sampai = $this->request->getGet('sampai') ?? date('Y-m-t');
        
        // Tarif default (bisa disesuaikan)
        $tarif_janjang   = $this->request->getGet('tarif_janjang') ?? 15000;
        $tarif_brondolan = $this->request->getGet('tarif_brondolan') ?? 1000;

        // Hitung total janjang & brondolan khusus pemanen ini
        $query = $db->query("
            SELECT 
                COALESCE(SUM(Janjang), 0) as total_janjang,
                COALESCE(SUM(Brondolan_KG), 0) as total_brondolan
            FROM tiket_panen 
            WHERE Kode_Pemanen = ? 
            AND Tanggal >= ? 
            AND Tanggal <= ?
        ", [$kode_pemanen, $dari, $sampai]);

        $hasil = $query->getRowArray();

        $data = [
            'nama_pemanen'    => $pemanen['Nama_Pemanen'],
            'kode_pemanen'    => $pemanen['Kode_Pemanen'],
            'periode'         => date('d M Y', strtotime($dari)) . ' - ' . date('d M Y', strtotime($sampai)),
            'total_janjang'   => $hasil['total_janjang'],
            'total_brondolan' => $hasil['total_brondolan'],
            'tarif_janjang'   => $tarif_janjang,
            'tarif_brondolan' => $tarif_brondolan,
            'upah_janjang'    => $hasil['total_janjang'] * $tarif_janjang,
            'upah_brondolan'  => $hasil['total_brondolan'] * $tarif_brondolan,
            'total_upah'      => ($hasil['total_janjang'] * $tarif_janjang) + ($hasil['total_brondolan'] * $tarif_brondolan),
        ];

        // Memanggil file slip_gaji.php yang baru Anda buat
        return view('laporan/slip_gaji', $data);
    }

    // ==========================================
    // 3. Halaman Master Kebun (TPH) - Tampil Data
    // ==========================================
    public function kebun()
    {
        $tphModel = new TphModel();
        
        $data = [
            'title' => 'Master Kebun (TPH)',
            'kebun' => $tphModel->findAll()
        ];
        
        return view('kebun/index', $data);
    }

    // ==========================================
    // 4. Halaman Form Tambah Kebun (TPH)
    // ==========================================
    public function kebunCreate()
    {
        $data = [
            'title' => 'Tambah Master Kebun (TPH)'
        ];
        return view('kebun/create', $data);
    }

    // ==========================================
    // 5. Proses Simpan Data Kebun Baru
    // ==========================================
    public function kebunStore()
    {
        $tphModel = new TphModel();

        $rules = [
            'Kode_TPH'  => 'required|max_length[20]|is_unique[master_tph.Kode_TPH]',
            'Kode_Blok' => 'required|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tphModel->insert([
            'Kode_TPH'  => $this->request->getPost('Kode_TPH'),
            'Kode_Blok' => $this->request->getPost('Kode_Blok'),
        ]);

        return redirect()->to('/kebun')->with('success', 'Data TPH & Blok berhasil ditambahkan.');
    }

    // ==========================================
    // 6. Hapus Data Kebun (TPH)
    // ==========================================
    public function deleteKebun($kode_tph)
    {
        $tphModel = new TphModel();
        
        // Cek apakah TPH ini masih dipakai di tabel tiket_panen
        $db = \Config\Database::connect();
        $cek = $db->table('tiket_panen')->where('Kode_TPH', $kode_tph)->countAllResults();
        
        if ($cek > 0) {
            return redirect()->to('/kebun')->with('error', 'Tidak bisa menghapus TPH ini karena sudah dipakai di data panen.');
        }

        $tphModel->delete($kode_tph);
        return redirect()->to('/kebun')->with('success', 'Data TPH berhasil dihapus.');
    }
}