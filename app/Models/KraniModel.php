<?php

namespace App\Models;

use CodeIgniter\Model;

class KraniModel extends Model
{
    protected $table            = 'master_krani';
    protected $primaryKey       = 'Kode_Krani';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['Kode_Krani', 'Nama_Krani'];
}