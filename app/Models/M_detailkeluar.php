<?php

namespace App\Models;

use CodeIgniter\Model;

class M_detailkeluar extends Model
{
    protected $table      = 'tbl_detail_transaksi_keluar';
    protected $primaryKey = 'id_detail_keluar';

    protected $allowedFields = [
        'id_transaksi_keluar',
        'id_beras',
        'jumlah',
        'harga_satuan',
        'subtotal',
        'status_pembayaran',
        'jumlah_terbayar',
        'sisa_pembayaran',
        'keterangan'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Method untuk mendapatkan detail dengan relasi beras
    public function getDetailWithBeras($idTransaksi)
    {
        return $this->select('
            tbl_detail_transaksi_keluar.*,
            tbl_beras.nama_beras,
            tbl_beras.jenis_beras,
            tbl_beras.harga_satuan
        ')
        ->join('tbl_beras', 'tbl_beras.id_beras = tbl_detail_transaksi_keluar.id_beras', 'left')
        ->where('id_transaksi_keluar', $idTransaksi)
        ->findAll();
    }

    // Method untuk mendapatkan ringkasan pembayaran
    public function getRingkasanPembayaran($idTransaksi)
    {
        return $this->select('
            COUNT(*) as total_item,
            SUM(jumlah) as total_quantity,
            SUM(subtotal) as total_harga,
            SUM(jumlah_terbayar) as total_terbayar,
            SUM(sisa_pembayaran) as total_sisa,
            CASE 
                WHEN SUM(sisa_pembayaran) = 0 THEN "lunas"
                WHEN SUM(jumlah_terbayar) > 0 THEN "dp"
                ELSE "belum_bayar"
            END as status_pembayaran
        ')
        ->where('id_transaksi_keluar', $idTransaksi)
        ->first();
    }

    // Method untuk update status pembayaran item
    public function updatePembayaran($idDetail, $jumlahBayar)
    {
        $detail = $this->find($idDetail);
        
        if (!$detail) {
            throw new \Exception('Detail transaksi tidak ditemukan');
        }

        $totalTerbayar = $detail['jumlah_terbayar'] + $jumlahBayar;
        $sisaPembayaran = $detail['subtotal'] - $totalTerbayar;
        
        // Validasi pembayaran tidak melebihi subtotal
        if ($totalTerbayar > $detail['subtotal']) {
            throw new \Exception('Jumlah pembayaran melebihi total tagihan');
        }

        $status = 'belum_bayar';
        if ($sisaPembayaran <= 0) {
            $status = 'lunas';
            $sisaPembayaran = 0;
            $totalTerbayar = $detail['subtotal'];
        } elseif ($totalTerbayar > 0) {
            $status = 'dp';
        }

        return $this->update($idDetail, [
            'jumlah_terbayar' => $totalTerbayar,
            'sisa_pembayaran' => $sisaPembayaran,
            'status_pembayaran' => $status
        ]);
    }

    // Method untuk mendapatkan item yang belum lunas
    public function getItemBelumLunas($idTransaksi)
    {
        return $this->select('
            tbl_detail_transaksi_keluar.*,
            tbl_beras.nama_beras,
            tbl_beras.jenis_beras
        ')
        ->join('tbl_beras', 'tbl_beras.id_beras = tbl_detail_transaksi_keluar.id_beras', 'left')
        ->where('id_transaksi_keluar', $idTransaksi)
        ->where('status_pembayaran !=', 'lunas')
        ->findAll();
    }

    // Method untuk validasi stok sebelum transaksi
    public function validateStokBeras($dataDetail)
    {
        $berasModel = new \App\Models\M_beras();
        
        foreach ($dataDetail as $detail) {
            $beras = $berasModel->find($detail['id_beras']);
            
            if (!$beras) {
                throw new \Exception('Beras dengan ID ' . $detail['id_beras'] . ' tidak ditemukan');
            }
            
            // Jika ada field stok di tabel beras
            if (isset($beras['stok']) && $beras['stok'] < $detail['jumlah']) {
                throw new \Exception('Stok beras ' . $beras['nama_beras'] . ' tidak mencukupi. Stok tersedia: ' . $beras['stok']);
            }
        }
        
        return true;
    }

    // Method untuk update stok beras setelah transaksi
    public function updateStokBeras($dataDetail, $operasi = 'kurang')
    {
        $berasModel = new \App\Models\M_beras();
        
        foreach ($dataDetail as $detail) {
            $beras = $berasModel->find($detail['id_beras']);
            
            if ($beras && isset($beras['stok'])) {
                $stokBaru = $operasi == 'kurang' 
                    ? $beras['stok'] - $detail['jumlah']
                    : $beras['stok'] + $detail['jumlah'];
                
                $berasModel->update($detail['id_beras'], ['stok' => $stokBaru]);
            }
        }
    }
}