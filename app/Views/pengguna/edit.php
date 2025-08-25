<?= $this->extend('template/main') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/beras.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/getflashdata.css') ?>">

<style>
    .password-toggle {
        position: absolute;
        right: 12px;
        top: 68%; /* Sesuaikan ke 50% dari tinggi parent */
        transform: translateY(-50%);
        cursor: pointer;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="main-content">
    <div class="pengguna-header">
        <h2>EDIT PENGGUNA</h2>
    </div>

    <div class="form-container">
        <form action="<?= base_url('pengguna/update/' . $id_pengguna) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <?php $validation = session()->get('validation'); // Hanya satu kali pengambilan objek validasi ?>
            
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text"
                       id="username"
                       name="username"
                       value="<?= old('username', $pengguna['username']) ?>"
                       class="form-control <?= ($validation && $validation->hasError('username')) ? 'is-invalid' : '' ?>"
                       required>
                <?php if ($validation && $validation->hasError('username')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('username') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group password-container">
                <label for="password">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                <input type="text"
                       id="password"
                       name="password"
                       class="form-control <?= ($validation && $validation->hasError('password')) ? 'is-invalid' : '' ?>"
                       placeholder="Masukkan password baru (minimal 6 karakter)">
                <span class="password-toggle" onclick="togglePassword('password', 'eyeClosedEdit', 'eyeOpenEdit')">
                    <i id="eyeClosedEdit" class="fa-regular fa-eye-slash eye-icon"></i>
                    <i id="eyeOpenEdit" class="fa-regular fa-eye eye-icon hidden"></i>
                </span>
                <?php if ($validation && $validation->hasError('password')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('password') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text"
                       id="nama_lengkap"
                       name="nama_lengkap"
                       value="<?= old('nama_lengkap', $pengguna['nama_lengkap']) ?>"
                       class="form-control <?= ($validation && $validation->hasError('nama_lengkap')) ? 'is-invalid' : '' ?>"
                       required>
                <?php if ($validation && $validation->hasError('nama_lengkap')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('nama_lengkap') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select id="role"
                        name="role"
                        class="form-control <?= ($validation && $validation->hasError('role')) ? 'is-invalid' : '' ?>"
                        required>
                    <option value="">Pilih Role</option>
                    <option value="admin" <?= old('role', $pengguna['role']) == 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="user" <?= old('role', $pengguna['role']) == 'user' ? 'selected' : '' ?>>User</option>
                </select>
                <?php if ($validation && $validation->hasError('role')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('role') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="image">Foto Profil</label>

                <div class="current-image" style="margin-bottom: 10px;">
                    <label>Foto Saat Ini:</label><br>
                    <?php
                    $foto_path = '';
                    if (!empty($pengguna['images'])) {
                        if (file_exists(FCPATH . 'uploads/pengguna/' . $pengguna['images'])) {
                            $foto_path = base_url('uploads/pengguna/' . $pengguna['images']);
                        } else {
                            $foto_path = base_url('assets/img/default.png');
                        }
                    } else {
                        $foto_path = base_url('assets/img/default.png');
                    }
                    ?>
                    <img src="<?= $foto_path ?>"
                         alt="Foto Pengguna Saat Ini"
                         style="width: 150px; height: 170px; object-fit: cover; border: 1px solid #ddd; border-radius: 4px;"
                         onerror="this.src='<?= base_url('assets/img/default.png') ?>'">
                </div>

                <input type="file"
                       id="image"
                       name="image"
                       accept="image/*"
                       class="form-control <?= ($validation && $validation->hasError('image')) ? 'is-invalid' : '' ?>">
                <?php if ($validation && $validation->hasError('image')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('image') ?>
                    </div>
                <?php endif; ?>
                <small class="form-text">Format: JPG, JPEG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</small>

                <div id="imagePreview" style="margin-top: 10px; display: none;">
                    <label>Preview Foto Baru:</label><br>
                    <img id="previewImg" src="" alt="Preview" style="width: 120px; height: 100px; object-fit: cover; border: 1px solid #ddd; border-radius: 4px;">
                </div>
            </div>

            <div class="form-actions">
                <a href="/pengguna" class="btn-kembali">Kembali</a>
                <button type="submit" class="btn-primary">Update </button>
            </div>
        </form>
    </div>
</div>
<script src="/js/beras.js"></script>
<?= $this->endSection() ?>