<?php

namespace App\Models;

use CodeIgniter\Model;

class M_keluar extends Model
{
    protected $table      = 'tbl_transaksi_keluar';
    protected $primaryKey = 'id_transaksi_keluar';

    protected $allowedFields = [
        'id_pengguna',
        'id_pelanggan',
        'tanggal_transaksi',
        'tujuan_keluar',
        'keterangan'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Method untuk menyimpan transaksi lengkap
    public function simpanTransaksiLengkap($dataHeader, $dataDetail)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // 1. Simpan header transaksi
            $this->insert($dataHeader);
            $idTransaksi = $this->getInsertID();

            // Debug: pastikan ID berhasil dibuat
            if (!$idTransaksi) {
                throw new \Exception('Gagal membuat ID transaksi');
            }

            // 2. Simpan detail transaksi
            $detailModel = new \App\Models\M_detailkeluar();

            foreach ($dataDetail as $detail) {
                $detail['id_transaksi_keluar'] = $idTransaksi;
                
                // Hitung subtotal jika belum ada
                if (!isset($detail['subtotal'])) {
                    $detail['subtotal'] = $detail['jumlah'] * $detail['harga_satuan'];
                }
                
                // Set default status pembayaran jika belum ada
                if (!isset($detail['status_pembayaran'])) {
                    $detail['status_pembayaran'] = 'belum_bayar';
                }
                
                // Set sisa pembayaran = subtotal jika belum bayar
                if ($detail['status_pembayaran'] == 'belum_bayar') {
                    $detail['sisa_pembayaran'] = $detail['subtotal'];
                    $detail['jumlah_terbayar'] = 0;
                }
                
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
// Method untuk mendapatkan data transaksi dengan relasi
    public function getWithRelations()
    {
        return $this->select('
            tbl_transaksi_keluar.*,
            tbl_pelanggan.nama_pelanggan,
            tbl_pengguna.nama_lengkap,
            COALESCE(detail_summary.total_item, 0) as total_item,
            COALESCE(detail_summary.total_quantity, 0) as total_quantity,
            COALESCE(detail_summary.total_harga, 0) as total_harga,
            COALESCE(detail_summary.total_terbayar, 0) as total_terbayar,
            COALESCE(detail_summary.total_sisa, 0) as total_sisa,
            detail_summary.status_pembayaran
        ')
        ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_transaksi_keluar.id_pelanggan', 'left')
        ->join('tbl_pengguna', 'tbl_pengguna.id_pengguna = tbl_transaksi_keluar.id_pengguna', 'left')
        ->join('(
            SELECT 
                id_transaksi_keluar,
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
            FROM tbl_detail_transaksi_keluar 
            GROUP BY id_transaksi_keluar
        ) as detail_summary', 'detail_summary.id_transaksi_keluar = tbl_transaksi_keluar.id_transaksi_keluar', 'left')
        ->orderBy('tbl_transaksi_keluar.created_at', 'ASC')
        ->findAll();
    }

    // Method untuk mendapatkan detail transaksi
    public function getTransaksiDetail(int $idTransaksi): array
    {
        $detailModel = new \App\Models\M_detailkeluar();
        return $detailModel->select('
            tbl_detail_transaksi_keluar.*,
            tbl_beras.nama_beras,
            tbl_beras.jenis_beras
        ')
        ->join('tbl_beras', 'tbl_beras.id_beras = tbl_detail_transaksi_keluar.id_beras', 'left')
        ->where('id_transaksi_keluar', $idTransaksi)
        ->findAll();
    }

    // Method untuk mendapatkan satu transaksi dengan relasi
    public function getTransaksiById(int $idTransaksi)
    {
        return $this->select('
            tbl_transaksi_keluar.*,
            tbl_pelanggan.nama_pelanggan,
            tbl_pelanggan.alamat as alamat_pelanggan,
            tbl_pelanggan.no_telepon as telepon_pelanggan,
            tbl_pengguna.nama_lengkap
        ')
        ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_transaksi_keluar.id_pelanggan', 'left')
        ->join('tbl_pengguna', 'tbl_pengguna.id_pengguna = tbl_transaksi_keluar.id_pengguna', 'left')
        ->where('tbl_transaksi_keluar.id_transaksi_keluar', $idTransaksi)
        ->first();
    }

    // Method untuk update status pembayaran
    public function updateStatusPembayaran($idTransaksi, $pembayaran)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $detailModel = new \App\Models\M_detailkeluar();
            
            // Update detail transaksi
            foreach ($pembayaran as $detail) {
                $detailModel->update($detail['id_detail_keluar'], [
                    'jumlah_terbayar' => $detail['jumlah_terbayar'],
                    'sisa_pembayaran' => $detail['sisa_pembayaran'],
                    'status_pembayaran' => $detail['status_pembayaran']
                ]);
            }

            $db->transComplete();

            if ($db->transStatus() === FALSE) {
                throw new \Exception('Transaction gagal');
            }

            return true;

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error update pembayaran: ' . $e->getMessage());
            throw new \Exception('Gagal update pembayaran: ' . $e->getMessage());
        }
    }

public function getWithFilters(array $filters = [])
{
    $builder = $this->select('
            tbl_transaksi_keluar.*,
            tbl_pelanggan.nama_pelanggan,
            tbl_pengguna.nama_lengkap,
            COALESCE(detail_summary.total_item, 0) as total_item,
            COALESCE(detail_summary.total_quantity, 0) as total_quantity,
            COALESCE(detail_summary.total_harga, 0) as total_harga,
            COALESCE(detail_summary.total_terbayar, 0) as total_terbayar,
            COALESCE(detail_summary.total_sisa, 0) as total_sisa,
            detail_summary.status_pembayaran
        ')
        ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_transaksi_keluar.id_pelanggan', 'left')
        ->join('tbl_pengguna', 'tbl_pengguna.id_pengguna = tbl_transaksi_keluar.id_pengguna', 'left')
        ->join('(
            SELECT 
                id_transaksi_keluar,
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
            FROM tbl_detail_transaksi_keluar 
            GROUP BY id_transaksi_keluar
        ) as detail_summary', 'detail_summary.id_transaksi_keluar = tbl_transaksi_keluar.id_transaksi_keluar', 'left');

    // Filter tanggal
    if (!empty($filters['tanggal_awal'])) {
        $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $filters['tanggal_awal']);
    }
    if (!empty($filters['tanggal_akhir'])) {
        $builder->where('tbl_transaksi_keluar.tanggal_transaksi <=', $filters['tanggal_akhir']);
    }

    // Filter pelanggan
    if (!empty($filters['pelanggan'])) {
        $builder->where('tbl_transaksi_keluar.id_pelanggan', $filters['pelanggan']);
    }

    // Filter status pembayaran
    if (!empty($filters['status_pembayaran'])) {
        $builder->where('detail_summary.status_pembayaran', $filters['status_pembayaran']);
    }

    return $builder->orderBy('tbl_transaksi_keluar.tanggal_transaksi', 'DESC')
                 ->findAll();
}


    // Method untuk mendapatkan data transaksi keluar dengan relasi dan filter tanggal
   public function getWithRelationsFiltered($tanggalAwal = null, $tanggalAkhir = null)
{
    $builder = $this->select('
            tbl_transaksi_keluar.*,
            tbl_pelanggan.nama_pelanggan,
            tbl_pengguna.nama_lengkap,
            COALESCE(detail_summary.total_item, 0) as total_item,
            COALESCE(detail_summary.total_quantity, 0) as total_quantity,
            COALESCE(detail_summary.total_harga, 0) as total_harga,
            COALESCE(detail_summary.total_terbayar, 0) as total_terbayar,
            COALESCE(detail_summary.total_sisa, 0) as total_sisa,
            detail_summary.status_pembayaran
        ')
        ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_transaksi_keluar.id_pelanggan', 'left')
        ->join('tbl_pengguna', 'tbl_pengguna.id_pengguna = tbl_transaksi_keluar.id_pengguna', 'left')
        ->join('(
            SELECT 
                id_transaksi_keluar,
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
            FROM tbl_detail_transaksi_keluar 
            GROUP BY id_transaksi_keluar
        ) as detail_summary', 'detail_summary.id_transaksi_keluar = tbl_transaksi_keluar.id_transaksi_keluar', 'left');

    // Filter tanggal
    if (!empty($tanggalAwal) && !empty($tanggalAkhir)) {
        $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal)
               ->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
    } elseif (!empty($tanggalAwal)) {
        $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal);
    } elseif (!empty($tanggalAkhir)) {
        $builder->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
    }

    return $builder->orderBy('tbl_transaksi_keluar.created_at', 'DESC')
                 ->findAll();
}
    // Method untuk mendapatkan laporan detail transaksi keluar
    public function getLaporanDetail($tanggalAwal = null, $tanggalAkhir = null)
    {
        $builder = $this->db->table('tbl_transaksi_keluar')
            ->select('
                tbl_transaksi_keluar.tanggal_transaksi,
                tbl_transaksi_keluar.tujuan_keluar,
                tbl_pelanggan.nama_pelanggan,
                tbl_pengguna.nama_lengkap,
                tbl_beras.nama_beras,
                tbl_beras.jenis_beras,
                detail.jumlah,
                detail.harga_satuan,
                detail.subtotal,
                detail.jumlah_terbayar,
                detail.sisa_pembayaran,
                detail.status_pembayaran
            ')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_transaksi_keluar.id_pelanggan', 'left')
            ->join('tbl_pengguna', 'tbl_pengguna.id_pengguna = tbl_transaksi_keluar.id_pengguna', 'left')
            ->join('tbl_detail_transaksi_keluar as detail', 'detail.id_transaksi_keluar = tbl_transaksi_keluar.id_transaksi_keluar', 'left')
            ->join('tbl_beras', 'tbl_beras.id_beras = detail.id_beras', 'left');

        // Filter tanggal
        if (!empty($tanggalAwal) && !empty($tanggalAkhir)) {
            $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal)
                   ->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
        } elseif (!empty($tanggalAwal)) {
            $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal);
        } elseif (!empty($tanggalAkhir)) {
            $builder->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
        }

        return $builder->orderBy('tbl_transaksi_keluar.tanggal_transaksi', 'DESC')
                      ->orderBy('tbl_transaksi_keluar.id_transaksi_keluar', 'DESC')
                      ->get()
                      ->getResultArray();
    }

