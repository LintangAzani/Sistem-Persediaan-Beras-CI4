<?= $this->extend('template/main') ?>
<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/beras.css') ?>">

<div class="main-content">
    <h2>TAMBAH PEMASOK</h2>
    <form action="/pemasok/save" method="post">
        <?= csrf_field() ?>
        <?php $validation = session()->get('validation'); ?>
        <div>
            <label>Nama Pemasok</label>
            <input type="text" name="nama_pemasok" value="<?= old('nama_pemasok') ?>" placeholder="Masukkan Nama Pemasok" required>
            <?php if ($validation && $validation->hasError('nama_pemasok')): ?>
                <small style="color:red;"><?= $validation->getError('nama_pemasok') ?></small>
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
            <input type="number" name="no_telepon" value="<?= old('no_telepon') ?>" placeholder="Masukkan No Telepon" min="0" required>
            <?php if ($validation && $validation->hasError('no_telepon')): ?>
                <small style="color:red;"><?= $validation->getError('no_telepon') ?></small>
            <?php endif; ?>
        </div>
        <a href="/pemasok" class="btn-kembali">Kembali</a>
        <button type="submit">Tambah</button>
    </form>
</div>
<?= $this->endSection() ?>