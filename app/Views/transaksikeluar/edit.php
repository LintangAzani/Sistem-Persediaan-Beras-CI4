<?= $this->extend('template/main') ?>
<?= $this->section('content') ?>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<link rel="stylesheet" href="/assets/css/edittransaksimasuk.css">
<script src="/js/edittransaksimasuk.js"></script>

<!-- Meta tag untuk CSRF dan ID transaksi -->
<meta name="csrf-token" content="<?= csrf_token() ?>">
<meta name="transaksi-id" content="<?= $transaksi['id_transaksi_keluar'] ?>">

<div class="main-content">
    <h2 class="judul-transaksi">EDIT TRANSAKSI KELUAR</h2>
    <link rel="stylesheet" href="<?= base_url('assets/css/getflashdata.css') ?>">

    <!-- Flash Messages -->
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

    <!-- Form Header Transaksi -->
    <div class="form-container">
        <form action="/transaksikeluar/updateheader/<?= $transaksi['id_transaksi_keluar'] ?>" method="post">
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
                    <label for="id_pelanggan">Pelanggan</label>
                    <select name="id_pelanggan" id="id_pelanggan" required>
                        <option value="">Pilih Pelanggan</option>
                        <?php foreach ($pelanggan as $p): ?>
                            <option value="<?= $p['id_pelanggan'] ?>" 
                                <?= $transaksi['id_pelanggan'] == $p['id_pelanggan'] ? 'selected' : '' ?>>
                                <?= esc($p['nama_pelanggan']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tujuan_keluar">Tujuan</label>
                    <input type="text" name="tujuan_keluar" id="tujuan_keluar" 
                           value="<?= $transaksi['tujuan_keluar'] ?>" 
                           placeholder="Masukkan tujuan" required>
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
        <strong>Info:</strong> Perubahan akan langsung terlihat di tabel daftar barang dan disimpan ke database setelah klik "Update"
    </div>
    
    <form id="form-edit-detail" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" id="edit_id_detail" name="id_detail">
        <input type="hidden" id="edit_id_transaksi" name="id_transaksi" value="<?= $transaksi['id_transaksi_keluar'] ?>" data-transaksi-id="<?= $transaksi['id_transaksi_keluar'] ?>">
        <input type="hidden" id="edit_index" name="index">
        <input type="hidden" name="transaksi_id" value="<?= $transaksi['id_transaksi_keluar'] ?>">
        
        <div class="form-row">
            <div class="form-group">
                <label for="edit_id_beras">Nama Beras <span class="required">*</span></label>
                <select id="edit_id_beras" name="id_beras" required class="form-control">
                    <option value="">Pilih Beras</option>
                    <?php foreach ($beras as $b): ?>
                        <option value="<?= $b['id_beras'] ?>" 
                                data-harga="<?= isset($b['harga_jual']) ? $b['harga_jual'] : 0 ?>"
                                data-stok="<?= isset($b['stok']) ? $b['stok'] : 0 ?>">
                            <?= esc($b['nama_beras']) ?> (Stok: <?= isset($b['stok']) ? number_format($b['stok'], 0) : 0 ?> kg)
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Silakan pilih jenis beras</div>
            </div>

            <div class="form-group">
                <label for="edit_jumlah">Jumlah (kg) <span class="required">*</span></label>
                <input type="number" id="edit_jumlah" name="jumlah" min="0.01" step="0.01" required 
                       class="form-control" pattern="^\d+(\.\d{1,2})?$">
                <small class="info-text">Stok tersedia: <span id="edit-stok-tersedia">0</span> kg</small>
                <div class="invalid-feedback">Jumlah harus lebih dari 0 (format: 0.00)</div>
            </div>

            <div class="form-group">
                <label for="edit_harga">Harga Satuan <span class="required">*</span></label>
                <input type="number" id="edit_harga" name="harga_satuan" min="1" required 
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
                        <th>Status Bayar</th>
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
                            $total_keseluruhan += $item['subtotal'];
                        ?>
                            <tr id="item-<?= $index ?>" data-id="<?= $item['id_detail_keluar'] ?>">
                                <td class="item-no"><?= $no++ ?></td>
                                <td class="item-nama"><?= esc($item['nama_beras']) ?></td>
                                <td class="item-jumlah"><?= number_format($item['jumlah'], 2, ',', '.') ?></td>
                                <td class="item-harga">Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                                <td class="item-subtotal">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                                <td>
                                    <span class="status-<?= $item['status_pembayaran'] ?>">
                                        <?= ucfirst($item['status_pembayaran']) ?>
                                    </span>
                                </td>
                                <td class="item-keterangan"><?= esc($item['keterangan'] ?? '-') ?></td>
                                <td>
                                    <button onclick="editItem(<?= $index ?>, {
                                        id_detail: '<?= $item['id_detail_keluar'] ?>',
                                        id_beras: '<?= $item['id_beras'] ?>',
                                        nama_beras: '<?= addslashes(esc($item['nama_beras'])) ?>',
                                        jumlah: <?= $item['jumlah'] ?>,
                                        harga_satuan: <?= $item['harga_satuan'] ?>,
                                        keterangan: '<?= addslashes(esc($item['keterangan'] ?? '')) ?>'
                                    })" class="btn-edit" title="Edit Item">
                                        ✏️ 
                                    </button>
                                    <a href="/transaksikeluar/hapus_detail/<?= $item['id_detail_keluar'] ?>" 
                                       class="btn-hapus" 
                                       onclick="return confirm('Hapus item ini? Stok beras akan ditambahkan kembali.')"
                                       title="Hapus Item">
                                        🗑️
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr id="no-data">
                            <td colspan="8" class="text-center">Tidak ada barang</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="table-actions">
                <a href="/transaksikeluar" class="btn-kembali">Kembali</a>
                <button onclick="selesaiEdit()" class="btn-simpan">Simpan</button>
            </div>
        </div>
    </div>
