<form method="post" action="{{ route('pegawai.update', $user->id) }}" class="ajax-form" data-table="dataTable-user">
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
            <input type="text" name="password" class="form-control form-control-sm">
            <label>Password</label>
        </div>
        <div class="form-group col form-floating form-floating-outline mb-6">
            <select id="role" class="form-control form-control-sm" disabled>
                <option value="" selected>-- Pilih --</option>
                @foreach($role as $val)
                    <option value="{{ $val }}" @if($user->role == $val) selected @endif>{{ ucwords($val) }}</option>
                @endforeach
            </select>
            <label>Role</label>
            <input type="hidden" name="role" value="{{ $user->role }}"/>
        </div>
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