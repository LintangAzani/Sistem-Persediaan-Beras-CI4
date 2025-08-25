<?php

namespace App\Models;

use CodeIgniter\Model;

class M_pengguna extends Model
{
    protected $table      = 'tbl_pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $allowedFields = [
        'username',
        'password',
        'nama_lengkap',
        'role',
        'images',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}