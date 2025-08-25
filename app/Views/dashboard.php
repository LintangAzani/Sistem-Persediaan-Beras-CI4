<?= $this->extend('template/main') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

<div class="container">
    <div class="dashboard-header">
        <h1>Dashboard</h1>
    </div>
    
    <!-- Stats Grid Utama -->
    <div class="stats-grid">
        <a href="<?= base_url('beras') ?>" class="stat-card">
            <div class="stat-icon">
                <img src="<?= base_url('assets/icon/beras.png') ?>" alt="Beras" width="32">
            </div>
            <div class="stat-content">
                <span class="stat-number"><?= $jumlah_beras ?></span>
                <span class="stat-label">Jumlah Beras</span>
            </div>
        </a>

        <a href="<?= base_url('pemasok') ?>" class="stat-card">
            <div class="stat-icon">
                <img src="<?= base_url('assets/icon/pemasok.png') ?>" alt="Pemasok" width="32">
            </div>
            <div class="stat-content">
                <span class="stat-number"><?= $jumlah_pemasok ?></span>
                <span class="stat-label">Jumlah Pemasok</span>
            </div>
        </a>
        
        <a href="<?= base_url('pelanggan') ?>" class="stat-card">
            <div class="stat-icon">
                <img src="<?= base_url('assets/icon/pelanggan.png') ?>" alt="Pelanggan" width="32">
            </div>
            <div class="stat-content">
                <span class="stat-number"><?= $jumlah_pelanggan ?></span>
                <span class="stat-label">Jumlah Pelanggan</span>
            </div>
        </a>

        <a href="<?= base_url('transaksimasuk') ?>" class="stat-card">
            <div class="stat-icon">
                <img src="<?= base_url('assets/icon/masuk.png') ?>" alt="Masuk" width="32">
            </div>
            <div class="stat-content">
                <span class="stat-number"><?= $transaksi_masuk ?></span>
                <span class="stat-label">Transaksi Masuk</span>
            </div>
        </a>

        <a href="<?= base_url('transaksikeluar') ?>" class="stat-card">
            <div class="stat-icon">
                <img src="<?= base_url('assets/icon/keluar.png') ?>" alt="Keluar" width="32">
            </div>
            <div class="stat-content">
                <span class="stat-number"><?= $transaksi_keluar ?></span>
                <span class="stat-label">Transaksi Keluar</span>
            </div>
        </a>
    </div>

    <!-- Alert Section untuk Stok Menipis -->
        <?php if(!empty($stok_menipis)): ?>
        <div class="alert-section">
            <div class="alert-header">
                <div class="alert-icon">🚨</div>
                <div class="alert-title">
                    <h3>Perhatian! Stok Menipis</h3>
                    <p><?= count($stok_menipis) ?> jenis beras memerlukan restok segera</p>
                </div>
            </div>
            
            <div class="alert-list">
                <?php foreach($stok_menipis as $beras): ?>
                    <div class="alert-item">
                        <div class="alert-item-content">
                            <strong><?= $beras['nama_beras'] ?></strong>
                            <span class="alert-details">
                                Sisa stok: <span class="danger-text"><?= $beras['stok'] ?></span> | 
                                Harga: Rp <?= number_format($beras['harga_satuan'], 0, ',', '.') ?>
                            </span>
                        </div>
                        <div class="alert-action">
                            <a href="<?= base_url('transaksimasuk') ?>" class="btn-action">Restok</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Charts Section -->
    <div class="charts-section">
        <div class="charts-grid">
            <!-- Chart Stok Beras -->
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-icon">📊</div>
                    <div class="chart-title">
                        <h3>Grafik Stok Beras</h3>
                        <p>Monitoring stok per jenis beras</p>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="stockChart"></canvas>
                </div>
            </div>

            <!-- Chart Status Stok -->
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-icon">🎯</div>
                    <div class="chart-title">
                        <h3>Status Stok</h3>
                        <p>Distribusi kondisi stok</p>
                    </div>
                </div>
                <div class="chart-container doughnut-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Chart Nilai Inventory -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-icon">💰</div>
                <div class="chart-title">
                    <h3>Nilai Inventory Beras</h3>
                    <p>Total nilai stok berdasarkan harga satuan</p>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="valueChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>

<script>
// Tunggu sampai Chart.js fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Check apakah Chart tersedia
    if (typeof Chart === 'undefined') {
        console.error('Chart.js tidak berhasil dimuat!');
        return;
    }

    // Debug data dulu
    console.log('Data Beras:', <?= json_encode($detail_beras) ?>);
    
    // Data untuk chart dari PHP
    const berasData = <?= json_encode($detail_beras) ?>;
    
    // Pastikan data tersedia
    if (!berasData || berasData.length === 0) {
        console.error('Data beras kosong!');
        return;
    }

    // Persiapan data untuk charts
    const labels = berasData.map(item => item.nama_beras);
    const stockData = berasData.map(item => parseInt(item.stok));
    const valueData = berasData.map(item => parseInt(item.stok) * parseInt(item.harga_satuan));

    // Colors yang konsisten dengan theme
    const primaryColor = '#1E7369';
    const secondaryColor = '#2a9d8f';
    const successColor = '#27AE60';
    const warningColor = '#F39C12';
    const dangerColor = '#E74C3C';

    // Chart 1: Stok Beras (Bar Chart)
    try {
        const stockChart = new Chart(document.getElementById('stockChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Stok (Kg)',
                    data: stockData,
                    backgroundColor: stockData.map(stock => 
                        stock <= 100 ? dangerColor : 
                        stock <= 500 ? warningColor : 
                        primaryColor
                    ),
                    borderColor: primaryColor,
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f0f0f0'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        console.log('Stock Chart berhasil dibuat');
    } catch (error) {
        console.error('Error membuat Stock Chart:', error);
    }

    // Chart 2: Status Stok (Doughnut Chart)
    try {
        const statusCounts = {
            aman: stockData.filter(stock => stock > 500).length,
            terbatas: stockData.filter(stock => stock > 100 && stock <= 500).length,
            menipis: stockData.filter(stock => stock <= 100).length
        };

        const statusChart = new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Stok Aman', 'Stok Terbatas', 'Stok Menipis'],
                datasets: [{
                    data: [statusCounts.aman, statusCounts.terbatas, statusCounts.menipis],
                    backgroundColor: [successColor, warningColor, dangerColor],
                    borderWidth: 3,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
        console.log('Status Chart berhasil dibuat');
    } catch (error) {
        console.error('Error membuat Status Chart:', error);
    }

    // Chart 3: Nilai Inventory (Horizontal Bar Chart)
    try {
        const valueChart = new Chart(document.getElementById('valueChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nilai Inventory (Rp)',
                    data: valueData,
                    backgroundColor: valueData.map((value, index) => {
                        const colors = [primaryColor, secondaryColor, '#27AE60', '#F39C12', '#E74C3C', '#9B59B6', '#34495E'];
                        return colors[index % colors.length];
                    }),
                    borderColor: primaryColor,
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                indexAxis: 'y', // Untuk horizontal bar
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.x.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: {
                            color: '#f0f0f0'
                        },
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000).toFixed(0) + 'K';
                                }
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        console.log('Value Chart berhasil dibuat');
    } catch (error) {
        console.error('Error membuat Value Chart:', error);
    }
});
</script>

<?= $this->endSection() ?>