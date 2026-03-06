<x-table 
    tableId="dataTable-user"
    :ajaxUrl="route('user.listdataserver')"
    :withSearch="true"
    :headers="[
        ['title' => 'No', 'priority' => 1],
        ['title' => 'Nama', 'priority' => 2],
        ['title' => 'Email'],
        ['title' => 'NIDN / NIP'],
        // ['title' => 'Tim Kerja'],
        ['title' => 'Role'],
        ['title' => 'Aksi'],
    ]"
    :columns="[
        ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
        ['data' => 'name', 'name' => 'name'],
        ['data' => 'email', 'name' => 'email'],
        ['data' => 'nidn', 'name' => 'nidn'],
        // ['data' => 'tim_kerja', 'name' => 'tim_kerja'],
        ['data' => 'role', 'name' => 'role', 'className' => 'text-center'],
        ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
    ]"
/>
