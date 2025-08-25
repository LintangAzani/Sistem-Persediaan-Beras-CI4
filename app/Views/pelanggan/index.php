<?= $this->extend('template/main') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/beras.css') ?>">
<div class="main-content">
    <div class="pelanggan-header">
        <h2>DATA PELANGGAN</h2>
    </div>
    <a href="/pelanggan/create" class="btn-primary">Tambah Pelanggan</a>
    <link rel="stylesheet" href="<?= base_url('assets/css/getflashdata.css') ?>">
   <!-- Flash Messages -->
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
                    <th>ID Pelanggan</th>
                    <th>Nama Pelanggan</th>
                    <th>Alamat</th>
                    <th>No Telepon</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pelanggan)): ?>
                    <?php foreach ($pelanggan as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($item['id_pelanggan']) ?></td>
                            <td><?= htmlspecialchars($item['nama_pelanggan']) ?></td>
                            <td><?= !empty($item['alamat']) ? htmlspecialchars($item['alamat']) : '-' ?></td>
                            <td><?= !empty($item['no_telepon']) ? htmlspecialchars($item['no_telepon']) : '-' ?></td>
                            <td><?= !empty($item['email']) ? htmlspecialchars($item['email']) : '-' ?></td>
                            <td>
                                <a href="<?= base_url('pelanggan/edit/' . $item['id_pelanggan']) ?>" 
                                   class="action-btn edit-btn" 
                                   title="Edit">✏️</a>
                                <a href="<?= base_url('pelanggan/delete/' . $item['id_pelanggan']) ?>" 
                                   class="action-btn delete-btn" 
                                  title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus <?= htmlspecialchars($item['nama_pelanggan']) ?>?')">🗑️</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px;">
                            <strong>Belum Ada Data</strong><br>
                            Silakan tambahkan data pelanggan terlebih dahulu
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="/js/beras.js"></script>
<?= $this->endSection() ?>