<form class="ajax-form" method="post" action="{{ route('jabatan.store') }}">
    @csrf
    @method('POST')
    
    <div class="form-group form-floating form-floating-outline mb-6">
        <select name="tim_kerja" class="form-control">
            <option value="" selected>-- Pilih --</option>
            @if($timkerja)
                @foreach($timkerja as $item)
                    <option value="{{$item->id}}">{{$item->timkerja}}</option>
                @endforeach
            @endif
        </select>
        <label>Tim Kerja</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" name="jabatan" class="form-control form-control-sm">
        <label>Jabatan Pegawai</label>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_tambah-jabatan">
        <i class="tf-icons ri-save-3-fill ri-16px me-1"></i> 
        Simpan
    </x-button>
</form>
