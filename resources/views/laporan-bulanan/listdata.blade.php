<x-table 
    tableId="dataTable"
    :ajaxUrl="route('laporan-bulanan.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'priority' => 1],
        ['title' => 'Tahun'],
        ['title' => 'Bulan'],
        ['title' => 'Tautan'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'tahun', 'name' => 'tahun'],
        ['data' => 'bulan', 'name' => 'bulan'],
        ['data' => 'tautan', 'name' => 'tautan'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>