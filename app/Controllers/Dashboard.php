<?php

namespace App\Controllers;

use App\Models\TiketPanenModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $tiketModel = new TiketPanenModel();

        // 1. Ambil total transaksi panen
        $total_panen = $tiketModel->countAllResults();
        
        // 2. Ambil total janjang (aman jika data kosong)
        $querySum = $tiketModel->selectSum('Janjang')->first();
        $total_berat = $querySum ? ($querySum['Janjang'] ?? 0) : 0;

        // 3. Siapkan data untuk Grafik Bulanan
        $db = \Config\Database::connect();
        $queryGrafik = $db->query("
            SELECT 
                DATE_FORMAT(Tanggal, '%b %Y') as label, 
                SUM(Janjang) as total_tandan,
                SUM(Brondolan_KG) as total_berat
            FROM tiket_panen 
            GROUP BY DATE_FORMAT(Tanggal, '%b %Y')
            ORDER BY MIN(Tanggal) ASC
            LIMIT 6
        ");
        $panen_per_bulan = $queryGrafik->getResultArray();

        // 4. Ambil 5 data panen terbaru
        $panen_terbaru = $tiketModel->orderBy('Tanggal', 'DESC')->limit(5)->findAll();

        $data = [
            'title'           => 'Dashboard',
            'total_kebun'     => 1, // Sementara diset 1
            'total_panen'     => $total_panen,
            'total_berat'     => $total_berat,
            'panen_per_bulan' => $panen_per_bulan,
            'panen_terbaru'   => $panen_terbaru,
        ];

        return view('dashboard/index', $data);
    }
}