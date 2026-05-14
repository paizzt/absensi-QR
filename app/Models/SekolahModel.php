<?php

namespace App\Models;

use CodeIgniter\Model;

class SekolahModel extends Model
{
    protected $table            = 'tb_sekolah';
    protected $primaryKey       = 'id_sekolah';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object'; // Mengembalikan data dalam bentuk objek
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    // Kolom apa saja yang boleh diisi datanya
    protected $allowedFields    = ['nama_sekolah', 'alamat'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}