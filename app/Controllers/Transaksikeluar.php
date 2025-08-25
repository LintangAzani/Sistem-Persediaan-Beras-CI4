<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\M_keluar;
use App\Models\M_detailkeluar;
use App\Models\M_pelanggan;
use App\Models\M_beras;
use App\Models\M_pengguna;
use CodeIgniter\Exceptions\PageNotFoundException;

class TransaksiKeluar extends BaseController
{
    protected $modelKeluar;
    protected $modelDetail;
    protected $modelPelanggan;
    protected $modelBeras;
    protected $modelPengguna;

    public function __construct()
    {
        $this->modelKeluar = new M_keluar();
        $this->modelDetail = new M_detailkeluar();
        $this->modelPelanggan = new M_pelanggan();
        $this->modelBeras = new M_beras();
        $this->modelPengguna = new M_pengguna();
    }

    // Halaman utama - daftar transaksi keluar
public function index() 
    {     
        // Ambil parameter filter dari GET dengan sanitasi
        $tanggalAwal = $this->request->getGet('tanggal_awal', FILTER_SANITIZE_STRING);     
        $tanggalAkhir = $this->request->getGet('tanggal_akhir', FILTER_SANITIZE_STRING);     
        $pelanggan = $this->request->getGet('pelanggan', FILTER_SANITIZE_NUMBER_INT);     
        $statusPembayaran = $this->request->getGet('status_pembayaran', FILTER_SANITIZE_STRING);      

        // Validasi format tanggal
        if (!empty($tanggalAwal) && !$this->validateDate($tanggalAwal)) {
            return redirect()->back()->with('error', 'Format tanggal awal tidak valid');
        }
        
        if (!empty($tanggalAkhir) && !$this->validateDate($tanggalAkhir)) {
            return redirect()->back()->with('error', 'Format tanggal akhir tidak valid');
        }

        // Bangun kondisi filter secara dinamis
        $filters = [];
        
        if (!empty($tanggalAwal)) {
            $filters['tanggal_awal'] = $tanggalAwal;
        }
        
        if (!empty($tanggalAkhir)) {
            $filters['tanggal_akhir'] = $tanggalAkhir;
        }
        
        if (!empty($pelanggan)) {
            $filters['pelanggan'] = $pelanggan;
        }
        
        if (!empty($statusPembayaran)) {
            if (!in_array($statusPembayaran, ['lunas', 'dp', 'belum_bayar'])) {
                return redirect()->back()->with('error', 'Status pembayaran tidak valid');
            }
            $filters['status_pembayaran'] = $statusPembayaran;
        }
        
        // Panggil method model dengan semua filter sekaligus
        try {
            if (!empty($filters)) {
                $transaksiKeluar = $this->modelKeluar->getWithFilters($filters);
            } else {
                $transaksiKeluar = $this->modelKeluar->getWithRelations();
            }
        } catch (\Exception $e) {
            log_message('error', 'Error fetching transactions: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memuat data transaksi');
        }

        // Debug
        log_message('debug', 'Filters applied: ' . print_r($filters, true));
        log_message('debug', 'Data count: ' . count($transaksiKeluar));
        
        // Ambil daftar pelanggan untuk dropdown     
        $pelangganList = $this->modelKeluar->getPelangganList();      

        // Hitung total keseluruhan dan summary status
        $total_keseluruhan = 0;
        $summaryStatus = [
            'lunas' => 0,
            'dp' => 0,
            'belum_bayar' => 0
        ];
        
        foreach ($transaksiKeluar as $item) {         
            $total_keseluruhan += ($item['total_harga'] ?? 0);
            
            // Hitung summary status
            if (isset($item['status_pembayaran'])) {
                $summaryStatus[$item['status_pembayaran']] += 1;
            }
        }      

        $data = [         
            'title' => 'Transaksi Keluar',         
            'transaksi_keluar' => $transaksiKeluar,         
            'pelanggan_list' => $pelangganList,
            'total_keseluruhan' => $total_keseluruhan,
            'summary_status' => $summaryStatus,
            'filter' => [             
                'tanggal_awal' => $tanggalAwal,             
                'tanggal_akhir' => $tanggalAkhir,             
                'pelanggan' => $pelanggan,             
                'status_pembayaran' => $statusPembayaran         
            ],
            'validation' => \Config\Services::validation() // Untuk form validation
        ];      

        return view('transaksikeluar/index', $data); 
    }

private function validateDate($date, $format = 'Y-m-d')
    {
        $d = \DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

public function pdf()
{
    $tanggalAwal = $this->request->getGet('tanggal_awal');
    $tanggalAkhir = $this->request->getGet('tanggal_akhir');
    $pelanggan = $this->request->getGet('pelanggan');
    $statusPembayaran = $this->request->getGet('status_pembayaran');

    // Dapatkan data laporan dengan semua filter
    $data_laporan = $this->modelKeluar->getLaporanUnified([
        'tanggal_awal' => $tanggalAwal,
        'tanggal_akhir' => $tanggalAkhir,
        'pelanggan' => $pelanggan,
        'status_pembayaran' => $statusPembayaran
    ]);

    // Format judul dinamis
    $judul_laporan = 'LAPORAN TRANSAKSI KELUAR';
    
    $subjudul = [];
    if ($pelanggan) {
        $namaPelanggan = $this->modelKeluar->getNamaPelanggan($pelanggan);
        $subjudul[] = "Pelanggan: $namaPelanggan";
    }
    
    if ($statusPembayaran) {
        $statusText = ucfirst(str_replace('_', ' ', $statusPembayaran));
        $subjudul[] = "Status: $statusText";
    }
    
    if ($tanggalAwal || $tanggalAkhir) {
        $periode = ($tanggalAwal ? date('d M Y', strtotime($tanggalAwal)) : 'Awal') . 
                  " s/d " . 
                  ($tanggalAkhir ? date('d M Y', strtotime($tanggalAkhir)) : 'Akhir');
        $subjudul[] = "Periode: $periode";
    }

    // Hitung ringkasan
    $ringkasan = [
        'total_transaksi' => count($data_laporan),
        'total_nilai' => array_sum(array_column($data_laporan, 'total_harga')),
        'total_terbayar' => array_sum(array_column($data_laporan, 'total_terbayar')),
        'total_sisa' => array_sum(array_column($data_laporan, 'total_sisa')),
        'total_qty' => array_sum(array_column($data_laporan, 'total_quantity'))
    ];

    $data = [
        'transaksikeluar' => $data_laporan,
        'title' => $judul_laporan,
        'subtitle' => implode(' | ', $subjudul),
        'filter' => compact('tanggalAwal', 'tanggalAkhir', 'pelanggan', 'statusPembayaran'),
        'ringkasan' => $ringkasan,
        'show_detail' => empty($pelanggan) && empty($statusPembayaran), // Tampilkan detail jika tidak filter spesifik
        'tanggal_cetak' => date('d/m/Y H:i:s')
    ];

    // Gunakan SATU view untuk semua jenis laporan
    $dompdf = new \Dompdf\Dompdf();
    $html = view('transaksikeluar/laporan/unified', $data);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    
    $filename = "Laporan_Transaksi_Keluar_" . date('Ymd_His') . ".pdf";
    $dompdf->stream($filename, ['Attachment' => false]);
}


/**
 * Generate nama file PDF berdasarkan jenis laporan dan filter
 */
private function generateFilename($jenis_laporan, $tanggalAwal = null, $tanggalAkhir = null, $pelanggan = null, $statusPembayaran = null)
{
    $timestamp = date('Ymd_His');
    
    switch ($jenis_laporan) {
        case 'pelanggan':
            $namaPelanggan = $this->modelKeluar->getNamaPelanggan($pelanggan);
            $namaPelanggan = str_replace(' ', '_', $namaPelanggan);
            return "Laporan_Keluar_Pelanggan_{$namaPelanggan}_{$timestamp}.pdf";
            
        case 'status_pembayaran':
            $status = str_replace(' ', '_', ucfirst($statusPembayaran));
            return "Laporan_Keluar_Status_{$status}_{$timestamp}.pdf";
            
        case 'tanggal':
            $periode = ($tanggalAwal ?: 'awal') . '_sd_' . ($tanggalAkhir ?: 'akhir');
            return "Laporan_Keluar_Periode_{$periode}_{$timestamp}.pdf";
            
        default:
            return "Laporan_Keluar_Semua_Data_{$timestamp}.pdf";
    }
}

    // Halaman detail transaksi - dengan exception handling
public function show($id = null)
{

    $transaksi = $this->modelKeluar->getTransaksiById($id);
    
    if (!$transaksi) {
        throw new PageNotFoundException('Transaksi tidak ditemukan');
    }


    $detail_items = $this->modelDetail->getDetailWithBeras($id);
    $ringkasan = $this->modelDetail->getRingkasanPembayaran($id);
    $total_keseluruhan = 0;
    $total_terbayar = 0;
    $total_sisa = 0;
    
    foreach ($detail_items as $item) {
        $subtotal = $item['subtotal'] ?? ($item['jumlah'] * $item['harga_satuan']);
        $dibayar = $item['jumlah_terbayar'] ?? 0;
        $sisa = $item['sisa_pembayaran'] ?? ($subtotal - $dibayar);
        
        $total_keseluruhan += $subtotal;
        $total_terbayar += $dibayar;
        $total_sisa += $sisa;
    }

    $data = [
        'title' => 'Detail Transaksi Keluar',
        'transaksi' => $transaksi,
        'detail_items' => $detail_items,
        'ringkasan' => $ringkasan,
        'total_keseluruhan' => $total_keseluruhan,
        'total_terbayar' => $total_terbayar,
        'total_sisa' => $total_sisa
    ];

    return view('transaksikeluar/detail', $data);
}

    // Halaman tambah transaksi - dengan data sementara
    public function create()
    {
        try {
            // TAMBAHKAN INI UNTUK DEBUG
            $sementara = session()->get('transaksi_sementara') ?? [];
            
            // Debug: Log struktur data session
            log_message('info', 'Session data structure: ' . json_encode($sementara));
            
            // Bersihkan session jika struktur data tidak sesuai
            if (!empty($sementara)) {
                $first_item = $sementara[0];
                if (!isset($first_item['nama_beras']) || !isset($first_item['jumlah'])) {
                    // Data session corrupt, bersihkan
                    session()->remove('transaksi_sementara');
                    $sementara = [];
                    log_message('warning', 'Session data corrupted, cleared');
                }
            }
            
            $data = [
                'title' => 'Tambah Transaksi Keluar',
                'validation' => \Config\Services::validation(),
                'pelanggan' => $this->modelPelanggan->findAll(),
                'pengguna' => $this->modelPengguna->findAll(),
                'beras' => $this->modelBeras->findAll(),
                'sementara' => $sementara
            ];

            return view('transaksikeluar/tambah', $data);
            
        } catch (\Exception $e) {
            log_message('error', 'Error loading create view: ' . $e->getMessage());
            session()->setFlashdata('error', 'Gagal memuat halaman: ' . $e->getMessage());
            return redirect()->to('/transaksikeluar');
        }
    }

    public function tambah_ke_daftar()
    {
        // Debug: Log semua data POST yang diterima
        log_message('info', 'Data POST tambah_ke_daftar: ' . json_encode($this->request->getPost()));
        
        // Ambil data POST terlebih dahulu
        $postData = $this->request->getPost();
        
        // Debug: Log setiap field yang akan divalidasi
        log_message('info', 'tanggal_transaksi: ' . ($postData['tanggal_transaksi'] ?? 'null'));
        log_message('info', 'id_pelanggan: ' . ($postData['id_pelanggan'] ?? 'null'));
        log_message('info', 'tujuan_keluar: ' . ($postData['tujuan_keluar'] ?? 'null'));
        log_message('info', 'id_beras: ' . ($postData['id_beras'] ?? 'null'));
        log_message('info', 'jumlah: ' . ($postData['jumlah'] ?? 'null'));
        log_message('info', 'harga: ' . ($postData['harga'] ?? 'null'));
        
        $validation = $this->validate([
            'tanggal_transaksi' => 'required|valid_date',
            'id_pelanggan' => 'required|integer|is_not_unique[tbl_pelanggan.id_pelanggan]',
            'tujuan_keluar' => 'required|max_length[100]',
            'id_beras' => 'required|integer|is_not_unique[tbl_beras.id_beras]',
            'jumlah' => 'required|decimal|greater_than[0]',
            'harga' => 'required|numeric|greater_than[0]',
            'keterangan' => 'permit_empty|max_length[255]'
        ], [
            'tanggal_transaksi' => [
                'required' => 'Tanggal transaksi harus diisi',
                'valid_date' => 'Format tanggal tidak valid (gunakan format Y-m-d)'
            ],
            'id_pelanggan' => [
                'required' => 'Pelanggan harus dipilih',
                'integer' => 'ID Pelanggan harus berupa angka',
                'is_not_unique' => 'Pelanggan tidak ditemukan dalam database'
            ],
            'tujuan_keluar' => [
                'required' => 'Tujuan keluar harus dimasukkan',
                'in_list' => 'Tujuan keluar tidak boleh berupa angka'
            ],
            'id_beras' => [
                'required' => 'Beras harus dipilih',
                'integer' => 'ID Beras harus berupa angka',
                'is_not_unique' => 'Beras tidak ditemukan dalam database'
            ],
            'jumlah' => [
                'required' => 'Jumlah harus diisi',
                'decimal' => 'Jumlah harus berupa angka desimal yang valid',
                'greater_than' => 'Jumlah harus lebih dari 0'
            ],
            'harga' => [
                'required' => 'Harga harus diisi',
                'numeric' => 'Harga harus berupa angka yang valid',
                'greater_than' => 'Harga harus lebih dari 0'
            ],
            'keterangan' => [
                'max_length' => 'Keterangan maksimal 255 karakter'
            ]
        ]);

        if (!$validation) {
            // Debug: Log validation errors dengan detail lebih lengkap
            $errors = $this->validator->getErrors();
            log_message('error', 'Validation errors: ' . json_encode($errors));
            
            // Log setiap error secara detail
            foreach ($errors as $field => $error) {
                log_message('error', "Field '{$field}' error: {$error}");
            }
            
            session()->setFlashdata('errors', $errors);
            session()->setFlashdata('error', 'Data tidak valid, silakan periksa kembali form input');
            return redirect()->back()->withInput();
        }

        try {
            $sementara = session()->get('transaksi_sementara') ?? [];
            
            // Debug: Log data sementara saat ini
            log_message('info', 'Data sementara saat ini: ' . json_encode($sementara));

            // Konversi data ke tipe yang benar
            $id_pelanggan = (int)$postData['id_pelanggan'];
            $id_beras = (int)$postData['id_beras'];
            $jumlah_keluar = (float)str_replace(',', '.', $postData['jumlah']); // Handle koma sebagai desimal
            $harga = (float)str_replace([',', '.'], ['', '.'], $postData['harga']); // Handle format harga Indonesia

            // Validasi pelanggan exists
            if (!$this->modelPelanggan->find($id_pelanggan)) {
                session()->setFlashdata('error', 'Data pelanggan tidak ditemukan');
                return redirect()->back()->withInput();
            }

            // Validasi beras exists dan ambil data stok
            $beras = $this->modelBeras->find($id_beras);
            if (!$beras) {
                session()->setFlashdata('error', 'Data beras tidak ditemukan');
                return redirect()->back()->withInput();
            }

            // Debug: Log data beras
            log_message('info', 'Data beras: ' . json_encode($beras));

            // Cek stok tersedia
            $stok_tersedia = isset($beras['stok']) ? (float)$beras['stok'] : 0;
            
            // Hitung total jumlah yang sudah ada di transaksi sementara untuk beras yang sama
            $jumlah_di_sementara = 0;
            foreach ($sementara as $item) {
                if ($item['id_beras'] == $id_beras) {
                    $jumlah_di_sementara += (float)$item['jumlah'];
                }
            }
            
            $total_jumlah_keluar = $jumlah_di_sementara + $jumlah_keluar;
            
            if ($stok_tersedia < $total_jumlah_keluar) {
                $sisa_stok = $stok_tersedia - $jumlah_di_sementara;
                session()->setFlashdata('error', 'Stok tidak mencukupi. Stok tersedia: ' . number_format($stok_tersedia, 2) . ' kg, sudah digunakan: ' . number_format($jumlah_di_sementara, 2) . ' kg, sisa: ' . number_format($sisa_stok, 2) . ' kg');
                return redirect()->back()->withInput();
            }

            // Validasi konsistensi transaksi (hanya jika sudah ada item)
            if (!empty($sementara)) {
                $first_item = $sementara[0];
                if ($first_item['tanggal_transaksi'] != $postData['tanggal_transaksi'] ||
                    $first_item['id_pelanggan'] != $id_pelanggan ||
                    $first_item['tujuan_keluar'] != $postData['tujuan_keluar']) {
                    session()->setFlashdata('error', 'Tanggal, pelanggan, dan tujuan keluar harus sama untuk satu transaksi');
                    return redirect()->back()->withInput();
                }
            }

            $newItem = [
                'id' => uniqid(), // Tambahkan ID unik untuk setiap item
                'tanggal_transaksi' => $postData['tanggal_transaksi'],
                'id_pelanggan' => $id_pelanggan,
                'nama_pelanggan' => $this->modelPelanggan->find($id_pelanggan)['nama_pelanggan'] ?? '',
                'tujuan_keluar' => $postData['tujuan_keluar'],
                'id_beras' => $id_beras,
                'nama_beras' => $beras['nama_beras'] ?? '',
                'jumlah' => $jumlah_keluar,
                'harga' => $harga,
                'subtotal' => $jumlah_keluar * $harga,
                'keterangan' => $postData['keterangan'] ?? '',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            // Debug: Log item baru yang akan ditambahkan
            log_message('info', 'Item baru yang akan ditambahkan: ' . json_encode($newItem));

            // Add new item ke array sementara
            $sementara[] = $newItem;
            
            // Simpan kembali ke session
            session()->set('transaksi_sementara', $sementara);
            
            // Debug: Log data sementara setelah ditambahkan
            log_message('info', 'Data sementara setelah ditambah: ' . json_encode(session()->get('transaksi_sementara')));
            
            session()->setFlashdata('success_tambah', 'Item berhasil ditambahkan ke daftar transaksi');
            
            // Redirect kembali ke halaman create
            return redirect()->to('/transaksikeluar/create');

        } catch (\Exception $e) {
            log_message('error', 'Error tambah ke daftar: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            session()->setFlashdata('error', 'Gagal menambahkan item: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }
        
    public function hapus_item($id = null)
    {
        if (!$id) {
            return redirect()->to('/transaksikeluar/create')->with('error', 'ID item tidak valid');
        }

        try {
            $sementara = array_filter(session()->get('transaksi_sementara') ?? [], function($item) use ($id) {
                return $item['id'] != $id;
            });

            session()->set('transaksi_sementara', array_values($sementara));
            session()->setFlashdata('success', 'Item berhasil dihapus dari daftar');
            return redirect()->to('/transaksikeluar/create');

        } catch (\Exception $e) {
            log_message('error', 'Error hapus item: ' . $e->getMessage());
            session()->setFlashdata('error', 'Gagal menghapus item: ' . $e->getMessage());
            return redirect()->back();
        }
    }

private function saveTransactionHeader($firstItem)
{
    $sementara = session()->get('transaksi_sementara') ?? [];
    $total_transaksi = 0;
    
    foreach ($sementara as $item) {
        $total_transaksi += $item['subtotal'];
    }

    $dataHeader = [
        'tanggal_transaksi' => $firstItem['tanggal_transaksi'] ?? date('Y-m-d'),
        'id_pelanggan' => $firstItem['id_pelanggan'] ?? null,
        'id_pengguna' => session()->get('user_id') ?? 1,
        'tujuan_keluar' => $firstItem['tujuan_keluar'] ?? '',
        'keterangan' => $firstItem['keterangan'] ?? null
    ];

    if (!$this->modelKeluar->insert($dataHeader)) {
        $errors = $this->modelKeluar->errors();
        throw new \RuntimeException('Gagal menyimpan header transaksi: '.implode(', ', $errors));
    }

    return $this->modelKeluar->getInsertID();
}
public function simpan_transaksi()
    {
        $sementara = session()->get('transaksi_sementara') ?? [];
        
        if (empty($sementara)) {
            return redirect()->to('/transaksikeluar/create')->with('error', 'Tidak ada item untuk disimpan');
        }

        // Validate all items have same customer and date
        if (!$this->validateSameCustomer($sementara)) {
            return redirect()->to('/transaksikeluar/create')->with('error', 'Semua item harus dari pelanggan dan tanggal yang sama');
        }

        // Ambil data status pembayaran dari form
        $status_pembayaran = $this->request->getPost('status_pembayaran') ?? 'belum_bayar';
        $jumlah_bayar = (float)($this->request->getPost('jumlah_bayar') ?? 0);

        // Hitung total transaksi
        $total_transaksi = 0;
        foreach ($sementara as $item) {
            $total_transaksi += $item['subtotal'];
        }

        // Validasi pembayaran
        if ($status_pembayaran == 'dp' && $jumlah_bayar <= 0) {
            session()->setFlashdata('error', 'Jumlah pembayaran DP harus lebih dari 0');
            return redirect()->to('/transaksikeluar/create');
        }

        if ($status_pembayaran == 'dp' && $jumlah_bayar >= $total_transaksi) {
            session()->setFlashdata('error', 'Jumlah DP tidak boleh sama atau lebih dari total transaksi');
            return redirect()->to('/transaksikeluar/create');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Save header - Return ID transaksi
            $id_transaksi = $this->saveTransactionHeader($sementara[0]);
            
            // Save details with payment info
            foreach ($sementara as $item) {
                $this->saveTransactionDetail($id_transaksi, $item, $status_pembayaran, $jumlah_bayar, $total_transaksi);
                $this->updateBerasStock($item['id_beras'], $item['jumlah'], 'keluar');
            }

            $db->transComplete();
            
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed');
            }
            
            // PERBAIKAN: Ambil kode transaksi untuk pesan
            $transaksi_saved = $this->modelKeluar->find($id_transaksi);
            $kode_transaksi = $transaksi_saved['kode_transaksi'] ?? 'TK-' . $id_transaksi;
            
            session()->remove('transaksi_sementara');
            return redirect()->to('/transaksikeluar')->with('success', "Transaksi {$id_transaksi} berhasil disimpan");

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error simpan transaksi: ' . $e->getMessage());
            return redirect()->to('/transaksikeluar/create')->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }


    public function batal_transaksi()
    {
        try {
            session()->remove('transaksi_sementara');
            return redirect()->to('/transaksikeluar')->with('info', 'Transaksi dibatalkan');

        } catch (\Exception $e) {
            log_message('error', 'Error batal transaksi: ' . $e->getMessage());
            session()->setFlashdata('error', 'Gagal membatalkan transaksi: ' . $e->getMessage());
            return redirect()->to('/transaksikeluar/create');
        }
    }

    // Halaman edit transaksi
   public function edit($id = null)
{
    $transaksi = $this->modelKeluar->getTransaksiById($id);
    if (!$transaksi) {
        throw new PageNotFoundException('Transaksi tidak ditemukan');
    }

    $detail_items = $this->modelDetail->getDetailWithBeras($id);

    // Tambah ini untuk hitung total keseluruhan
    $total_keseluruhan = 0;
    foreach ($detail_items as $item) {
        $total_keseluruhan += $item['subtotal'];
    }

    $data = [
        'title' => 'Edit Transaksi Keluar',
        'transaksi' => $transaksi,
        'detail_items' => $detail_items,
        'total_keseluruhan' => $total_keseluruhan, // Kirim ke view
        'validation' => \Config\Services::validation(),
        'pelanggan' => $this->modelPelanggan->findAll(),
        'pengguna' => $this->modelPengguna->findAll(),
        'beras' => $this->modelBeras->findAll()
    ];

    return view('transaksikeluar/edit', $data);
}


    // Proses update header transaksi
    public function update_header($id)
    {
        // Validasi input
        $validation = $this->validate([
            'tanggal_transaksi' => 'required',
            'id_pelanggan' => 'required|numeric|is_not_unique[tbl_pelanggan.id_pelanggan]',
            'tujuan_keluar' => 'required',
            'keterangan' => 'permit_empty|max_length[255]'
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Ambil input tanggal dan konversi format
        $tanggal_input = $this->request->getPost('tanggal_transaksi');
        $tanggal_formatted = $this->convertDateFormat($tanggal_input);

        // Update data
        $data = [
            'tanggal_transaksi' => $tanggal_formatted,
            'id_pelanggan' => $this->request->getPost('id_pelanggan'),
            'tujuan_keluar' => $this->request->getPost('tujuan_keluar'),
            'keterangan' => $this->request->getPost('keterangan')
        ];

        // Update ke database
        if ($this->modelKeluar->update($id, $data)) {
            return redirect()->to("/transaksikeluar/edit/{$id}")
                            ->with('success', 'Header transaksi berhasil diperbarui!');
        } else {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Gagal memperbarui transaksi');
        }
    }

    // Update detail transaksi via AJAX
    public function update_detail()
    {
        // Cek apakah request AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid request method'
            ]);
        }

        

        // Ambil data POST dengan aman
        $postData = $this->request->getPost();
        
        // Validasi input
        $validation = $this->validate([
            'id_detail' => 'required|numeric',
            'id_transaksi' => 'required|numeric',
            'id_beras' => 'required|numeric|is_not_unique[tbl_beras.id_beras]',
            'jumlah' => 'required|decimal|greater_than[0]',
            'harga_satuan' => 'required|numeric|greater_than[0]',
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
        $harga = $postData['harga_satuan'] ?? 0;
        $keterangan = $postData['keterangan'] ?? '';

        // Validasi tambahan
        if (!$id_detail || !$id_transaksi || !$id_beras) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data tidak lengkap'
            ]);
        }
        
        // Cek apakah detail transaksi ada
        $detail_lama = $this->modelDetail->find($id_detail);
        if (!$detail_lama) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Detail transaksi tidak ditemukan'
            ]);
        }

