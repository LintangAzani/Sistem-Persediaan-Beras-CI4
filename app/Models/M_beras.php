<?php namespace App\Models;

use CodeIgniter\Model;

class M_beras extends Model
{
    protected $table      = 'tbl_beras';
    protected $primaryKey = 'id_beras';

    protected $allowedFields = ['nama_beras', 'jenis_beras', 'stok', 'harga_satuan'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
