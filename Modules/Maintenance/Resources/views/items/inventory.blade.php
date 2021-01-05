@extends('layouts.main')

@section('pageContent')

    {{-- <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">    {{__('maintenance::maintenance.add_new_item')}}</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>

        </div>
    </div> --}}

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


                                    {{-- <th>{{__('maintenance::maintenance.options')}} </th> --}}
                                </tr>
                                </thead>
                                <tbody>
                                {{--@forelse($items as $item)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$item->item_name_ar}} / {{$item->item_name_en}}</td>
                                        <td>{{$item->alpha_code}} </td>
                                        <td>{{$item->itemSecondaryUnit->unit_name_en}} </td>
                                        <td>{{$item->item_description}}</td>
                                        <td>
                                            <img src="{{ url(Storage::url($item->item_image)) }}" class="img-responsive img-rounded" style="width: 80px;height:80px;" loading=lazy>
                                        </td>
                                        <td>{{$item->entries()->sum('secondary_unit_quantity')}} </td>
                                        <td>{{$item->total_entry_price}} </td>
                                        <td>{{$item->issues()->sum('secondary_quantity')}} </td>
                                        <td>{{$item->total_issue_price}} </td>
                                        <td>{{$item->secondary_quantity}} </td>
                                        <td>{{$item->price}} </td>


                                        --}}{{-- <td>
                                          <a href="/maintenance/items/{{$item->id}}">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-info"></i>
                                                </button>
                                          </a>
                                        </td> --}}{{--
                                    </tr>
                                @empty
                                @endforelse--}}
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
            //CSV Sheet
            //     {
            //         extend:    'csvHtml5',
            //         text:      '<i class="fa fa-file-o"></i>',
            //         titleAttr: 'CSV'
            //     },
            //PDF FILE
            // {
            //     extend:    'pdfHtml5',
            //     text:      '<i class="fa fa-file-pdf-o"></i>',
            //     titleAttr: 'PDF',
            //     orientation: 'landscape',
            //     pageSize: 'LEGAL',
            //     image: 'http://al-shahin.lo/img/logo.png',
            //     width: 150,
            //     opacity: 0.5,
            //     messageTop: 'PDF created by Buttons for DataTables.',
            //     filename: 'Data export',
            //     defaultStyle: {
            //        font: 'ArefRuqaa'
            //     }
            // },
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
        ajax: window.location.href,//sys_base_url+'/strumis/customers',
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData:1, searchable:false },
            {data: 'id', name: 'id',visible:false},
            {data: 'item_name', name: 'item_name'},
            {data: 'alpha_code', name: 'alpha_code'},
            {data: 'itemSecondaryUnit.unit_name_en', name: 'itemSecondaryUnit.unit_name_en'},
            {data: 'item_description', name: 'item_description'},
            {data: 'item_image', name: 'item_image'},
            {data: 'entryQty', name: 'entryQty'},
            {data: 'total_entry_price', name: 'total_entry_price'},
            {data: 'issueQty', name: 'issueQty'},
            {data: 'total_issue_price', name: 'total_issue_price'},
            {data: 'secondary_quantity', name: 'secondary_quantity'},
            {data: 'price', name: 'price'}/*,
            {data: 'tbl_options', name: 'tbl_options'}*/
        ],
        order: [[ 1, "desc" ]]
    });
});
</script>
@endsection
