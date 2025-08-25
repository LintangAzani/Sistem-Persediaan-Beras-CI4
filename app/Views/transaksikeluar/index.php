<?= $this->extend('template/main') ?>
<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/transaksi.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/getflashdata.css') ?>">

<div class="main-content">
    <div class="transaksi-header">
        <h2>DATA TRANSAKSI KELUAR</h2>
        <link rel="stylesheet" href="<?= base_url('assets/css/getflashdata.css') ?>">
    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    </div>

    <!-- Container untuk Button dan Filter -->
    <div class="top-actions-container">
        <a href="<?= base_url('transaksikeluar/create') ?>" class="btn-primary">Tambah Transaksi Keluar</a>
        
       <!-- Filter Form -->
    <div class="filter-wrapper">
        <form method="GET" action="<?= base_url('transaksikeluar') ?>" class="filter-form-compact">
            <div class="filter-row">
                <div class="date-inputs">
                    <div class="date-field">
                        <label for="tanggal_awal">Dari</label>
                        <input type="date" 
                            id="tanggal_awal"
                            name="tanggal_awal" 
                            class="date-input-compact" 
                            value="<?= htmlspecialchars($filter['tanggal_awal'] ?? '') ?>">
                    </div>
                    <div class="date-field">
                        <label for="tanggal_akhir">Sampai</label>
                        <input type="date" 
                            id="tanggal_akhir"
                            name="tanggal_akhir" 
                            class="date-input-compact" 
                            value="<?= htmlspecialchars($filter['tanggal_akhir'] ?? '') ?>">
                    </div>
                </div>
                
                <div class="select-inputs">
                    <div class="select-field">
                        <label for="pelanggan">Pelanggan</label>
                        <select id="pelanggan" name="pelanggan" class="select-input-compact">
                            <option value="">-- Semua --</option>
                            <?php if (!empty($pelanggan_list)): ?>
                                <?php foreach ($pelanggan_list as $pelanggan_item): ?>
                                    <option value="<?= htmlspecialchars($pelanggan_item['id_pelanggan']) ?>" 
                                            <?= ($filter['pelanggan'] ?? '') == $pelanggan_item['id_pelanggan'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($pelanggan_item['nama_pelanggan']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="select-field">
                        <label for="status_pembayaran">Status</label>
                        <select id="status_pembayaran" name="status_pembayaran" class="select-input-compact">
                            <option value="">-- Semua --</option>
                            <option value="belum_bayar" <?= ($filter['status_pembayaran'] ?? '') == 'belum_bayar' ? 'selected' : '' ?>>Belum Bayar</option>
                            <option value="dp" <?= ($filter['status_pembayaran'] ?? '') == 'dp' ? 'selected' : '' ?>>DP</option>
                            <option value="lunas" <?= ($filter['status_pembayaran'] ?? '') == 'lunas' ? 'selected' : '' ?>>Lunas</option>
                        </select>
                    </div>
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="btn-filter">Filter</button>
                    <a href="<?= base_url('transaksikeluar') ?>" class="btn-reset-compact">Reset</a>
                    <a href="<?= base_url('transaksikeluar/pdf') ?>?<?= http_build_query([
                        'tanggal_awal' => $filter['tanggal_awal'] ?? '',
                        'tanggal_akhir' => $filter['tanggal_akhir'] ?? '',
                        'pelanggan' => $filter['pelanggan'] ?? '',
                        'status_pembayaran' => $filter['status_pembayaran'] ?? ''
                    ]) ?>" 
                    class="btn-cetak-compact" 
                    target="_blank">
                        Cetak
                    </a>
                </div>
            </div>
        </form>
    </div>
    </div>
    <!-- Indikator Filter Aktif -->
    <?php if (!empty($filter['tanggal_awal']) || !empty($filter['tanggal_akhir']) || !empty($filter['pelanggan']) || !empty($filter['status_pembayaran'])): ?>
        <div class="filter-indicator-compact">
            <span class="filter-text">
                📅 Filter aktif: 
                <?php if (!empty($filter['tanggal_awal']) && !empty($filter['tanggal_akhir'])): ?>
                    <?= date('d/m/Y', strtotime($filter['tanggal_awal'])) ?> - <?= date('d/m/Y', strtotime($filter['tanggal_akhir'])) ?>
                <?php elseif (!empty($filter['tanggal_awal'])): ?>
                    dari <?= date('d/m/Y', strtotime($filter['tanggal_awal'])) ?>
                <?php elseif (!empty($filter['tanggal_akhir'])): ?>
                    sampai <?= date('d/m/Y', strtotime($filter['tanggal_akhir'])) ?>
                <?php endif; ?>
                
                <?php if (!empty($filter['pelanggan'])): ?>
                    <?php
                    $nama_pelanggan = '';
                    foreach ($pelanggan_list as $p) {
                        if ($p['id_pelanggan'] == $filter['pelanggan']) {
                            $nama_pelanggan = $p['nama_pelanggan'];
                            break;
                        }
                    }
                    ?>
                    | 👤 Pelanggan: <?= htmlspecialchars($nama_pelanggan) ?>
                <?php endif; ?>
                
                <?php if (!empty($filter['status_pembayaran'])): ?>
                    | 💳 Status: <?= ucfirst(str_replace('_', ' ', $filter['status_pembayaran'])) ?>
                <?php endif; ?>
            </span>
        </div>
    <?php endif; ?>

    <!-- Tabel -->
    <div class="table-container">
        <table class="transaksi-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="12%">ID Transaksi</th>
                    <th width="10%">Tanggal</th>
                    <th width="20%">Pelanggan</th>
                    <th width="12%">Tujuan Keluar</th>
                    <th width="8%">Total Item</th>
                    <th width="12%">Status</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($transaksi_keluar)): ?>
                    <?php foreach ($transaksi_keluar as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($item['id_transaksi_keluar'] ?? '-') ?></td>
                            <td>
                                <?php if (!empty($item['tanggal_transaksi'])): ?>
                                    <?= date('d/m/Y', strtotime($item['tanggal_transaksi'])) ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($item['nama_pelanggan'] ?? '-') ?></td>
                            <td>
                                <?php 
                                $tujuan = $item['tujuan_keluar'] ?? '-';
                                echo htmlspecialchars(ucfirst($tujuan));
                                ?>
                            </td>
                             <td><?= htmlspecialchars($item['total_item'] ?? '0') ?></td>
                            <td>
                                <?php 
                                $total_nilai = $item['total_nilai'] ?? 0;
                                $total_terbayar = $item['total_terbayar'] ?? 0;
                                $total_sisa = $item['total_sisa'] ?? 0;
                                
                                $statusText = '';
                                $statusClass = '';
                                
                                if ($total_sisa <= 0 && $total_terbayar > 0) {
                                    $statusText = 'Lunas';
                                    $statusClass = 'status-lunas';
                                } elseif ($total_terbayar > 0 && $total_sisa > 0) {
                                    $statusText = 'DP';
                                    $statusClass = 'status-dp';
                                } else {
                                    $statusText = 'Belum Bayar';
                                    $statusClass = 'status-belum-bayar';
                                }
                                ?>
                                <span class="<?= $statusClass ?>"><?= $statusText ?></span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="<?= base_url('transaksikeluar/show/' . $item['id_transaksi_keluar']) ?>"
                                       class="action-btn detail-btn"
                                       title="Detail">👁️</a>
                                    <a href="<?= base_url('transaksikeluar/edit/' . $item['id_transaksi_keluar']) ?>"
                                       class="action-btn edit-btn"
                                       title="Edit">✏️</a>
                                    <a href="<?= base_url('transaksikeluar/delete/' . $item['id_transaksi_keluar']) ?>"
                                       class="action-btn delete-btn"
                                       title="Hapus"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">🗑️</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="no-data">
                            <div class="no-data-content">
                                <strong>
                                    <?php if (!empty($filter['tanggal_awal']) || !empty($filter['tanggal_akhir']) || !empty($filter['pelanggan']) || !empty($filter['status_pembayaran'])): ?>
                                        Tidak Ada Data Sesuai Filter
                                    <?php else: ?>
                                        Belum Ada Data
                                    <?php endif; ?>
                                </strong><br>
                                <?php if (empty($filter['tanggal_awal']) && empty($filter['tanggal_akhir']) && empty($filter['pelanggan']) && empty($filter['status_pembayaran'])): ?>
                                    Silakan tambahkan data transaksi keluar terlebih dahulu
                                <?php else: ?>
                                    Coba ubah filter atau <a href="<?= base_url('transaksikeluar') ?>">reset filter</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<style>

.transaksi-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}

