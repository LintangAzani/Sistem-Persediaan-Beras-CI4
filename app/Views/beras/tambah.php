<?= $this->extend('template/main') ?>
<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/beras.css') ?>">

<div class="main-content">
    <h2>TAMBAH BERAS</h2>
    <form action="/beras/save" method="post">
        <?= csrf_field() ?>
        <?php $validation = session()->get('validation'); ?>
        <div>
            <label>Nama Beras</label>
            <input type="text" name="nama_beras" value="<?= old('nama_beras') ?>" placeholder="Masukkan Nama Beras" required>
            <?php if ($validation && $validation->hasError('nama_beras')): ?>
                <small style="color:red;"><?= $validation->getError('nama_beras') ?></small>
            <?php endif; ?>
        </div>

        <div>
            <label>Jenis Beras</label>
            <input type="text" name="jenis_beras" value="<?= old('jenis_beras') ?>" placeholder="Masukkan Jenis Beras" required>
            <?php if ($validation && $validation->hasError('jenis_beras')): ?>
                <small style="color:red;"><?= $validation->getError('jenis_beras') ?></small>
            <?php endif; ?>
        </div>

        <div>
            <label>Stok</label>
            <input type="number" name="stok" value="<?= old('stok') ?>" placeholder="Masukkan Jumlah Stok" min="0" required>
            <?php if ($validation && $validation->hasError('stok')): ?>
                <small style="color:red;"><?= $validation->getError('stok') ?></small>
            <?php endif; ?>
        </div>

        <div>
            <label>Harga Satuan</label>
            <input type="number" name="harga_satuan" value="<?= old('harga_satuan') ?>" placeholder="Masukkan Harga Satuan" min="1" required>
            <?php if ($validation && $validation->hasError('harga_satuan')): ?>
                <small style="color:red;"><?= $validation->getError('harga_satuan') ?></small>
            <?php endif; ?>
        </div>

        <a href="/beras" class="btn-kembali">Kembali</a>
        <button type="submit">Tambah</button>
    </form>
</div>
<script src="/js/beras.js"></script>
<?= $this->endSection() ?>