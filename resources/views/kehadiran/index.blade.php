@extends('layouts/template')
@section('container')
<x-header-page 
    title="Kehadiran Pegawai" 
    subtitle="Daftar Kehadiran Pegawai"
/>

<div class="card">
    <x-loading />
</div>
<x-script url="kehadiran/listdata"/>
@stop 