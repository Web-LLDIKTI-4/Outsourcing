<form method="post" action="{{ route('pegawai.update', $user->id) }}" class="ajax-form">
    @csrf
    @method('PUT')
    <div class="row">   
        <div class="form-group col form-floating form-floating-outline mb-6">
            <input type="text" name="name" class="form-control form-control-sm" value="{{ $user->name }}" >
            <label>Nama</label>
        </div>
        <div class="form-group col form-floating form-floating-outline mb-6">
            <input type="text" name="email" class="form-control form-control-sm" value="{{ $user->email }}">
            <label>Email</label>
        </div>
    </div>
    <div class="row">
        <div class="form-group col form-floating form-floating-outline mb-6">
            <select id="role" name="role" class="form-control form-control-sm" disabled>
                <option value="" selected>-- Pilih --</option>
                @foreach($role as $val)
                    <option value="{{ $val }}" @if($user->role == $val) selected @endif>{{ ucwords($val) }}</option>
                @endforeach
            </select>
            <label>Role</label>
        </div>
        <div class="form-group col form-floating form-floating-outline mb-6">
            <select id="sistem_kerja" name="sistem_kerja" class="form-control form-control-sm">
                <option value="" selected>-- Pilih --</option>
                <option value="BDH" @if($user->sistem_kerja == 'BDH') selected @endif>Bekerja Dari Rumah</option>
                <option value="BDK" @if($user->sistem_kerja == 'BDK') selected @endif>Bekerja Dari Kantor</option>
                <option value="BDS" @if($user->sistem_kerja == 'BDS') selected @endif>Bekerja Dari Mana Saja</option>
            </select>
            <label>Sistem Kerja</label>
        </div>
    </div>

    <div class="form-group col form-floating form-floating-outline mb-6">
        <input type="text" name="password" class="form-control form-control-sm">
        <label>Password</label>
    </div>

    @if ($user->role == 'pegawai')
        <div class="form-group form-floating form-floating-outline mb-6">
            <select id="jabatan" class="form-control form-control-sm" name="jabatan">
                <option value="" selected>-- Pilih --</option>
                @foreach($jabatan as $item)
                    <option value="{{ $item->id }}" @if($user->jabatan_id == $item->id) selected @endif>{{ $item->jabatan }}</option>
                @endforeach
            </select>  
            <label>Tambah jabatan (<span class="text-danger">Hanya role pegawai yang bisa ditambahkan jabatan.</span>)</label>
        </div>
    @endif
    <hr>
    <x-button type="submit" id="btnSubmit_ubah-user">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>