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

/* Ringkasan Pembayaran */
.ringkasan-pembayaran {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    padding: 25px;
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

.payment-form-section {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    border: 1px solid #e8ecf0;
    margin-bottom: 25px;
    font-family: 'Poppins', sans-serif;
}

.payment-form-section h3 {
    margin-top: 0;
    margin-bottom: 25px;
    color: #2c3e50;
    font-size: 20px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    display: flex;
    align-items: center;
    gap: 10px;
}

.payment-form-section h3::before {
    content: '💳';
    font-size: 24px;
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

.text-left {
    text-align: left !important;
}

.text-center {
    text-align: center;
}

.text-right {
    text-align: right !important;
}

.payment-input {
    width: 100%;
    padding: 10px;
    border: 2px solid #e1e8ed;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    text-align: right;
    color: #2c3e50;
    background: #ffffff;
    transition: all 0.3s ease;
}

.payment-input:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    background: #f8f9fa;
}

.payment-input:hover {
    border-color: #bdc3c7;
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
    margin-right: 10px;
}

.btn-kembali:hover {
    background: linear-gradient(135deg, #7f8c8d, #6c7b7d);
    transform: translateY(-2px);
    text-decoration: none;
    color: white;
}

.btn-konfirmasi {
    padding: 15px 30px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    transition: all 0.3s ease;
    min-width: 200px;
    letter-spacing: 0.5px;
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    color: white;
    box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
}

.btn-konfirmasi:hover {
    background: linear-gradient(135deg, #2ecc71, #27ae60);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4);
    text-decoration: none;
    color: white;
}

.btn-konfirmasi:disabled {
    background: linear-gradient(135deg, #bdc3c7, #95a5a6);
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.action-section {
    text-align: center;
    margin-top: 25px;
}

.payment-notice {
    background: linear-gradient(135deg, #f39c12, #e67e22);
    color: white;
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
}

.payment-notice::before {
    content: '⚠️';
    font-size: 20px;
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
    
    .ringkasan-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .table-responsive {
        font-size: 12px;
    }
    
    .btn-kembali,
    .btn-konfirmasi {
        padding: 10px 16px;
        font-size: 13px;
        min-width: 120px;
        width: 100%;
        margin-bottom: 10px;
        margin-right: 0;
    }
    
    .payment-input {
        font-size: 12px;
        padding: 8px;
    }
}

@media (max-width: 480px) {
    .main-content {
        padding: 10px;
    }
    
    .detail-header-container,
    .payment-form-section {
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
    <h1 class="judul-transaksi">Proses Pembayaran - <?= $transaksi['no_transaksi'] ?? $transaksi['id_transaksi_keluar'] ?></h1>
    
    <!-- Ringkasan Pembayaran -->
    <div class="ringkasan-pembayaran">
        <h3 style="color: white; margin-bottom: 20px;">Ringkasan Pembayaran</h3>
        <div class="ringkasan-grid">
            <div class="ringkasan-item">
                <div class="ringkasan-label">Total Tagihan</div>
                <div class="ringkasan-value">Rp <?= number_format($ringkasan['total_harga'] ?? 0, 0, ',', '.') ?></div>
            </div>
            <div class="ringkasan-item">
                <div class="ringkasan-label">Total Terbayar</div>
                <div class="ringkasan-value">Rp <?= number_format($ringkasan['total_terbayar'] ?? 0, 0, ',', '.') ?></div>
            </div>
            <div class="ringkasan-item">
                <div class="ringkasan-label">Sisa Pembayaran</div>
                <div class="ringkasan-value">Rp <?= number_format($ringkasan['total_sisa'] ?? 0, 0, ',', '.') ?></div>
            </div>
            <div class="ringkasan-item">
                <div class="ringkasan-label">Status</div>
                <div class="ringkasan-value">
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

    <form id="paymentForm" action="<?= base_url("transaksikeluar/proses_pembayaran/{$transaksi['id_transaksi_keluar']}") ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="payment-items-card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-list-ul"></i>
                    Item yang Belum Lunas
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($items)): ?>
                    <div class="items-grid">
                        <?php foreach ($items as $item): ?>
                        <div class="payment-item">
                            <div class="item-header">
                                <h6 class="item-name"><?= esc($item['nama_beras']) ?></h6>
                                <span class="item-type"><?= esc($item['jenis_beras']) ?></span>
                            </div>
                            <div class="item-details">
                                <div class="detail-row">
                                    <span class="detail-label">Subtotal:</span>
                                    <span class="detail-value">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Terbayar:</span>
                                    <span class="detail-value text-success">Rp <?= number_format($item['jumlah_terbayar'], 0, ',', '.') ?></span>
                                </div>
                                <div class="detail-row highlight">
                                    <span class="detail-label">Sisa:</span>
                                    <span class="detail-value remaining">Rp <?= number_format($item['sisa_pembayaran'], 0, ',', '.') ?></span>
                                </div>
                            </div>
                            <div class="payment-input-group">
                                <label class="payment-label">Jumlah Bayar:</label>
                                <div class="input-wrapper">
                                    <span class="currency-symbol">Rp</span>
                                    <input type="number" 
                                        name="item[<?= $item['id_detail_keluar'] ?>]" 
                                        class="payment-input" 
                                        min="0" 
                                        max="<?= $item['sisa_pembayaran'] ?>" 
                                        value="<?= $item['sisa_pembayaran'] ?>"
                                        data-max="<?= $item['sisa_pembayaran'] ?>"
                                        data-subtotal="<?= $item['subtotal'] ?>"
                                        data-item-name="<?= esc($item['nama_beras']) ?>"
                                        onfocus="this.oldValue = this.value"
                                        onchange="validatePayment(this)"
                                        required>
                                </div>
                                <div class="quick-actions">
                                    <button type="button" class="quick-btn" onclick="setPaymentAmount(this, 'full')">
                                        <i class="fas fa-check-circle"></i> Lunas
                                    </button>
                                    <button type="button" class="quick-btn" onclick="setPaymentAmount(this, 'half')">
                                        <i class="fas fa-divide"></i> 50%
                                    </button>
                                    <button type="button" class="quick-btn" onclick="setPaymentAmount(this, 'clear')">
                                        <i class="fas fa-times"></i> Kosong
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-check-circle"></i>
                        <h4>Semua Item Sudah Lunas</h4>
                        <p>Tidak ada item yang perlu dibayar</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-section">
            <a href="<?= base_url('transaksikeluar/show/'.$transaksi['id_transaksi_keluar']) ?>" class="btn-kembali">
                Kembali
            </a>
            <?php if (!empty($items)): ?>
                <button type="submit" class="btn-konfirmasi" id="submitBtn">
                    Konfirmasi Pembayaran
                </button>
            <?php endif; ?>
        </div>
    </form>
</div>
<style>
* {
    box-sizing: border-box;
}

.payment-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

.payment-header {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    text-align: center;
}

.payment-title {
    color: #2d3748;
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
}

.payment-title i {
    color: #667eea;
}

.transaction-id {
    display: inline-block;
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 1.1rem;
}

.payment-summary-card,
.payment-items-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    margin-bottom: 30px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.payment-summary-card:hover,
.payment-items-card:hover {
    transform: translateY(-5px);
}

.card-header {
    color: black;
    padding: 20px 30px;
    border-bottom: none;
}

.card-title {
    margin: 0;
    font-size: 1.4rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-body {
    padding: 30px;
}


.summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.summary-item {
    background: #f8fafc;
    padding: 20px;
    border-radius: 15px;
    border-left: 5px solid #e2e8f0;
    transition: all 0.3s ease;
}

.summary-item:hover {
    transform: translateX(5px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.summary-item.highlight {
    background: linear-gradient(135deg, #ffeaa7, #fdcb6e);
    border-left-color: #e17055;
}

.summary-label {
    font-size: 0.9rem;
    color: #64748b;
    margin-bottom: 8px;
    font-weight: 500;
}

.summary-value {
    font-size: 1.4rem;
    font-weight: 700;
    color: #2d3748;
}

.summary-value.remaining {
    color: #e53e3e;
}


.status-badge {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
    text-align: center;
}

.status-paid {
    background: #c6f6d5;
    color: #22543d;
}

.status-pending {
    background: #fef5e7;
    color: #c05621;
}

.items-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 25px;
}

.payment-item {
    background: #f8fafc;
    border-radius: 15px;
    padding: 25px;
    border: 2px solid transparent;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.payment-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
}

.payment-item:hover {
    border-color: #667eea;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.item-header {
    margin-bottom: 20px;
}

.item-name {
    font-size: 1.3rem;
    font-weight: 700;
    color: #2d3748;
    margin: 0 0 5px 0;
}

.item-type {
    background: #e2e8f0;
    color: #4a5568;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
}

.item-details {
    margin-bottom: 20px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
    padding: 8px 0;
}

.detail-row.highlight {
    background: rgba(255, 193, 7, 0.1);
    border-radius: 8px;
    padding: 12px;
    margin: 12px 0;
}

.detail-label {
    font-weight: 600;
    color: #4a5568;
}

.detail-value {
    font-weight: 700;
    color: #2d3748;
}

.detail-value.remaining {
    color: #e53e3e;
}


.payment-input-group {
    margin-top: 20px;
}

.payment-label {
    display: block;
    margin-bottom: 10px;
    font-weight: 600;
    color: #4a5568;
}

.input-wrapper {
    position: relative;
    margin-bottom: 15px;
}

.currency-symbol {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
    font-weight: 600;
    z-index: 2;
}

.payment-input {
    width: 100%;
    padding: 15px 15px 15px 45px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    transition: all 0.3s ease;
    background: white;
}

.payment-input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}


.quick-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.quick-btn {
    background: #e2e8f0;
    border: none;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #4a5568;
}

.quick-btn:hover {
    background: #667eea;
    color: white;
    transform: translateY(-2px);
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #64748b;
}

.empty-state i {
    font-size: 4rem;
    color: #22c55e;
    margin-bottom: 20px;
}

.empty-state h4 {
    font-size: 1.5rem;
    margin-bottom: 10px;
    color: #2d3748;
}

.action-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 30px;
}

.btn {
    padding: 15px 30px;
    border: none;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #545b62;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.total-payment-display {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: rgba(255, 255, 255, 0.95);
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(10px);
    border: 2px solid #667eea;
    min-width: 200px;
    text-align: center;
    transition: all 0.3s ease;
}

.total-payment-display:hover {
    transform: scale(1.05);
}

.total-label {
    font-size: 0.9rem;
    color: #64748b;
    margin-bottom: 5px;
    font-weight: 500;
}

.total-amount {
    font-size: 1.5rem;
    font-weight: 700;
    color: #667eea;
}
@media (max-width: 768px) {
    .payment-container {
        padding: 15px;
    }
    
    .payment-title {
        font-size: 2rem;
        flex-direction: column;
        gap: 10px;
    }
    
    .items-grid {
        grid-template-columns: 1fr;
    }
    
    .summary-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .total-payment-display {
        position: relative;
        bottom: auto;
        right: auto;
        margin-top: 20px;
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.payment-item {
    animation: fadeInUp 0.6s ease-out;
}

.payment-item:nth-child(even) {
    animation-delay: 0.1s;
}

/* Utility Classes */
.text-success {
    color: #22c55e !important;
}

.text-warning {
    color: #f59e0b !important;
}

.text-danger {
    color: #ef4444 !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('paymentForm');
    const inputs = document.querySelectorAll('.payment-input');
    const totalDisplay = document.getElementById('totalAmount');
    const submitBtn = document.getElementById('submitBtn');
    
    // Initialize
    updateTotalPayment();
    
    // Add event listeners
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            updateTotalPayment();
            validatePayment(this);
        });
        
        input.addEventListener('change', function() {
            validatePayment(this);
            updateTotalPayment();
        });
        
        // Add animation on focus
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        let totalPayment = 0;
        let hasPayment = false;
        
        inputs.forEach(input => {
            const value = parseFloat(input.value) || 0;
            if (value > 0) {
                hasPayment = true;
                totalPayment += value;
            }
        });

        if (!hasPayment) {
            e.preventDefault();
            showNotification('Masukkan jumlah pembayaran untuk minimal 1 item', 'error');
            return;
        }

        // Show confirmation
        if (!confirm(`Konfirmasi pembayaran sebesar Rp ${totalPayment.toLocaleString('id-ID')}?`)) {
            e.preventDefault();
            return;
        }

        // Disable button and show loading
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        
        // Add loading animation
        submitBtn.style.opacity = '0.7';
    });
    
    function updateTotalPayment() {
        let total = 0;
        inputs.forEach(input => {
            const value = parseFloat(input.value) || 0;
            total += value;
        });
        
        totalDisplay.textContent = `Rp ${total.toLocaleString('id-ID')}`;
        totalDisplay.style.transform = 'scale(1.1)';
        setTimeout(() => {
            totalDisplay.style.transform = 'scale(1)';
        }, 200);
    }
});

function validatePayment(input) {
    const max = parseFloat(input.dataset.max);
    const subtotal = parseFloat(input.dataset.subtotal);
    const itemName = input.dataset.itemName;
    let value = parseFloat(input.value) || 0;
    input.classList.remove('error');
    
    if (value > max) {
        showNotification(`${itemName}: Sisa tagihan hanya Rp ${max.toLocaleString('id-ID')}`, 'error');
        input.value = input.oldValue || max;
        input.classList.add('error');
        return;
    }
    
    if (value > subtotal) {
        showNotification(`${itemName}: Total tagihan hanya Rp ${subtotal.toLocaleString('id-ID')}`, 'error');
        input.value = input.oldValue || subtotal;
        input.classList.add('error');
        return;
    }
    
    input.oldValue = value;

    if (value === max && value > 0) {
        input.classList.add('success');
        setTimeout(() => input.classList.remove('success'), 2000);
    }
}

function setPaymentAmount(button, type) {
    const paymentItem = button.closest('.payment-item');
    const input = paymentItem.querySelector('.payment-input');
    const max = parseFloat(input.dataset.max);
    
    switch(type) {
        case 'full':
            input.value = max;
            break;
        case 'half':
            input.value = Math.floor(max / 2);
            break;
        case 'clear':
            input.value = 0;
            break;
    }
    

    input.dispatchEvent(new Event('change'));
    button.style.transform = 'scale(0.95)';
    setTimeout(() => {
        button.style.transform = 'scale(1)';
    }, 150);
}

function showNotification(message, type = 'info') {
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas ${type === 'error' ? 'fa-exclamation-triangle' : 'fa-info-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
const notificationStyles = `
<style>
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    z-index: 1000;
    animation: slideInRight 0.3s ease-out;
    max-width: 300px;
}

.notification-error {
    background: #fee2e2;
    color: #dc2626;
    border-left: 4px solid #dc2626;
}

.notification-info {
    background: #dbeafe;
    color: #2563eb;
    border-left: 4px solid #2563eb;
}

.notification-content {
    display: flex;
    align-items: center;
    gap: 10px;
}

.payment-input.error {
    border-color: #dc2626;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
}

.payment-input.success {
    border-color: #22c55e;
    box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}
</style>
`;

document.head.insertAdjacentHTML('beforeend', notificationStyles);
</script>

<?= $this->endSection() ?>