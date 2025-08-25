// Pastikan JavaScript ini ada di file edittransaksimasuk.js
let currentEditIndex = null;
let originalData = null;

// Function untuk menghitung subtotal
function hitungSubtotal() {
    const jumlah = parseFloat($('#edit_jumlah').val()) || 0;
    const harga = parseFloat($('#edit_harga').val()) || 0;
    const subtotal = jumlah * harga;
    
    $('#edit_subtotal').val('Rp ' + subtotal.toLocaleString('id-ID'));
}

// Event listener untuk perhitungan otomatis subtotal
$(document).ready(function() {
    // Auto calculate subtotal when jumlah or harga changes
    $('#edit_jumlah, #edit_harga').on('input', function() {
        hitungSubtotal();
    });
    
    // Auto fill harga when beras is selected
    $('#edit_id_beras').on('change', function() {
        const harga = $(this).find(':selected').data('harga');
        if (harga) {
            $('#edit_harga').val(harga);
            hitungSubtotal();
        }
    });
    
    // Handle form submission
    $('#form-edit-detail').on('submit', function(e) {
        e.preventDefault();
        
        // Validasi form
        if (!validateForm()) {
            return false;
        }
        
        // Ambil data form
        const formData = new FormData(this);
        
        // Pastikan CSRF token ada
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        if (csrfToken) {
            formData.append('csrf_token', csrfToken);
        }
        
        // Debug: Log data yang akan dikirim
        console.log('Form data to send:');
        for (let [key, value] of formData.entries()) {
            console.log(key + ': ' + value);
        }
        
        // Disable submit button
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Updating...');
        
        // Send AJAX request
        $.ajax({
            url: '/transaksimasuk/update_detail',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                console.log('Success response:', response);
                
                if (response.status === 'success') {
                    // Update tampilan tabel
                    updateTableRow(currentEditIndex, response.data);
                    
                    // Hide form
                    $('#form-edit-item').hide();
                    
                    // Show success message
                    showAlert('success', response.message);
                    
                    // Reset form
                    resetForm();
                    
                } else {
                    // Handle error response
                    console.error('Error response:', response);
                    showAlert('error', response.message || 'Terjadi kesalahan');
                    
                    if (response.errors) {
                        console.log('Validation errors:', response.errors);
                        showValidationErrors(response.errors);
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', {
                    status: status,
                    error: error,
                    responseText: xhr.responseText
                });
                
                let errorMessage = 'Terjadi kesalahan jaringan';
                try {
                    const response = JSON.parse(xhr.responseText);
                    errorMessage = response.message || errorMessage;
                } catch (e) {
                    console.error('Error parsing response:', e);
                }
                
                showAlert('error', errorMessage);
            },
            complete: function() {
                // Re-enable submit button
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });
});

// Function untuk validasi form
function validateForm() {
    let isValid = true;
    
    // Clear previous errors
    $('.form-control').removeClass('is-invalid');
    $('.invalid-feedback').hide();
    
    // Validate required fields
    const requiredFields = ['edit_id_beras', 'edit_jumlah', 'edit_harga'];
    
    requiredFields.forEach(function(fieldId) {
        const field = $('#' + fieldId);
        const value = field.val();
        
        if (!value || value.trim() === '') {
            field.addClass('is-invalid');
            field.next('.invalid-feedback').show();
            isValid = false;
        }
    });
    
    // Validate numeric fields
    const jumlah = parseFloat($('#edit_jumlah').val());
    const harga = parseFloat($('#edit_harga').val());
    
    if (jumlah <= 0) {
        $('#edit_jumlah').addClass('is-invalid');
        $('#edit_jumlah').next('.invalid-feedback').show();
        isValid = false;
    }
    
    if (harga <= 0) {
        $('#edit_harga').addClass('is-invalid');
        $('#edit_harga').next('.invalid-feedback').show();
        isValid = false;
    }
    
    return isValid;
}

// Function untuk update tampilan tabel
function updateTableRow(index, data) {
    const row = $('#item-' + index);
    if (row.length) {
        row.find('.item-nama').text(data.nama_beras);
        row.find('.item-jumlah').text(data.jumlah);
        row.find('.item-harga').text(data.harga_satuan);
        row.find('.item-subtotal').text(data.subtotal);
        row.find('.item-keterangan').text(data.keterangan);
        
        // Update total keseluruhan
        $('#total-keseluruhan').html('<strong>' + data.total_keseluruhan + '</strong>');
    }
}

// Function untuk show alert
function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    
    // Remove existing alerts
    $('.alert').remove();
    
    // Add new alert
    $('.main-content').prepend(alertHtml);
    
    // Auto dismiss after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut();
    }, 5000);
}

// Function untuk show validation errors
function showValidationErrors(errors) {
    Object.keys(errors).forEach(function(field) {
        const fieldElement = $('#edit_' + field);
        if (fieldElement.length) {
            fieldElement.addClass('is-invalid');
            const feedback = fieldElement.next('.invalid-feedback');
            if (feedback.length) {
                feedback.text(errors[field]).show();
            }
        }
    });
}

// Function untuk reset form
function resetForm() {
    $('#form-edit-detail')[0].reset();
    $('.form-control').removeClass('is-invalid');
    $('.invalid-feedback').hide();
    $('#edit_subtotal').val('');
    currentEditIndex = null;
    originalData = null;
}

// Function untuk batal edit
function batalEdit() {
    $('#form-edit-item').hide();
    resetForm();
}
