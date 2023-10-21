@extends('layouts.main')

@section('pageContent')
    {{--Start Item  Index --}}
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.items')}} </h6>
                </div>
                <div class="clearfix"></div>
            </div><br>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table  class="table table-hover table-condensed table-bordered display txt-center" style="width: 100%;" id="tblMaintenanceInv">
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>id</th>
                                    <th>{{__('maintenance::maintenance.item_name')}} </th>
                                    <th>{{__('maintenance::maintenance.alpha_code')}} </th>
                                    <th>{{__('maintenance::maintenance.unit')}} </th>
                                    <th>{{__('maintenance::maintenance.item_description')}} </th>
                                    <th>{{__('maintenance::maintenance.photo')}} </th>
                                    <th>{{__('maintenance::maintenance.entriesQuantity')}}  </th>
                                    <th>{{__('maintenance::maintenance.entryPrice')}}  </th>
                                    <th>{{__('maintenance::maintenance.issuesQuantity')}}  </th>
                                    <th>{{__('maintenance::maintenance.issuePrice')}}  </th>
                                    <th>{{__('maintenance::maintenance.qty')}}  </th>
                                    <th>{{__('maintenance::maintenance.price')}}  </th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{--End Of unit Index--}}

@endsection

@section('addCustomScripts')
<script>
$(document).ready(function () {
    $('table#tblMaintenanceInv').dataTable( {
        dom: 'Blfrtip',
        buttons: [
            //Copy Table
            {
                extend:    'copyHtml5',
                text:      '<i class="fa fa-copy"></i>',
                titleAttr: 'Copy'
            },
            //EXCEl Sheet
            {
                extend:    'excelHtml5',
                text:      '<i class="fa fa-file-excel-o"></i>',
                titleAttr: 'Excel'
            },
            //PRINT Table
            {
                extend: 'print',
                text: '<i class="fa fa-print"></i>',
                exportOptions: {
                    columns: ':visible'
                },
                customize: function ( win ) {
                    $(win.document.body)
                        .css( 'font-size', '10pt' )
                }
            },
            //JSON Collection
            {
                text: '<i class="fa fa-file-code-o"></i>',
                titleAttr: 'JSON Collection',
                action: function ( e, dt, button, config ) {
                    var data = dt.buttons.exportData();

                    $.fn.dataTable.fileSave(
                        new Blob( [ JSON.stringify( data ) ] ),
                        'Export.json'
                    );
                }
            },
            //HIDE Colmuns
            {
                extend:    'colvis',
                colvis: 'Change columns',
                columnText: function ( dt, idx, title ) {
                    return (idx+1)+': '+title;
                },
                text:      '<i class="fa fa-spin fa-eye-slash"></i>',
                titleAttr: 'Column visibility'
            },

        ],
        stateSave: true,
        lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
        processing: true,
        serverSide: true,
        ajax: window.location.href,
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData:1, searchable:false },
            {data: 'id', name: 'id',visible:false},
            {data: 'item_name', name: 'item_name'},
            {data: 'alpha_code', name: 'alpha_code'},
            {data: 'itemSecondaryUnit.unit_name_en', name: 'itemSecondaryUnit.unit_name_en'},
            {data: 'item_description', name: 'item_description'},
            {data: 'item_image', name: 'item_image'},
            {data: 'entryQty', name: 'entryQty', searchable:false,orderable:false},
            {data: 'total_entry_price', name: 'total_entry_price', searchable:false,orderable:false},
            {data: 'issueQty', name: 'issueQty', searchable:false,orderable:false},
            {data: 'total_issue_price', name: 'total_issue_price', searchable:false,orderable:false},
            {data: 'secondary_quantity', name: 'secondary_quantity', searchable:false,orderable:false},
            {data: 'price', name: 'price', searchable:false,orderable:false}
        ],
        order: [[ 1, "desc" ]]
    });
});
</script>
@endsection