</div>
<script>
let currentEditData = null;

$(document).ready(function() {
    $('.datepicker-input').datepicker({
        dateFormat: 'dd/mm/yy',
        maxDate: 0,
        changeMonth: true,
        changeYear: true
    });

    const editBerasSelect = document.getElementById('edit_id_beras');
    if (editBerasSelect) {
        editBerasSelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            
            if (!currentEditData) {
                const harga = selectedOption?.getAttribute('data-harga') ?? '';
                document.getElementById('edit_harga').value = harga;
            }
            
            const stok = selectedOption?.getAttribute('data-stok') ?? '0';
            document.getElementById('edit-stok-tersedia').textContent = stok;

            updateSubtotal();
        });
    }

    ['edit_jumlah', 'edit_harga'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', updateSubtotal);
        }
    });

const formEdit = document.getElementById('form-edit-detail');
if (formEdit) {
    formEdit.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const id_detail = formData.get('id_detail');

        fetch('/transaksikeluar/update_detail', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Response:', data); 
            if (data.status === 'success') {
                updateTableRow(formData.get('index'), data.data); 
                batalEdit();
                showAlert('success', 'Item berhasil diupdate');
            } else {
                if (data.errors) {
                    const errorMessages = Object.values(data.errors).join(', ');
                    showAlert('error', 'Validasi gagal: ' + errorMessages);
                } else {
                    showAlert('error', data.message || 'Terjadi kesalahan');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'Terjadi kesalahan sistem');
        });
    });
}

    document.querySelectorAll('input[name="action_type"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            const detailSection = document.getElementById('pembayaran-detail');
            detailSection.style.display = (this.value === 'bayar_lunas') ? 'none' : 'block';
        });
    });
});

function updateSubtotal() {
    const jumlah = parseFloat(document.getElementById('edit_jumlah')?.value) || 0;
    const harga = parseFloat(document.getElementById('edit_harga')?.value) || 0;
    const subtotal = jumlah * harga;

    const subtotalField = document.getElementById('edit_subtotal');
    if (subtotalField) {
        subtotalField.value = 'Rp ' + subtotal.toLocaleString('id-ID');
    }
}

