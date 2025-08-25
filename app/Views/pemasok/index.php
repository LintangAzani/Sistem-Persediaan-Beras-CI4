<?= $this->extend('template/main') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/beras.css') ?>">
<div class="main-content">
    <div class="pemasok-header">
        <h2>DATA PEMASOK</h2>
    </div>
    <a href="/pemasok/create" class="btn-primary">Tambah Pemasok</a>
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
                    <th>ID Pemasok</th>
                    <th>Nama Pemasok</th>
                    <th>Alamat</th>
                    <th>No Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pemasok)): ?>
                    <?php foreach ($pemasok as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($item['id_pemasok']) ?></td>
                            <td><?= htmlspecialchars($item['nama_pemasok']) ?></td>
                            <td><?= !empty($item['alamat']) ? htmlspecialchars($item['alamat']) : '-' ?></td>
                            <td><?= !empty($item['no_telepon']) ? htmlspecialchars($item['no_telepon']) : '-' ?></td>
                            <td>
                                <a href="<?= base_url('pemasok/edit/' . $item['id_pemasok']) ?>" 
                                   class="action-btn edit-btn" 
                                   title="Edit">✏️</a>
                                <a href="<?= base_url('pemasok/delete/' . $item['id_pemasok']) ?>" 
                                   class="action-btn delete-btn" 
                                  title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus <?= htmlspecialchars($item['nama_pemasok']) ?>?')">🗑️</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px;">
                            <strong>Belum Ada Data</strong><br>
                            Silakan tambahkan data pemasok terlebih dahulu
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="/js/beras.js"></script>
<?= $this->endSection() ?>