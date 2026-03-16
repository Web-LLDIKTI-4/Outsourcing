<form method="post" action="{{ route('pegawai.store') }}" class="ajax-form">
    @csrf
    @method('POST')

    <div class="row">   
        <div class="form-group col form-floating form-floating-outline mb-6">
            <input type="text" name="name" class="form-control form-control-sm">
            <label>Nama</label>
        </div>
        <div class="form-group col form-floating form-floating-outline mb-6">
            <input type="text" name="email" class="form-control form-control-sm">
            <label>Email</label>
        </div>
    </div>
    <div class="row">
        <div class="form-group col form-floating form-floating-outline mb-6">
            <select name="role" class="form-control form-control-sm">
                <option value="" selected>-- Pilih --</option>
                @if($role)
                    @foreach($role as $val)
                        <option value="{{ $val }}">{{ ucwords($val) }}</option>
                    @endforeach
                @endif
            </select>
            <label>Role</label>
        </div>
        <div class="form-group col form-floating form-floating-outline mb-6">
            <select id="sistem_kerja" name="sistem_kerja" class="form-control form-control-sm">
                <option value="" selected>-- Pilih --</option>
                <option value="BDH">Bekerja Dari Rumah</option>
                <option value="BDK">Bekerja Dari Kantor</option>
                <option value="BDS">Bekerja Dari Mana Saja</option>
            </select>
            <label>Sistem Kerja</label>
        </div>
    </div>
    <div class="form-group col form-floating form-floating-outline mb-6">
        <input type="text" name="password" class="form-control form-control-sm">
        <label>Password</label>
    </div>

    <div class="form-group form-floating form-floating-outline mb-6">
        <select id="jabatan" class="form-control form-control-sm" name="jabatan">
            <option value="" selected>-- Pilih --</option>
            @foreach($jabatan as $item)
                <option value="{{ $item->id }}">{{ $item->jabatan }}</option>
            @endforeach
        </select>  
        <label>Tambah jabatan (<span class="text-danger">Hanya role pegawai yang bisa ditambahkan jabatan.</span>)</label>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_tambah-user">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>