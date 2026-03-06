<form class="ajax-form" method="post" action="{{ route('tim-kerja.store') }}">
    @csrf
    @method('POST')
    
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" name="tim_kerja" class="form-control form-control-sm">
        <label>Tim Kerja</label>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_tambah-tim_kerja">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>
