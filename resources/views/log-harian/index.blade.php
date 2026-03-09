@extends('layouts/template')
@section('container')

<x-header-page 
    title="Log Harian Pegawai" 
    subtitle="Daftar Log Harian Pegawai"
/>

<div class="card">
    <x-loading />
</div>
<x-script url="log-harian/listdata" />
@stop 