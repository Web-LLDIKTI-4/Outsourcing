@extends('layouts/template')
@section('container')

<x-header-page 
    title="Laporan Bulanan Supervisor" 
    subtitle="Daftar Laporan Bulanan Supervisor"
/>

<div class="card">
    <div class="card-header">
        @if (Auth::user()->role == 'supervisor')
            <div class="alert alert-info">
                Pilih tahun dan bulan yang belum terisi untuk menambahkan laporan bulanan baru.
            </div>
        @endif
        <div class="d-flex flex-column flex-md-row gap-3">
            <div class="col form-group form-floating form-floating-outline">
                <select name="tahun" id="filter_tahun" class="form-control form-control-sm">
                    <option value="" selected>-- Semua Tahun --</option>
                    @for($th=date('Y')-1; $th<=date('Y'); $th++)
                        <option value="{{ $th }}" @if($th == date("Y")) selected @endif>{{ $th }}</option>
                    @endfor
                </select>
                <label>Pilih Tahun</label>
            </div>
            <div class="col form-group form-floating form-floating-outline">
                <select name="bulan" id="filter_bulan" class="form-control form-control-sm">
                    <option value="" selected>-- Semua Bulan --</option>
                    @foreach ($namaBulan as $nomorBulan => $bulan)
                        <option value="{{ $nomorBulan }}" @if($nomorBulan == date("m")) selected @endif>{{ $bulan }}</option>
                    @endforeach
                </select>
                <label> Pilih Bulan </label>
            </div>
            <button type="button" id="btn-filter" class="btn btn-success">
                <i class="ri-filter-2-line me-2"></i>
                Filter
            </button>
            
            @if (Auth::user()->role == 'supervisor')
                <button type="button" id="btn-tambah-laporan" class="btn btn-primary" title="Tambah Laporan Bulanan Mentor">
                    <i class="ri-add-line me-2"></i>
                    Tambah / Edit Laporan Bulanan
                </button>
            @endif
        </div>
    </div>
    <x-loading />
</div>
<x-script url="laporan-bulanan/listdata" />
<script>
$(function(){
    // Filter button handler
    $('#btn-filter').on('click', function(){
        console.log('filter clicked');
        var tahun = $('#filter_tahun').val();
        var bulan = $('#filter_bulan').val();
        var table = $('#dataTable').DataTable();
        table.ajax.url("{{ route('laporan-bulanan.listdataserver') }}?tahun=" + tahun + "&bulan=" + bulan).load();
    });

    $('#btn-tambah-laporan').on('click', function(){
        console.log('tambah laporan clicked');
        var tahun = $('#filter_tahun').val();
        var bulan = $('#filter_bulan').val();
        var url = "{{ route('laporan-bulanan.add') }}?tahun=" + tahun + "&bulan=" + bulan;
        
        // Tampilkan modal
        $('#modalku').modal('show');
        
        // Load konten dengan parameter tahun dan bulan
        $('#modalku .modal-body').html('<div class="text-center p-4"><i class="ri-loader-4-line ri-spin ri-2x"></i></div>');
        $('#modalku .modal-body').load(url, function(){
            // Init select2 if any
            $(this).find('.select2').each(function(){
                $(this).select2({
                    dropdownParent: $('#modalku')
                });
            });
        });
    });
});
</script>
@stop 