<?= $this->extend('template/main') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="<?= base_url('assets/css/beras.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/getflashdata.css') ?>">

<div class="main-content">
    <div class="pengguna-header">
        <h2>EDIT PELANGGAN</h2>
    </div>

    <div class="form-container">
        <form action="<?= base_url('pelanggan/update/' . $id_pelanggan) ?>" method="post">
            <?= csrf_field() ?>
            <?php $validation = session()->get('validation'); ?>
            
            <div class="form-group">
                <label for="nama_pelanggan">Nama Pelanggan</label>
                <input type="text"
                       id="nama_pelanggan"
                       name="nama_pelanggan"
                       value="<?= old('nama_pelanggan', $pelanggan['nama_pelanggan']) ?>"
                       class="form-control <?= ($validation && $validation->hasError('nama_pelanggan')) ? 'is-invalid' : '' ?>"
                       placeholder="Masukkan Nama Pelanggan"
                       required>
                <?php if ($validation && $validation->hasError('nama_pelanggan')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('nama_pelanggan') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <input type="text"
                       id="alamat"
                       name="alamat"
                       value="<?= old('alamat', $pelanggan['alamat']) ?>"
                       class="form-control <?= ($validation && $validation->hasError('alamat')) ? 'is-invalid' : '' ?>"
                       placeholder="Masukkan Alamat"
                       required>
                <?php if ($validation && $validation->hasError('alamat')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('alamat') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="no_telepon">No Telepon</label>
                <input type="text"
                       id="no_telepon"
                       name="no_telepon"
                       value="<?= old('no_telepon', $pelanggan['no_telepon']) ?>"
                       class="form-control <?= ($validation && $validation->hasError('no_telepon')) ? 'is-invalid' : '' ?>"
                       placeholder="Masukkan No Telepon"
                       required>
                <?php if ($validation && $validation->hasError('no_telepon')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('no_telepon') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="text"
                       id="email"
                       name="email"
                       value="<?= old('email', $pelanggan['email']) ?>"
                       class="form-control <?= ($validation && $validation->hasError('email')) ? 'is-invalid' : '' ?>"
                       placeholder="Masukkan Email"
                       required>
                <?php if ($validation && $validation->hasError('email')): ?>
                    <div class="invalid-feedback">
                        <?= $validation->getError('email') ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-actions">
                <a href="/pelanggan" class="btn-kembali">Kembali</a>
                <button type="submit" class="btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
<script src="/js/beras.js"></script>
<?= $this->endSection() ?>