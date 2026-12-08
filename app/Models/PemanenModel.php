<?php

namespace App\Models;

use CodeIgniter\Model;

class PemanenModel extends Model
{
    protected $table            = 'master_pemanen';
    protected $primaryKey       = 'Kode_Pemanen';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['Kode_Pemanen', 'Nama_Pemanen'];
}