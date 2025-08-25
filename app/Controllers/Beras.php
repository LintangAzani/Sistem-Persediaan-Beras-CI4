<?php

namespace App\Controllers;

use App\Models\M_beras;

class Beras extends BaseController
{
    protected $M_beras;

    public function __construct()
    {
        $this->M_beras = new M_beras();
    }

    public function index()
    {
        $data['title'] = 'Data Beras';
        $data['beras'] = $this->M_beras->findAll();
        return view('beras/index', $data);
    }

    public function create()
    {
        return view('beras/tambah');
    }

  public function save()
{
    $rules = [
        'nama_beras' => 'required|is_unique[tbl_beras.nama_beras]',
        'jenis_beras' => 'required',
        'stok' => 'required|integer',
        'harga_satuan' => 'required|integer',
    ];

    $messages = [
        'nama_beras' => [
            'required' => 'Nama Beras wajib diisi.',
            'is_unique' => 'Nama Beras sudah digunakan.',
        ],
        'jenis_beras' => [
            'required' => 'Jenis Beras wajib diisi.',
        ],
        'stok' => [
            'required' => 'Stok wajib diisi.',
            'integer' => 'Stok harus berupa angka.'
        ],
        'harga_satuan' => [
            'required' => 'Harga Satuan wajib diisi.',
            'integer' => 'Harga Satuan harus berupa angka.'
        ]
    ];

    if (!$this->validate($rules, $messages)) {
        return redirect()->back()->withInput()->with('validation', $this->validator);
    }

    $this->M_beras->save([
        'nama_beras' => $this->request->getPost('nama_beras'),
        'jenis_beras' => $this->request->getPost('jenis_beras'),
        'stok' => $this->request->getPost('stok'),
        'harga_satuan' => $this->request->getPost('harga_satuan'),
    ]);

    return redirect()->to('/beras')->with('success', 'Data beras berhasil ditambahkan');
}

  public function edit($id)
{
    $data['id_beras'] = $id; 
    $data['beras'] = $this->M_beras->find($id);
    $data['validation'] = session()->get('validation'); // 

    if (!$data['beras']) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Data beras tidak ditemukan');
    }

    return view('beras/edit', $data);
}


public function update($id)
{
    // Ambil data lama
    $berasLama = $this->M_beras->find($id);
    if (!$berasLama) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Data beras tidak ditemukan');
    }

    // Aturan validasi
    $rules = [
        'nama_beras' => "required|min_length[3]|is_unique[tbl_beras.nama_beras,id_beras,{$id}]",
        'jenis_beras' => 'required',
        'stok' => 'required|integer',
        'harga_satuan' => 'required|integer'
    ];

    // Pesan kustom
    $messages = [
        'nama_beras' => [
            'required' => 'Nama Beras wajib diisi.',
            'min_length' => 'Nama Beras minimal 3 karakter.',
            'is_unique' => 'Nama Beras sudah digunakan.'
        ],
        'jenis_beras' => [
            'required' => 'Jenis Beras wajib diisi.'
        ],
        'stok' => [
            'required' => 'Stok wajib diisi.',
            'integer' => 'Stok harus berupa angka.'
        ],
        'harga_satuan' => [
            'required' => 'Harga Satuan wajib diisi.',
            'integer' => 'Harga Satuan harus berupa angka.'
        ]
    ];

    // Jika validasi gagal
    if (!$this->validate($rules, $messages)) {
        return redirect()->back()->withInput()->with('validation', $this->validator);
    }

    // Jika validasi lolos, lanjut update
    $data = [
        'nama_beras' => $this->request->getPost('nama_beras'),
        'jenis_beras' => $this->request->getPost('jenis_beras'),
        'stok' => (int)$this->request->getPost('stok'),
        'harga_satuan' => (int)$this->request->getPost('harga_satuan'),
    ];

    $this->M_beras->update($id, $data);

    return redirect()->to('/beras')->with('success', 'Data beras berhasil diupdate.');
}

    public function delete($id)
    {
        try {
            $result = $this->M_beras->delete($id);

            if ($result) {
                return redirect()->to('/beras')->with('success', 'Data beras berhasil dihapus');
            } else {
                return redirect()->to('/beras')->with('error', 'Gagal menghapus data');
            }

        } catch (\Exception $e) {
            log_message('error', 'Exception in delete(): ' . $e->getMessage());
            return redirect()->to('/beras')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