    // Method untuk mendapatkan ringkasan transaksi keluar berdasarkan periode
    public function getRingkasanTransaksi($tanggalAwal = null, $tanggalAkhir = null)
    {
        $builder = $this->db->table('tbl_transaksi_keluar')
            ->select('
                DATE(tbl_transaksi_keluar.tanggal_transaksi) as tanggal,
                COUNT(DISTINCT tbl_transaksi_keluar.id_transaksi_keluar) as total_transaksi,
                COUNT(detail.id_detail_keluar) as total_item,
                SUM(detail.jumlah) as total_quantity,
                SUM(detail.subtotal) as total_nilai,
                SUM(detail.jumlah_terbayar) as total_terbayar,
                SUM(detail.sisa_pembayaran) as total_sisa
            ')
            ->join('tbl_detail_transaksi_keluar as detail', 'detail.id_transaksi_keluar = tbl_transaksi_keluar.id_transaksi_keluar', 'left');

        // Filter tanggal
        if (!empty($tanggalAwal) && !empty($tanggalAkhir)) {
            $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal)
                   ->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
        } elseif (!empty($tanggalAwal)) {
            $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal);
        } elseif (!empty($tanggalAkhir)) {
            $builder->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
        }

        return $builder->groupBy('DATE(tbl_transaksi_keluar.tanggal_transaksi)')
                      ->orderBy('tanggal', 'DESC')
                      ->get()
                      ->getResultArray();
    }

    // Method untuk mendapatkan transaksi dengan status pembayaran tertentu
