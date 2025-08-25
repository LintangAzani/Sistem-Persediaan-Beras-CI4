<?php

namespace App\Models;

use CodeIgniter\Model;

class M_dashboard extends Model
{
    // Method yang sudah ada
    public function getJumlahBeras()
    {
        return $this->db->table('tbl_beras')->countAll();
    }

    public function getJumlahPemasok()
    {
        return $this->db->table('tbl_pemasok')->countAll();
    }
    
    public function getJumlahPelanggan()
    {
        return $this->db->table('tbl_pelanggan')->countAll();
    }

    public function getTransaksiMasuk()
    {
        return $this->db->table('tbl_transaksi_masuk')->countAll();
    }

    public function getTransaksiKeluar()
    {
        return $this->db->table('tbl_transaksi_keluar')->countAll();
    }

    // Method baru yang ditambahkan
    public function getDetailBeras()
    {
        return $this->db->table('tbl_beras')
            ->select('nama_beras, stok, harga_satuan, jenis_beras')
            ->orderBy('nama_beras', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getStokMenipis()
    {
        // Menghitung beras dengan stok <= 100 (bisa disesuaikan)
        return $this->db->table('tbl_beras')
            ->select('nama_beras, stok, harga_satuan, jenis_beras')
            ->where('stok <=', 100)
            ->where('stok >', 0) // tidak termasuk stok 0
            ->get()
            ->getResultArray();
    }
}