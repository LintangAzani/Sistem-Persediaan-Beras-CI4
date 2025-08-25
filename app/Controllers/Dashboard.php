<?php

namespace App\Controllers;

use App\Models\M_dashboard;

class Dashboard extends BaseController
{
    public function index()
    {
        // Cek apakah user login (opsional)
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $model = new M_dashboard();

        $data = [
            // Data yang sudah ada
            'jumlah_beras' => $model->getJumlahBeras(),
            'jumlah_pemasok' => $model->getJumlahPemasok(),
            'jumlah_pelanggan' => $model->getJumlahPelanggan(),
            'transaksi_masuk' => $model->getTransaksiMasuk(),
            'transaksi_keluar' => $model->getTransaksiKeluar(),
            
            // Data baru yang ditambahkan
            'detail_beras' => $model->getDetailBeras(),
            'stok_menipis' => $model->getStokMenipis(),
        ];

        return view('dashboard', $data);
    }
}