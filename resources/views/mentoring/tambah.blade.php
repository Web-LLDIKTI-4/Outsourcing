<form method="post" id="form-create" action="{{ url('mentoring/store') }}">
    @csrf
    @method('PUT')
    <x-table 
        tableId="tabel-data"
        :ajaxUrl="route('mentoring.addserver')"
        :withSearch="true"
        :headers="[
            ['title' => 'No', 'attr' => 'width=\'1\'', 'priority' => 1],
            ['title' => 'Nama Pegawai', 'priority' => 2],
            ['title' => 'Email'],
            ['title' => 'Phone'],
            ['title' => '<input type=checkbox id=checkAll> Aksi'],
        ]"
        :columns="[
            ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
            ['data' => 'nama', 'name' => 'nama'],
            ['data' => 'email', 'name' => 'email'],
            ['data' => 'phone', 'name' => 'phone'],
            ['data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false],
        ]"
    />
    <hr>
    <x-button type="submit" id="btnSubmit_form-create" class="btn-primary" title="Simpan Data">
        <i class="ri-save-line me-2"></i>
        Simpan
    </x-button>
</form>

<br>

<script>
// Function to uncheck all checkboxes
function uncheckAllCheckboxes() {
    $("input[name='createuser[]']").prop('checked', false);
    $('#checkAll').prop('checked', false);
}

$('#modalku').on('show.bs.modal', function (e) {
    uncheckAllCheckboxes();
});

// Check all functionality
$(document).on('change', '#checkAll', function() {
    var table = $('#tabel-data').DataTable();
    table.$("input[name='createuser[]']").prop('checked', $(this).prop('checked'));
});

$(function () {
    var table = $('#tabel-data').DataTable();

    $("#form-create").on("submit", function(e){
        e.preventDefault();
        var uniqueCheckedCheckboxes = [];

        table.$("input[name='createuser[]']:checked").each(function () {
            var value = $(this).val();
            if (!uniqueCheckedCheckboxes.includes(value)) {
                uniqueCheckedCheckboxes.push(value);
            }
        });

        var formData = $(this).serializeArray().filter(function (item) {
            return item.name !== 'createuser[]';
        });

        $.each(uniqueCheckedCheckboxes, function (index, value) {
            formData.push({ name: 'createuser[]', value: value });
        });

        var action = $(this).attr("action");
        var id = $(this).attr("id");
        var btnHtml = $("#btnSubmit_"+id).html();
        
        $.ajax({
            url: action,
            type:'POST',
            data: formData,
            beforeSend:function(){
                $("#btnSubmit_"+id).prop("disabled",true);
                $("#btnSubmit_"+id).html("<span class='spinner-grow spinner-grow-sm' role='status' aria-hidden='true'></span> Loading...");			
            },
            complete:function(){
                $("#btnSubmit_"+id).prop("disabled",false);
                $("#btnSubmit_"+id).html(btnHtml);	
            },
            success: function(data) {                
                if(data.success === true){  
                    toastr.success(data.message || 'Data berhasil disimpan');
                    // Reload tabel-data untuk menampilkan data baru
                    table.ajax.reload();
                    uncheckAllCheckboxes();
                    // Reload dataTable utama
                    var mainTable = $('#dataTable').DataTable();
                    mainTable.ajax.reload();    
                }else{
                    toastr.error(data.message || 'Terjadi kesalahan');
                }
            },
            error:function(xhr,ajaxOptions,thrownError){
                alert(xhr.status+"\n"+xhr.responseText+"\n"+thrownError);				
            }	
        });
    });
}); 
</script>