        // Cek apakah transaksi keluar ada
        $transaksi = $this->modelKeluar->find($id_transaksi);
        if (!$transaksi) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Transaksi tidak ditemukan'
            ]);
        }

        // Cek apakah beras ada
        $beras = $this->modelBeras->find($id_beras);
        if (!$beras) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Beras tidak ditemukan'
            ]);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // 1. Rollback stok dari data lama (kembalikan stok)
            $this->updateBerasStock($detail_lama['id_beras'], $detail_lama['jumlah'], 'masuk');

            // 2. Hitung subtotal baru
            $jumlah_baru = (float)$jumlah;
            $harga_baru = (float)$harga;
            $subtotal_baru = $jumlah_baru * $harga_baru;

            // 3. Cek stok tersedia untuk item baru
            $beras_baru = $this->modelBeras->find($id_beras);
            if ($beras_baru['stok'] < $jumlah_baru) {
                throw new \RuntimeException('Stok tidak mencukupi. Stok tersedia: ' . number_format($beras_baru['stok'], 2) . ' kg');
            }

            // 4. Siapkan data update
            $data_update = [
                'id_beras' => $id_beras,
                'jumlah' => $jumlah_baru,
                'harga_satuan' => $harga_baru,
                'subtotal' => $subtotal_baru,
                'keterangan' => $keterangan
            ];

            // 5. Update detail transaksi
            if (!$this->modelDetail->update($id_detail, $data_update)) {
                throw new \RuntimeException('Gagal mengupdate detail transaksi: ' . implode(', ', $this->modelDetail->errors()));
            }

            // 6. Update stok dengan data baru (kurangi stok)
            $this->updateBerasStock($id_beras, $jumlah_baru, 'keluar');

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed');
            }

            // 7. Ambil data detail yang sudah diupdate untuk response
            $detail_updated = $this->modelDetail->select('tbl_detail_transaksi_keluar.*, tbl_beras.nama_beras')
                                              ->join('tbl_beras', 'tbl_beras.id_beras = tbl_detail_transaksi_keluar.id_beras')
                                              ->find($id_detail);

            // 8. Hitung total keseluruhan transaksi
            $total_result = $this->modelDetail->selectSum('subtotal')
                                             ->where('id_transaksi_keluar', $id_transaksi)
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

    // Tambahkan method ini di TransaksiKeluarController
