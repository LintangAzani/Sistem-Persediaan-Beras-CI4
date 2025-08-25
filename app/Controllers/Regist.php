<?php

namespace App\Controllers;

use App\Models\M_pengguna;

class Regist extends BaseController
{
    private $M_pengguna;


    public function __construct()
    {
        $this->M_pengguna = new M_pengguna();
    }

    public function register()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->get('is_logged_in') && $this->session->get('user_id')) {
            return redirect()->to(base_url('dashboard'));
        }

        return view("register");
    }

    public function proses_register()
    {
        // Validasi input
        $rules = [
            'username' => 'required|min_length[3]|is_unique[tbl_pengguna.username]',
            'password' => 'required|min_length[5]',
            'nama_lengkap' => 'required|min_length[3]',
        ];

        $messages = [
            'username' => [
                'required' => 'Username harus diisi',
                'min_length' => 'Username minimal 3 karakter',
                'is_unique' => 'Username sudah digunakan'
            ],
            'password' => [
                'required' => 'Password harus diisi',
                'min_length' => 'Password minimal 5 karakter'
            ],
            'nama_lengkap' => [
                'required' => 'Nama lengkap harus diisi',
                'min_length' => 'Nama lengkap minimal 3 karakter'
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->to(base_url('register'))
                           ->withInput()
                           ->with('errors', $this->validator->getErrors());
        }

        $username = $this->request->getPost("username");
        $password = $this->request->getPost("password");
        $nama_lengkap = $this->request->getPost("nama_lengkap");

        try {
            // Insert user baru
            $this->M_pengguna->insert([
                "username" => $username,
                "password" => password_hash($password, PASSWORD_BCRYPT),
                "nama_lengkap" => $nama_lengkap,
                "created_at" => date('Y-m-d H:i:s')
            ]);

            $this->session->setFlashdata("success", "Registrasi berhasil! Silakan login.");
            return redirect()->to(base_url('login'));

        } catch (\Exception $e) {
            log_message('error', 'Registration error: ' . $e->getMessage());
            $this->session->setFlashdata("error", "Terjadi kesalahan saat registrasi. Silakan coba lagi.");
            return redirect()->to(base_url('register'));
        }
    }
}