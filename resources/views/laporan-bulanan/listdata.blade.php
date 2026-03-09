<x-table 
    tableId="dataTable"
    :ajaxUrl="route('laporan-bulanan.listdataserver')"
    :withSearch="true"
    :headers="array_merge(
        [['title' => 'No', 'priority' => 1]],
        auth()->user()->role === 'admin' ? [['title' => 'Nama Supervisor']] : [],
        [
            ['title' => 'Bulan'],
            ['title' => 'Tahun'],
            ['title' => 'Deskripsi'],
        ],
        auth()->user()->role === 'admin' ? [] : [['title' => 'Aksi']]
    )"
    :columns="array_merge(
        [['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false]],
        auth()->user()->role === 'admin' ? [['data' => 'nama_supervisor', 'name' => 'nama_supervisor']] : [],
        [
            ['data' => 'bulan', 'name' => 'bulan'],
            ['data' => 'tahun', 'name' => 'tahun'],
            ['data' => 'deskripsi', 'name' => 'deskripsi'],
        ],
        auth()->user()->role === 'admin' ? [] : [['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center']]
    )"
/>