@if (in_array(Auth::user()->role, ['admin', 'supervisor'])) 
    <x-table 
        tableId="dataTable"
        :ajaxUrl="route('log-harian.listdataserver')"
        :withSearch="true"
        :headers="[
            ['title' => 'No', 'priority' => 1],
            ['title' => 'Nama Pegawai', 'priority' => 2],
            ['title' => 'Jabatan'],
            ['title' => 'Jumlah'],
            ['title' => 'Aksi'],
        ]"
        :columns="[
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
            ['data' => 'name', 'name' => 'name'],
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
            ['title' => 'Deskripsi'],
            ['title' => 'Volume', 'attr' => 'width=50'],
            ['title' => 'Satuan', 'attr' => 'width=50'],
            ['title' => 'Aksi'],
        ]"
        :columns="[
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
            ['data' => 'tanggal', 'name' => 'tanggal', 'className' => 'text-center'],
            ['data' => 'deskripsi', 'name' => 'deskripsi'],
            ['data' => 'volume', 'name' => 'volume', 'className' => 'text-center'],
            ['data' => 'satuan', 'name' => 'satuan'],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
        ]"
    />
@endif

<hr />
<div>
    @if (in_array(Auth::user()->role, ['admin', 'supervisor']))
        <x-button class="btn-success mb-3 w-fit" route="{{ route('log-harian.export') }}">
            <i class="ri-file-excel-2-line me-3"></i> Export Data
        </x-button>
    @else
        <x-button class="btn-success mb-3 w-fit" route="{{ route('log-harian.export', Auth::id()) }}">
            <i class="ri-file-excel-2-line me-3"></i> Export Data
        </x-button>
    @endif
</div>