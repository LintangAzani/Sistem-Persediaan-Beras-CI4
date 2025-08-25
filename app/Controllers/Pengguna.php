<?php

namespace App\Controllers;

use App\Models\M_pengguna;

class Pengguna extends BaseController
{
    protected $M_pengguna;

    public function __construct()
    {
        $this->M_pengguna = new M_pengguna();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'title' => 'Data Pengguna',
            'pengguna' => $this->M_pengguna->findAll()
        ];
        return view('pengguna/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Pengguna',
            'validation' => session()->get('validation')
        ];
        return view('pengguna/tambah', $data);
    }

    public function save()
{
    // Validasi
    $rules = [
        'username' => 'required|min_length[3]|is_unique[tbl_pengguna.username]',
        'password' => 'required|min_length[6]',
        'nama_lengkap' => 'required|min_length[3]',
        'role' => 'required|in_list[admin,user]',
        'image' => 'permit_empty|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,2048]'
    ];

    $messages = [
        'username' => [
            'required' => 'Username wajib diisi.',
            'min_length' => 'Username minimal 3 karakter.',
            'is_unique' => 'Username sudah digunakan.'
        ],
        'password' => [
            'required' => 'Password wajib diisi.',
            'min_length' => 'Password minimal 6 karakter.'
        ],
        'nama_lengkap' => [
            'required' => 'Nama Lengkap wajib diisi.',
            'min_length' => 'Nama Lengkap minimal 3 karakter.'
        ],
        'role' => [
            'required' => 'Role wajib dipilih.',
            'in_list' => 'Role harus admin atau user.'
        ],
        'image' => [
            'is_image' => 'File harus berupa gambar.',
            'mime_in' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'max_size' => 'Ukuran gambar maksimal 2MB.'
        ]
    ];

    if (!$this->validate($rules, $messages)) {
        return redirect()->back()->withInput()->with('validation', $this->validator);
    }

    try {
        // Siapkan data untuk disimpan
        $data = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'role' => $this->request->getPost('role')
        ];

        // Handle upload gambar
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            // Buat folder jika belum ada
            $uploadPath = FCPATH . 'uploads/pengguna';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $imageName = $image->getRandomName();
            $image->move($uploadPath, $imageName);
            $data['images'] = $imageName; // Pastikan nama kolom database benar
        }

        // Simpan data ke database
        $this->M_pengguna->save($data);

        return redirect()->to('/pengguna')->with('success', 'Data pengguna berhasil ditambahkan.');

    } catch (\Exception $e) {
        log_message('error', 'Error saving pengguna: ' . $e->getMessage());
        return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data pengguna: ' . $e->getMessage());
    }
    
} 
 public function edit($id)
{
    $pengguna = $this->M_pengguna->find($id);
    
    if (!$pengguna) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Data pengguna tidak ditemukan');
    }

    $data = [
        'id_pengguna' => $id,
        'pengguna' => $pengguna,
        'validation' => \Config\Services::validation(),
        'title' => 'Edit Pengguna'
    ];

    return view('pengguna/edit', $data);
}

public function update($id)
{
    $penggunaLama = $this->M_pengguna->find($id);
    if (!$penggunaLama) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Data pengguna tidak ditemukan');
    }

    // Validasi
    $rules = [
        'username' => [
            'rules' => "required|min_length[3]|is_unique[tbl_pengguna.username,id_pengguna,{$id}]",
            'errors' => [
                'required' => 'Username wajib diisi.',
                'min_length' => 'Username minimal 3 karakter.',
                'is_unique' => 'Username sudah digunakan.'
            ]
        ],
        'nama_lengkap' => [
            'rules' => 'required|min_length[3]',
            'errors' => [
                'required' => 'Nama Lengkap wajib diisi.',
                'min_length' => 'Nama Lengkap minimal 3 karakter.'
            ]
        ],
        'role' => [
            'rules' => 'required|in_list[admin,user]',
            'errors' => [
                'required' => 'Role wajib dipilih.',
                'in_list' => 'Role harus admin atau user.'
            ]
        ],
        'image' => [
            'rules' => 'if_exist|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,2048]',
            'errors' => [
                'is_image' => 'File harus berupa gambar.',
                'mime_in' => 'Format gambar harus JPG, JPEG, atau PNG.',
                'max_size' => 'Ukuran gambar maksimal 2MB.'
            ]
        ]
    ];

    if ($this->request->getPost('password')) {
        $rules['password'] = [
            'rules' => 'min_length[6]',
            'errors' => [
                'min_length' => 'Password minimal 6 karakter.'
            ]
        ];
    }

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('validation', $this->validator);
    }

    try {
        $data = [
            'username' => $this->request->getPost('username'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'role' => $this->request->getPost('role'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/pengguna';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            if (!empty($penggunaLama['images'])) {
                $oldImagePath = $uploadPath . '/' . $penggunaLama['images'];
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $imageName = $image->getRandomName();
            $image->move($uploadPath, $imageName);
            $data['images'] = $imageName;
        }

        $this->M_pengguna->update($id, $data);

        return redirect()->to('/pengguna')->with('success', 'Data pengguna berhasil diupdate.');
    } catch (\Exception $e) {
        log_message('error', 'Gagal update pengguna: ' . $e->getMessage());
        return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat mengupdate.');
    }
}

    public function delete($id)
    {
        try {
            // Ambil data pengguna
            $pengguna = $this->M_pengguna->find($id);
            
            if (!$pengguna) {
                return redirect()->to('/pengguna')->with('error', 'Data pengguna tidak ditemukan.');
            }

            // Hapus file gambar jika ada
            if (!empty($pengguna['images'])) {
                $imagePath = FCPATH . 'uploads/pengguna/' . $pengguna['images'];
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            // Hapus data dari database
            $result = $this->M_pengguna->delete($id);

            if ($result) {
                return redirect()->to('/pengguna')->with('success', 'Data pengguna berhasil dihapus.');
            } else {
                return redirect()->to('/pengguna')->with('error', 'Gagal menghapus data pengguna.');
            }

        } catch (\Exception $e) {
            log_message('error', 'Exception in delete pengguna: ' . $e->getMessage());
            return redirect()->to('/pengguna')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Method untuk validasi pengguna (helper method)
    private function validatePengguna($isUpdate = false, $id = null)
    {
        $rules = [
            'username' => 'required|min_length[3]',
            'nama_lengkap' => 'required|min_length[3]',
            'role' => 'required|in_list[admin,user]',
            'image' => [
                'is_image[image]',
                'mime_in[image,image/jpg,image/jpeg,image/png]',
                'max_size[image,2048]'
            ]
        ];

        // Untuk create, password wajib. Untuk update, password opsional
        if (!$isUpdate) {
            $rules['password'] = 'required|min_length[6]';
            $rules['username'] .= '|is_unique[tbl_pengguna.username]';
        } else {
            $rules['password'] = 'min_length[6]';
            $rules['username'] .= "|is_unique[tbl_pengguna.username,id_pengguna,{$id}]";
        }

        return $rules;
    }

    // Method untuk mendapatkan data pengguna dari form (helper method)
    private function getPenggunaData($includePassword = true)
    {
        $data = [
            'username' => $this->request->getPost('username'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'role' => $this->request->getPost('role')
        ];

        if ($includePassword && $this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        return $data;
    }
}