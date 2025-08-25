<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi Masuk</title>
    <style>
        body { 
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            padding: 20px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
         .logo {
            max-height: 100px;
            max-width: 100px;
            height: auto;
            width: auto;
        }
        table { 
            width: 100%; 
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 12px;
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 8px;
            text-align: left;
        }
        th { 
            background-color: #f2f2f2; 
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .periode {
            font-size: 16px;
            margin-top: 5px;
            font-weight: bold;
        }
        .total-row {
            font-weight: bold;
            background-color: #f2f2f2;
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
                echo '<img src="data:' . $logoMime . ';base64,' . $logoData . '" class="logo" alt="Logo Perusahaan">';
            } else {
                echo '<div class="company-name">NAMA PERUSAHAAN ANDA</div>';
            }
        ?>
        <h2>LAPORAN TRANSAKSI MASUK</h2>
        
        <div class="periode">
            <?php if ($filter_aktif): ?>
                Periode: <?= $periode['awal'] ? date('d M Y', strtotime($periode['awal'])) : 'Awal' ?> 
                s/d <?= $periode['akhir'] ? date('d M Y', strtotime($periode['akhir'])) : 'Akhir' ?>
            <?php else: ?>
                SEMUA TRANSAKSI MASUK
            <?php endif; ?>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Tanggal</th>
                <th>Pemasok</th>
                <th>Nama Beras</th>
                <th class="text-center">Jumlah (kg)</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($transaksimasuk)): ?>
                <?php 
                $no = 1;
                $totalJumlah = 0;
                $totalSubtotal = 0;
                foreach ($transaksimasuk as $trx): 
                    $totalJumlah += $trx['jumlah'];
                    $totalSubtotal += $trx['subtotal'];
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= date('d/m/Y', strtotime($trx['tanggal_transaksi'] ?? date('Y-m-d'))) ?></td>
                    <td><?= $trx['nama_pemasok'] ?? '-' ?></td>
                    <td><?= $trx['nama_beras'] ?? 'Tidak ada data' ?></td>
                    <td class="text-center"><?= number_format($trx['jumlah'] ?? 0, 0, ',', '.') ?></td>
                    <td class="text-right">Rp <?= number_format($trx['harga_satuan'] ?? 0, 0, ',', '.') ?></td>
                    <td class="text-right">Rp <?= number_format($trx['subtotal'] ?? 0, 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="4" class="text-right">TOTAL</td>
                    <td class="text-center"><?= number_format($totalJumlah, 0, ',', '.') ?></td>
                    <td></td>
                    <td class="text-right">Rp <?= number_format($totalSubtotal, 0, ',', '.') ?></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data transaksi</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Catatan Kaki -->
    <div style="margin-top: 30px; text-align: right; font-style: italic; font-size: 10px;">
        Dicetak pada: <?= date('d/m/Y H:i:s') ?>
    </div>
</body>
</html>