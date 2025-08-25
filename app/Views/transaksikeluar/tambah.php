<?= $this->extend('template/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<link rel="stylesheet" href="/assets/css/transaksimasuk.css">

<div class="main-content">
    <h2 class="judul-transaksi">TAMBAH TRANSAKSI KELUAR</h2>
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

    <!-- Form Transaksi Keluar Utama -->
    <div class="form-container">
        <form action="/transaksikeluar/tambah_ke_daftar" method="post" id="form-tambah-item">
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
                    <label for="id_pelanggan">Pelanggan</label>
                    <select name="id_pelanggan" id="id_pelanggan" required>
                        <option value="">Pilih Pelanggan</option>
                        <?php foreach ($pelanggan as $p): ?>
                            <option value="<?= $p['id_pelanggan'] ?>" <?= old('id_pelanggan') == $p['id_pelanggan'] ? 'selected' : '' ?>>
                                <?= esc($p['nama_pelanggan']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($validation && $validation->hasError('id_pelanggan')): ?>
                        <small class="error-message"><?= $validation->getError('id_pelanggan') ?></small>
                    <?php endif; ?>
                </div>

        <div class="form-group">
            <label for="tujuan_keluar">Tujuan</label>
            <input type="text" name="tujuan_keluar" id="tujuan_keluar" 
                value="<?= old('tujuan_keluar') ?>" 
                placeholder="Masukkan tujuan" 
                required>
            <?php if ($validation && $validation->hasError('tujuan_keluar')): ?>
                <small class="error-message"><?= $validation->getError('tujuan_keluar') ?></small>
            <?php endif; ?>
        </div>

            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="id_beras">Nama Beras</label>
                    <select name="id_beras" id="id_beras" required>
                        <option value="">Pilih Beras</option>
                        <?php foreach ($beras as $b): ?>
                            <option value="<?= $b['id_beras'] ?>" 
                                    data-harga="<?= isset($b['harga_jual']) ? $b['harga_jual'] : 0 ?>"
                                    data-stok="<?= isset($b['stok']) ? $b['stok'] : 0 ?>"
                                    <?= old('id_beras') == $b['id_beras'] ? 'selected' : '' ?>>
                                <?= esc($b['nama_beras']) ?> (Stok: <?= isset($b['stok']) ? number_format($b['stok'], ) : 0 ?> kg)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($validation && $validation->hasError('id_beras')): ?>
                        <small class="error-message"><?= $validation->getError('id_beras') ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah Keluar (kg)</label>
                    <input type="number" name="jumlah" id="jumlah" 
                           value="<?= old('jumlah') ?>" 
                           placeholder="Masukkan jumlah dalam kg" 
                           min="0.01" step="0.01" required>
                    <small class="info-text">Stok tersedia: <span id="stok-tersedia">0</span> kg</small>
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
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="subtotal">Subtotal</label>
                    <input type="text" id="subtotal" readonly 
                           placeholder="Subtotal akan dihitung otomatis"
                           style="background-color: #f8f9fa; color: #495057;">
                </div>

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

    <!-- Tabel Daftar Transaksi Keluar -->
    <div class="table-section">
        <h3>Daftar Transaksi Keluar</h3>
        
        <?php if (!empty($sementara)): ?>
            <div class="info-transaksi">
                <div class="info-item">
                    <strong>Tanggal:</strong> <?= date('d M Y', strtotime($sementara[0]['tanggal_transaksi'])) ?>
                </div>
                <div class="info-item">
                    <strong>Pelanggan:</strong> <?= esc($sementara[0]['nama_pelanggan']) ?>
                </div>
                <div class="info-item">
                    <strong>Tujuan:</strong> <?= ucfirst(esc($sementara[0]['tujuan_keluar'])) ?>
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
                                    <a href="/transaksikeluar/hapus_item/<?= $item['id'] ?>" 
                                       class="btn-hapus" 
                                       onclick="return confirm('Hapus item ini dari daftar?')">
                                        🗑️
                                    </a>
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
            <a href="/transaksikeluar" class="btn-kembali">Kembali</a>
            <a href="/transaksikeluar/batal_transaksi" class="btn-batal" 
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
<form id="form-simpan-transaksi" action="/transaksikeluar/simpan_transaksi" method="post" style="display: none;">
    <?= csrf_field() ?>
    <input type="hidden" name="status_pembayaran" id="hidden_status_pembayaran">
    <input type="hidden" name="jumlah_bayar" id="hidden_jumlah_bayar">
</form>
<script src="/js/transaksikeluar.js"></script>
<?= $this->endSection() ?>