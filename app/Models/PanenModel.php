<?php

namespace App\Models;

use CodeIgniter\Model;

class PanenModel extends Model
{
    protected $table            = 'panen';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['kebun_id', 'user_id', 'tanggal', 'jumlah_tandan', 'berat_kg', 'status', 'keterangan'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $deletedField  = '';

    // Fungsi khusus: ambil semua panen + info kebun & user
    public function getPanenWithRelations()
    {
        return $this->select('panen.*, kebun.nama_kebun, users.nama_lengkap')
                    ->join('kebun', 'kebun.id = panen.kebun_id')
                    ->join('users', 'users.id = panen.user_id')
                    ->orderBy('panen.tanggal', 'DESC')
                    ->findAll();
    }

    // Fungsi khusus: total berat panen (untuk dashboard)
    public function getTotalBerat()
    {
        return $this->selectSum('berat_kg')->first();
    }

    // Fungsi khusus: total panen per bulan (untuk grafik, 6 bulan terakhir)
    public function getPanenPerBulan($limit = 6)
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                DATE_FORMAT(tanggal, '%Y-%m') AS bulan,
                DATE_FORMAT(tanggal, '%b %Y') AS label,
                COUNT(*) AS jumlah_transaksi,
                SUM(jumlah_tandan) AS total_tandan,
                SUM(berat_kg) AS total_berat
            FROM panen
            WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
            GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
            ORDER BY bulan ASC
        ", [$limit]);

        return $query->getResultArray();
    }

    // Fungsi khusus: laporan gaji — total panen per petani dalam periode
    public function getGajiPerPetani($tanggal_dari = null, $tanggal_sampai = null)
    {
        $db = \Config\Database::connect();

        $sql = "
            SELECT 
                users.id AS user_id,
                users.nama_lengkap AS nama_petani,
                users.role,
                COUNT(panen.id) AS jumlah_transaksi,
                SUM(panen.jumlah_tandan) AS total_tandan,
                SUM(panen.berat_kg) AS total_berat
            FROM panen
            INNER JOIN users ON users.id = panen.user_id
            WHERE 1=1
        ";

        $params = [];

        if ($tanggal_dari) {
            $sql .= " AND panen.tanggal >= ?";
            $params[] = $tanggal_dari;
        }

        if ($tanggal_sampai) {
            $sql .= " AND panen.tanggal <= ?";
            $params[] = $tanggal_sampai;
        }

        $sql .= " GROUP BY users.id, users.nama_lengkap, users.role
                  ORDER BY total_berat DESC";

        $query = $db->query($sql, $params);

        return $query->getResultArray();
    }
}