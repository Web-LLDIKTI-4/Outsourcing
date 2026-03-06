@extends('layouts/template')
@section('container')
<x-header-page 
    title="Log Harian Pegawai" 
    subtitle="Daftar Log Harian Pegawai"
/> 

<div class="card">
    <div class="card-header">
        <x-button class="btn-sm btn-primary" modal="modalku" modalSrc="{{ route('log-harian.add') }}" title="Tambah Log Harian">
            <i class="ri-add-line me-3"></i> 
            Tambah Log Harian Pegawai
        </x-button>
    </div>
    <x-loading />
</div>
<x-script url="logkegiatan/listdata"/>
@stop 