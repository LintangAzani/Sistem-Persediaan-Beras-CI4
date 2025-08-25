<?= $this->extend('template/main') ?>
<?= $this->section('content') ?>

<!-- CSS Khusus untuk halaman ini -->
<link rel="stylesheet" href="<?= base_url('assets/css/transaksi.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/getflashdata.css') ?>">

<div class="main-content">
    <div class="transaksi-header">
        <h2>DATA TRANSAKSI MASUK</h2>
    </div>

    <!-- Container untuk Button dan Filter -->
    <div class="top-actions-container">
        <a href="<?= base_url('transaksimasuk/create') ?>" class="btn-primary">Tambah Transaksi Masuk</a>
        
        <!-- Filter Form -->
        <div class="filter-wrapper">
            <form method="GET" action="<?= base_url('transaksimasuk') ?>" class="filter-form-compact">
                <div class="filter-row">
                    <div class="date-inputs">
                        <div class="date-field">
                            <label for="tanggal_awal">Dari</label>
                            <input type="date" 
                                   id="tanggal_awal"
                                   name="tanggal_awal" 
                                   class="date-input-compact" 
                                   value="<?= htmlspecialchars($tanggal_awal ?? '') ?>">
                        </div>
                        <div class="date-field">
                            <label for="tanggal_akhir">Sampai</label>
                            <input type="date" 
                                   id="tanggal_akhir"
                                   name="tanggal_akhir" 
                                   class="date-input-compact" 
                                   value="<?= htmlspecialchars($tanggal_akhir ?? '') ?>">
                        </div>
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="btn-filter">Filter</button>
                        <a href="<?= base_url('transaksimasuk') ?>" class="btn-reset-compact">Reset</a>
                        <a href="<?= base_url('transaksimasuk/pdf') ?>?tanggal_awal=<?= urlencode($tanggal_awal ?? '') ?>&tanggal_akhir=<?= urlencode($tanggal_akhir ?? '') ?>" 
                           class="btn-cetak-compact" 
                           target="_blank">
                            Cetak
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            ✅ <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            ❌ <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Indikator Filter Aktif -->
    <?php if (!empty($tanggal_awal) || !empty($tanggal_akhir)): ?>
        <div class="filter-indicator-compact">
            <span class="filter-text">
                📅 Filter aktif: 
                <?php if (!empty($tanggal_awal) && !empty($tanggal_akhir)): ?>
                    <?= date('d/m/Y', strtotime($tanggal_awal)) ?> - <?= date('d/m/Y', strtotime($tanggal_akhir)) ?>
                <?php elseif (!empty($tanggal_awal)): ?>
                    dari <?= date('d/m/Y', strtotime($tanggal_awal)) ?>
                <?php elseif (!empty($tanggal_akhir)): ?>
                    sampai <?= date('d/m/Y', strtotime($tanggal_akhir)) ?>
                <?php endif; ?>
            </span>
        </div>
    <?php endif; ?>

    <!-- Tabel -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>Nama Pemasok</th>
                    <th>Total Item</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($transaksimasuk)): ?>
                    <?php foreach ($transaksimasuk as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($item['id_transaksi_masuk'] ?? '-') ?></td>
                            <td>
                                <?php if (!empty($item['tanggal_transaksi'])): ?>
                                    <?= date('d/m/Y', strtotime($item['tanggal_transaksi'])) ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($item['nama_pemasok'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($item['total_items'] ?? '0') ?></td>
                            <td>
                                <a href="<?= base_url('transaksimasuk/show/' . $item['id_transaksi_masuk']) ?>"
                                   class="action-btn detail-btn"
                                   title="Detail">👁️</a>
                                <a href="<?= base_url('transaksimasuk/edit/' . $item['id_transaksi_masuk']) ?>"
                                   class="action-btn edit-btn"
                                   title="Edit">✏️</a>
                                <a href="<?= base_url('transaksimasuk/delete/' . $item['id_transaksi_masuk']) ?>"
                                   class="action-btn delete-btn"
                                   title="Hapus"
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">🗑️</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px;">
                            <strong>
                                <?php if (!empty($tanggal_awal) || !empty($tanggal_akhir)): ?>
                                    Tidak Ada Data Pada Periode Tersebut
                                <?php else: ?>
                                    Belum Ada Data
                                <?php endif; ?>
                            </strong><br>
                            <?php if (empty($tanggal_awal) && empty($tanggal_akhir)): ?>
                                Silakan tambahkan data transaksi masuk terlebih dahulu
                            <?php else: ?>
                                Coba ubah filter tanggal atau <a href="<?= base_url('transaksimasuk') ?>">reset filter</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="/js/beras.js"></script>
<?= $this->endSection() ?>