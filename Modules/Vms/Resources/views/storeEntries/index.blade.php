@extends('layouts.main')

@section('pageContent')

    {{--@include('vms::storeEntries.AddForm')--}}

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.inventory_entries')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="storeEntriesTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            {{--<th>{{__('vms::vehicle.store_item_name')}}</th>--}}
                                            <th>{{__('vms::vehicle.item_code')}}</th>
                                            <th>{{__('vms::vehicle.item_type')}}</th>
                                            <th>{{__('vms::vehicle.part_number')}}</th>
                                            <th>{{__('vms::vehicle.trade_mark')}}</th>
                                            <th>{{__('vms::vehicle.quantity')}}</th>
                                            <th>{{__('vms::vehicle.request_number')}}</th>
                                            <th>{{__('vms::vehicle.invoice_number')}}</th>
                                            <th>{{__('vms::vehicle.supplier')}}</th>
                                            <th>{{__('vms::vehicle.piece_price')}}</th>
                                            <th>{{__('vms::vehicle.total_price')}}</th>
                                            <th>{{__('vms::vehicle.purchase_for')}}</th>
                                            <th>{{__('vms::vehicle.purchase_requester')}}</th>
                                            <th>{{__('vms::vehicle.process_type')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>
                                            <th>{{__('vms::vehicle.notes')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($storeEntries as $entry)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $entry->storeItem->item_code}}</td>
                                            <td>{{ $entry->storeItem->itemType->item_type_name }}</td>
                                            <td>{{ $entry->storeItem->item_specifications }}</td>
                                            <td>@if($entry->storeItem->itemTrademark){{ $entry->storeItem->itemTrademark->trademark_name }}@endif</td>
                                            <td>{{ $entry->storeItem->item_description_ar }}</td>
                                            <td>{{$entry->quantity}}</td>
                                            <td>@if($entry->purchaseRequest){{$entry->purchaseRequest->request_number}}@else {{'--'}} @endif</td>
                                            <td>@if($entry->purchaseInvoice){{$entry->purchaseInvoice->invoice_number}}@endif</td>
                                            <td>@if($entry->purchaseInvoice){{$entry->purchaseInvoice->supplier->supplier_name_ar}}@endif</td>
                                            <td>{{$entry->unit_price}}</td>
                                            <td>{{$entry->total_price}}</td>
                                            <td>
                                                @if($entry->vehicle)
                                                    {{$entry->vehicle->vehicle_plate_no_ar.' '.$entry->vehicle->vehicle_plate_char_ar }}
                                                @else
                                                    {{__('vms::vehicle.workshop')}}
                                                @endif
                                            </td>
                                            <td>@if($entry->purchaseRequester){{$entry->purchaseRequester->purchase_requester_ar}}@else{{__('--')}}@endif</td>
                                            <td>
                                                @if($entry->is_opening_balance)
                                                 {{__('vms::vehicle.opening_balance')}}
                                                @else
                                                    {{__('vms::vehicle.material_entry')}}
                                                @endif
                                            </td>
                                            <td>{{$entry->user->name}}</td>
                                            <td>{{$entry->created_at}}</td>
                                            <td>{{$entry->entry_notes}}</td>
                                            <td>
                                                @if($entry->entry_attachment)
                                                    <a href="{{url('/vms')}}/StoreItemEntries/{{$entry->id}}/download" target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-download"></i>
                                                        </button>
                                                    </a>
                                                @elseif($entry->purchaseInvoice)
                                                    <a href="{{url('/vms')}}/PurchaseInvoices/{{$entry->purchaseInvoice->id}}/download" target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-download"></i>
                                                        </button>
                                                    </a>
                                                @else
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadAttachment('{{$entry->id}}')">
                                                        <i class="fa fa-upload"></i>
                                                    </button>
                                                @endif
                                                <a href="{{url('/vms')}}/StoreItems/{{$storeItem->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/StoreItemEntries/{{$entry->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                    @endforelse --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->


    <!-- Vehicle Attachments Modal -->
    <div id="entry_attachment_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.attachments_material_entry')}}</h5>
                </div>
                <div class="modal-body">
                    <form id="frm_add_entry_attachment" method="post" action="" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="attachment_notes" class="control-label mb-10">{{__('vms::vehicle.attachment')}}</label>
                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                <input type="file" name="add_entry_attachment" id="add_entry_attachment" class="upload" required>
                            </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add_attachment')}}</button>
                        </div>
                    </form>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            let storeEntriesTbl = $('table#storeEntriesTable').DataTable({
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
           ajax: window.location.href,//sys_base_url+'/strumis/customers',
           columns: [
               {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
               {data: 'id', name: 'id', visible: false},
               {data: 'store_item.item_code', name: 'storeItem.item_code'},
               {data: 'store_item.item_type.item_type_name', name: 'storeItem.itemType.item_type_name'},
               {data: 'store_item.item_specifications', name: 'storeItem.item_specifications'},
               {data: 'store_item.item_trademark.trademark_name', name: 'storeItem.itemTrademark.trademark_name'},
               {data: 'quantity', name: 'quantity'},
               {data: 'purchase_request.request_number', name: 'purchaseRequest.request_number'},
               {data: 'purchase_invoice.invoice_number', name: 'purchaseInvoice.invoice_number'},
               {data: 'purchase_invoice.supplier.supplier_name_ar', name: 'purchaseInvoice.supplier.supplier_name_ar'},
               {data: 'unit_price', name: 'unit_price'},
               {data: 'total_price', name: 'total_price'},
               {data: 'vehicle.plate_number', name: 'vehicle.plate_number'},
               {data: 'purchase_requester.purchase_requester_ar', name: 'purchaseRequester.purchase_requester_ar'},
               {data: 'is_opening_balance', name: 'is_opening_balance'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'entry_notes', name: 'entry_notes'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 


            $('select#vehicle_id').select2({
                placeholder: '{{__('vms::vehicle.workshop_inventory')}}',
                allowClear:true
            }).trigger('change');
            $('button.frm_del_vClassification_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: '{{__('vms::vehicle.delete_query')}}',
                    text: '{{__('vms::vehicle.delete_body')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });
        });

        function uploadAttachment(entry_id) {

            action_url = '/vms/StoreItemEntries/'+entry_id+'/upload';
            $('form#frm_add_entry_attachment').attr('action',action_url);
            $('div#entry_attachment_modal').modal();
        }
    </script>
@endsection
@section('addScripts')
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>
@endsection
