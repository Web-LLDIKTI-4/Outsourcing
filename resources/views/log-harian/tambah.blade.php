<form id="form-tambah" class="ajax-form" method="post" action="{{ route('log-harian.store') }}">
    @csrf
    @method('POST')
    
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="datetime-local" name="tanggal" class="form-control form-control-sm">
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
    <div class="alert alert-solid-info d-flex align-items-center">Keterangan : Tautan dokumentasi kegiatan dalam bentuk google drive atau media sosial</div>

    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" class="form-control" name="tautan">
        <label>Tautan Dokumen</label>
    </div>
    <hr/>
    <x-button type="submit" id="btnSubmit_form-tambah" class="btn-primary">
        <i class="ri-save-3-line ri-16px me-2"></i>
        Simpan
    </x-button>
</form>
        
{{-- <script>
    $(function(){

    $('.summernote').summernote({
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']],
            ['misc', ['undo', 'redo']],
            // Anda tidak perlu menyertakan 'insert' di sini
        ],
        callbacks: {
            onKeyup: function() {
                var text = $(this).summernote('code');
                var wordCount = text.replace(/(<([^>]+)>)/ig,"").trim().split(/\s+/).length;
                $('#wordCount').text("Jumlah kata: " + wordCount);
            },
            onPaste: function (e) {
                var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('text/html');
                e.preventDefault();
                var div = $('<div></div>');
                div.html(bufferText);
                div.find('*').removeAttr('style');
                setTimeout(function () {
                    document.execCommand('insertHtml', false, div.html());
                }, 10);
            }
        }
    });
});
</script> --}}