<?= $this->extend('template/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<meta name="csrf-token" content="<?= csrf_hash() ?>">
<meta name="transaksi-id" content="<?= $transaksi['id_transaksi_masuk'] ?>">
<link rel="stylesheet" href="/assets/css/edittransaksimasuk.css">

<div class="main-content">
    <h2 class="judul-transaksi">EDIT TRANSAKSI MASUK</h2>
    <div class="flash-messages-container">
        <link rel="stylesheet" href="<?= base_url('assets/css/getflashdata.css') ?>">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Form Header Transaksi -->
    <div class="form-container">
        <form action="/transaksimasuk/updateheader/<?= $transaksi['id_transaksi_masuk'] ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="POST">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="tanggal_transaksi">Tanggal</label>
                    <div class="date-input-wrapper">
                        <input type="text" id="tanggal_transaksi" name="tanggal_transaksi" 
                               value="<?= date('d/m/Y', strtotime($transaksi['tanggal_transaksi'])) ?>" 
                               required class="datepicker-input" placeholder="dd/mm/yyyy">
                        <span class="date-icon">📅</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="id_pemasok">Pemasok</label>
                    <select name="id_pemasok" id="id_pemasok" required>
                        <option value="">Pilih Pemasok</option>
                        <?php foreach ($pemasok as $p): ?>
                            <option value="<?= $p['id_pemasok'] ?>" 
                                <?= $transaksi['id_pemasok'] == $p['id_pemasok'] ? 'selected' : '' ?>>
                                <?= esc($p['nama_pemasok']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn-tambah">Update Header</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Form Edit Item -->
    <div class="form-container" id="form-edit-item" style="display: none;">
        <h3>Edit Item</h3>
        <div class="alert alert-info">
            <strong>Info:</strong> Perubahan akan langsung terlihat di tabel daftar barang dan disimpan ke database setelah klik "Simpan"
        </div>
        
        <form id="form-edit-detail" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" id="edit_id_detail" name="id_detail">
            <input type="hidden" id="edit_id_transaksi" name="id_transaksi" value="<?= $transaksi['id_transaksi_masuk'] ?>" data-transaksi-id="<?= $transaksi['id_transaksi_masuk'] ?>">
            <input type="hidden" id="edit_index" name="index">
            <input type="hidden" name="transaksi_id" value="<?= $transaksi['id_transaksi_masuk'] ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="edit_id_beras">Nama Beras <span class="required">*</span></label>
                    <select id="edit_id_beras" name="id_beras" required class="form-control">
                        <option value="">Pilih Beras</option>
                        <?php foreach ($barang as $b): ?>
                            <option value="<?= $b['id_beras'] ?>" data-harga="<?= $b['harga'] ?? 0 ?>">
                                <?= esc($b['nama_beras']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Silakan pilih jenis beras</div>
                </div>

                <div class="form-group">
                    <label for="edit_jumlah">Jumlah (kg) <span class="required">*</span></label>
                    <input type="number" id="edit_jumlah" name="jumlah" min="0.01" step="0.01" required 
                           class="form-control" pattern="^\d+(\.\d{1,2})?$">
                    <div class="invalid-feedback">Jumlah harus lebih dari 0 (format: 0.00)</div>
                </div>

                <div class="form-group">
                    <label for="edit_harga">Harga Satuan <span class="required">*</span></label>
                    <input type="number" id="edit_harga" name="harga" min="1" required 
                           class="form-control" pattern="[0-9]+">
                    <div class="invalid-feedback">Harga harus lebih dari 0</div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="edit_keterangan">Keterangan</label>
                    <input type="text" id="edit_keterangan" name="keterangan" 
                           class="form-control" placeholder="Keterangan item" maxlength="255">
                    <div class="invalid-feedback">Maksimal 255 karakter</div>
                </div>

                <div class="form-group">
                    <label for="edit_subtotal">Subtotal</label>
                    <input type="text" id="edit_subtotal" readonly class="readonly-field form-control">
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-batal" onclick="batalEdit()">Batal</button>
                <button type="submit" class="btn-simpan">Update</button>
            </div>
        </form>
    </div>

    <!-- Daftar Item Transaksi -->
    <div class="table-section">
        <h3>Daftar Barang</h3>
        <div class="table-responsive">
            <table class="table-transaksi" id="table-items">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Beras</th>
                        <th>Jumlah (kg)</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                        <th>Keterangan</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody-items">
                    <?php if (!empty($detail_items)): ?>
                        <?php 
                        $no = 1; 
                        $total_keseluruhan = 0;
                        foreach ($detail_items as $index => $item): 
                            $subtotal = $item['jumlah'] * $item['harga_satuan'];
                            $total_keseluruhan += $subtotal;
                        ?>
                            <tr id="item-<?= $index ?>" data-id="<?= $item['id_detail_masuk'] ?>">
                                <td class="item-no"><?= $no++ ?></td>
                                <td class="item-nama"><?= esc($item['nama_beras']) ?></td>
                                <td class="item-jumlah"><?= number_format($item['jumlah'], 2, ',', '.') ?></td>
                                <td class="item-harga">Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                                <td class="item-subtotal">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                <td class="item-keterangan"><?= esc($item['keterangan'] ?? '-') ?></td>
                                <td>
                                    <button onclick="editItem(<?= $index ?>, {
                                        id_detail: '<?= $item['id_detail_masuk'] ?>',
                                        id_beras: '<?= $item['id_beras'] ?>',
                                        nama_beras: '<?= addslashes(esc($item['nama_beras'])) ?>',
                                        jumlah: <?= $item['jumlah'] ?>,
                                        harga: <?= $item['harga_satuan'] ?>,
                                        keterangan: '<?= addslashes(esc($item['keterangan'] ?? '')) ?>'
                                    })" class="btn-edit" title="Edit Item">
                                        ✏️ 
                                    </button>
                                    <a href="/transaksimasuk/hapus_detail/<?= $item['id_detail_masuk'] ?>" 
                                       class="btn-hapus" 
                                       onclick="return confirm('Hapus item ini? Stok beras akan dikurangi.')"
                                       title="Hapus Item">
                                        🗑️
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr id="no-data">
                            <td colspan="7" class="text-center">Tidak ada barang</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="4" class="text-left"><strong>Total Keseluruhan:</strong></td>
                        <td id="total-keseluruhan"><strong>Rp <?= number_format($total_keseluruhan ?? 0, 0, ',', '.') ?></strong></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
            <div class="table-actions">
                <a href="/transaksimasuk" class="btn-kembali">Kembali</a>
                <button onclick="selesaiEdit()" class="btn-simpan">Simpan</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script>

function editItem(index, data) {
    currentEditIndex = index;
    originalData = {...data};
    
    console.log('EditItem called with data:', data); 
    $('#form-edit-item').show();
    $('#edit_id_detail').val(data.id_detail);
    $('#edit_index').val(index);
    $('#edit_id_beras').val(data.id_beras);
    $('#edit_jumlah').val(data.jumlah);
    $('#edit_harga').val(data.harga);
    $('#edit_keterangan').val(data.keterangan || '');
    
    console.log('Keterangan value set to:', data.keterangan); 
    
    if (!$('#edit_id_transaksi').val()) {
        const transaksiId = $('meta[name="transaksi-id"]').attr('content') || 
                           $('input[name="transaksi_id"]').val() ||
                           $('#edit_id_transaksi').data('transaksi-id');
        if (transaksiId) {
            $('#edit_id_transaksi').val(transaksiId);
        }
    }
    
    hitungSubtotal();
    $('html, body').animate({
        scrollTop: $('#form-edit-item').offset().top - 100
    }, 500);

}

function selesaiEdit() {
    if (confirm('Apakah Anda yakin ingin menyimpan semua perubahan?')) {
        window.location.href = '/transaksimasuk';
    }
}
</script>
<script src="/js/edittransaksimasuk.js"></script>
<?= $this->endSection() ?>