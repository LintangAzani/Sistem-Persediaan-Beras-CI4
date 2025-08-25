<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class AuthController extends Controller
{
    protected $session;
    
    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->checkAuth();
    }
    
    private function checkAuth()
    {
        // Cek apakah user sudah login
        if (!$this->session->get('logged_in')) {
            // Jika belum login, paksa redirect ke halaman login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini');
            header('Location: ' . base_url('login'));
            exit(); // PENTING: Hentikan eksekusi script
        }
    }
    
    // Method untuk mendapatkan data user
    protected function getUserData()
    {
        return [
            'id_pengguna' => $this->session->get('id_pengguna'),
            'username'    => $this->session->get('username'),
            'nama'        => $this->session->get('nama'),
            'role'        => $this->session->get('role'),
            'images'      => $this->session->get('images'),
        ];
    }
}