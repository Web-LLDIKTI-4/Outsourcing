<div class="divider">
  <div class="divider-text"><h4><i class="ri-calendar-todo-line"></i> {{ date("Y-m-d") }}</h4></div>
</div>
<span id="tanggal_error" class="text-danger d-flex justify-content-center"></span>
<form class="ajax-form" method="post" action="{{ route('kehadiran.storeizin') }}">
    @csrf
    @method('POST')

    <div class="form-group form-floating form-floating-outline mb-6">
        <select name="status_kehadiran" class="form-control form-control-sm">
            @if($status_kehadiran) 
                @foreach($status_kehadiran as $row)
                    <option value="{{$row}}">{{ ucfirst($row) }}</option>
                @endforeach
            @endif
        </select>
        <label>Status Izin</label>
    </div>
    <div class="form-group form-floating form-floating-outline mb-6">
        <textarea name="keterangan" class="form-control"></textarea>
        <label>Keterangan</label>
    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_form-tambahizin" class="btn-primary">
        <i class="ri-save-3-line ri-16px me-2"></i>
        Simpan
    </x-button>
</form>