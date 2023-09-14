
<!-- DataTable Row -->
<div class="row">
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> {{__('vms::vehicle.ext_maintenance')}}</h6>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
    <div class="table-responsive">
        <table id="externalMaintenanceTable" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;">
            <thead class="bg-primary txt-light">
            <tr>
                <th>#</th>
                <th>Id</th>
                <th>{{__('vms::vehicle.service_description')}}</th>
                <th>{{__('vms::vehicle.Amount')}}</th>
                <th>{{__('vms::vehicle.purchase_request_number')}}</th>
                <th>{{__('vms::vehicle.invoice_number')}}</th>
                <th>{{__('vms::vehicle.supplier')}}</th>
                <th>{{__('vms::vehicle.piece_price')}}</th>
                <th>{{__('vms::vehicle.total_price')}}</th>
                <th>{{__('vms::vehicle.vehicle')}}</th>
                {{--<th>جهة الشراء</th>
				<th>نوع الحركة</th>--}}
                <th>{{__('vms::vehicle.added_by')}}</th>
                <th>{{__('vms::vehicle.added_date')}}</th>
                <th>{{__('vms::vehicle.options')}}</th>
            </tr>
            </thead>

            <tbody>
            {{-- @forelse($maintenanceServices as $service)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>
                        {{ $service->purchaseInvoiceService->service_description }}
                    </td>
                    <td>{{$service->quantity}}</td>
                    <td>@if($service->purchaseRequest){{$service->purchaseRequest->request_number}}@endif</td>
                    <td>{{$service->purchaseInvoiceService->invoice->invoice_number}}</td>
                    <td>{{$service->purchaseInvoiceService->invoice->supplier->supplier_name_ar}}</td>
                    <td>{{$service->unit_price}}</td>
                    <td>{{$service->total_price}}</td>
                    <td>
                        @if($service->vehicle)
							{{$service->vehicle->vehicle_plate_no_ar.' '.$service->vehicle->vehicle_plate_char_ar }}
						@else
							{{'للورشة'}}
						@endif

                        @if($service->is_for)
                            @if($service->is_for->plate_number)
                                {{ $service->is_for->plate_number }}
                            @elseif($service->is_for->job_order_number)
                                {{ $service->is_for->vehicle->plate_number }}<br />{{ $service->is_for->job_order_number }}
                            @endif
                        @else
                            {{__('vms::vehicle.workshop')}}
                        @endif
                    </td>
                    <td>{{$entry->purchaseRequester->purchase_requester_ar}}</td>
					<td>
						@if($entry->is_opening_balance)
							{{'رصيد إفتتاحى'}}
						@else
							{{'إدخال مواد'}}
						@endif
					</td>
                    <td>{{$service->user->name}}</td>
                    <td>{{$service->created_at}}</td>
                    <td>
                        @if($service->service_attachment)
                            <a href="{{url('/vms')}}/ExternalMaintenance/{{$service->id}}/download" target="_blank">
                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                    <i class="fa fa-download"></i>
                                </button>
                            </a>
                        @elseif($service->purchaseInvoiceService->invoice)
                            <a href="{{url('/vms')}}/PurchaseInvoices/{{$service->purchaseInvoiceService->invoice->id}}/download" target="_blank">
                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                    <i class="fa fa-download"></i>
                                </button>
                            </a>
                        @else
                            <button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadServiceAttachment('{{$service->id}}')">
                                <i class="fa fa-upload"></i>
                            </button>
                        @endif
                        <a href="{{url('/vms')}}/StoreItems/{{$storeItem->id}}/edit">
							<button class="btn btn-success btn-icon-anim btn-square btn-xsm">
								<i class="fa fa-pencil"></i>
							</button>
						</a>
                        <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/ExternalMaintenance/{{$service->id}}">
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
<div id="service_attachment_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog bd-example-modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">مرفقات عملية الصيانة</h5>
            </div>
            <div class="modal-body">
                <form id="frm_add_service_attachment" method="post" action="" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="attachment_notes" class="control-label mb-10">المرفق:</label>
                        <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                            <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                            <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">إختر المرفق</span> <span class="fileinput-exists btn-text">تغيير</span>
                                <input type="file" name="add_service_attachment" id="add_service_attachment" class="upload" required>
                            </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> حذف</span></a>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-icon-anim">إضافة المرفق</button>
                    </div>
                </form>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


@section('addCustomScripts')
@parent
    <script>
        $(document).ready(function(){
            let externalMaintenanceTbl = $('table#externalMaintenanceTable').DataTable({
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
                    url:window.location.href,
                    data : {
                        table:'maintenance'
                    }
                },//sys_base_url+'/strumis/customers',
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                    {data: 'id', name: 'id', visible: false},
                    {data: 'purchase_invoice_service.service_description', name: 'purchaseInvoiceService.service_description'},
                    {data: 'quantity', name: 'quantity'},
                    {data: 'purchase_request.request_number', name: 'purchaseRequest.request_number'},
                    {data: 'purchase_invoice_service.invoice.invoice_number' , name:'purchaseInvoiceService.invoice.invoice_number'},
                    {data: 'purchase_invoice_service.invoice.supplier.supplier_name_ar' , name:'purchaseInvoiceService.invoice.supplier.supplier_name_ar'},
                    {data: 'unit_price', name: 'unit_price'},
                    {data: 'total_price', name: 'total_price'},
                    {data: 'is_for.plate_number' , name: 'is_for.plate_number',orderable:false},
                    {data: 'user.name', name: 'user.name'},
                    {data: 'created_at', name: 'created_at'},
                    {data: 'tbl_options', name: 'tbl_options'},
                ],
                order: [[1, "desc"]]
            });
        });
 </script>
@endsection

