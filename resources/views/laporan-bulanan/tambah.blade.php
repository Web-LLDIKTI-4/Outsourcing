<form class="ajax-form" method="post" action="{{ route('laporan-bulanan.store') }}" data-table="laporan-bulanan-dataTable">
    @csrf
    @method('PUT')

    <input type="hidden" name="bulan" value="{{$bulan}}">
    <input type="hidden" name="tahun" value="{{$tahun}}">
    <div class="alert alert-info">
        Panduan Pengisian Log Bulanan Mentor : <br />
        1. Bagaimana aktifitas mentoring dan koordinasi dengan mahasiswa ? <br />
        2. Tantangan apa yang dihadapi selama di melakukan mentoring dan berikan alternatif solusi untuk menghadapainya ? <br />
        3. Apa saja dan jelaskan pengembangan pengetahuan dan kompetensi (hardskill maupun softskill) mahasiswa yang telah dicapai ? <br />
        4. Bagaimana capaian KPI para mentee selama proses magang dan berikan penjelasannya? <br />
        minimal 200 kata (angka dan tanda baca tidak di hitung kata).
    </div>
    <div class="form-group mb-6">
        <label class="form-label">Log bulanan : Bulan <b>{{ Carbon\Carbon::create()->month($bulan)->format('F')}}</b> Tahun <b>{{ $tahun }}</b></label>
        <textarea class="form-control" name="deskripsi" rows="10">@if($isi){{ $isi->deskripsi }}@endif</textarea>
        {{-- <p id="wordCount">Jumlah kata: 0</p> --}}
    </div>
    <span id="deskripsi_error" class="text-danger"></span>
    
    <div class="form-group form-floating form-floating-outline mb-6">
        <input type="text" class="form-control" name="tautan" value="@if($isi){{ $isi->tautan }}@endif">
        <label>Tautan Dokumen</label>
        <div class="alert alert-info">
        Keterangan : Tautan google drive yang berisikan dokumen laporan bulanan
        </div>

    </div>
    <hr>
    <x-button type="submit" id="btnSubmit_tambah-laporan">
        <i class="ri-save-line me-2"></i> Simpan
    </x-button>
</form>
