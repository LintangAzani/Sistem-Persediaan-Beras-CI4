<?php

namespace App\Controllers;

use App\Models\M_pengguna;

class Login extends BaseController
{
    private $M_pengguna;

    public function __construct()
    {
        $this->M_pengguna = new M_pengguna();
    }

    public function index()
    {
        // Cek konsistensi dengan BaseController - gunakan session key yang sama
        if ($this->session->get('is_logged_in') && $this->session->get('user_id')) {
            return redirect()->to(base_url('dashboard'));
        }

        return view('login');
    }

    public function proses()
    {
        try {
            // Validasi input basic
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            if (empty($username) || empty($password)) {
                $this->session->setFlashdata('error', 'Username dan password harus diisi');
                return redirect()->to(base_url('login'));
            }

            // Cari user berdasarkan username
            $user = $this->M_pengguna->where('username', $username)->first();

            if (!$user) {
                $this->session->setFlashdata('error', 'Username tidak ditemukan');
                return redirect()->to(base_url('login'));
            }

            // Verifikasi password
            if (!password_verify($password, $user['password'])) {
                $this->session->setFlashdata('error', 'Password salah');
                return redirect()->to(base_url('login'));
            }

            // Set session data - KONSISTEN dengan yang dicek di BaseController
            $sessionData = [
                'user_id'      => $user['id_pengguna'],
                'id_pengguna'  => $user['id_pengguna'],
                'username'     => $user['username'],
                'nama'         => $user['nama_lengkap'],
                'role'         => $user['role'], 
                'images'       => $user['images'],
                'is_logged_in' => true,
                'logged_in'    => true,
                'last_activity' => time()
            ];

            $this->session->set($sessionData);

            return redirect()->to(base_url('dashboard'));

        } catch (\Exception $e) {
            log_message('error', 'Login process error: ' . $e->getMessage());
            $this->session->setFlashdata('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
            return redirect()->to(base_url('login'));
        }
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(base_url('login'));
    }

    private function hasRole($role)
    {
        return $this->session->get('role') === $role;
    }

    public function forgotPassword()
    {
        if ($this->request->getMethod() === 'POST') {
            $email = $this->request->getPost('email');
            
            return redirect()->to(base_url('login'))->with('success', 'Link reset password telah dikirim ke email Anda');
        }
        
        return view('forgot_password');
    }
}