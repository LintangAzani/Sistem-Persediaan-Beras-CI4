<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\M_masuk;
use App\Models\M_detailmasuk;
use App\Models\M_pemasok;
use App\Models\M_pengguna;
use App\Models\M_beras;
use CodeIgniter\Exceptions\PageNotFoundException;

class Transaksimasuk extends BaseController
{
    protected $transaksiModel;
    protected $detailModel;
    protected $pemasokModel;
    protected $penggunaModel;
    protected $berasModel;

    public function __construct()
    {
        $this->transaksiModel = new M_masuk();
        $this->detailModel = new M_detailmasuk();
        $this->pemasokModel = new M_pemasok();
        $this->penggunaModel = new M_pengguna();
        $this->berasModel = new M_beras();
    }

    // Di Controller TransaksiMasuk (atau nama controller kamu)

public function index()
{
    $tanggalAwal = $this->request->getGet('tanggal_awal');
    $tanggalAkhir = $this->request->getGet('tanggal_akhir');
    
    // Pakai property yang udah ada di constructor, biar konsisten
    $data = [
        'transaksimasuk' => $this->transaksiModel->getWithRelationsFiltered($tanggalAwal, $tanggalAkhir),
        'tanggal_awal' => $tanggalAwal,
        'tanggal_akhir' => $tanggalAkhir
    ];
    
    return view('transaksimasuk/index', $data);
}

public function show($id = null) 
{
    // Validasi ID
    if (!$id) {
        throw new PageNotFoundException('ID Transaksi tidak ditemukan');
    }

    // Ambil data transaksi dengan relasi
    $transaksi = $this->transaksiModel->getByIdWithRelations($id);
    
    if (!$transaksi) {
        throw new PageNotFoundException('Transaksi tidak ditemukan');
    }

    // Ambil detail transaksi
    $detail_items = $this->detailModel->getDetailsByTransaksi($id);

    // Hitung total keseluruhan
    $total_keseluruhan = 0;
    foreach ($detail_items as $item) {
        $total_keseluruhan += $item['subtotal'];
    }

    $data = [
        'title' => 'Detail Transaksi Masuk',
        'transaksi' => $transaksi,
        'detail_items' => $detail_items,
        'total_keseluruhan' => $total_keseluruhan
    ];

    return view('transaksimasuk/detail', $data);
}


public function pdf()
{
    $tanggalAwal = $this->request->getGet('tanggal_awal');
    $tanggalAkhir = $this->request->getGet('tanggal_akhir');
    
    // Cek apakah ada filter tanggal
    $filterAktif = ($tanggalAwal || $tanggalAkhir);
    
    $data = [
        'transaksimasuk' => $this->transaksiModel->getLaporanDetail($tanggalAwal, $tanggalAkhir),
        'filter_aktif' => $filterAktif,
        'periode' => [
            'awal' => $tanggalAwal,
            'akhir' => $tanggalAkhir
        ],
        'title' => 'Laporan Transaksi Masuk'
    ];
    
    // Load library Dompdf
    $dompdf = new \Dompdf\Dompdf();
    
    // Load view khusus PDF
    $html = view('transaksimasuk/laporan', $data);
    $dompdf->loadHtml($html);
    
    // Set paper size dan orientation
    $dompdf->setPaper('A4', 'landscape'); 
    // Render PDF
    $dompdf->render();
    
    // Generate nama file dinamis
    $filename = 'Laporan_Masuk_' . ($filterAktif ? 
                ($tanggalAwal ?: '') . '_' . ($tanggalAkhir ?: '') : 
                'semua_data') . '.pdf';
    
    // Stream ke browser
    $dompdf->stream($filename, ['Attachment' => false]);
}
    public function create()
    {
        $data = [
            'title' => 'Tambah Transaksi Masuk',
            'validation' => \Config\Services::validation(),
            'pemasok' => $this->pemasokModel->findAll(),
            'pengguna' => $this->penggunaModel->findAll(),
            'barang' => $this->berasModel->findAll(),
            'sementara' => session()->get('transaksi_sementara') ?? []
        ];

        return view('transaksimasuk/tambah', $data);
    }

    

