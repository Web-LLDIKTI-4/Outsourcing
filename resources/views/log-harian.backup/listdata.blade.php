

<x-table 
    tableId="dataTable"
    :ajaxUrl="route('logkegiatan.listdataserver')"
    :headers="[
        ['title' => 'No', 'attr' => 'width=1'],
        ['title' => 'Tanggal'],
        ['title' => 'Deskripsi'],
        ['title' => 'Volume'],
        ['title' => 'Satuan'],
        ['title' => 'KPI'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex'],
        ['data' => 'tanggal', 'name' => 'tanggal'],
        ['data' => 'deskripsi', 'name' => 'deskripsi'],
        ['data' => 'volume', 'name' => 'volume'],
        ['data' => 'satuan', 'name' => 'satuan'],
        ['data' => 'nama_kpi', 'name' => 'nama_kpi'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>