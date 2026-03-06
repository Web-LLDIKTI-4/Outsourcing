@extends('layouts/template')
@section('container')
<x-header-page 
    title="Kehadiran" 
    subtitle="Daftar Kehadiran"
/>

<div class="card">
    @if (auth()->user()->role == 'pegawai')
        <div class="card-header">
            <a class="btn btn-sm btn-primary modalButton" href="#modalku" data-bs-toggle="modal" data-src="{{ route('kehadiran.addizin') }}" title="Laporan Izin"><i class="ri-calendar-todo-line pe-1"></i> Laporan Izin</a>
            <a class="btn btn-sm btn-primary modalButton" href="#modalku" data-bs-toggle="modal" data-src="{{ route('kehadiran.add') }}" title="Laporan Kehadiran"><i class="ri-calendar-todo-line pe-1"></i> Laporan Kehadiran</a>
        </div>
    @endif
    <x-loading />
</div>
<x-script url="kehadiran/listdata"/>
@stop 