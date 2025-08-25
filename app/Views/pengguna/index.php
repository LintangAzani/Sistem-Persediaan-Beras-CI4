<?= $this->extend('template/main') ?>

<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/beras.css') ?>">
<div class="main-content">
    <div class="pengguna-header">
        <h2>DATA PENGGUNA</h2>
    </div>
    <a href="/pengguna/create" class="btn-primary">Tambah Pengguna</a>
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
                    <th>ID Pengguna</th>
                    <th>Foto</th>
                    <th>Username</th>
                    <th>Nama</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pengguna)): ?>
                    <?php foreach ($pengguna as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($item['id_pengguna']) ?></td>
                            <td style="text-align: center;">
                                <?php
                                // Logic untuk foto
                                $foto_path = '';
                                if (!empty($item['images'])) {
                                    // Cek apakah file ada di folder uploads
                                    if (file_exists(FCPATH . 'uploads/pengguna/' . $item['images'])) {
                                        $foto_path = base_url('uploads/pengguna/' . $item['images']);
                                    } else {
                                        $foto_path = base_url('assets/img/default.png');
                                    }
                                } else {
                                    $foto_path = base_url('assets/img/default.png');
                                }
                                ?>
                                <img src="<?= $foto_path ?>" 
                                     alt="Foto Pengguna" 
                                     style="width: 150px; height: 170px; object-fit: cover; border: 1px solid #ddd;"
                                     onerror="this.src='<?= base_url('assets/img/default.png') ?>'">
                            </td>
                            <td><?= htmlspecialchars($item['username']) ?></td>
                            <td><?= htmlspecialchars($item['nama_lengkap']) ?></td>
                            <td><?= ucfirst(htmlspecialchars($item['role'])) ?></td>
                            <td>
                                <?php if (isset($item['status'])): ?>
                                    <?= ucfirst(htmlspecialchars($item['status'])) ?>
                                <?php else: ?>
                                    Aktif
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('pengguna/edit/' . $item['id_pengguna']) ?>" 
                                   class="action-btn edit-btn" 
                                   title="Edit">✏️</a>
                                <a href="<?= base_url('pengguna/delete/' . $item['id_pengguna']) ?>" 
                                   class="action-btn delete-btn" 
                                  title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus <?= htmlspecialchars($item['nama_lengkap']) ?>?')">🗑️</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px;">
                            <strong>Belum Ada Data</strong><br>
                            Silakan tambahkan data pengguna terlebih dahulu
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="/js/beras.js"></script>
<?= $this->endSection() ?>