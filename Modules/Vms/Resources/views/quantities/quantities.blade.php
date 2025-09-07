<div  class="pills-struct">
    <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="store_quantities_tab_menu">
        <li class="active" role="presentation">
            <a aria-expanded="true"  data-toggle="tab" role="tab" id="free_quantities_tab_lnk" href="#free_quantities_table_tab">
                {{__('vms::vehicle.StoreQuantities')}}
            </a>
        </li>
        <li role="presentation">
            <a aria-expanded="true"  data-toggle="tab" role="tab" id="free_compQuantities_tab_lnk" href="#free_compQuantities_table_tab">
                {{__('vms::vehicle.StoreCompQuantities')}}
            </a>
        </li>
        <li role="presentation">
            <a  data-toggle="tab" id="reserved_quantities_table_lnk" role="tab" href="#reserved_quantities_table_tab" aria-expanded="false">
                {{__('vms::vehicle.VehicleItems')}}
            </a>
        </li>
    </ul>
    <div class="tab-content" id="store_quantities_tab">
        <div id="free_quantities_table_tab" class="tab-pane fade active in" role="tabpanel">
            <div class="table-wrap">
                <div class="table-responsive">
                    <table id="itemsFreeQuantitiesTable" class="table table-condensed table-hover table-bordered display txt-center " >
                        <thead class="bg-primary txt-light">
                        <tr>
                            <th>#</th>
                            <th>Id</th>
                            <th>{{__('vms::vehicle.item_code')}}</th>
                            <th>{{__('vms::vehicle.item_type')}}</th>
                            <th>{{__('vms::vehicle.part_number')}}</th>
                            <th>{{__('vms::vehicle.trade_mark')}}</th>
                            <th>{{__('vms::vehicle.unit')}}</th>
                            <th>{{__('vms::vehicle.quantity')}}</th>
                            <th>{{__('vms::vehicle.options')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="free_compQuantities_table_tab" class="tab-pane fade" role="tabpanel">
            <div class="table-wrap">
                <div class="table-responsive">
                    <table id="itemsFreeCompQuantitiesTable" class="table table-condensed table-hover table-bordered display txt-center " style="width: 100%">
                        <thead class="bg-primary txt-light">
                        <tr>
                            <th>#</th>
                            <th>Id</th>
                            <th>{{__('vms::vehicle.item_code')}}</th>
                            <th>{{__('vms::vehicle.item_type')}}</th>
                            <th>{{__('vms::vehicle.part_number')}}</th>
                            <th>{{__('vms::vehicle.trade_mark')}}</th>
                            <th>{{__('vms::vehicle.unit')}}</th>
                            <th>{{__('vms::vehicle.quantity')}}</th>
                            <th>{{__('vms::vehicle.options')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="reserved_quantities_table_tab" class="tab-pane fade" role="tabpanel">
            <div class="table-wrap">
                <div class="table-responsive">
                    <table id="itemsVehicleQuantitiesTable" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                        <thead class="bg-primary txt-light">
                        <tr>
                            <th>#</th>
                            <th>Id</th>
                            <th>{{__('vms::vehicle.item_code')}}</th>
                            <th>{{__('vms::vehicle.item_type')}}</th>
                            <th>{{__('vms::vehicle.part_number')}}</th>
                            <th>{{__('vms::vehicle.trade_mark')}}</th>
                            <th>{{__('vms::vehicle.unit')}}</th>
                            <th>{{__('vms::vehicle.quantity')}}</th>
                            <th>{{__('vms::vehicle.itemFor')}}</th>
                            <th>{{__('vms::vehicle.options')}}</th>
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


@section('addCustomScripts')
    @parent
    <script>
        $(document).ready(function(){
            let itemsFreeQuantitiesTbl = $('table#itemsFreeQuantitiesTable').DataTable({
           dom: 'Blfrtip',
           buttons: [
               //Copy Table
               {
                   extend: 'copyHtml5',
                   text: '<i class="fa fa-copy"></i>',
                   titleAttr: 'Copy'
               },
               //EXCEl Sheet
               {
                   extend: 'excelHtml5',
                   text: '<i class="fa fa-file-excel-o"></i>',
                   titleAttr: 'Excel'
               },
               {
                   extend: 'print',
                   text: '<i class="fa fa-print"></i>',
                   exportOptions: {
                       columns: ':visible'
                   },
                   customize: function (win) {
                       $(win.document.body)
                           .css('font-size', '10pt')
                   }
               },
               //JSON Collection
               {
                   text: '<i class="fa fa-file-code-o"></i>',
                   titleAttr: 'JSON Collection',
                   action: function (e, dt, button, config) {
                       var data = dt.buttons.exportData();

                       $.fn.dataTable.fileSave(
                           new Blob([JSON.stringify(data)]),
                           'Export.json'
                       );
                   }
               },
               //HIDE Colmuns
               {
                   extend: 'colvis',
                   colvis: 'Change columns',
                   columnText: function (dt, idx, title) {
                       return (idx + 1) + ': ' + title;
                   },
                   text: '<i class="fa fa-spin fa-eye-slash"></i>',
                   titleAttr: 'Column visibility'
               },

           ],
           stateSave: true,
           lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
           processing: true,
           serverSide: true,
        //    ajax: window.location.href,//sys_base_url+'/strumis/customers',
            ajax: {
                    url:'{{route('getVehiclesStoreQuantities')}}',
                    data:{
                        table:"ItemsFreeQuantities"
                    }
                },
           columns: [
               {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
               {data: 'id', name: 'id', visible: false},
               {data: 'item_code', name: 'item_code'},
               {data: 'item_type.item_type_name', name: 'itemType.item_type_name'},
               {data: 'item_specifications', name: 'item_specifications'},
               {data: 'item_trademark.trademark_name', name: 'itemTrademark.trademark_name'},
               {data: 'item_unit.item_unit_name', name: 'itemUnit.item_unit_name'},
               {data: 'available_quantity', name: 'available_quantity'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       });

            let itemsFreeCompQuantitiesTbl = $('table#itemsFreeCompQuantitiesTable').DataTable({
                dom: 'Blfrtip',
                buttons: [
                    //Copy Table
                    {
                        extend: 'copyHtml5',
                        text: '<i class="fa fa-copy"></i>',
                        titleAttr: 'Copy'
                    },
                    //EXCEl Sheet
                    {
                        extend: 'excelHtml5',
                        text: '<i class="fa fa-file-excel-o"></i>',
                        titleAttr: 'Excel'
                    },
                    {
                        extend: 'print',
                        text: '<i class="fa fa-print"></i>',
                        exportOptions: {
                            columns: ':visible'
                        },
                        customize: function (win) {
                            $(win.document.body)
                                .css('font-size', '10pt')
                        }
                    },
                    //JSON Collection
                    {
                        text: '<i class="fa fa-file-code-o"></i>',
                        titleAttr: 'JSON Collection',
                        action: function (e, dt, button, config) {
                            var data = dt.buttons.exportData();

                            $.fn.dataTable.fileSave(
                                new Blob([JSON.stringify(data)]),
                                'Export.json'
                            );
                        }
                    },
                    //HIDE Colmuns
                    {
                        extend: 'colvis',
                        colvis: 'Change columns',
                        columnText: function (dt, idx, title) {
                            return (idx + 1) + ': ' + title;
                        },
                        text: '<i class="fa fa-spin fa-eye-slash"></i>',
                        titleAttr: 'Column visibility'
                    },

                ],
                stateSave: true,
                lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
                processing: true,
                serverSide: true,
                //    ajax: window.location.href,//sys_base_url+'/strumis/customers',
                ajax: {
                    url:'{{route('getVehiclesStoreQuantities')}}',
                    data:{
                        table:"itemsCompFreeQuantities"
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                    {data: 'id', name: 'id', visible: false},
                    {data: 'item_code', name: 'item_code'},
                    {data: 'item_type.item_type_name', name: 'itemType.item_type_name'},
                    {data: 'item_specifications', name: 'item_specifications'},
                    {data: 'item_trademark.trademark_name', name: 'itemTrademark.trademark_name'},
                    {data: 'item_unit.item_unit_name', name: 'itemUnit.item_unit_name'},
                    {data: 'available_compQuantity', name: 'available_compQuantity'},
                    {data: 'tbl_options', name: 'tbl_options'}
                ],
                order: [[1, "desc"]]
            });

            let itemsVehicleQuantitiesTable = $('table#itemsVehicleQuantitiesTable').DataTable({
            dom: 'Blfrtip',
            buttons: [
               //Copy Table
               {
                   extend: 'copyHtml5',
                   text: '<i class="fa fa-copy"></i>',
                   titleAttr: 'Copy'
               },
               //EXCEl Sheet
               {
                   extend: 'excelHtml5',
                   text: '<i class="fa fa-file-excel-o"></i>',
                   titleAttr: 'Excel'
               },
               {
                   extend: 'print',
                   text: '<i class="fa fa-print"></i>',
                   exportOptions: {
                       columns: ':visible'
                   },
                   customize: function (win) {
                       $(win.document.body)
                           .css('font-size', '10pt')
                   }
               },
               //JSON Collection
               {
                   text: '<i class="fa fa-file-code-o"></i>',
                   titleAttr: 'JSON Collection',
                   action: function (e, dt, button, config) {
                       var data = dt.buttons.exportData();

                       $.fn.dataTable.fileSave(
                           new Blob([JSON.stringify(data)]),
                           'Export.json'
                       );
                   }
               },
               //HIDE Colmuns
               {
                   extend: 'colvis',
                   colvis: 'Change columns',
                   columnText: function (dt, idx, title) {
                       return (idx + 1) + ': ' + title;
                   },
                   text: '<i class="fa fa-spin fa-eye-slash"></i>',
                   titleAttr: 'Column visibility'
               },

           ],
            stateSave: true,
            lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
            processing: true,
            serverSide: true,
            ajax: {
                url:'{{route('getVehiclesStoreQuantities')}}',
                data:{
                    table:"ItemsVehicleQuantities"
                }
            },
            columns: [
               {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
               {data: 'id', name: 'id', visible: false},
               {data: 'store_item.item_code', name: 'storeItem.item_code'},
               {data: 'store_item.item_type.item_type_name', name: 'storeItem.itemType.item_type_name'},
               {data: 'store_item.item_specifications', name: 'storeItem.item_specifications'},
               {data: 'store_item.item_trademark.trademark_name', name: 'storeItem.itemTrademark.trademark_name'},
               {data: 'store_item.item_unit.item_unit_name', name: 'storeItem.itemUnit.item_unit_name'},
               {data: 'available_quantity', name: 'available_quantity'},
               {data: 'vehicle.plate_number', name: 'vehicle.plate_number'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       });
        });
    </script>
@endsection
