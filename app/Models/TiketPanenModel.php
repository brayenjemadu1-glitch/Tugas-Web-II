<?php

namespace App\Models;

use CodeIgniter\Model;

class TiketPanenModel extends Model
{
    protected $table            = 'tiket_panen';
    protected $primaryKey       = 'ID_Tiket';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'ID_Tiket', 'No_Doket', 'Tanggal', 'Status', 
        'Kode_TPH', 'Kode_Krani', 'Kode_Pemanen', 
        'Janjang', 'Brondolan_KG', 'Janjang_Kosong', 
        'Mentah', 'Busuk', 'T_Panjang', 'Note'
    ];

    // Method untuk mengambil data panen beserta relasinya (JOIN)
    public function getPanenWithRelations()
    {
        return $this->select('tiket_panen.*, master_pemanen.Nama_Pemanen, master_krani.Nama_Krani, master_tph.Kode_Blok')
                    ->join('master_pemanen', 'master_pemanen.Kode_Pemanen = tiket_panen.Kode_Pemanen')
                    ->join('master_krani', 'master_krani.Kode_Krani = tiket_panen.Kode_Krani')
                    ->join('master_tph', 'master_tph.Kode_TPH = tiket_panen.Kode_TPH');
    }
}