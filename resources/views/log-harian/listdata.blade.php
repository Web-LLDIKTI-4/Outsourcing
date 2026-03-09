@if (in_array(Auth::user()->role, ['admin', 'supervisor'])) 
    <x-table 
        tableId="dataTable"
        :ajaxUrl="route('log-harian.listdataserver')"
        :withSearch="true"
        :headers="[
            ['title' => 'No', 'priority' => 1],
            ['title' => 'Nama Pegawai'],
            ['title' => 'Email', 'priority' => 2],
            ['title' => 'Jabatan'],
            ['title' => 'Jumlah'],
            ['title' => 'Aksi'],
        ]"
        :columns="[
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
            ['data' => 'name', 'name' => 'name'],
            ['data' => 'email', 'name' => 'email'],
            ['data' => 'jabatan', 'name' => 'jabatan'],
            ['data' => 'jumlah_log', 'name' => 'jumlah_log', 'className' => 'text-center'],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
        ]"
    />
@else
    <x-table 
        tableId="dataTable"
        :ajaxUrl="route('log-harian.showserver', Auth::id())"
        :withSearch="true"
        :headers="[
            ['title' => 'No', 'priority' => 1],
            ['title' => 'Tanggal', 'attr' => 'width=200', 'priority' => 2],
            ['title' => 'Volume'],
            ['title' => 'Satuan'],
            ['title' => 'Deskripsi'],
            ['title' => 'Aksi'],
        ]"
        :columns="[
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
            ['data' => 'tanggal', 'name' => 'tanggal', 'className' => 'text-center'],
            ['data' => 'volume', 'name' => 'volume'],
            ['data' => 'satuan', 'name' => 'satuan'],
            ['data' => 'deskripsi', 'name' => 'deskripsi'],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
        ]"
    />
@endif

<hr />
<div>
    <x-button class="btn-success mb-3 w-fit" route="{{ route('log-harian.export') }}">
        <i class="ri-file-excel-2-line me-3"></i> Export Data
    </x-button>
</div>