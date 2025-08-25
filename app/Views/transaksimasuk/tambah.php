<?= $this->extend('template/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<link rel="stylesheet" href="/assets/css/transaksimasuk.css">
<script src="/js/transaksimasuk.js"></script>

<div class="main-content">
    <h2 class="judul-transaksi">TAMBAH TRANSAKSI MASUK</h2>
    <link rel="stylesheet" href="<?= base_url('assets/css/getflashdata.css') ?>">

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success_tambah')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success_tambah') ?>
        </div>
    <?php endif; ?>

    <!-- Form Transaksi Masuk Utama -->
    <div class="form-container">
        <form action="/transaksimasuk/tambah_ke_daftar" method="post" id="form-tambah-item">
            <?= csrf_field() ?>
            <?php $validation = session()->get('validation'); ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="tanggal_transaksi">Tanggal</label>
                    <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" 
                           value="<?= old('tanggal_transaksi', date('Y-m-d')) ?>" 
                           max="<?= date('Y-m-d') ?>"
                           required>
                    <?php if ($validation && $validation->hasError('tanggal_transaksi')): ?>
                        <small class="error-message"><?= $validation->getError('tanggal_transaksi') ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="id_pemasok">Pemasok</label>
                    <select name="id_pemasok" id="id_pemasok" required>
                        <option value="">Pilih Pemasok</option>
                        <?php foreach ($pemasok as $p): ?>
                            <option value="<?= $p['id_pemasok'] ?>" <?= old('id_pemasok') == $p['id_pemasok'] ? 'selected' : '' ?>>
                                <?= esc($p['nama_pemasok']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($validation && $validation->hasError('id_pemasok')): ?>
                        <small class="error-message"><?= $validation->getError('id_pemasok') ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="id_beras">Nama Beras</label>
                    <select name="id_beras" id="id_beras" required>
                        <option value="">Pilih Beras</option>
                        <?php foreach ($barang as $b): ?>
                            <option value="<?= $b['id_beras'] ?>" 
                                    data-harga="<?= isset($b['harga']) ? $b['harga'] : 0 ?>"
                                    <?= old('id_beras') == $b['id_beras'] ? 'selected' : '' ?>>
                                <?= esc($b['nama_beras']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($validation && $validation->hasError('id_beras')): ?>
                        <small class="error-message"><?= $validation->getError('id_beras') ?></small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="jumlah">Jumlah masuk (kg)</label>
                    <input type="number" name="jumlah" id="jumlah" 
                           value="<?= old('jumlah') ?>" 
                           placeholder="Masukkan jumlah dalam kg" 
                           min="0.01" step="0.01" required>
                    <?php if ($validation && $validation->hasError('jumlah')): ?>
                        <small class="error-message"><?= $validation->getError('jumlah') ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="harga">Harga Satuan (Rp/kg)</label>
                    <input type="number" name="harga" id="harga" 
                           value="<?= old('harga') ?>" 
                           placeholder="Masukkan harga per kg" 
                           min="1" required>
                    <?php if ($validation && $validation->hasError('harga')): ?>
                        <small class="error-message"><?= $validation->getError('harga') ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="subtotal">Subtotal</label>
                    <input type="text" id="subtotal" readonly 
                           placeholder="Subtotal akan dihitung otomatis"
                           style="background-color: #f8f9fa; color: #495057;">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" name="keterangan" id="keterangan" 
                           value="<?= old('keterangan') ?>" 
                           placeholder="Masukkan keterangan (opsional)">
                    <?php if ($validation && $validation->hasError('keterangan')): ?>
                        <small class="error-message"><?= $validation->getError('keterangan') ?></small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-tambah">Tambah Ke Daftar</button>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Transaksi Masuk -->
    <div class="table-section">
        <h3>Daftar Transaksi Masuk</h3>
        
        <?php if (!empty($sementara)): ?>
            <div class="info-transaksi">
                <div class="info-item">
                    <strong>Tanggal:</strong> <?= date('d M Y', strtotime($sementara[0]['tanggal_transaksi'])) ?>
                </div>
                <div class="info-item">
                    <strong>Pemasok:</strong> <?= isset($sementara[0]['nama_pemasok']) ? esc($sementara[0]['nama_pemasok']) : '-' ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table-transaksi">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Beras</th>
                        <th>Jumlah (kg)</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($sementara)): ?>
                        <?php 
                        $no = 1; 
                        $total_keseluruhan = 0;
                        foreach ($sementara as $item): 
                            $subtotal = $item['jumlah'] * $item['harga'];
                            $total_keseluruhan += $subtotal;
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($item['nama_beras']) ?></td>
                                <td><?= number_format($item['jumlah'], 2, ',', '.') ?></td>
                                <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                <td><?= esc($item['keterangan']) ?></td>
                                <td>
                                  <?php if (isset($item['id'])): ?>
    <a href="/transaksimasuk/hapus_item/<?= $item['id'] ?>" 
       class="btn-hapus" 
       onclick="return confirm('Hapus item ini dari daftar?')">
        🗑️
    </a>
<?php else: ?>
    <span class="text-muted">[ID tidak tersedia]</span>
<?php endif; ?>

                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="total-row">
                            <td colspan="4" style="text-align: left;"><strong>Total Keseluruhan:</strong></td>
                            <td><strong>Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?></strong></td>
                            <td colspan="2"></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada barang ditambahkan ke daftar.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Tombol Aksi -->
        <div class="table-actions">
            <a href="/transaksimasuk" class="btn-kembali">Kembali</a>
            <a href="/transaksimasuk/batal_transaksi" class="btn-batal" 
               onclick="return confirm('Yakin ingin membatalkan transaksi? Semua data akan dihapus.')">
                Batal Transaksi
            </a>
            <?php if (!empty($sementara)): ?>
                <button type="button" class="btn-simpan" onclick="simpanTransaksi()">
                    Simpan Transaksi
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Form tersembunyi untuk simpan transaksi -->
<form id="form-simpan-transaksi" action="/transaksimasuk/simpan_transaksi" method="post" style="display: none;">
    <?= csrf_field() ?>
</form>

<?= $this->endSection() ?>