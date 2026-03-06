@extends('layouts/template')
@section('container')

<x-header-page 
    title="Mentoring Pegawai" 
    subtitle="Daftar Mentoring Pegawai"
/>

<div class="card">
    <div class="card-header">
        <x-button 
            modal="modalku" 
            modalSrc="{{ route('mentoring.add') }}" 
            title="Tambah Mentor / Pegawai"
            icon="ri-add-line me-1"
        >Tambah Mentor / Pegawai</x-button>
    </div>
    <x-loading />
</div>
<x-script url="mentoring/listdata" modalSize="modal-xl" />
@stop 