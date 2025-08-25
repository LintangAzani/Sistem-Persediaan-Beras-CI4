<?= $this->extend('template/main') ?>
<?= $this->section('content') ?>

<style>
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


.text-left {
    text-align: left !important;
}

.text-center {
    text-align: center;
}

.text-right {
    text-align: right !important;
}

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
}

.btn-kembali:hover {
    background: linear-gradient(135deg, #7f8c8d, #6c7b7d);
    transform: translateY(-2px);
    text-decoration: none;
    color: white;
}

.action-section {
    text-align: center;
    margin-top: 25px;
}

.no-data-row td {
    padding: 40px 20px;
    text-align: center;
    color: #6c757d;
    font-style: italic;
    background: #f8f9fa;
}

@media (max-width: 768px) {
    .main-content {
        padding: 15px;
    }
    
    .detail-info-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .table-responsive {
        font-size: 12px;
    }
    
    .btn-kembali {
        padding: 10px 16px;
        font-size: 13px;
        min-width: 120px;
        width: 100%;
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
    <h1 class="judul-transaksi">Detail Transaksi Masuk</h1>
    
    <!-- Detail Transaksi -->
    <div class="table-section">
        <h3>Detail Transaksi Masuk</h3>
        
        <!-- Info Header -->
        <div class="detail-info-grid">
            <div class="detail-info-item">
                <div class="detail-info-label">ID Transaksi</div>
                <div class="detail-info-value"><?= $transaksi['id_transaksi_masuk'] ?? '-' ?></div>
            </div>
            <div class="detail-info-item">
                <div class="detail-info-label">Tanggal Transaksi</div>
                <div class="detail-info-value">
                    <?= !empty($transaksi['tanggal_transaksi']) ? date('d/m/Y', strtotime($transaksi['tanggal_transaksi'])) : '-' ?>
                </div>
            </div>
            <div class="detail-info-item">
                <div class="detail-info-label">Pemasok</div>
                <div class="detail-info-value"><?= $transaksi['nama_pemasok'] ?? '-' ?></div>
            </div>
            <div class="detail-info-item">
                <div class="detail-info-label">Total Item</div>
                <div class="detail-info-value"><?= count($detail_items) ?> Item</div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table-transaksi">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Beras</th>
                        <th>Jumlah Masuk (kg)</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($detail_items)): ?>
                        <?php 
                        $total_keseluruhan = 0;
                        foreach ($detail_items as $index => $item): 
                            $jumlah = $item['jumlah'] ?? 0;
                            $harga = $item['harga_satuan'] ?? 0;
                            $subtotal = $jumlah * $harga;
                            $total_keseluruhan += $subtotal;
                        ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= $item['nama_beras'] ?? '-' ?></td>
                                <td><?= number_format($jumlah, 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($harga, 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                <td><?= $item['keterangan'] ?? '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <!-- Total Row -->
                        <tr class="total-row">
                            <td colspan="4" class="text-left">
                                <strong>TOTAL KESELURUHAN:</strong>
                            </td>
                            <td class="text">
                                <strong>Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?></strong>
                            </td>
                            <td></td>
                        </tr>
                    <?php else: ?>
                        <tr class="no-data-row">
                            <td colspan="6">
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
        <a href="<?= base_url('transaksimasuk') ?>" class="btn-kembali">
            ← Kembali ke Daftar
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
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

    console.log('Detail Transaksi Masuk loaded successfully!');
});
</script>

<?= $this->endSection() ?>