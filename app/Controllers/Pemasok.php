<?php

namespace App\Controllers;
use App\Models\M_pemasok;

class Pemasok extends BaseController
{
    protected $M_pemasok;

    public function __construct()
    {
        $this->M_pemasok = new M_pemasok();
    }

    public function index()
    {
        $data['title'] = 'Data Pemasok';
        $data['pemasok'] = $this->M_pemasok->findAll();
        return view('pemasok/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Pemasok';
        $data['validation'] = session()->get('validation');
        return view('pemasok/tambah', $data);
    }

    public function save()
    {
        // Validasi 
        $rules = [
            'nama_pemasok' => 'required|min_length[3]|is_unique[tbl_pemasok.nama_pemasok]',
            'alamat' => 'required|min_length[5]',
            'no_telepon' => 'required|min_length[10]|max_length[15]|regex_match[/^[0-9+\-\s()]+$/]',
        ];

        $messages = [
            'nama_pemasok' => [
                'required' => 'Nama Pemasok wajib diisi.',
                'min_length' => 'Nama Pemasok minimal 3 karakter.',
                'is_unique' => 'Nama Pemasok sudah digunakan.',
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
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        // Simpan data ke database
        $this->M_pemasok->save([
            'nama_pemasok' => $this->request->getPost('nama_pemasok'),
            'alamat' => $this->request->getPost('alamat'),
            'no_telepon' => $this->request->getPost('no_telepon'),
        ]);

       return redirect()->to('/pemasok')->with('success', 'Data beras berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['id_pemasok'] = $id; 
        $data['pemasok'] = $this->M_pemasok->find($id);
        $data['validation'] = session()->get('validation');
        $data['title'] = 'Edit Pemasok';

        if (!$data['pemasok']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data pemasok tidak ditemukan');
        }

        return view('pemasok/edit', $data);
    }

    public function update($id)
    {
        // Ambil data lama
        $pemasokLama = $this->M_pemasok->find($id);
        if (!$pemasokLama) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data pemasok tidak ditemukan');
        }

        // Aturan validasi
        $rules = [
            'nama_pemasok' => "required|min_length[3]|is_unique[tbl_pemasok.nama_pemasok,id_pemasok,{$id}]",
            'alamat' => 'required|min_length[5]',
            'no_telepon' => 'required|min_length[10]|max_length[15]|regex_match[/^[0-9+\-\s()]+$/]'
        ];

        // Pesan kustom
        $messages = [
            'nama_pemasok' => [
                'required' => 'Nama Pemasok wajib diisi.',
                'min_length' => 'Nama Pemasok minimal 3 karakter.',
                'is_unique' => 'Nama Pemasok sudah digunakan.'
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
            ]
        ];

        // Jika validasi gagal
        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        // Jika validasi lolos, lanjut update
        $data = [
            'nama_pemasok' => $this->request->getPost('nama_pemasok'),
            'alamat' => $this->request->getPost('alamat'),
            'no_telepon' => $this->request->getPost('no_telepon'),
        ];

        $this->M_pemasok->update($id, $data);

        return redirect()->to('/pemasok')->with('success', 'Data pemasok berhasil diupdate.');
    }

    public function delete($id)
    {
        try {
            $result = $this->M_pemasok->delete($id);

            if ($result) {
                return redirect()->to('/pemasok')->with('success', 'Data pemasok berhasil dihapus.');
            } else {
                return redirect()->to('/pemasok')->with('error', 'Gagal menghapus data.');
            }

        } catch (\Exception $e) {
            log_message('error', 'Exception in delete(): ' . $e->getMessage());
            return redirect()->to('/pemasok')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}