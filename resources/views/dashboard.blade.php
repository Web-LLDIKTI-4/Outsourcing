@extends('layouts/template')
@section('title','Home')
@section('container')
<div class="container-xxl container-p-y">
    <h1>Ini adalah dashboard {{ Auth::user()->role == 'admin' ? 'Admin' : (Auth::user()->role == 'supervisor' ? 'Supervisor' : 'Pegawai') }}.</h1>
</div>
@stop 