<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route ke login
$routes->get('/', 'Login::index');

// Menampilkan halaman login
$routes->get('login', 'Login::index');

// Memproses login
$routes->post('login/proses', 'Login::proses');

// Logout
$routes->get('logout', 'Login::logout');

// Register
$routes->get('register', 'Regist::register');
$routes->post('register/proses_register', 'Regist::proses_register');

// Dashboard
$routes->get('dashboard', 'Dashboard::index');


// CRUD BERAS
$routes->get('beras', 'Beras::index');                 
$routes->get('beras/create', 'Beras::create');         
$routes->post('beras/save', 'Beras::save');            
$routes->get('beras/edit/(:any)', 'Beras::edit/$1'); 
$routes->post('beras/update/(:any)', 'Beras::update/$1');
$routes->get('beras/delete/(:any)', 'Beras::delete/$1'); 

// CRUD PEMASOK
$routes->get('pemasok', 'Pemasok::index');                 
$routes->get('pemasok/create', 'Pemasok::create');         
$routes->post('pemasok/save', 'Pemasok::save');            
$routes->get('pemasok/edit/(:any)', 'Pemasok::edit/$1'); 
$routes->post('pemasok/update/(:any)', 'Pemasok::update/$1');
$routes->get('pemasok/delete/(:any)', 'Pemasok::delete/$1'); 

// CRUD PELANGGAN
$routes->get('pelanggan', 'Pelanggan::index');                 
$routes->get('pelanggan/create', 'Pelanggan::create');         
$routes->post('pelanggan/save', 'Pelanggan::save');            
$routes->get('pelanggan/edit/(:any)', 'Pelanggan::edit/$1'); 
$routes->post('pelanggan/update/(:any)', 'Pelanggan::update/$1');
$routes->get('pelanggan/delete/(:any)', 'Pelanggan::delete/$1'); 

// CRUD PENGGUNA
$routes->get('pengguna', 'Pengguna::index');               
$routes->get('pengguna/create', 'Pengguna::create');        
$routes->post('pengguna/save', 'Pengguna::save');            
$routes->get('pengguna/edit/(:any)', 'Pengguna::edit/$1'); 
$routes->post('pengguna/update/(:any)', 'Pengguna::update/$1');
$routes->get('pengguna/delete/(:any)', 'Pengguna::delete/$1'); 


// CRUD TRANSAKSI MASUK
$routes->group('transaksimasuk', function($routes) {
    // Routes dasar
    $routes->get('/', 'Transaksimasuk::index');
    $routes->get('create', 'Transaksimasuk::create');
    $routes->post('save', 'Transaksimasuk::save');
    $routes->get('show/(:any)', 'Transaksimasuk::show/$1');
    $routes->get('edit/(:any)', 'Transaksimasuk::edit/$1');
    $routes->post('update/(:any)', 'Transaksimasuk::update/$1');
    $routes->get('delete/(:any)', 'Transaksimasuk::delete/$1');

    // Fitur tambahan
    $routes->post('tambah_ke_daftar', 'Transaksimasuk::tambah_ke_daftar');
    $routes->get('hapus_item/(:segment)', 'Transaksimasuk::hapus_item/$1');
    $routes->post('simpan_transaksi', 'Transaksimasuk::simpan_transaksi');
    $routes->get('batal_transaksi', 'Transaksimasuk::batal_transaksi');
    $routes->post('updateheader/(:num)', 'Transaksimasuk::update_header/$1');
    $routes->post('add_detail', 'Transaksimasuk::add_detail');
    $routes->post('update_detail', 'Transaksimasuk::update_detail');
    $routes->post('delete_detail', 'Transaksimasuk::delete_detail');
    $routes->get('get_detail/(:num)', 'Transaksimasuk::get_detail/$1');
    
    // Tambahkan route baru untuk laporan PDF
    $routes->get('pdf', 'Transaksimasuk::PDF'); 
    $routes->get('laporan', 'Transaksimasuk::laporan'); 
});

// Route untuk AJAX helper
    $routes->get('/transaksimasuk/get_beras_by_pemasok/(:segment)', 'Transaksimasuk::get_beras_by_pemasok/$1');
    $routes->get('/transaksimasuk/get_harga_beras/(:segment)', 'Transaksimasuk::get_harga_beras/$1');
    
    
// CRUD TRANSAKSI KELUAR
$routes->group('transaksikeluar', function($routes) {
    // Routes dasar
    $routes->get('/', 'Transaksikeluar::index');
    $routes->get('create', 'Transaksikeluar::create');
    $routes->post('save', 'Transaksikeluar::save');
    $routes->get('show/(:any)', 'Transaksikeluar::show/$1');
    $routes->get('edit/(:any)', 'Transaksikeluar::edit/$1');
    $routes->post('update/(:any)', 'Transaksikeluar::update/$1');
    $routes->get('delete/(:any)', 'Transaksikeluar::delete/$1');
    $routes->get('print/(:any)', 'Transaksikeluar::print/$1');

    // Fitur tambahan
    $routes->post('tambah_ke_daftar', 'Transaksikeluar::tambah_ke_daftar');
    $routes->get('hapus_item/(:segment)', 'Transaksikeluar::hapus_item/$1');
    $routes->post('simpan_transaksi', 'Transaksikeluar::simpan_transaksi');
    $routes->get('batal_transaksi', 'Transaksikeluar::batal_transaksi');
    $routes->post('updateheader/(:num)', 'Transaksikeluar::update_header/$1');
    $routes->post('add_detail', 'Transaksikeluar::add_detail');
    $routes->post('update_detail', 'Transaksikeluar::update_detail');
    $routes->post('delete_detail', 'Transaksikeluar::delete_detail');
    $routes->get('get_detail/(:num)', 'Transaksikeluar::get_detail/$1');
    $routes->get('pembayaran/(:num)', 'Transaksikeluar::pembayaran/$1');
    $routes->post('proses_pembayaran/(:num)', 'Transaksikeluar::proses_pembayaran/$1');
    
    // Routes untuk laporan PDF
    $routes->get('pdf', 'Transaksikeluar::PDF');
    $routes->get('laporan', 'Transaksikeluar::laporan');
});

// Route untuk AJAX helper
$routes->get('/transaksikeluar/get_beras_by_pemasok/(:segment)', 'Transaksikeluar::get_beras_by_pemasok/$1');
$routes->get('/transaksikeluar/get_harga_beras/(:segment)', 'Transaksikeluar::get_harga_beras/$1');