public function getByStatusPembayaran($statusPembayaran, $tanggalAwal = null, $tanggalAkhir = null)
{
    $builder = $this->select('
            tbl_transaksi_keluar.*,
            tbl_pelanggan.nama_pelanggan,
            tbl_pengguna.nama_lengkap,
            COALESCE(detail_summary.total_item, 0) as total_item,
            COALESCE(detail_summary.total_quantity, 0) as total_quantity,
            COALESCE(detail_summary.total_harga, 0) as total_harga,
            COALESCE(detail_summary.total_terbayar, 0) as total_terbayar,
            COALESCE(detail_summary.total_sisa, 0) as total_sisa,
            detail_summary.status_pembayaran
        ')
        ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_transaksi_keluar.id_pelanggan', 'left')
        ->join('tbl_pengguna', 'tbl_pengguna.id_pengguna = tbl_transaksi_keluar.id_pengguna', 'left')
        ->join('(
            SELECT 
                id_transaksi_keluar,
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
            FROM tbl_detail_transaksi_keluar 
            GROUP BY id_transaksi_keluar
        ) as detail_summary', 'detail_summary.id_transaksi_keluar = tbl_transaksi_keluar.id_transaksi_keluar', 'left')
        ->where('detail_summary.status_pembayaran', $statusPembayaran);

    // Filter tanggal
    if (!empty($tanggalAwal) && !empty($tanggalAkhir)) {
        $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal)
               ->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
    } elseif (!empty($tanggalAwal)) {
        $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal);
    } elseif (!empty($tanggalAkhir)) {
        $builder->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
    }

    return $builder->orderBy('tbl_transaksi_keluar.tanggal_transaksi', 'DESC')
                 ->findAll();
}

    // Method untuk mendapatkan laporan pelanggan (customer report)
    public function getLaporanPelanggan($tanggalAwal = null, $tanggalAkhir = null)
    {
        $builder = $this->db->table('tbl_transaksi_keluar')
            ->select('
                tbl_pelanggan.id_pelanggan,
                tbl_pelanggan.nama_pelanggan,
                tbl_pelanggan.alamat,
                tbl_pelanggan.no_telepon,
                COUNT(DISTINCT tbl_transaksi_keluar.id_transaksi_keluar) as total_transaksi,
                SUM(detail.subtotal) as total_pembelian,
                SUM(detail.jumlah_terbayar) as total_terbayar,
                SUM(detail.sisa_pembayaran) as total_hutang
            ')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_transaksi_keluar.id_pelanggan', 'left')
            ->join('tbl_detail_transaksi_keluar as detail', 'detail.id_transaksi_keluar = tbl_transaksi_keluar.id_transaksi_keluar', 'left');

        // Filter tanggal
        if (!empty($tanggalAwal) && !empty($tanggalAkhir)) {
            $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal)
                   ->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
        } elseif (!empty($tanggalAwal)) {
            $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal);
        } elseif (!empty($tanggalAkhir)) {
            $builder->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
        }

        return $builder->groupBy('tbl_pelanggan.id_pelanggan')
                      ->orderBy('total_pembelian', 'DESC')
                      ->get()
                      ->getResultArray();
    }

    // Method untuk mendapatkan daftar pelanggan
    public function getPelangganList()
    {
        $pelangganModel = new \App\Models\M_pelanggan();
        return $pelangganModel->select('id_pelanggan, nama_pelanggan, alamat, no_telepon')
                             ->orderBy('nama_pelanggan', 'ASC')
                             ->findAll();
    }

    // Method untuk mendapatkan transaksi berdasarkan pelanggan
    public function getByPelanggan($idPelanggan, $tanggalAwal = null, $tanggalAkhir = null)
    {
        $builder = $this->select('
                tbl_transaksi_keluar.*,
                tbl_pelanggan.nama_pelanggan,
                tbl_pengguna.nama_lengkap,
                COALESCE(detail_summary.total_item, 0) as total_item,
                COALESCE(detail_summary.total_quantity, 0) as total_quantity,
                COALESCE(detail_summary.total_harga, 0) as total_harga,
                COALESCE(detail_summary.total_terbayar, 0) as total_terbayar,
                COALESCE(detail_summary.total_sisa, 0) as total_sisa,
                detail_summary.status_pembayaran
            ')
            ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_transaksi_keluar.id_pelanggan', 'left')
            ->join('tbl_pengguna', 'tbl_pengguna.id_pengguna = tbl_transaksi_keluar.id_pengguna', 'left')
            ->join('(
                SELECT 
                    id_transaksi_keluar,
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
                FROM tbl_detail_transaksi_keluar 
                GROUP BY id_transaksi_keluar
            ) as detail_summary', 'detail_summary.id_transaksi_keluar = tbl_transaksi_keluar.id_transaksi_keluar', 'left')
            ->where('tbl_transaksi_keluar.id_pelanggan', $idPelanggan);

        // Filter tanggal jika ada
        if (!empty($tanggalAwal) && !empty($tanggalAkhir)) {
            $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal)
                   ->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
        } elseif (!empty($tanggalAwal)) {
            $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal);
        } elseif (!empty($tanggalAkhir)) {
            $builder->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
        }

        return $builder->orderBy('tbl_transaksi_keluar.tanggal_transaksi', 'DESC')
                     ->findAll();
    }

    public function getByPelangganAndStatus($idPelanggan, $statusPembayaran, $tanggalAwal = null, $tanggalAkhir = null)
{
    $builder = $this->select('
            tbl_transaksi_keluar.*,
            tbl_pelanggan.nama_pelanggan,
            tbl_pengguna.nama_lengkap,
            COALESCE(detail_summary.total_item, 0) as total_item,
            COALESCE(detail_summary.total_quantity, 0) as total_quantity,
            COALESCE(detail_summary.total_harga, 0) as total_harga,
            COALESCE(detail_summary.total_terbayar, 0) as total_terbayar,
            COALESCE(detail_summary.total_sisa, 0) as total_sisa,
            detail_summary.status_pembayaran
        ')
        ->join('tbl_pelanggan', 'tbl_pelanggan.id_pelanggan = tbl_transaksi_keluar.id_pelanggan', 'left')
        ->join('tbl_pengguna', 'tbl_pengguna.id_pengguna = tbl_transaksi_keluar.id_pengguna', 'left')
        ->join('(
            SELECT 
                id_transaksi_keluar,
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
            FROM tbl_detail_transaksi_keluar 
            GROUP BY id_transaksi_keluar
        ) as detail_summary', 'detail_summary.id_transaksi_keluar = tbl_transaksi_keluar.id_transaksi_keluar', 'left')
        ->where('tbl_transaksi_keluar.id_pelanggan', $idPelanggan)
        ->where('detail_summary.status_pembayaran', $statusPembayaran);

    // Filter tanggal jika ada
    if (!empty($tanggalAwal) && !empty($tanggalAkhir)) {
        $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal)
               ->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
    } elseif (!empty($tanggalAwal)) {
        $builder->where('tbl_transaksi_keluar.tanggal_transaksi >=', $tanggalAwal);
    } elseif (!empty($tanggalAkhir)) {
        $builder->where('tbl_transaksi_keluar.tanggal_transaksi <=', $tanggalAkhir);
    }

    return $builder->orderBy('tbl_transaksi_keluar.tanggal_transaksi', 'DESC')
                 ->findAll();
}

