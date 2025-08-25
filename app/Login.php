<?php

namespace App\Controllers;

use App\Models\M_pengguna;

class Login extends BaseController
{
    private $M_pengguna;
    private $session;

    public function __construct()
    {
        $this->M_pengguna = new M_pengguna();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->get('logged_in')) {
            return $this->redirectToDashboard($this->session->get('role'));
        }
        
        return view('login');
    }

    public function proses()
    {
        // Input username dan password
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Validasi input tidak kosong
        if (empty($username) || empty($password)) {
            $this->session->setFlashdata('error', 'Username dan password harus diisi');
            
            return redirect()->to(base_url('login'));
        }

        // Cek username ada di database
        $user = $this->M_pengguna->where('username', $username)->first();

        if (!$user) {
            // Username tidak ditemukan
            $this->session->setFlashdata('error', 'Username tidak ditemukan');
            return redirect()->to(base_url('login'));
        }

        // Password cocok?
        if (!password_verify($password, $user['password'])) {
            // Password salah
            $this->session->setFlashdata('error', 'Password salah');
            return redirect()->to(base_url('login'));
        }

        // Ambil role pengguna
        $role = $user['role'];

        // Set sesi login
        $sessionData = [
            'id_pengguna'    => $user['id_pengguna'],
            'username'   => $user['username'],
            'nama'       => $user['nama_lengkap'],
            'role'       => $role,
            'logged_in'  => true
        ];
        
        $this->session->set($sessionData);

        // Redirect ke dashboard sesuai role
        return $this->redirectToDashboard($role);
    }

    private function redirectToDashboard($role)
    {
        switch ($role) {
            case 'admin':
                return redirect()->to(base_url('admin/dashboard'));
            case 'staff':
                return redirect()->to(base_url('staff/dashboard'));
            
        }
    }

    public function logout()
    {
        // Hapus semua data sesi
        $this->session->destroy();
        
        // Redirect ke halaman login
        return redirect()->to(base_url('login'));
    }
}