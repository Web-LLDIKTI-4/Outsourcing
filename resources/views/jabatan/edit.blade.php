<form class="ajax-form" method="post" action="{{ route('jabatan.update', $data->id) }}">
    @csrf
    @method('PUT')
    
    <div class="form-group form-floating form-floating-outline mb-6">
        <select name="tim_kerja" class="form-control">
            <option value="" selected>-- Pilih --</option>
            @if($timkerja)
                @foreach($timkerja as $item)
                    <option value="{{$item->id}}" @if($data->tim_kerja_id == $item->id) selected @endif>{{$item->timkerja}}</option>
                @endforeach
            @endif
        </select>
        <label>Tim Kerja</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" name="jabatan" class="form-control form-control-sm" value="{{$data->jabatan}}">
        <label>Jabatan Pegawai</label>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_ubah-jabatan">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>

    