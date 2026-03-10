@extends('layouts/template')
@section('container')
<x-header-page 
    title="Kehadiran Supervisor" 
    subtitle="Daftar Kehadiran Supervisor"
/>

<div class="card">
    <x-loading />
</div>
<x-script url="kehadiran/listdataspv"/>
@stop 