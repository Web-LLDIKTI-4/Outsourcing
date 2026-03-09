@extends('layouts/template')
@section('container')

<x-header-page 
    title="Log Harian Pegawai" 
    subtitle="Rincian Log Harian"
/>

<div class="card p-4">
    <x-table 
        tableId="dataTable"
        :ajaxUrl="route('log-harian.showserver', $user->id)"
        :withSearch="false"
        :headers="array_merge([
            ['title' => 'No', 'priority' => 1],
            ['title' => 'Tanggal', 'attr' => 'width=200', 'priority' => 2],
            ['title' => 'Deskripsi'],
            ['title' => 'Volume', 'attr' => 'width=50'],
            ['title' => 'Satuan', 'attr' => 'width=75'],
        ], Auth::user()->role === 'pegawai' ? [['title' => 'Aksi', 'attr' => 'width=100']] : [])"
        :columns="array_merge([
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
            ['data' => 'tanggal', 'name' => 'tanggal', 'className' => 'text-center'],
            ['data' => 'deskripsi', 'name' => 'deskripsi'],
            ['data' => 'volume', 'name' => 'volume', 'className' => 'text-center'],
            ['data' => 'satuan', 'name' => 'satuan'],
        ], Auth::user()->role === 'pegawai' ? [['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center']] : [])"
    />

    <hr />
    <div>
        <x-button class="btn-success mb-3 w-fit" route="{{ route('log-harian.export', ['id' => $user->id]) }}">
            <i class="ri-file-excel-2-line me-3"></i> Export Data
        </x-button>
    </div>
</div>

@stop 