@extends('layouts/template')
@section('container')
<x-header-page 
    title="Kehadiran" 
    subtitle="Daftar Kehadiran"
/>

<div class="card">
    <x-loading />
</div>
<x-script url="kehadiran/listdata"/>
@stop 