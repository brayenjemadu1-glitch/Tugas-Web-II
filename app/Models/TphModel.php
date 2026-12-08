<?php

namespace App\Models;

use CodeIgniter\Model;

class TphModel extends Model
{
    protected $table            = 'master_tph';
    protected $primaryKey       = 'Kode_TPH';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['Kode_TPH', 'Kode_Blok'];
}