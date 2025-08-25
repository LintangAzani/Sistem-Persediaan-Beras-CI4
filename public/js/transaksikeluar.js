// Update stok tersedia saat beras dipilih
document.getElementById('id_beras').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const stok = selectedOption.getAttribute('data-stok') || 0;
    const harga = selectedOption.getAttribute('data-harga') || 0;
    
    document.getElementById('stok-tersedia').textContent = parseFloat(stok).toFixed(2);
    document.getElementById('harga').value = harga;
    
    // Reset jumlah jika melebihi stok
    const jumlahInput = document.getElementById('jumlah');
    if (parseFloat(jumlahInput.value) > parseFloat(stok)) {
        jumlahInput.value = '';
    }
    
    hitungSubtotal();
});

// Validasi jumlah tidak melebihi stok
document.getElementById('jumlah').addEventListener('input', function() {
    const stok = parseFloat(document.getElementById('stok-tersedia').textContent);
    const jumlah = parseFloat(this.value);
    
    if (jumlah > stok) {
        alert('Jumlah tidak boleh melebihi stok yang tersedia!');
        this.value = stok;
    }
    
    hitungSubtotal();
});

// Hitung subtotal
function hitungSubtotal() {
    const jumlah = parseFloat(document.getElementById('jumlah').value) || 0;
    const harga = parseFloat(document.getElementById('harga').value) || 0;
    const subtotal = jumlah * harga;
    
    document.getElementById('subtotal').value = 'Rp ' + subtotal.toLocaleString('id-ID');
}

document.getElementById('harga').addEventListener('input', hitungSubtotal);

// Handle status pembayaran
document.querySelectorAll('input[name="status_pembayaran"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const jumlahBayarSection = document.getElementById('jumlah-bayar-section');
        if (this.value === 'dp') {
            jumlahBayarSection.style.display = 'block';
        } else {
            jumlahBayarSection.style.display = 'none';
        }
    });
});

// Simpan transaksi
function simpanTransaksi() {
    const statusPembayaran = document.querySelector('input[name="status_pembayaran"]:checked');
    const jumlahBayar = document.getElementById('jumlah_bayar');
    
    if (!statusPembayaran) {
        alert('Pilih status pembayaran terlebih dahulu!');
        return;
    }
    
    if (statusPembayaran.value === 'dp' && (!jumlahBayar.value || parseFloat(jumlahBayar.value) <= 0)) {
        alert('Masukkan jumlah DP yang dibayar!');
        return;
    }
    
    document.getElementById('hidden_status_pembayaran').value = statusPembayaran.value;
    document.getElementById('hidden_jumlah_bayar').value = jumlahBayar.value || 0;
    
    if (confirm('Yakin ingin menyimpan transaksi ini?')) {
        document.getElementById('form-simpan-transaksi').submit();
    }
}
document.addEventListener('DOMContentLoaded', function () {
    const alert = document.querySelector('.alert');
    if (alert) {
        setTimeout(function () {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 3000);
    }
});

$(document).ready(function() {
    // Auto-fill harga berdasarkan pilihan beras
    $('#id_beras').change(function() {
        var selectedOption = $(this).find('option:selected');
        var harga = selectedOption.data('harga') || 0;
        $('#harga').val(harga);
        hitungSubtotal();
    });
    
    // Hitung subtotal saat jumlah atau harga berubah
    $('#jumlah, #harga').on('input', function() {
        hitungSubtotal();
    });
    
    // Validasi form sebelum submit
    $('#form-tambah-item').on('submit', function(e) {
        var tanggal = $('#tanggal_transaksi').val();
        var pemasok = $('#id_pemasok').val();
        var beras = $('#id_beras').val();
        var jumlah = parseFloat($('#jumlah').val());
        var harga = parseFloat($('#harga').val());
        
        if (!tanggal) {
            alert('Tanggal transaksi harus diisi');
            e.preventDefault();
            return false;
        }
        
        
        if (!beras) {
            alert('Beras harus dipilih');
            e.preventDefault();
            return false;
        }
        
        if (jumlah <= 0) {
            alert('Jumlah harus lebih dari 0');
            e.preventDefault();
            return false;
        }
        
        if (harga <= 0) {
            alert('Harga harus lebih dari 0');
            e.preventDefault();
            return false;
        }
        
        return true;
    });
    
    // Reset form setelah berhasil tambah item
    if ($('.alert-success').length > 0) {
        setTimeout(function() {
            resetForm();
        }, 1000);
    }
});

function hitungSubtotal() {
    var jumlah = parseFloat($('#jumlah').val()) || 0;
    var harga = parseFloat($('#harga').val()) || 0;
    var subtotal = jumlah * harga;
    
    if (subtotal > 0) {
        $('#subtotal').val('Rp ' + number_format(subtotal, 0, ',', '.'));
    } else {
        $('#subtotal').val('');
    }
}

function simpanTransaksi() {
    if (confirm('Apakah Anda yakin ingin menyimpan transaksi ini?\n\nSetelah disimpan, transaksi tidak dapat diubah.')) {
        // Tampilkan loading
        var btn = event.target;
        var originalText = btn.innerHTML;
        btn.innerHTML = 'Menyimpan...';
        btn.disabled = true;
        
        // Submit form
        document.getElementById('form-simpan-transaksi').submit();
    }
}

// Helper function untuk format number
function number_format(number, decimals, dec_point, thousands_sep) {
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
        prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
        sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
        dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
        s = '',
        toFixedFix = function(n, prec) {
            var k = Math.pow(10, prec);
            return '' + Math.round(n * k) / k;
        };
    s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
    if (s[0].length > 3) {
        s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
        s[1] = s[1] || '';
        s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
}

//edit transaksi keluar