public function pembayaran($id_transaksi)
{
    $modelTransaksi = new \App\Models\M_keluar(); // Sesuaikan dengan model transaksi utama
    $modelDetail = new \App\Models\M_detailkeluar();

    // Cek transaksi
    $transaksi = $modelTransaksi->find($id_transaksi);
    if (!$transaksi) {
        return redirect()->back()->with('error', 'Transaksi tidak ditemukan');
    }

    // Ambil item yang belum lunas
    $items = $modelDetail->getItemBelumLunas($id_transaksi);
    if (empty($items)) {
        return redirect()->back()->with('error', 'Semua item sudah lunas');
    }

    // Hitung total sisa pembayaran
    $ringkasan = $modelDetail->getRingkasanPembayaran($id_transaksi);

    return view('transaksikeluar/pembayaran', [
        'transaksi' => $transaksi,
        'items' => $items,
        'ringkasan' => $ringkasan
    ]);
}

public function proses_pembayaran($id_transaksi)
{
    if (!$this->request->is('post')) {
        return redirect()->back()->with('error', 'Invalid request method');
    }

    $model = new M_detailkeluar();
    $db = \Config\Database::connect();
    
    try {
        $db->transStart(); // Mulai transaction
        
        $postData = $this->request->getPost();
        $updatedItems = 0;

        foreach ($postData['item'] as $id_detail => $jumlah_bayar) {
            $jumlah_bayar = (float) $jumlah_bayar;
            if ($jumlah_bayar <= 0) continue;

            // Dapatkan data terkini dari database
            $detail = $model->find($id_detail);
            if (!$detail) continue;

            // Hitung nilai baru
            $total_terbayar = (float) $detail['jumlah_terbayar'] + $jumlah_bayar;
            $sisa_pembayaran = (float) $detail['subtotal'] - $total_terbayar;

            // Validasi
            if ($sisa_pembayaran < 0) {
                throw new \Exception("Jumlah bayar melebihi sisa tagihan untuk item ID: $id_detail");
            }

            // Tentukan status
            $status = ($sisa_pembayaran <= 0) ? 'lunas' : 'dp';

            // Update database
            $model->update($id_detail, [
                'jumlah_terbayar' => $total_terbayar,
                'sisa_pembayaran' => max(0, $sisa_pembayaran), // Pastikan tidak negatif
                'status_pembayaran' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            $updatedItems++;
        }

        $db->transComplete(); // Commit transaction

        if ($updatedItems === 0) {
            throw new \Exception('Tidak ada item yang diproses');
        }

        return redirect()->to("transaksikeluar/show/$id_transaksi")
            ->with('success', "Pembayaran berhasil diproses ($updatedItems item)");

    } catch (\Exception $e) {
        $db->transRollback(); // Rollback jika error
        return redirect()->back()
            ->with('error', 'Gagal: ' . $e->getMessage())
            ->withInput();
    }
}
    // Proses update transaksi (legacy method)
    public function update($id)
    {
        $transaksi = $this->modelKeluar->find($id);
        
        if (!$transaksi) {
            return redirect()->to('/transaksikeluar')->with('error', 'Transaksi tidak ditemukan');
        }

        $validation = $this->validate([
            'tanggal_transaksi' => 'required|valid_date',
            'tujuan_keluar' => 'permit_empty|max_length[100]',
            'keterangan' => 'permit_empty'
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            // Update header transaksi
            // Update header transaksi
            $dataHeader = [
                'id_pelanggan' => $this->request->getPost('id_pelanggan') ?: null,
                'tanggal_transaksi' => $this->request->getPost('tanggal_transaksi'),
                'tujuan_keluar' => $this->request->getPost('tujuan_keluar') ?: null,
                'keterangan' => $this->request->getPost('keterangan') ?: null,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $this->modelKeluar->update($id, $dataHeader);

            return redirect()->to('/transaksikeluar')->with('success', 'Transaksi berhasil diperbarui');

        } catch (\Exception $e) {
            log_message('error', 'Error updating transaksi: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui transaksi: ' . $e->getMessage());
        }
    }

    // Method untuk menghapus transaksi
    public function delete($id = null)
    {
        if (!$id) {
            return redirect()->to('/transaksikeluar')->with('error', 'ID transaksi tidak valid');
        }

        $transaksi = $this->modelKeluar->find($id);
        if (!$transaksi) {
            return redirect()->to('/transaksikeluar')->with('error', 'Transaksi tidak ditemukan');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // 1. Ambil semua detail transaksi untuk rollback stok
            $details = $this->modelDetail->where('id_transaksi_keluar', $id)->findAll();
            
            // 2. Rollback stok untuk setiap detail (kembalikan stok karena transaksi keluar dibatalkan)
            foreach ($details as $detail) {
                $this->updateBerasStock($detail['id_beras'], $detail['jumlah'], 'masuk');
            }

            // 3. Hapus semua detail transaksi
            $this->modelDetail->where('id_transaksi_keluar', $id)->delete();

            // 4. Hapus header transaksi
            $this->modelKeluar->delete($id);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed');
            }

            return redirect()->to('/transaksikeluar')->with('success', 'Transaksi berhasil dihapus dan stok beras telah dikembalikan');

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error deleting transaksi: ' . $e->getMessage());
            return redirect()->to('/transaksikeluar')->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }

    private function validateSameCustomer($sementara)
    {
        if (empty($sementara)) return false;
        
        $first = $sementara[0];
        foreach ($sementara as $item) {
            if ($item['id_pelanggan'] != $first['id_pelanggan'] || 
                $item['tanggal_transaksi'] != $first['tanggal_transaksi']) {
                return false;
            }
        }
        return true;
    }

private function saveTransactionDetail($id_transaksi, $item, $status_pembayaran, $jumlah_bayar, $total_transaksi)
{
    // Hitung proporsi pembayaran untuk item ini
    $proporsi_item = $item['subtotal'] / $total_transaksi;
    $bayar_item = 0;
    $status_item = 'belum_bayar';

    if ($status_pembayaran == 'lunas') {
        $bayar_item = $item['subtotal'];
        $status_item = 'lunas';
    } elseif ($status_pembayaran == 'dp') {
        $bayar_item = $jumlah_bayar * $proporsi_item;
        $status_item = 'dp';
    }

    $dataDetail = [
        'id_transaksi_keluar' => $id_transaksi,
        'id_beras' => $item['id_beras'],
        'jumlah' => $item['jumlah'],
        'harga_satuan' => $item['harga'],
        'subtotal' => $item['subtotal'],
        'status_pembayaran' => $status_item,
        'jumlah_terbayar' => $bayar_item,  // PERBAIKAN
        'sisa_pembayaran' => $item['subtotal'] - $bayar_item,  // PERBAIKAN
        'keterangan' => $item['keterangan'] ?? null
        // HAPUS 'created_at' - biar otomatis
    ];

    if (!$this->modelDetail->insert($dataDetail)) {
        throw new \RuntimeException('Gagal menyimpan detail transaksi: ' . implode(', ', $this->modelDetail->errors()));
    }
}

private function updateBerasStock($id_beras, $jumlah, $tipe)
    {
        $beras = $this->modelBeras->find($id_beras);
        if (!$beras) {
            throw new \RuntimeException('Data beras tidak ditemukan');
        }

        $stok_lama = (float)$beras['stok'];
        
        if ($tipe == 'keluar') {
            $stok_baru = $stok_lama - $jumlah;
            if ($stok_baru < 0) {
                throw new \RuntimeException('Stok tidak mencukupi untuk beras: ' . $beras['nama_beras']);
            }
        } else { // masuk
            $stok_baru = $stok_lama + $jumlah;
        }

        $dataUpdate = [
            'stok' => $stok_baru,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if (!$this->modelBeras->update($id_beras, $dataUpdate)) {
            throw new \RuntimeException('Gagal mengupdate stok beras: ' . implode(', ', $this->modelBeras->errors()));
        }

        // Log perubahan stok
        log_message('info', "Stok beras ID {$id_beras} {$tipe}: {$stok_lama} -> {$stok_baru} (perubahan: {$jumlah})");
    }

    private function generateKodeTransaksi()
    {
        $prefix = 'TK';
        $date = date('Ymd');
        
        // Cari transaksi terakhir hari ini
        $lastTransaction = $this->modelKeluar
            ->where('DATE(created_at)', date('Y-m-d'))
            ->orderBy('created_at', 'DESC')
            ->first();

        if ($lastTransaction) {
            // Ambil nomor urut terakhir
            $lastCode = $lastTransaction['kode_transaksi'];
            $lastNumber = (int)substr($lastCode, -3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . $date . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    private function convertDateFormat($date)
    {
        // Jika sudah format Y-m-d, return as is
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $date;
        }
        
        // Jika format d/m/Y, konversi ke Y-m-d
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $date)) {
            return date('Y-m-d', strtotime(str_replace('/', '-', $date)));
        }
        
        // Format lainnya, coba parsing
        return date('Y-m-d', strtotime($date));
    }
}