public function getLaporanUnified(array $filters = [])
{
    $this->db->query("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");

    $builder = $this->select('
        tk.id_transaksi_keluar,
        tk.tanggal_transaksi,
        p.nama_pelanggan,
        p.alamat,
        p.no_telepon,
        pg.nama_lengkap as petugas,
        ds.total_item,
        ds.total_quantity,
        ds.total_harga,
        ds.total_terbayar,
        ds.total_sisa,
        ds.status_pembayaran,
        GROUP_CONCAT(DISTINCT CONCAT(b.nama_beras, " (", b.jenis_beras, ")") SEPARATOR ", ") as produk,
        GROUP_CONCAT(DISTINCT dtk.keterangan SEPARATOR " | ") as keterangan_produk
    ')
    ->from('tbl_transaksi_keluar tk')
    ->join('tbl_pelanggan p', 'p.id_pelanggan = tk.id_pelanggan', 'left')
    ->join('tbl_pengguna pg', 'pg.id_pengguna = tk.id_pengguna', 'left')
    ->join('tbl_detail_transaksi_keluar dtk', 'dtk.id_transaksi_keluar = tk.id_transaksi_keluar', 'left')
    ->join('tbl_beras b', 'b.id_beras = dtk.id_beras', 'left')
    ->join('(
        SELECT 
            id_transaksi_keluar,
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
        FROM tbl_detail_transaksi_keluar 
        GROUP BY id_transaksi_keluar
    ) ds', 'ds.id_transaksi_keluar = tk.id_transaksi_keluar', 'left')
    ->groupBy('
        tk.id_transaksi_keluar,
        tk.tanggal_transaksi,
        p.nama_pelanggan,
        p.alamat,
        p.no_telepon,
        pg.nama_lengkap,
        ds.total_item,
        ds.total_quantity,
        ds.total_harga,
        ds.total_terbayar,
        ds.total_sisa,
        ds.status_pembayaran
    ');

    // Filter dinamis
    if (!empty($filters['pelanggan'])) {
        $builder->where('tk.id_pelanggan', $filters['pelanggan']);
    }
    
    if (!empty($filters['status_pembayaran'])) {
        $builder->where('ds.status_pembayaran', $filters['status_pembayaran']);
    }
    
    if (!empty($filters['tanggal_awal'])) {
        $builder->where('tk.tanggal_transaksi >=', $filters['tanggal_awal']);
    }
    
    if (!empty($filters['tanggal_akhir'])) {
        $builder->where('tk.tanggal_transaksi <=', $filters['tanggal_akhir']);
    }

    // Aktifkan kembali ONLY_FULL_GROUP_BY
    $this->db->query("SET SESSION sql_mode=(SELECT CONCAT(@@sql_mode, ',ONLY_FULL_GROUP_BY'))");

    return $builder->orderBy('tk.tanggal_transaksi', 'DESC')
                 ->findAll();
}

    // Method untuk mendapatkan nama pelanggan berdasarkan ID
    public function getNamaPelanggan($idPelanggan)
    {
        $pelangganModel = new \App\Models\M_pelanggan();
        $pelanggan = $pelangganModel->find($idPelanggan);
        return $pelanggan ? $pelanggan['nama_pelanggan'] : 'Tidak Diketahui';
    }

    // Method untuk mendapatkan detail pelanggan berdasarkan ID
    public function getDetailPelanggan($idPelanggan)
    {
        $pelangganModel = new \App\Models\M_pelanggan();
        return $pelangganModel->select('id_pelanggan, nama_pelanggan, alamat, no_telepon, email')
                             ->find($idPelanggan);
    }
}