.transaksi-table th,
.transaksi-table td {
    padding: 12px 8px;
    text-align: center;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.transaksi-table th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #495057;
    border-bottom: 2px solid #dee2e6;
    position: sticky;
    top: 0;
    z-index: 10;
}

.transaksi-table tbody tr:hover {
    background-color: #f8f9fa;
    transition: background-color 0.2s ease;
}

.transaksi-table tbody tr:last-child td {
    border-bottom: none;
}

/* Text Alignment */
.text-right {
    text-align: center !important;
}

.text-center {
    text-align: center !important;
}

/* Status Badge Styles */
.status-lunas {
    background: #28a745;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.status-dp {
    background: #ffc107;
    color: #212529;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.status-belum-bayar {
    background: #dc3545;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 5px;
    justify-content: center;
}

.action-btn {
    display: inline-block;
    padding: 6px 8px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.2s ease;
    border: 1px solid transparent;
}

.action-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.detail-btn:hover {
    background-color: #e3f2fd;
    border-color: #2196f3;
}

.edit-btn:hover {
    background-color: #fff3e0;
    border-color: #ff9800;
}

.delete-btn:hover {
    background-color: #ffebee;
    border-color: #f44336;
}

/* No Data Styles */
.no-data {
    text-align: center !important;
    padding: 40px 20px !important;
}

