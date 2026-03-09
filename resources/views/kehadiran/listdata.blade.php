@php
    $headers = [];
    $columns = [];
    
    if (in_array(Auth::user()->role, ['admin', 'supervisor'])) {
        $headers = [
            ['title' => 'No', 'attr' => 'width=1'],
            ['title' => 'Tanggal'],
            ['title' => 'Nama Pegawai'],
            ['title' => 'Status kehadiran'],
            ['title' => 'Jam Masuk'],
            ['title' => 'Jam Pulang'],
        ];

        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
            ['data' => 'tanggal', 'name' => 'tanggal', 'className' => 'text-center'],
            ['data' => 'user.name', 'name' => 'user.name'],
            ['data' => 'status', 'name' => 'status', 'className' => 'text-center'],
            ['data' => 'waktu_masuk', 'name' => 'waktu_masuk', 'className' => 'text-center'],
            ['data' => 'waktu_pulang', 'name' => 'waktu_pulang', 'className' => 'text-center']
        ];
    } else {
        $headers = [
            ['title' => 'No', 'attr' => 'width=1'],
            ['title' => 'Tanggal'],
            ['title' => 'Status kehadiran'],
            ['title' => 'Jam Masuk'],
            ['title' => 'Jam Pulang'],
        ];

        $columns = [
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
            ['data' => 'tanggal', 'name' => 'tanggal', 'className' => 'text-center'],
            ['data' => 'status', 'name' => 'status', 'className' => 'text-center'],
            ['data' => 'waktu_masuk', 'name' => 'waktu_masuk', 'className' => 'text-center'],
            ['data' => 'waktu_pulang', 'name' => 'waktu_pulang', 'className' => 'text-center'],
        ];
    }
@endphp

<x-table 
    tableId="dataTable"
    :ajaxUrl="route('kehadiran.listdataserver')"
    :headers="$headers"
    :columns="$columns"
/>
<hr>

<div>
    @if (in_array(Auth::user()->role, ['admin', 'supervisor']))
        <x-button class="btn-success mb-3 w-fit" route="{{ route('kehadiran.export') }}">
            <i class="ri-file-excel-2-line me-3"></i> Export Data
        </x-button>
    @else
        <x-button class="btn-success mb-3 w-fit" route="{{ route('kehadiran.export', Auth::user()->id) }}">
            <i class="ri-file-excel-2-line me-3"></i> Export Data
        </x-button>
    @endif
</div>