    public function tambah_ke_daftar()
    {
        $validation = $this->validate([
            'tanggal_transaksi' => 'required',
            'id_pemasok' => 'required|integer|is_not_unique[tbl_pemasok.id_pemasok]',
            'id_beras' => 'required|integer|is_not_unique[tbl_beras.id_beras]',
            'jumlah' => 'required|numeric|greater_than[0]',
            'harga' => 'required|numeric|greater_than[0]',
            'keterangan' => 'permit_empty|max_length[255]'
        ], [
        ]);

        if (!$validation) {
            return $this->create();
        }

        $postData = $this->request->getPost();
        $sementara = session()->get('transaksi_sementara') ?? [];

        // Check if item already exists
        foreach ($sementara as $item) {
            if ($item['id_beras'] == $postData['id_beras']) {
                session()->setFlashdata('error', 'Beras sudah ada dalam daftar');
                return redirect()->back()->withInput();
            }
        }

        // Add new item
        $sementara[] = $this->prepareTempItem($postData);
        session()->set('transaksi_sementara', $sementara);
        
        session()->setFlashdata('success_tambah', 'Item berhasil ditambahkan');
        return redirect()->to('/transaksimasuk/create');
    }

    public function hapus_item($id = null)
    {
        if (!$id) {
            return redirect()->to('/transaksimasuk/create')->with('error', 'ID item tidak valid');
        }

        $sementara = array_filter(session()->get('transaksi_sementara') ?? [], function($item) use ($id) {
            return $item['id'] != $id;
        });

        session()->set('transaksi_sementara', array_values($sementara));
        return redirect()->to('/transaksimasuk/create')->with('success', 'Item dihapus');
    }