function editItem(id_detail, data) {
    const formEditItem = document.getElementById('form-edit-item');
    if (!formEditItem) {
        console.error('Form edit tidak ditemukan');
        return;
    }

    currentEditData = data;
    
    formEditItem.style.display = 'block';

    const fields = {
        'edit_id_detail': data.id_detail || '',
        'edit_index': id_detail, 
        'edit_id_beras': data.id_beras || '',
        'edit_jumlah': data.jumlah || '',
        'edit_harga': data.harga_satuan || '',
        'edit_keterangan': data.keterangan || ''
    };

    Object.entries(fields).forEach(([fieldId, value]) => {
        const field = document.getElementById(fieldId);
        if (field) {
            field.value = value;
        } else {
            console.warn(`Field ${fieldId} tidak ditemukan`);
        }
    });

    const berasSelect = document.getElementById('edit_id_beras');
    if (berasSelect) {
        berasSelect.dispatchEvent(new Event('change'));
    }
    
    updateSubtotal();

    formEditItem.scrollIntoView({ behavior: 'smooth' });
}

function updateTotalKeseluruhan() {
    let total = 0;
    const subtotalCells = document.querySelectorAll('.item-subtotal');
    
    subtotalCells.forEach(cell => {
        if (cell && cell.textContent) {
            const value = cell.textContent.replace(/[^\d]/g, '');
            total += parseInt(value) || 0;
        }
    });


    const totalElement = document.getElementById('total-keseluruhan');
    if (totalElement) {
        totalElement.innerHTML = '<strong>Rp ' + total.toLocaleString('id-ID') + '</strong>';
    } else {
        console.warn('Element total-keseluruhan tidak ditemukan');
    }
}


function updatePembayaran(idTransaksi) {
    if (!idTransaksi || idTransaksi === '') {
        showAlert('error', 'ID transaksi tidak valid');
        return;
    }
    const formData = new FormData();
    const statusPembayaran = document.querySelector('input[name="action_type"]:checked')?.value;
    const jumlahBayar = document.getElementById('jumlah_bayar')?.value;
    const sisaPembayaran = document.getElementById('sisa_pembayaran')?.value;
    const tanggalBayar = document.getElementById('tanggal_bayar')?.value;
    

    if (!statusPembayaran) {
        showAlert('error', 'Silakan pilih jenis pembayaran');
        return;
    }
    
  
    let status = 'belum_lunas';
    if (statusPembayaran === 'bayar_lunas') {
        status = 'lunas';
    } else if (statusPembayaran === 'bayar_cicilan') {
        status = 'cicilan';
    }
    
    formData.append('status_pembayaran', status);
    if (jumlahBayar) formData.append('jumlah_bayar', jumlahBayar);
    if (sisaPembayaran) formData.append('sisa_pembayaran', sisaPembayaran);
    if (tanggalBayar) formData.append('tanggal_bayar', tanggalBayar);
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (csrfToken) {
        formData.append('csrf_token', csrfToken);
    }

    console.log('ID Transaksi:', idTransaksi);
    console.log('Status Pembayaran:', status);
    console.log('URL:', `/transaksikeluar/update_pembayaran/${idTransaksi}`);
    
    fetch(`/transaksikeluar/update_pembayaran/${idTransaksi}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        
        if (data.status === 'success') {
            showAlert('success', data.message || 'Pembayaran berhasil diupdate');
            closePembayaranModal();
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            if (data.errors) {
                const errorMessages = Object.values(data.errors).join(', ');
                showAlert('error', 'Validasi gagal: ' + errorMessages);
            } else {
                showAlert('error', data.message || 'Terjadi kesalahan');
            }
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        showAlert('error', 'Terjadi kesalahan sistem: ' + error.message);
    });
}


$(document).ready(function() {
    const formPembayaran = document.getElementById('form-pembayaran'); 
    if (formPembayaran) {
        formPembayaran.addEventListener('submit', function(e) {
            e.preventDefault();
            const idTransaksi = this.dataset.idTransaksi || document.getElementById('id_transaksi')?.value;
            
            if (idTransaksi) {
                updatePembayaran(idTransaksi);
            } else {
                showAlert('error', 'ID Transaksi tidak ditemukan');
            }
        });
    }
    
});

function selesaiEdit() {
    if (confirm('Apakah Anda yakin ingin menyimpan semua perubahan?')) {
        window.location.href = '/transaksikeluar';
    }
}
</script>
<?= $this->endSection() ?>