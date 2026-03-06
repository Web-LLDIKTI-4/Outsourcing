<form method="post" action="{{ route('user.store') }}" class="ajax-form" data-table="dataTable-user">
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
            <input type="text" name="password" class="form-control form-control-sm">
            <label>Password</label>
        </div>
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
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_tambah-user">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>