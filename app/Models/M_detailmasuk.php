<?php
namespace App\Models;
use CodeIgniter\Model;

class M_detailmasuk extends Model
{
    protected $table = 'tbl_detail_transaksi_masuk';
    protected $primaryKey = 'id_detail_masuk';
    
    protected $allowedFields = [
        'id_transaksi_masuk',
        'id_beras', 
        'jumlah',
        'harga_satuan',
        'subtotal',
        'keterangan'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'id_transaksi_masuk' => 'required',
        'id_beras' => 'required|integer',
        'jumlah' => 'required|numeric|greater_than[0]',
        'harga_satuan' => 'required|numeric|greater_than[0]',
        'subtotal' => 'required|numeric|greater_than[0]',
        'keterangan' => 'permit_empty|max_length[255]'
    ];
    
    protected $validationMessages = [
        'id_transaksi_masuk' => [
            'required' => 'ID Transaksi masuk harus diisi'
        ],
        'id_beras' => [
            'required' => 'ID Beras harus diisi',
            'integer' => 'ID Beras harus berupa angka'
        ],
        'jumlah' => [
            'required' => 'Jumlah harus diisi',
            'numeric' => 'Jumlah harus berupa angka',
            'greater_than' => 'Jumlah harus lebih dari 0'
        ],
        'harga_satuan' => [
            'required' => 'Harga satuan harus diisi',
            'numeric' => 'Harga satuan harus berupa angka',
            'greater_than' => 'Harga satuan harus lebih dari 0'
        ],
        'subtotal' => [
            'required' => 'Subtotal harus diisi',
            'numeric' => 'Subtotal harus berupa angka',
            'greater_than' => 'Subtotal harus lebih dari 0'
        ]
    ];

    public function getDetailsByTransaksi($id_transaksi)
    {
        return $this->select('tbl_detail_transaksi_masuk.*, tbl_beras.nama_beras')
                    ->join('tbl_beras', 'tbl_beras.id_beras = tbl_detail_transaksi_masuk.id_beras', 'left')
                    ->where('id_transaksi_masuk', $id_transaksi)
                    ->findAll();
    }
}
