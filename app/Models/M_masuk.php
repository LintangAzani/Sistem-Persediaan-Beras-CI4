<?php

namespace App\Models;

use CodeIgniter\Model;

class M_masuk extends Model
{
    protected $table      = 'tbl_transaksi_masuk';
    protected $primaryKey = 'id_transaksi_masuk';

    protected $allowedFields = [
        'id_pemasok',
        'id_pengguna',
        'tanggal_transaksi',
        'keterangan'
        
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function simpanTransaksiLengkap($dataHeader, $dataDetail)
    {
        $db = \Config\Database::connect();
        $db->transStart();
        
        try {
            $this->insert($dataHeader);
            $idTransaksi = $this->getInsertID();
        
            if (!$idTransaksi) {
                throw new \Exception('Gagal membuat ID transaksi');
            }
            
            $detailModel = new \App\Models\M_detailmasuk(); 
            
            foreach ($dataDetail as $detail) {
                $detail['id_transaksi_masuk'] = $idTransaksi;
                $detailModel->insert($detail);
            }
            
            $db->transComplete();
            
            if ($db->transStatus() === FALSE) {
                throw new \Exception('Transaction gagal');
            }
            
            return $idTransaksi;
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error simpan transaksi: ' . $e->getMessage());
            throw new \Exception('Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }

  public function getWithRelations($id = null) 
{
    $builder = $this->select('
            tbl_transaksi_masuk.*,
            tbl_pemasok.nama_pemasok,
            tbl_pengguna.nama_lengkap,
            COALESCE(detail_summary.total_item, 0) as total_item,
            COALESCE(detail_summary.total_quantity, 0) as total_quantity,
            COALESCE(detail_summary.total_harga, 0) as total_harga
        ')
        ->join('tbl_pemasok', 'tbl_pemasok.id_pemasok = tbl_transaksi_masuk.id_pemasok', 'left')
        ->join('tbl_pengguna', 'tbl_pengguna.id_pengguna = tbl_transaksi_masuk.id_pengguna', 'left')
        ->join('(
            SELECT 
                id_transaksi_masuk,
                COUNT(*) as total_item,
                SUM(jumlah) as total_quantity,
                SUM(subtotal) as total_harga
            FROM tbl_detail_transaksi_masuk 
            GROUP BY id_transaksi_masuk
        ) as detail_summary', 'detail_summary.id_transaksi_masuk = tbl_transaksi_masuk.id_transaksi_masuk', 'left')
        ->orderBy('tbl_transaksi_masuk.created_at', 'DESC');
    if ($id !== null) {
        return $builder->where('tbl_transaksi_masuk.id_transaksi_masuk', $id)->first();
    }

    return $builder->findAll();
}

public function getByIdWithRelations($id)
{
    return $this->select('
            tbl_transaksi_masuk.*,
            tbl_pemasok.nama_pemasok,
            tbl_pengguna.nama_lengkap,
            COALESCE(detail_summary.total_item, 0) as total_item,
            COALESCE(detail_summary.total_quantity, 0) as total_quantity,
            COALESCE(detail_summary.total_harga, 0) as total_harga
        ')
        ->join('tbl_pemasok', 'tbl_pemasok.id_pemasok = tbl_transaksi_masuk.id_pemasok', 'left')
        ->join('tbl_pengguna', 'tbl_pengguna.id_pengguna = tbl_transaksi_masuk.id_pengguna', 'left')
        ->join('(
            SELECT 
                id_transaksi_masuk,
                COUNT(*) as total_item,
                SUM(jumlah) as total_quantity,
                SUM(subtotal) as total_harga
            FROM tbl_detail_transaksi_masuk 
            GROUP BY id_transaksi_masuk
        ) as detail_summary', 'detail_summary.id_transaksi_masuk = tbl_transaksi_masuk.id_transaksi_masuk', 'left')
        ->where('tbl_transaksi_masuk.id_transaksi_masuk', $id)
        ->first();
}

// Method di Model DetailTransaksiMasuk
public function getDetailsByTransaksi($id_transaksi)
{
    return $this->select('
            tbl_detail_transaksi_masuk.*,
            tbl_barang.nama_barang,
            tbl_barang.kode_barang,
            tbl_satuan.nama_satuan
        ')
        ->join('tbl_barang', 'tbl_barang.id_barang = tbl_detail_transaksi_masuk.id_barang', 'left')
        ->join('tbl_satuan', 'tbl_satuan.id_satuan = tbl_barang.id_satuan', 'left')
        ->where('tbl_detail_transaksi_masuk.id_transaksi_masuk', $id_transaksi)
        ->orderBy('tbl_detail_transaksi_masuk.id_detail_transaksi_masuk', 'ASC')
        ->findAll();
}
public function getWithRelationsFiltered($tanggalAwal = null, $tanggalAkhir = null)
{
    $builder = $this->select('
            tbl_transaksi_masuk.*,
            tbl_pemasok.nama_pemasok,
            (SELECT COUNT(*) FROM tbl_detail_transaksi_masuk 
             WHERE tbl_detail_transaksi_masuk.id_transaksi_masuk = tbl_transaksi_masuk.id_transaksi_masuk) as total_items
        ')
        ->join('tbl_pemasok', 'tbl_pemasok.id_pemasok = tbl_transaksi_masuk.id_pemasok', 'left');

    if (!empty($tanggalAwal) && !empty($tanggalAkhir)) {
        $builder->where('tbl_transaksi_masuk.tanggal_transaksi >=', $tanggalAwal)
               ->where('tbl_transaksi_masuk.tanggal_transaksi <=', $tanggalAkhir);
    } elseif (!empty($tanggalAwal)) {
        $builder->where('tbl_transaksi_masuk.tanggal_transaksi >=', $tanggalAwal);
    } elseif (!empty($tanggalAkhir)) {
        $builder->where('tbl_transaksi_masuk.tanggal_transaksi <=', $tanggalAkhir);
    }

    return $builder->orderBy('tbl_transaksi_masuk.created_at', 'DESC')
                 ->findAll();
}

public function getLaporanDetail($tanggalAwal = null, $tanggalAkhir = null)
{
    $builder = $this->db->table('tbl_transaksi_masuk')
        ->select('
            tbl_transaksi_masuk.tanggal_transaksi,
            tbl_pemasok.nama_pemasok,
            tbl_beras.nama_beras,
            detail.jumlah,
            detail.harga_satuan,
            detail.subtotal
        ')
        ->join('tbl_pemasok', 'tbl_pemasok.id_pemasok = tbl_transaksi_masuk.id_pemasok', 'left')
        ->join('tbl_detail_transaksi_masuk as detail', 'detail.id_transaksi_masuk = tbl_transaksi_masuk.id_transaksi_masuk', 'left')
        ->join('tbl_beras', 'tbl_beras.id_beras = detail.id_beras', 'left');

    // Filter tanggal
    if (!empty($tanggalAwal) && !empty($tanggalAkhir)) {
        $builder->where('tbl_transaksi_masuk.tanggal_transaksi >=', $tanggalAwal)
               ->where('tbl_transaksi_masuk.tanggal_transaksi <=', $tanggalAkhir);
    } elseif (!empty($tanggalAwal)) {
        $builder->where('tbl_transaksi_masuk.tanggal_transaksi >=', $tanggalAwal);
    } elseif (!empty($tanggalAkhir)) {
        $builder->where('tbl_transaksi_masuk.tanggal_transaksi <=', $tanggalAkhir);
    }

    return $builder->orderBy('tbl_transaksi_masuk.tanggal_transaksi', 'DESC')
                  ->orderBy('tbl_transaksi_masuk.id_transaksi_masuk', 'DESC')
                  ->get()
                  ->getResultArray();
}
}