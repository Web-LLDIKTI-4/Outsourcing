@props([
    'tableId' => 'dataTable',
    'ajaxUrl' => '',
    'columns' => [],
    'headers' => [],
    'withSearch' => false,
    'responsive' => true,
])

@if($responsive)
<style>
    /* Custom +/- responsive control */
    #{{ $tableId }} td.dtr-control {
        position: relative;
        cursor: pointer;
    }
    /* Hide button by default */
    #{{ $tableId }} td.dtr-control::before {
        display: none;
    }
    /* Only show button when table has hidden columns (collapsed state) */
    #{{ $tableId }}.collapsed td.dtr-control::before {
        content: '+';
        display: inline-block;
        width: 18px;
        height: 18px;
        line-height: 16px;
        text-align: center;
        font-size: 12px;
        font-weight: bold;
        color: #fff;
        background-color: #696cff;
        border-radius: 3px;
        margin-right: 6px;
        box-shadow: none !important;
        border: none !important;
        vertical-align: middle;
        position: relative;
        top: -1px;
    }
    #{{ $tableId }}.collapsed tr.dt-hasChild td.dtr-control::before {
        content: '-';
        background-color: #ff3e1d;
    }
</style>
@endif

<div class="row">
    <div class="col-12">
        <table class="table table-bordered table-sm" id="{{ $tableId }}">
            <thead>
                <tr>
                    @foreach($headers as $header)
                        <th class="text-center" {!! isset($header['attr']) ? $header['attr'] : '' !!}
                            @if($responsive && isset($header['priority']))
                                data-priority="{{ $header['priority'] }}"
                            @endif>
                            {!! $header['title'] !!}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                {{-- Content here --}}
            </tbody>
        </table>
    </div>
</div>

<script type="text/javascript">
    $(function () {
        var table = $('#{{ $tableId }}').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ $ajaxUrl }}",
            columns: @json($columns),
            @if($responsive)
            responsive: {
                details: {
                    type: 'inline',
                    renderer: function (api, rowIdx, columns) {
                        var data = $.map(columns, function (col, i) {
                            return col.hidden ?
                                '<tr >' +
                                    '<td class="fw-bold" style="width:20%;">' + col.title + '</td> ' +
                                    '<td style="width:50px;">:</td>' +
                                    '<td class="text-start">' + col.data + '</td>' +
                                '</tr>' :
                                '';
                        }).join('');

                        return data ? $('<table class="table table-sm mb-0"/>').append(data) : false;
                    }
                }
            },
            @endif
            @php
                $specialTargets = [];
                foreach($columns as $index => $col) {
                    if(in_array($col['name'] ?? '', ['DT_RowIndex', 'action'])) {
                        $specialTargets[] = $index;
                    }
                }
            @endphp
            columnDefs: [
                @if($withSearch)
                {
                    render: function (data, type, full, meta) {
                        return "<div class='text-wrap'>" + data + "</div>";
                    },
                    targets: '_all'
                },
                @endif
                {
                    width: '1',
                    className: 'text-center',
                    targets: @json($specialTargets)
                }
            ],
        });
    });
</script>
