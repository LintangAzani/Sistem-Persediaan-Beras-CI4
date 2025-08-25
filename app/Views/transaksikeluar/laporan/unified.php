<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?></title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .logo {
            max-height: 80px;
            max-width: 80px;
        }
        .company-name {
            font-size: 16px;
            font-weight: bold;
        }
        .judul {
            font-size: 14px;
            font-weight: bold;
            margin: 5px 0;
        }
        .subjudul {
            font-size: 12px;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 11px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 5px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            font-weight: bold;
            background-color: #e8e8e8;
        }
        .summary-box {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 10px;
            margin: 10px 0;
            border-radius: 3px;
            font-size: 11px;
        }
        .summary-item {
            display: inline-block;
            margin-right: 15px;
        }
        .summary-label {
            font-weight: bold;
        }
        .status-lunas {
            background-color: #d4edda;
            color: #155724;
        }
        .status-dp {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-belum {
            background-color: #f8d7da;
            color: #721c24;
        }
        .footer {
            margin-top: 15px;
            text-align: right;
            font-style: italic;
            font-size: 10px;
        }
        .keterangan {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>
<body>
    <div class="header">
        <?php
            $logoPath = FCPATH . 'assets/img/logo.png';
            if (file_exists($logoPath)) {
                $logoData = base64_encode(file_get_contents($logoPath));
                $logoMime = mime_content_type($logoPath);
                echo '<img src="data:' . $logoMime . ';base64,' . $logoData . '" class="logo">';
            } else {
                echo '<div class="company-name">NAMA PERUSAHAAN ANDA</div>';
            }
        ?>
        <div class="judul"><?= $title ?></div>
        <?php if (!empty($subtitle)): ?>
            <div class="subjudul"><?= $subtitle ?></div>
        <?php endif; ?>
    </div>

    <!-- Ringkasan -->
    <div class="summary-box">
        <div class="summary-item">
            <span class="summary-label">Total Transaksi:</span>
            <?= number_format($ringkasan['total_transaksi'], 0, ',', '.') ?>
        </div>
        <div class="summary-item">
            <span class="summary-label">Total Nilai:</span>
            Rp <?= number_format($ringkasan['total_nilai'], 0, ',', '.') ?>
        </div>
        <div class="summary-item">
            <span class="summary-label">Total Terbayar:</span>
            Rp <?= number_format($ringkasan['total_terbayar'], 0, ',', '.') ?>
        </div>
        <div class="summary-item">
            <span class="summary-label">Total Sisa:</span>
            Rp <?= number_format($ringkasan['total_sisa'], 0, ',', '.') ?>
        </div>
        <?php if ($show_detail): ?>
            <div class="summary-item">
                <span class="summary-label">Total Kuantitas:</span>
                <?= number_format($ringkasan['total_qty'], 0, ',', '.') ?> kg
            </div>
            <div class="summary-item">
                <span class="summary-label">Total Produk:</span>
                <?= $ringkasan['total_produk'] ?? 0 ?> jenis
            </div>
        <?php endif; ?>
    </div>

    <!-- Tabel Utama -->
    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th class="text-center">Tanggal</th>
                <th>ID Transaksi</th>
                <?php if ($show_detail): ?>
                    <th>Produk (Jenis)</th>
                    <th class="text-center">Qty (kg)</th>
                    <th class="text-right">Harga/Kg</th>
                    <th class="keterangan">Keterangan</th>
                <?php endif; ?>
                <th>Pelanggan</th>
                <th class="text-right">Total</th>
                <th class="text-right">Terbayar</th>
                <th class="text-right">Sisa</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($transaksikeluar)): ?>
                <?php $no = 1; ?>
                <?php foreach ($transaksikeluar as $trx): ?>
                    <?php
                        $statusClass = '';
                        if ($trx['status_pembayaran'] == 'lunas') $statusClass = 'status-lunas';
                        elseif ($trx['status_pembayaran'] == 'dp') $statusClass = 'status-dp';
                        else $statusClass = 'status-belum';
                        
                        $hargaSatuan = $trx['total_quantity'] > 0 ? $trx['total_harga'] / $trx['total_quantity'] : 0;
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center"><?= date('d/m/Y', strtotime($trx['tanggal_transaksi'])) ?></td>
                        <td><?= $trx['id_transaksi_keluar'] ?></td>
                        <?php if ($show_detail): ?>
                            <td><?= $trx['produk'] ?? '-' ?></td>
                            <td class="text-center"><?= number_format($trx['total_quantity'], 0, ',', '.') ?></td>
                            <td class="text-right">Rp <?= number_format($hargaSatuan, 0, ',', '.') ?></td>
                            <td class="keterangan" title="<?= $trx['keterangan_produk'] ?? '' ?>">
                                <?= $trx['keterangan_produk'] ?? '-' ?>
                            </td>
                        <?php endif; ?>
                        <td><?= $trx['nama_pelanggan'] ?? '-' ?></td>
                        <td class="text-right">Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($trx['total_terbayar'], 0, ',', '.') ?></td>
                        <td class="text-right">Rp <?= number_format($trx['total_sisa'], 0, ',', '.') ?></td>
                        <td class="text-center <?= $statusClass ?>">
                            <?= ucfirst(str_replace('_', ' ', $trx['status_pembayaran'])) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                
                <!-- Total Row -->
                <tr class="total-row">
                    <td colspan="<?= $show_detail ? 4 : 3 ?>" class="text-center"><strong>TOTAL</strong></td>
                    <?php if ($show_detail): ?>
                        <td class="text-center"><strong><?= number_format($ringkasan['total_qty'], 0, ',', '.') ?></strong></td>
                        <td></td>
                        <td></td>
                    <?php endif; ?>
                    <td></td>
                    <td class="text-right"><strong>Rp <?= number_format($ringkasan['total_nilai'], 0, ',', '.') ?></strong></td>
                    <td class="text-right"><strong>Rp <?= number_format($ringkasan['total_terbayar'], 0, ',', '.') ?></strong></td>
                    <td class="text-right"><strong>Rp <?= number_format($ringkasan['total_sisa'], 0, ',', '.') ?></strong></td>
                    <td></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="<?= $show_detail ? 12 : 8 ?>" class="text-center">Tidak ada data transaksi</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: <?= $tanggal_cetak ?>
    </div>
</body>
</html>