    public function simpan_transaksi()
    {
        
        $sementara = session()->get('transaksi_sementara') ?? [];
        
        if (empty($sementara)) {
            return redirect()->to('/transaksimasuk/create')->with('error', 'Tidak ada item');
        }

        // Validate all items have same supplier
        if (!$this->validateSameSupplier($sementara)) {
            return redirect()->to('/transaksimasuk/create')->with('error', 'Semua item harus dari pemasok sama');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Save header
            $idTransaksi = $this->saveTransactionHeader($sementara[0]);
            
            // Save details
            foreach ($sementara as $item) {
                $this->saveTransactionDetail($idTransaksi, $item);
                $this->updateBerasStock($item['id_beras'], $item['jumlah'], 'masuk');
            }

            $db->transComplete();
            
            session()->remove('transaksi_sementara');
            return redirect()->to('/transaksimasuk')->with('success', "Transaksi $idTransaksi berhasil");
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', $e->getMessage());
            return redirect()->to('/transaksimasuk/create')->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function batal_transaksi()
    {
        session()->remove('transaksi_sementara');
        return redirect()->to('/transaksimasuk')->with('info', 'Transaksi dibatalkan');
    }

    public function edit($id = null)
    {
        $transaksi = $this->transaksiModel->find($id);
        if (!$transaksi) {
            throw new PageNotFoundException('Transaksi tidak ditemukan');
        }

        $data = [
            'title' => 'Edit Transaksi Masuk',
            'transaksi' => $transaksi,
            'detail_items' => $this->detailModel->getDetailsByTransaksi($id),
            'validation' => \Config\Services::validation(),
            'pemasok' => $this->pemasokModel->findAll(),
            'pengguna' => $this->penggunaModel->findAll(),
            'barang' => $this->berasModel->findAll()
        ];

        return view('transaksimasuk/edit', $data);
    }

    public function update($id = null)
    {
        $transaksi = $this->transaksiModel->find($id);
        if (!$transaksi) {
            return redirect()->to('/transaksimasuk')->with('error', 'Transaksi tidak ditemukan');
        }

        $validation = $this->validate([
            'tanggal_transaksi' => 'required',
            'id_pemasok' => 'required|integer|is_not_unique[tbl_pemasok.id_pemasok]',
            'id_pengguna' => 'required|integer|is_not_unique[tbl_pengguna.id_pengguna]',
            'keterangan' => 'permit_empty|max_length[255]'
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->transaksiModel->update($id, $this->request->getPost());
        return redirect()->to('/transaksimasuk')->with('success', 'Transaksi diperbarui');
    }

 public function update_header($id)
{
    // Validasi input
    $validation = $this->validate([
        'tanggal_transaksi' => 'required',
        'id_pemasok' => 'required|numeric'
    ]);

    if (!$validation) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    // Ambil input tanggal dan konversi format
    $tanggal_input = $this->request->getPost('tanggal_transaksi');
    $tanggal_formatted = $this->convertDateFormat($tanggal_input);

    // Debug - hapus setelah testing
    log_message('debug', 'Input dari form: ' . $tanggal_input);
    log_message('debug', 'Setelah konversi: ' . $tanggal_formatted);

    // Update data
    $data = [
        'tanggal_transaksi' => $tanggal_formatted,
        'id_pemasok'       => $this->request->getPost('id_pemasok'),
        'keterangan'       => $this->request->getPost('keterangan')
    ];

    // Update ke database
    if ($this->transaksiModel->update($id, $data)) {
        return redirect()->to("/transaksimasuk/edit/{$id}")
                        ->with('success', 'Header transaksi berhasil diperbarui!');
    } else {
        return redirect()->back()
                        ->withInput()
                        ->with('error', 'Gagal memperbarui transaksi');
    }
}

public function update_detail()
{
    log_message('info', 'Update detail called with data: ' . json_encode($this->request->getPost()));

    // Cek apakah request AJAX
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Invalid request method'
        ]);
    }

    // Ambil data POST dengan aman
    $postData = $this->request->getPost();
    
    // Validasi input dengan pengecekan yang lebih aman
    $validation = $this->validate([
        'id_detail' => 'required|numeric',
        'id_transaksi' => 'required|numeric',
        'id_beras' => 'required|numeric|is_not_unique[tbl_beras.id_beras]',
        'jumlah' => 'required|decimal|greater_than[0]',
        'harga' => 'required|numeric|greater_than[0]',
        'keterangan' => 'permit_empty|max_length[255]'
    ]);

    if (!$validation) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Validasi gagal',
            'errors' => $this->validator->getErrors()
        ]);
    }

    // Ambil data dengan pengecekan keberadaan key
    $id_detail = $postData['id_detail'] ?? null;
    $id_transaksi = $postData['id_transaksi'] ?? null;
    $id_beras = $postData['id_beras'] ?? null;
    $jumlah = $postData['jumlah'] ?? 0;
    $harga = $postData['harga'] ?? 0;
    $keterangan = $postData['keterangan'] ?? '';

    // Validasi tambahan
    if (!$id_detail || !$id_transaksi || !$id_beras) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Data tidak lengkap'
        ]);
    }
    
    // Cek apakah detail transaksi ada
    $detail_lama = $this->detailModel->find($id_detail);
    if (!$detail_lama) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Detail transaksi tidak ditemukan'
        ]);
    }

    // Cek apakah transaksi masuk ada
    $transaksi = $this->transaksiModel->find($id_transaksi);
    if (!$transaksi) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Transaksi tidak ditemukan'
        ]);
    }

    // Cek apakah beras ada
    $beras = $this->berasModel->find($id_beras);
    if (!$beras) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Beras tidak ditemukan'
        ]);
    }

    $db = \Config\Database::connect();
    $db->transStart();

    try {
        // 1. Rollback stok dari data lama
        $this->updateBerasStock($detail_lama['id_beras'], $detail_lama['jumlah'], 'keluar');

        // 2. Hitung subtotal baru
        $jumlah_baru = (float)$jumlah;
        $harga_baru = (float)$harga;
        $subtotal_baru = $jumlah_baru * $harga_baru;

        // 3. Siapkan data update
        $data_update = [
            'id_beras' => $id_beras,
            'jumlah' => $jumlah_baru,
            'harga_satuan' => $harga_baru,
            'subtotal' => $subtotal_baru,
            'keterangan' => $keterangan
        ];

        // 4. Update detail transaksi
        if (!$this->detailModel->update($id_detail, $data_update)) {
            throw new \RuntimeException('Gagal mengupdate detail transaksi: ' . implode(', ', $this->detailModel->errors()));
        }

        // 5. Update stok dengan data baru
        $this->updateBerasStock($id_beras, $jumlah_baru, 'masuk');

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Transaction failed');
        }

        // 6. Ambil data detail yang sudah diupdate untuk response
        $detail_updated = $this->detailModel->select('tbl_detail_transaksi_masuk.*, tbl_beras.nama_beras')
                                          ->join('tbl_beras', 'tbl_beras.id_beras = tbl_detail_transaksi_masuk.id_beras')
                                          ->find($id_detail);

        // 7. Hitung total keseluruhan transaksi
        $total_result = $this->detailModel->selectSum('subtotal')
                                         ->where('id_transaksi_masuk', $id_transaksi)
                                         ->get()
                                         ->getRow();
        
        $total_transaksi = $total_result ? $total_result->subtotal : 0;

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Detail transaksi berhasil diupdate',
            'data' => [
                'id_detail' => $id_detail,
                'nama_beras' => $detail_updated['nama_beras'] ?? '',
                'jumlah' => number_format($detail_updated['jumlah'] ?? 0, 2, ',', '.'),
                'harga_satuan' => 'Rp ' . number_format($detail_updated['harga_satuan'] ?? 0, 0, ',', '.'),
                'subtotal' => 'Rp ' . number_format($detail_updated['subtotal'] ?? 0, 0, ',', '.'),
                'keterangan' => !empty($detail_updated['keterangan']) ? $detail_updated['keterangan'] : '-',
                'total_keseluruhan' => 'Rp ' . number_format($total_transaksi, 0, ',', '.')
            ]
        ]);

    } catch (\Exception $e) {
        $db->transRollback();
        log_message('error', 'Error updating detail transaksi: ' . $e->getMessage());
        
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Gagal mengupdate detail transaksi: ' . $e->getMessage()
        ]);
    }
}
// Method untuk menghapus detail transaksi
public function hapus_detail($id_detail = null)
{
    if (!$id_detail) {
        return redirect()->back()->with('error', 'ID detail tidak valid');
    }

    // Cek apakah detail ada
    $detail = $this->detailModel->find($id_detail);
    if (!$detail) {
        return redirect()->back()->with('error', 'Detail transaksi tidak ditemukan');
    }

    $id_transaksi = $detail['id_transaksi_masuk'];

    $db = \Config\Database::connect();
    $db->transStart();

    try {
        // 1. Rollback stok beras
        $this->updateBerasStock($detail['id_beras'], $detail['jumlah'], 'keluar');

        // 2. Hapus detail
        if (!$this->detailModel->delete($id_detail)) {
            throw new \RuntimeException('Gagal menghapus detail transaksi');
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Transaction failed');
        }

        return redirect()->to("/transaksimasuk/edit/{$id_transaksi}")
                        ->with('success', 'Item berhasil dihapus dan stok beras telah dikurangi');

    } catch (\Exception $e) {
        $db->transRollback();
        log_message('error', 'Error deleting detail transaksi: ' . $e->getMessage());
        
        return redirect()->back()
                        ->with('error', 'Gagal menghapus item: ' . $e->getMessage());
    }
}

    public function delete($id = null)
    {
        $transaksi = $this->transaksiModel->find($id);
        if (!$transaksi) {
            return redirect()->to('/transaksimasuk')->with('error', 'Transaksi tidak ditemukan');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Rollback stock first
            $details = $this->detailModel->where('id_transaksi_masuk', $id)->findAll();
            foreach ($details as $item) {
                $this->updateBerasStock($item['id_beras'], $item['jumlah'], 'keluar');
            }

            // Delete details then header
            $this->detailModel->where('id_transaksi_masuk', $id)->delete();
            $this->transaksiModel->delete($id);

            $db->transComplete();
            return redirect()->to('/transaksimasuk')->with('success', 'Transaksi dihapus');
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', $e->getMessage());
            return redirect()->to('/transaksimasuk')->with('error', 'Gagal menghapus');
        }
    }

    // AJAX Methods
    public function get_beras_by_pemasok($id_pemasok = null)
    {
        if (!$this->request->isAJAX() || !$id_pemasok) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request']);
        }

        $beras = $this->berasModel->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $beras]);
    }

    public function get_harga_beras($id_beras = null)
    {
        if (!$this->request->isAJAX() || !$id_beras) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request']);
        }

        $beras = $this->berasModel->find($id_beras);
        if (!$beras) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Beras tidak ditemukan']);
        }

        return $this->response->setJSON([
            'status' => 'success', 
            'harga' => $beras['harga'] ?? 0
        ]);
    }

    // Private helper methods
    private function prepareTempItem(array $postData): array
    {
        return [
            'id' => uniqid(),
            'tanggal_transaksi' => $postData['tanggal_transaksi'],
            'id_pemasok' => $postData['id_pemasok'],
            'nama_pemasok' => $this->pemasokModel->find($postData['id_pemasok'])['nama_pemasok'],
            'id_beras' => $postData['id_beras'],
            'nama_beras' => $this->berasModel->find($postData['id_beras'])['nama_beras'],
            'jumlah' => (float)$postData['jumlah'],
            'harga' => (float)$postData['harga'],
            'subtotal' => (float)$postData['jumlah'] * (float)$postData['harga'],
            'keterangan' => $postData['keterangan'] ?? ''
        ];
    }

    private function validateSameSupplier(array $items): bool
    {
        $firstSupplier = $items[0]['id_pemasok'];
        foreach ($items as $item) {
            if ($item['id_pemasok'] != $firstSupplier) {
                return false;
            }
        }
        return true;
    }

    private function saveTransactionHeader(array $data): int
    {
        $headerData = [
            'tanggal_transaksi' => $this->convertDateFormat($data['tanggal_transaksi']),
            'id_pemasok' => $data['id_pemasok'],
            'id_pengguna' => session()->get('id_pengguna') ?? 1,
            'keterangan' => $data['keterangan'] ?? ''
        ];

        if (!$this->transaksiModel->insert($headerData)) {
            throw new \RuntimeException('Gagal menyimpan header: ' . implode(', ', $this->transaksiModel->errors()));
        }

        return $this->transaksiModel->getInsertID();
    }

  private function saveTransactionDetail(int $transaksiId, array $item): void
{
    $detailData = [
        'id_transaksi_masuk' => $transaksiId,
        'id_beras' => $item['id_beras'],
        'jumlah' => $item['jumlah'],
        'harga_satuan' => $item['harga'],
        'subtotal' => $item['subtotal'],
        'keterangan' => $item['keterangan'] ?? ''  // ← TAMBAHKAN INI
    ];

    if (!$this->detailModel->insert($detailData)) {
        throw new \RuntimeException('Gagal menyimpan detail: ' . implode(', ', $this->detailModel->errors()));
    }
}

    private function updateBerasStock($id_beras, $jumlah, $tipe): void
    {
        $beras = $this->berasModel->find($id_beras);
        if (!$beras) {
            throw new \RuntimeException("Beras $id_beras tidak ditemukan");
        }

        $stok_lama = $beras['stok'] ?? 0;
        $stok_baru = ($tipe == 'masuk') ? $stok_lama + $jumlah : $stok_lama - $jumlah;
        $stok_baru = max(0, $stok_baru);

        if (!$this->berasModel->update($id_beras, ['stok' => $stok_baru])) {
            throw new \RuntimeException('Gagal update stok beras');
        }
    }

 private function convertDateFormat($dateString): string
{
    try {
        // Bersihkan input dari whitespace
        $dateString = trim($dateString);
        
        // Jika kosong, return tanggal hari ini
        if (empty($dateString)) {
            return date('Y-m-d');
        }
        
        // Jika sudah format Y-m-d, langsung return
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateString)) {
            return $dateString;
        }
        
        // Format dari form Anda: d/m/Y (31/12/2023)
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $dateString, $matches)) {
            $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
            $year = $matches[3];
            
            // Validasi tanggal
            if (checkdate($month, $day, $year)) {
                return "$year-$month-$day";
            }
        }
        
        // Coba format lain sebagai fallback
        $formats = [
            'd/m/Y',     // 31/12/2023 - format dari form Anda
            'm/d/Y',     // 12/31/2023 
            'd-m-Y',     // 31-12-2023
            'Y-m-d',     // 2023-12-31
            'd M Y',     // 31 Dec 2023
            'd M y',     // 31 Dec 23
        ];
        
        foreach ($formats as $format) {
            $date = \DateTime::createFromFormat($format, $dateString);
            if ($date && $date->format($format) === $dateString) {
                return $date->format('Y-m-d');
            }
        }
        
        // Fallback dengan strtotime
        $timestamp = strtotime($dateString);
        if ($timestamp !== false) {
            return date('Y-m-d', $timestamp);
        }
        
        // Jika semua gagal, log error dan return tanggal hari ini
        log_message('error', 'Cannot parse date format: ' . $dateString);
        return date('Y-m-d');
        
    } catch (\Exception $e) {
        log_message('error', 'Error converting date: ' . $e->getMessage() . ' - Input: ' . $dateString);
        return date('Y-m-d');
    }
}
}