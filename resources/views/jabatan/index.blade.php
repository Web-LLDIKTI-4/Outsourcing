@extends('layouts/template')
@section('container')

<x-header-page 
    title="Jabatan Pegawai" 
    subtitle="Daftar Jabatan Pegawai"
/>

<div class="card">
    <div class="card-header">
        <x-button type="button" data-bs-toggle="modal" data-bs-target="#modalku" data-src="{{ route('jabatan.add') }}" class="btn btn-primary btn-sm modalButton" title="Tambah Data">
            <i class="ri-play-list-add-line me-2"></i>
            Tambah Data
        </x-button>
    </div>
    <x-loading />
</div>
<x-script url="jabatan/listdata" />
@stop 