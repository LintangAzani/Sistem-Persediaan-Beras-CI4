<?= $this->extend('template/main') ?>
<?= $this->section('content') ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/beras.css') ?>">

<div class="main-content">
    <h2>TAMBAH PENGGUNA</h2>
    <form action="<?= base_url('pengguna/save') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php $validation = session()->get('validation'); ?>
        
        <div>
            <label>Username</label>
            <input type="text" name="username" value="<?= old('username') ?>" placeholder="Masukkan Username (minimal 3 karakter)" required>
            <?php if ($validation && $validation->hasError('username')): ?>
                <small style="color:red;"><?= $validation->getError('username') ?></small>
            <?php endif; ?>
        </div>

       <div>
    <div>
    <div>
        <label>Password</label>
            <div class="password-container">
            <input type="text" id="passwordInput" name="password" placeholder="Masukkan Password (minimal 6 karakter)" required>
            <span class="password-toggle" onclick="togglePassword('passwordInput', 'eyeClosed1', 'eyeOpen1')">
                <i id="eyeClosed1" class="fa-regular fa-eye-slash"></i> <!-- Awal: password tersembunyi -->
                <i id="eyeOpen1" class="fa-regular fa-eye hidden"></i>   <!-- Akan muncul saat terlihat -->
            </span>
            </div>
            <?php if ($validation && $validation->hasError('password')): ?>
                <small style="color:red;"><?= $validation->getError('password') ?></small>
            <?php endif; ?>
     </div>
        <div>
            <label>Nama</label>
            <input type="text" name="nama_lengkap" value="<?= old('nama_lengkap') ?>" placeholder="Masukkan Nama (minimal 3 karakter)" required>
            <?php if ($validation && $validation->hasError('nama_lengkap')): ?>
                <small style="color:red;"><?= $validation->getError('nama_lengkap') ?></small>
            <?php endif; ?>
        </div>

        <div>
            <label>Role</label>
            <select name="role" required>
                <option value="">Pilih Role</option>
                <option value="admin" <?= old('role') == 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="user" <?= old('role') == 'user' ? 'selected' : '' ?>>Staff</option>
            </select>
            <?php if ($validation && $validation->hasError('role')): ?>
                <small style="color:red;"><?= $validation->getError('role') ?></small>
            <?php endif; ?>
        </div>

        <div>
            <label>Foto Profil</label>
            <input type="file" name="image" accept="image/*">
            <?php if ($validation && $validation->hasError('image')): ?>
                <small style="color:red;"><?= $validation->getError('image') ?></small>
            <?php endif; ?>
        </div>

        <a href="<?= base_url('pengguna') ?>" class="btn-kembali">Kembali</a>
        <button type="submit">Tambah</button>
    </form>
</div>
<script src="/js/beras.js"></script>
<?= $this->endSection() ?>