.no-data-content {
    color: #6c757d;
    line-height: 1.6;
}

.no-data-content a {
    color: #007bff;
    text-decoration: none;
}

.no-data-content a:hover {
    text-decoration: underline;
}

/* Select Input Styles */
.select-inputs {
    display: flex;
    gap: 10px;
}

.select-field {
    display: flex;
    flex-direction: column;
    min-width: 140px;
}

.select-field label {
    font-size: 12px;
    font-weight: 600;
    color: #666;
    margin-bottom: 4px;
}

.select-input-compact {
    padding: 6px 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 13px;
    background: white;
    min-width: 140px;
}

.select-input-compact:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
}

/* Table Container */
.table-container {
    overflow-x: auto;
    margin-top: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Responsive Design */
@media (max-width: 1200px) {
    .transaksi-table {
        font-size: 13px;
    }
    
    .transaksi-table th,
    .transaksi-table td {
        padding: 8px 6px;
    }
}

@media (max-width: 768px) {
    .filter-row {
        flex-direction: column;
        gap: 15px;
    }
    
    .select-inputs {
        flex-direction: column;
        gap: 10px;
    }
    
    .select-input-compact {
        min-width: 100%;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 2px;
    }
    
    .transaksi-table {
        font-size: 12px;
    }
}

/* Print Styles */
@media print {
    .filter-wrapper,
    .filter-actions,
    .action-buttons {
        display: none !important;
    }
    
    .transaksi-table {
        box-shadow: none;
    }
}
</style>

<script src="/js/beras.js"></script>
<?= $this->endSection() ?>