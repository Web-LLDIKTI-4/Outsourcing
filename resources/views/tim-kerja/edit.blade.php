<form class="ajax-form" method="post" action="{{ route('tim-kerja.update', $data->id) }}">
    @csrf
    @method('PUT')

    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" name="tim_kerja" class="form-control form-control-sm" value="{{ $data->timkerja }}">
        <label>Tim Kerja</label>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_ubah-tim_kerja">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>
    