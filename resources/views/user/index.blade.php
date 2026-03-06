@extends('layouts/template')
@section('container')
<x-header-page 
    title="Kelola User" 
    subtitle="Daftar User"
/>

<div class="card">
    <div class="card-header d-flex flex-column flex-md-row gap-3">
        <a href="#modalku" data-bs-toggle="modal" class="btn btn-primary btn-sm modalButton" data-src="{{ route('pegawai.add') }}" title="Tambah Pegawai">
            <i class="ri-user-add-line me-2"></i>
            Tambah Pegawai
        </a>
        <a href="#modalku" data-bs-toggle="modal" class="btn btn-primary btn-sm modalButton" data-src="{{ route('user.add') }}" title="Tambah Non Pegawai">
            <i class="ri-user-add-line me-2"></i>
            Tambah Non Pegawai
        </a>
        {{-- <a href="#modalku" data-bs-toggle="modal" class="btn btn-primary btn-sm modalButton" data-src="{{ url('user/adduserpt') }}" title="Buat User">tambah user perguruan tinggi</a> --}}
    </div>
    <x-loading />
</div>
<x-script url="user/listdata" />
@stop 