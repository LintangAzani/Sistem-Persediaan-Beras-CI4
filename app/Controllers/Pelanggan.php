<?php

namespace App\Controllers;
use App\Models\M_pelanggan;

class Pelanggan extends BaseController
{
    protected $M_pelanggan;

    public function __construct()
    {
        $this->M_pelanggan = new M_pelanggan();
    }

    public function index()
    {
        $data['title'] = 'Data Pelanggan';
        $data['pelanggan'] = $this->M_pelanggan->findAll();
        return view('pelanggan/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Pelanggan';
        $data['validation'] = session()->get('validation');
        return view('pelanggan/tambah', $data);
    }

    public function save()
    {
        $rules = [
            'nama_pelanggan' => 'required|min_length[3]|is_unique[tbl_pelanggan.nama_pelanggan]',
            'alamat' => 'required|min_length[5]',
            'no_telepon' => 'required|min_length[10]|max_length[15]|regex_match[/^[0-9+\-\s()]+$/]',
            'email' => 'required|valid_email|is_unique[tbl_pelanggan.email]',
        ];

        $messages = [
            'nama_pelanggan' => [
                'required' => 'Nama Pelanggan wajib diisi.',
                'min_length' => 'Nama Pelanggan minimal 3 karakter.',
                'is_unique' => 'Nama Pelanggan sudah digunakan.',
            ],
            'alamat' => [
                'required' => 'Alamat wajib diisi.',
                'min_length' => 'Alamat minimal 5 karakter.',
            ],
            'no_telepon' => [
                'required' => 'No Telepon wajib diisi.',
                'min_length' => 'No Telepon minimal 10 karakter.',
                'max_length' => 'No Telepon maksimal 15 karakter.',
                'regex_match' => 'Format No Telepon tidak valid.'
            ],
            'email' => [
                'required' => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique' => 'Email sudah digunakan.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        // Simpan data ke database
        $this->M_pelanggan->save([
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'alamat' => $this->request->getPost('alamat'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'email' => $this->request->getPost('email'),
        ]);

       return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['id_pelanggan'] = $id; 
        $data['pelanggan'] = $this->M_pelanggan->find($id);
        $data['validation'] = session()->get('validation');
        $data['title'] = 'Edit Pelanggan';

        if (!$data['pelanggan']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data pelanggan tidak ditemukan');
        }

        return view('pelanggan/edit', $data);
    }

    public function update($id)
    {
        // Ambil data lama
        $pelangganLama = $this->M_pelanggan->find($id);
        if (!$pelangganLama) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data pelanggan tidak ditemukan');
        }

        // Aturan validasi
        $rules = [
            'nama_pelanggan' => "required|min_length[3]|is_unique[tbl_pelanggan.nama_pelanggan,id_pelanggan,{$id}]",
            'alamat' => 'required|min_length[5]',
            'no_telepon' => 'required|min_length[10]|max_length[15]|regex_match[/^[0-9+\-\s()]+$/]',
            'email' => "required|valid_email|is_unique[tbl_pelanggan.email,id_pelanggan,{$id}]"
        ];

        // Pesan kustom
        $messages = [
            'nama_pelanggan' => [
                'required' => 'Nama Pelanggan wajib diisi.',
                'min_length' => 'Nama Pelanggan minimal 3 karakter.',
                'is_unique' => 'Nama Pelanggan sudah digunakan.'
            ],
            'alamat' => [
                'required' => 'Alamat wajib diisi.',
                'min_length' => 'Alamat minimal 5 karakter.'
            ],
            'no_telepon' => [
                'required' => 'No Telepon wajib diisi.',
                'min_length' => 'No Telepon minimal 10 karakter.',
                'max_length' => 'No Telepon maksimal 15 karakter.',
                'regex_match' => 'Format No Telepon tidak valid.'
            ],
            'email' => [
                'required' => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique' => 'Email sudah digunakan.'
            ]
        ];

        // Jika validasi gagal
        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        // Jika validasi lolos, lanjut update
        $data = [
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'alamat' => $this->request->getPost('alamat'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'email' => $this->request->getPost('email'),
        ];

        $this->M_pelanggan->update($id, $data);

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil diupdate.');
    }

    public function delete($id)
    {
        try {
            $result = $this->M_pelanggan->delete($id);

            if ($result) {
                return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus.');
            } else {
                return redirect()->to('/pelanggan')->with('error', 'Gagal menghapus data.');
            }

        } catch (\Exception $e) {
            log_message('error', 'Exception in delete(): ' . $e->getMessage());
            return redirect()->to('/pelanggan')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}