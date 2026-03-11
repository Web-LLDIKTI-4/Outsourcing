@props([
    'url' => null,
    'target' => 'resultcontent',
    'modalSize' => 'modal-lg'
])

<script>
$(function(){
    // Handle session flash messages
    @if(session('warning'))
        toastr.warning("{{ session('warning') }}");
    @endif
    @if(session('success'))
        toastr.success("{{ session('success') }}");
    @endif
    @if(session('error'))
        toastr.error("{{ session('error') }}");
    @endif
    @if(session('info'))
        toastr.info("{{ session('info') }}");
    @endif

    $('#modalku').on('show.bs.modal', function () {
        $(".modal-dialog").addClass("{{ $modalSize }}");
    })
    
    @if($url)
        $("#loading-spinner").show();
        $("#{{ $target }}").load("{{ url($url) }}", function() {
            $("#loading-spinner").hide();
            // Initialize select2 after content is loaded
            $('#select2').select2();
        });
    @endif

    $('body').on("click","a.modalButton,button.modalButton",function(){
        var src = $(this).attr('data-src');
        var title = $(this).attr("title");
        if(!title){
            title =  $(this).attr("data-original-title");
        }
        if(!src || src.length == 0){
            return false;
        }
        $(".modal-title").html(title);
        $('#modalisi').html('Loading, please wait...');
        $('#modalisi').load(src, function(){
            // Auto-initialize select2 inside modal after content loads
            $('#modalisi .select2').each(function(){
                $(this).select2({
                    dropdownParent: $('#modalku'),
                    placeholder: $(this).find('option:first').text() || '-- Pilih --',
                    allowClear: true
                });
            });
        });
    });

    // Global reusable delete handler
    $('body').on('click', '[id^=hapus_]', function() {
        var $btn = $(this);
        var id = $btn.attr('id').split('_')[1];
        var url = $btn.data('url');
        var tableId = $btn.data('table');
        var method = $btn.data('method') || 'PUT';
        var idField = $btn.data('id-field') || 'id';
        
        if (!url) return;
        
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            var data = {};
            data[idField] = id;
            
            $.ajax({
                url: url,
                method: method,
                data: data,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                success: function(response) {
                    if (response && response.success) {
                        toastr.success(response.message);
                        if (tableId) {
                            $('#' + tableId).DataTable().ajax.reload();
                        }
                    } else if (response && response.warning) {
                        toastr.warning(response.message || 'Perhatian');
                    } else {
                        toastr.error(response.message || 'Gagal menghapus data');
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.status, xhr.responseText, error);
                    toastr.warning('Terjadi kesalahan saat menghapus data');
                }
            });
        }
    });

    // Global form submit handler for ajax forms
    $("body").on("submit", ".ajax-form, #form-tambah, #form-ubah", function(e) {
        e.preventDefault();
        var form = $(this);
        var action = form.attr("action");
        var id = form.attr("id");
        var tableId = form.data("table") || 'dataTable';
        var btnSubmit = id ? $("#btnSubmit_" + id) : form.find('button[type="submit"]');
        if (!btnSubmit.length) {
            btnSubmit = form.find('button[type="submit"]');
        }
        var btnHtml = btnSubmit.html();
        
        // Check if form has file input or enctype multipart/form-data
        var hasFileInput = form.find('input[type="file"]').length > 0;
        var hasMultipartEnctype = form.attr('enctype') === 'multipart/form-data' || form[0].enctype === 'multipart/form-data';
        var hasFileUpload = hasFileInput || hasMultipartEnctype;
        
        console.log('=== AJAX FORM DEBUG ===');
        console.log('Has file input:', hasFileInput);
        console.log('Has multipart enctype:', hasMultipartEnctype);
        console.log('Form enctype attr:', form.attr('enctype'));
        console.log('Form[0] enctype:', form[0].enctype);
        console.log('Will use FormData:', hasFileUpload);
        
        var formData;
        
        if (hasFileUpload) {
            formData = new FormData(form[0]);
            console.log('✓ Using FormData');
            
            // Log FormData contents (for debugging)
            console.log('FormData contents:');
            for (var pair of formData.entries()) {
                if (pair[1] instanceof File) {
                    console.log('  ' + pair[0] + ': [File] ' + pair[1].name + ' (' + pair[1].size + ' bytes)');
                } else {
                    console.log('  ' + pair[0] + ': ' + pair[1]);
                }
            }
            
            // Laravel requires _method field for PUT/PATCH in FormData
            var method = form.find('input[name="_method"]').val();
            if (method && (method.toUpperCase() === 'PUT' || method.toUpperCase() === 'PATCH')) {
                formData.set('_method', method);
                console.log('Method set to:', method);
            }
        } else {
            formData = form.serialize();
            console.log('✓ Using serialize');
            console.log('Serialized data:', formData);
        }
        
        var ajaxSettings = {
            type: 'post',
            url: action,
            data: formData,
            beforeSend: function() {
                btnSubmit.prop("disabled", true);
                btnSubmit.html("<span class='spinner-grow spinner-grow-sm me-2' role='status'></span> loading...");
            },
            complete: function() {
                btnSubmit.prop("disabled", false);
                btnSubmit.html(btnHtml);
            },
            success: function(ret) {
                var msg = ret.message || ret.messages;
                if (ret.success == true) {
                    if ($('#' + tableId).length && $.fn.DataTable.isDataTable('#' + tableId)) {
                        $('#' + tableId).DataTable().ajax.reload();
                    }
                    toastr.success(msg);
                    $('#modalku').modal('hide');
                    
                    // Refresh halaman setelah modal tertutup (untuk update tampilan dashboard)
                    $('#modalku').on('hidden.bs.modal', function(e) {
                        window.location.reload();
                    });
                } else {
                    toastr.warning(msg || 'Terjadi kesalahan');
                    if (ret.hasOwnProperty('errors')) {
                        $('.errors-message').remove();
                        $.each(ret.errors, function(key, value) {
                            var inputField = $('[name="' + key + '"]');
                            inputField.after('<span class="errors-message text-danger">' + value[0] + '</span>');
                            inputField.on('focus', function() {
                                $(this).siblings('.errors-message').remove();
                            });
                        });
                    }
                }
            },
            error: function(xhr, ajaxOptions, thrownError) {
                console.log(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                toastr.error('Terjadi kesalahan saat menyimpan data');
            }
        };
        
        // Add FormData specific settings if file upload detected
        if (hasFileUpload) {
            ajaxSettings.processData = false;
            ajaxSettings.contentType = false;
            console.log('✓ processData: false, contentType: false');
        }
        
        console.log('=== SENDING REQUEST ===');
        $.ajax(ajaxSettings);
    });

    // Global file upload form handler (for import, etc.)
    $("body").on("submit", ".ajax-upload", function(e) {
        e.preventDefault();
        var form = $(this);
        var formData = new FormData(this);
        var tableId = form.data("table") || 'dataTable';
        var reloadUrl = form.data("reload-url");
        var reloadTarget = form.data("reload-target") || 'resultcontent';
        var btnSubmit = form.find('button[type="submit"]');
        var btnHtml = btnSubmit.html();

        $.ajax({
            url: form.attr("action"),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function(){
                btnSubmit.prop("disabled", true);
                btnSubmit.html("<span class='spinner-grow spinner-grow-sm me-2' role='status'></span> loading...");
            },
            complete: function(){
                btnSubmit.prop("disabled", false);
                btnSubmit.html(btnHtml);
            },
            success: function(ret){
                var msg = ret.message || ret.messages;
                if(ret.success == true){
                    // Reload DataTable if exists
                    if ($('#' + tableId).length && $.fn.DataTable.isDataTable('#' + tableId)) {
                        $('#' + tableId).DataTable().ajax.reload();
                    }
                    toastr.success(msg);
                    // Close modal if exists
                    $('#modalku').modal('hide');
                    
                    // Reload content via jQuery.load() if reload-url specified
                    if (reloadUrl && $('#' + reloadTarget).length) {
                        $('#' + reloadTarget).load(reloadUrl);
                    }
                } else {
                    toastr.warning(msg || 'Terjadi kesalahan');
                    if (ret.hasOwnProperty('errors')) {
                        $('.errors-message').remove();
                        $.each(ret.errors, function(key, value) {
                            var inputField = $('[name="' + key + '"]');
                            inputField.after('<span class="errors-message text-danger">' + value[0] + '</span>');
                            inputField.on('focus', function(){
                                $(this).siblings('.errors-message').remove();
                            });
                        });
                    }
                }
            },
            error: function(xhr, ajaxOptions, thrownError){
                console.log(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                toastr.error('Terjadi kesalahan saat mengupload data');
            }
        });
    });
});
</script>
