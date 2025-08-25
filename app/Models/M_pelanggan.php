<?php

namespace App\Models;

use CodeIgniter\Model;

class M_pelanggan extends Model
{
    protected $table      = 'tbl_pelanggan';
    protected $primaryKey = 'id_pelanggan';

    protected $allowedFields = [
        'nama_pelanggan',
        'alamat',
        'no_telepon',
        'email',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}