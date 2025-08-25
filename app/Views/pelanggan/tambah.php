<?= $this->extend('template/main') ?>
<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/beras.css') ?>">

<div class="main-content">
    <h2>TAMBAH PELANGGAN</h2>
    <form action="/pelanggan/save" method="post">
        <?= csrf_field() ?>
        <?php $validation = session()->get('validation'); ?>
        <div>
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" value="<?= old('nama_pelanggan') ?>" placeholder="Masukkan Nama Pelanggan" required>
            <?php if ($validation && $validation->hasError('nama_pelanggan')): ?>
                <small style="color:red;"><?= $validation->getError('nama_pelanggan') ?></small>
            <?php endif; ?>
        </div>

        <div>
            <label>Alamat</label>
            <input type="text" name="alamat" value="<?= old('alamat') ?>" placeholder="Masukkan Alamat" required>
            <?php if ($validation && $validation->hasError('alamat')): ?>
                <small style="color:red;"><?= $validation->getError('alamat') ?></small>
            <?php endif; ?>
        </div>

        <div>
            <label>No Telepon</label>
            <input type="text" name="no_telepon" value="<?= old('no_telepon') ?>" placeholder="Masukkan No Telepon" required>
            <?php if ($validation && $validation->hasError('no_telepon')): ?>
                <small style="color:red;"><?= $validation->getError('no_telepon') ?></small>
            <?php endif; ?>
        </div>

        <div>
            <label>Email</label>
            <input type="text" name="email" value="<?= old('email') ?>" placeholder="Masukkan Email" required>
            <?php if ($validation && $validation->hasError('email')): ?>
                <small style="color:red;"><?= $validation->getError('email') ?></small>
            <?php endif; ?>
        </div>

        <a href="/pelanggan" class="btn-kembali">Kembali</a>
        <button type="submit">Tambah</button>
    </form>
</div>
<?= $this->endSection() ?>