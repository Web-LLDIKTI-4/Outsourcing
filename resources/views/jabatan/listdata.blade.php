<x-table 
    tableId="dataTable"
    :ajaxUrl="route('jabatan.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
        ['title' => 'Tim Kerja', 'priority' => 2],
        ['title' => 'Jabatan Pegawai'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex'],
        ['data' => 'tim_kerja', 'name' => 'tim_kerja'],
        ['data' => 'jabatan', 'name' => 'jabatan'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>