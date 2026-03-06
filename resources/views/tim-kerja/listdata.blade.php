<x-table 
    tableId="dataTable"
    :ajaxUrl="route('tim-kerja.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'priority' => 1],
        ['title' => 'Tim Kerja', 'priority' => 2],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'tim_kerja', 'name' => 'tim_kerja'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
    ]"
/>