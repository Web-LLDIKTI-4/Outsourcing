<form method="post" action="{{ route('user.update', $data->id) }}" class="ajax-form" data-table="dataTable-user">
    @csrf
    @method('PUT')
    <input type="hidden" name="id" value="{{ $data->id }}">
    <div class="row">   
        <div class="form-group col form-floating form-floating-outline mb-6">
            <input type="text" name="name" class="form-control form-control-sm" value="{{ $data->name }}" >
            <label>Nama</label>
        </div>
        <div class="form-group col form-floating form-floating-outline mb-6">
            <input type="text" name="email" class="form-control form-control-sm" value="{{ $data->email }}">
            <label>Email</label>
        </div>
    </div>
    <div class="row">   
        <div class="form-group col form-floating form-floating-outline mb-6">
            <input type="text" name="password" class="form-control form-control-sm">
            <label>Password</label>
        </div>
        <div class="form-group col form-floating form-floating-outline mb-6">
            <select id="role" class="form-control form-control-sm">
                <option value="" selected>-- Pilih --</option>
                @foreach($role as $val)
                    <option value="{{ $val }}" @if($data->role == $val) selected @endif>{{ ucwords($val) }}</option>
                @endforeach
            </select>
            <label>Role</label>
            <input type="hidden" name="role" value="{{$data->role}}"/>
        </div>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_ubah-user">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>