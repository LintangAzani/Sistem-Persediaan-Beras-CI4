<?= $this->extend('template/main') ?>
<?= $this->section('content') ?>

<style>
/* Import font yang sama */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

.main-content {
    padding: 20px;
    padding-top: calc(20px + 60px) !important;
    background-color: #f5f5f5;
    min-height: calc(100vh - 60px);
    overflow-y: auto;
    flex-grow: 1;
}

.judul-transaksi {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 30px;
    font-size: 28px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-family: 'Poppins', sans-serif;
}

/* Detail Header Container */
.detail-header-container {
    background: #ffffff;
    padding: 30px;
    margin-bottom: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #e8ecf0;
    font-family: 'Poppins', sans-serif;
}

.detail-header-container h3 {
    margin-top: 0;
    margin-bottom: 25px;
    color: #2c3e50;
    font-size: 20px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
}

/* Detail Info Grid */
.detail-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.detail-info-item {
    display: flex;
    flex-direction: column;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.detail-info-label {
    font-weight: 500;
    margin-bottom: 8px;
    color: #34495e;
    font-size: 14px;
    font-family: 'Poppins', sans-serif;
}

.detail-info-value {
    font-size: 16px;
    font-weight: 600;
    color: #2c3e50;
    font-family: 'Poppins', sans-serif;
}

/* Status Badge */
.status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-family: 'Poppins', sans-serif;
}

.status-lunas {
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    color: white;
}

