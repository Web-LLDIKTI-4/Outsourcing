<form id="form-log-harian-tambah" method="post" action="{{ route('log-harian.store') }}" enctype="multipart/form-data">
    @csrf
    @method('POST')
        
        <div class="form-group form-floating form-floating-outline mb-6">
            <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ now()->format('Y-m-d') }}">
            <label>Tanggal</label>
            <span id="tanggal_error" class="text-danger"></span>
        </div>
        <div class="alert alert-solid-info d-flex align-items-center">
        <span class="alert-icon rounded">
            <i class="ri-error-warning-line ri-22px"></i>
        </span>
            Panduan Pengisian :<br>
            tidak diisikan gambar/dokumentasi kegiatan, hanya narasi atas kegiatan yang telah dilakukan
    </div>
    <div class="form-group mb-6">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control form-control-sm" rows="10"></textarea>
        {{-- <p id="wordCount">Jumlah kata: 0</p> --}}
        <span id="deskripsi_error" class="text-danger"></span>
    </div>
    <div class="row">
        <div class="form-group form-floating form-floating-outline mb-6 col">
            <input type="text" name="volume" class="form-control form-control-sm">
            <label>Volume</label>
            <span id="volume_error" class="text-danger"></span>
        </div>
        <div class="form-group form-floating form-floating-outline mb-6 col">
            <input type="text" name="satuan" class="form-control form-control-sm">
            <label>Satuan</label>
            <span id="satuan_error" class="text-danger"></span>
        </div>
    </div>
    <div class="alert alert-solid-info d-flex align-items-center">Keterangan : Upload gambar dokumentasi kegiatan (Opsional, Maksimal 5MB)</div>

    <div class="form-group mb-6">
        <label class="form-label">Gambar Dokumentasi (Opsional)</label>
        <input type="file" class="form-control" name="image" accept="image/*">
        <small class="text-muted">Format: JPG, JPEG, PNG, GIF. Maksimal 5MB</small>
        <span id="image_error" class="text-danger"></span>
    </div>
    <hr/>
    <x-button type="submit" id="btnSubmit_form-tambah" class="btn-primary">
        <i class="ri-save-3-line ri-16px me-2"></i>
        Simpan
    </x-button>
</form>

<script>
$(document).ready(function() {
    $('#form-log-harian-tambah').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = new FormData(this);
        var btnSubmit = $('#btnSubmit_form-tambah');
        var btnHtml = btnSubmit.html();
        
        // Clear previous errors
        $('.errors-message').remove();
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                btnSubmit.prop('disabled', true);
                btnSubmit.html("<span class='spinner-grow spinner-grow-sm me-2' role='status'></span> loading...");
            },
            complete: function() {
                btnSubmit.prop('disabled', false);
                btnSubmit.html(btnHtml);
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message || 'Data berhasil disimpan');
                    
                    // Reload DataTable if exists
                    if ($('#dataTable').length && $.fn.DataTable.isDataTable('#dataTable')) {
                        $('#dataTable').DataTable().ajax.reload();
                    }
                    
                    // Close modal
                    $('#modalku').modal('hide');
                    
                    // Reset form
                    form[0].reset();
                } else {
                    toastr.warning(response.message || 'Terjadi kesalahan');
                    
                    // Display validation errors
                    if (response.errors) {
                        $.each(response.errors, function(key, value) {
                            var inputField = $('[name="' + key + '"]');
                            inputField.after('<span class="errors-message text-danger">' + value[0] + '</span>');
                            inputField.on('focus', function() {
                                $(this).siblings('.errors-message').remove();
                            });
                        });
                    }
                }
            },
            error: function(xhr, status, error) {
                toastr.error('Terjadi kesalahan saat menyimpan data');
            }
        });
    });
});
</script>