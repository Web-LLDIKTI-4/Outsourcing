@extends('layouts/template')
@section('container')

<x-header-page 
    title="Tim Kerja" 
    subtitle="Daftar Tim Kerja"
/>

<div class="card">
    <div class="card-header">
        <x-button type="button" data-bs-toggle="modal" data-bs-target="#modalku" data-src="{{ route('tim-kerja.add') }}" class="btn btn-primary btn-sm modalButton" title="Tambah Data">
            <i class="ri-play-list-add-line me-2"></i>
            Tambah Data
        </x-button>
    </div>
    <x-loading />
</div>

<x-script url="tim-kerja/listdata" />
@stop 