.status-dp {
    background: linear-gradient(135deg, #f39c12, #e67e22);
    color: white;
}

.status-belum-bayar {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
}

/* Ringkasan Pembayaran */
.ringkasan-pembayaran {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
}

.ringkasan-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.ringkasan-item {
    text-align: center;
    padding: 15px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    backdrop-filter: blur(10px);
}

.ringkasan-label {
    font-size: 14px;
    opacity: 0.9;
    margin-bottom: 8px;
    font-family: 'Poppins', sans-serif;
}

.ringkasan-value {
    font-size: 18px;
    font-weight: 700;
    font-family: 'Poppins', sans-serif;
}

/* Table Section */
.table-section {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #e8ecf0;
    margin-bottom: 25px;
    font-family: 'Poppins', sans-serif;
}

.table-section h3 {
    margin-top: 0;
    margin-bottom: 25px;
    color: #2c3e50;
    font-size: 20px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
}

.table-responsive {
    overflow-x: auto;
    border-radius: 10px;
    border: 1px solid #e1e8ed;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.table-transaksi {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
    background-color: #ffffff;
    font-family: 'Poppins', sans-serif;
}

.table-transaksi thead th {
    background: linear-gradient(135deg, #34495e, #2c3e50);
    color: white;
    padding: 16px 12px;
    text-align: center;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    border-bottom: 2px solid #e1e8ed;
    letter-spacing: 0.5px;
}

.table-transaksi tbody td {
    padding: 14px 12px;
    text-align: center;
    border-bottom: 1px solid #ecf0f1;
    vertical-align: middle;
    font-family: 'Poppins', sans-serif;
    color: #2c3e50;
}

.table-transaksi tbody tr:hover {
    background-color: #f8f9fa;
}

.table-transaksi tbody tr:nth-child(even) {
    background-color: #fafbfc;
}

.table-transaksi tbody tr:nth-child(even):hover {
    background-color: #f1f3f4;
}

/* Total Row Styling */
.total-row {
    background: linear-gradient(135deg, #ecf0f1, #d5dbdb) !important;
    font-weight: 600;
    border-top: 2px solid #34495e;
    font-family: 'Poppins', sans-serif;
}

.total-row:hover {
    background: linear-gradient(135deg, #ecf0f1, #d5dbdb) !important;
}

.total-row td {
    padding: 18px 12px;
    border-bottom: 2px solid #34495e;
    color: #2c3e50;
    font-size: 15px;
}

/* Text alignment */
.text-left {
    text-align: left !important;
}

.text-center {
    text-align: center;
}

.text-right {
    text-align: right !important;
}

/* Button Styles */
.btn-kembali {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: all 0.3s ease;
    min-width: 140px;
    letter-spacing: 0.5px;
    background: linear-gradient(135deg, #95a5a6, #7f8c8d);
    color: white;
    margin-right: 10px;
}

.btn-kembali:hover {
    background: linear-gradient(135deg, #7f8c8d, #6c7b7d);
    transform: translateY(-2px);
    text-decoration: none;
    color: white;
}

.btn-bayar {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: all 0.3s ease;
    min-width: 140px;
    letter-spacing: 0.5px;
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    color: white;
}

.btn-bayar:hover {
    background: linear-gradient(135deg, #2ecc71, #27ae60);
    transform: translateY(-2px);
    text-decoration: none;
    color: white;
}

/* Action Section */
.action-section {
    text-align: center;
    margin-top: 25px;
}

/* Payment Info */
.payment-info {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 4px solid #3498db;
    margin-bottom: 20px;
}

.payment-progress {
    background: #e9ecef;
    border-radius: 10px;
    overflow: hidden;
    height: 8px;
    margin-top: 10px;
}

.payment-bar {
    height: 100%;
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    transition: width 0.3s ease;
}

/* No Data Styling */
.no-data-row td {
    padding: 40px 20px;
    text-align: center;
    color: #6c757d;
    font-style: italic;
    background: #f8f9fa;
}

/* Responsive Design */
@media (max-width: 768px) {
    .main-content {
        padding: 15px;
    }
    
    .detail-info-grid,
    .ringkasan-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .table-responsive {
        font-size: 12px;
    }
    
    .btn-kembali,
    .btn-bayar {
        padding: 10px 16px;
        font-size: 13px;
        min-width: 120px;
        width: 100%;
        margin-bottom: 10px;
        margin-right: 0;
    }
}

@media (max-width: 480px) {
    .main-content {
        padding: 10px;
    }
    
    .detail-header-container,
    .table-section {
        padding: 20px;
    }
    
    .judul-transaksi {
        font-size: 22px;
        margin-bottom: 20px;
    }
    
    .table-transaksi thead th,
    .table-transaksi tbody td {
        padding: 10px 8px;
        font-size: 12px;
    }
}

/* Custom scrollbar untuk table */
.table-responsive::-webkit-scrollbar {
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>

<div class="main-content">
    <h1 class="judul-transaksi">Detail Transaksi Keluar</h1>
    
    <!-- Detail Transaksi -->
    <div class="detail-header-container">
        <h3>Informasi Transaksi</h3>
        
        <!-- Info Header -->
        <div class="detail-info-grid">
            <div class="detail-info-item">
                <div class="detail-info-label">ID Transaksi</div>
                <div class="detail-info-value"><?= $transaksi['id_transaksi_keluar'] ?? '-' ?></div>
            </div>
            <div class="detail-info-item">
                <div class="detail-info-label">Tanggal Transaksi</div>
                <div class="detail-info-value">
                    <?= !empty($transaksi['tanggal_transaksi']) ? date('d/m/Y', strtotime($transaksi['tanggal_transaksi'])) : '-' ?>
                </div>
            </div>
            <div class="detail-info-item">
                <div class="detail-info-label">Pelanggan</div>
                <div class="detail-info-value"><?= $transaksi['nama_pelanggan'] ?? '-' ?></div>
            </div>
            <div class="detail-info-item">
                <div class="detail-info-label">Total Item</div>
                <div class="detail-info-value"><?= count($detail_items) ?> Item</div>
            </div>
            <div class="detail-info-item">
                <div class="detail-info-label">Status Pembayaran</div>
                <div class="detail-info-value">
                    <?php
                    $statusClass = 'status-belum-bayar';
                    $statusText = 'Belum Bayar';
                    
                    if (isset($ringkasan['status_pembayaran'])) {
                        switch ($ringkasan['status_pembayaran']) {
                            case 'lunas':
                                $statusClass = 'status-lunas';
                                $statusText = 'Lunas';
                                break;
                            case 'dp':
                                $statusClass = 'status-dp';
                                $statusText = 'DP/Sebagian';
                                break;
                        }
                    }
                    ?>
                    <span class="status-badge <?= $statusClass ?>"><?= $statusText ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Ringkasan Pembayaran -->
    <?php if (!empty($ringkasan)): ?>
    <div class="ringkasan-pembayaran">
        <h3 style="color: white; margin-bottom: 20px;">Ringkasan Pembayaran</h3>
        <div class="ringkasan-grid">
            <div class="ringkasan-item">
                <div class="ringkasan-label">Total Harga</div>
                <div class="ringkasan-value">Rp <?= number_format($ringkasan['total_harga'] ?? 0, 0, ',', '.') ?></div>
            </div>
            <div class="ringkasan-item">
                <div class="ringkasan-label">Sudah Dibayar</div>
                <div class="ringkasan-value">Rp <?= number_format($ringkasan['total_terbayar'] ?? 0, 0, ',', '.') ?></div>
            </div>
            <div class="ringkasan-item">
                <div class="ringkasan-label">Sisa Pembayaran</div>
                <div class="ringkasan-value">Rp <?= number_format($ringkasan['total_sisa'] ?? 0, 0, ',', '.') ?></div>
            </div>
            <div class="ringkasan-item">
                <div class="ringkasan-label">Total Quantity</div>
                <div class="ringkasan-value"><?= number_format($ringkasan['total_quantity'] ?? 0, 0, ',', '.') ?> kg</div>
            </div>
        </div>
        
        <!-- Progress Bar Pembayaran -->
        <?php 
        $persentasePembayaran = 0;
        if (!empty($ringkasan['total_harga']) && $ringkasan['total_harga'] > 0) {
            $persentasePembayaran = ($ringkasan['total_terbayar'] / $ringkasan['total_harga']) * 100;
        }
        ?>
        <div class="payment-info">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 600; color: #2c3e50;">Progress Pembayaran</span>
                <span style="font-weight: 600; color: #2c3e50;"><?= number_format($persentasePembayaran, 1) ?>%</span>
            </div>
            <div class="payment-progress">
                <div class="payment-bar" style="width: <?= $persentasePembayaran ?>%"></div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tabel Detail Items -->
    <div class="table-section">
        <h3>Detail Item Transaksi</h3>
        
        <div class="table-responsive">
            <table class="table-transaksi">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Beras</th>
                        <th>Jenis</th>
                        <th>Jumlah (kg)</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                        <th>Dibayar</th>
                        <th>Sisa</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($detail_items)): ?>
                        <?php 
                        $total_keseluruhan = 0;
                        $total_terbayar = 0;
                        $total_sisa = 0;
                        foreach ($detail_items as $index => $item): 
                            $jumlah = $item['jumlah'] ?? 0;
                            $harga = $item['harga_satuan'] ?? 0;
                            $subtotal = $item['subtotal'] ?? ($jumlah * $harga);
                            $dibayar = $item['jumlah_terbayar'] ?? 0;
                            $sisa = $item['sisa_pembayaran'] ?? ($subtotal - $dibayar);
                            
                            $total_keseluruhan += $subtotal;
                            $total_terbayar += $dibayar;
                            $total_sisa += $sisa;
                            
                            // Status badge
                            $statusPembayaran = $item['status_pembayaran'] ?? 'belum_bayar';
                            $statusClass = 'status-belum-bayar';
                            $statusText = 'Belum Bayar';
                            
                            switch ($statusPembayaran) {
                                case 'lunas':
                                    $statusClass = 'status-lunas';
                                    $statusText = 'Lunas';
                                    break;
                                case 'dp':
                                    $statusClass = 'status-dp';
                                    $statusText = 'DP';
                                    break;
                            }
                        ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td class="text-left"><?= $item['nama_beras'] ?? '-' ?></td>
                                <td><?= $item['jenis_beras'] ?? '-' ?></td>
                                <td><?= number_format($jumlah, 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($harga, 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($dibayar, 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($sisa, 0, ',', '.') ?></td>
                                <td>
                                    <span class="status-badge <?= $statusClass ?>"><?= $statusText ?></span>
                                </td>
                                <td class="text-left"><?= $item['keterangan'] ?? '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <!-- Total Row -->
                        <tr class="total-row">
                            <td colspan="5" class="text-left">
                                <strong>TOTAL KESELURUHAN:</strong>
                            </td>
                            <td class="text-right">
                                <strong>Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?></strong>
                            </td>
                            <td class="text-right">
                                <strong>Rp <?= number_format($total_terbayar, 0, ',', '.') ?></strong>
                            </td>
                            <td class="text-right">
                                <strong>Rp <?= number_format($total_sisa, 0, ',', '.') ?></strong>
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    <?php else: ?>
                        <tr class="no-data-row">
                            <td colspan="10">
                                <strong>Tidak Ada Detail Item</strong><br>
                                Belum ada item yang tercatat dalam transaksi ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-section">
        <a href="<?= base_url('transaksikeluar') ?>" class="btn-kembali">
             Kembali ke Daftar
        </a>
        
        <?php if (!empty($ringkasan) && $ringkasan['total_sisa'] > 0): ?>
        <a href="<?= base_url('transaksikeluar/pembayaran/' . ($transaksi['id_transaksi_keluar'] ?? '')) ?>" class="btn-bayar">
            💳 Proses Pembayaran
        </a>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Simple hover effect untuk rows
    const tableRows = document.querySelectorAll('.table-transaksi tbody tr:not(.total-row):not(.no-data-row)');
    
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.01)';
            this.style.transition = 'all 0.2s ease';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });

    // Animation untuk progress bar
    const progressBar = document.querySelector('.payment-bar');
    if (progressBar) {
        const targetWidth = progressBar.style.width;
        progressBar.style.width = '0%';
        
        setTimeout(() => {
            progressBar.style.width = targetWidth;
        }, 500);
    }

    console.log('Detail Transaksi Keluar loaded successfully!');
});
</script>

<?= $this->endSection() ?>