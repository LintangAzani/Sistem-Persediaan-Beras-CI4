<?php

namespace App\Models;

use CodeIgniter\Model;

class M_pemasok extends Model
{
    protected $table      = 'tbl_pemasok';
    protected $primaryKey = 'id_pemasok';

    protected $allowedFields = [
        'nama_pemasok',
        'alamat',
        'no_telepon',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}