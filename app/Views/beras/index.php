<?= $this->extend('template/main') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/beras.css') ?>">

<div class="main-content">
    <div class="beras-header">
        <h2>DATA BERAS</h2>
    </div>
    <a href="/beras/create" class="btn-primary">Tambah Beras</a>
    <link rel="stylesheet" href="<?= base_url('assets/css/getflashdata.css') ?>">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Beras</th>
                    <th>Nama Beras</th>
                    <th>Jenis Beras</th>
                    <th>Stok (Kg)</th>
                    <th>Harga Satuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($beras)): ?>
                    <?php $no = 1; foreach ($beras as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['id_beras'] ?></td>
                            <td><?= $row['nama_beras'] ?></td>
                            <td><?= $row['jenis_beras'] ?></td>
                            <td><?= $row['stok'] ?></td>
                            <td>Rp <?= number_format($row['harga_satuan'], 0, ',', '.') ?></td>
                            <td>
                                <a href="/beras/edit/<?= $row['id_beras'] ?>" class="action-btn edit-btn" title="Edit">✏️</a>
                                <a href="/beras/delete/<?= $row['id_beras'] ?>" class="action-btn delete-btn" onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus">🗑️</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #6c757d;">
                            <strong>Belum Ada Data</strong><br>
                            Silakan tambahkan data beras terlebih dahulu
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="/js/beras.js"></script>
<?= $this->endSection() ?>