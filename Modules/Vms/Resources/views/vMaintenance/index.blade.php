@extends('layouts.main')

@section('pageContent')
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">إدخال عملية صيانة خارجية</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">
                        <div class="form-wrap">
                            <form action="/vms/ExternalMaintenance" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    {{--<div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">جهة الشراء</label>
                                        <select name="purchase_requester_id" name="purchase_requester_id" class="select2 form-control" >
                                            @forelse($requesters as $requester)
                                                <option value="{{$requester->id}}" @if($requester->id == old('purchase_requester_id')) selected @endif>{{$requester->purchase_requester_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>--}}
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">رقم طلب الشراء</label>
                                        <select name="purchase_request_id" id="purchase_request_id" class="select2 form-control" >
                                            @forelse($requests as $request)
                                                <option value="{{$request->id}}" {{--@if($request->id == old('purchase_request_id')) selected @endif--}}>{{$request->request_number }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">رقم فاتورة الشراء</label>
                                        <select name="purchase_invoice_id" id="purchase_invoice_id" class="form-control" >
                                            <option></option>
                                            @forelse($invoices as $invoice)
                                                <option value="{{$invoice->id}}" {{--@if($invoice->id == old('purchase_invoice_id')) selected @endif--}}>{{$invoice->invoice_number }} - {{$invoice->supplier->supplier_name_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">عنصر الصيانة</label>
                                        <select name="invoice_service_id" id="invoice_service_id" class="select2 form-control" >
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">إدخال على</label>
                                        <select name="vehicle_id" id="vehicle_id" class="form-control select2" >
                                            @forelse($vehicles as $vehicle)
                                                <option value="{{$vehicle->id}}" {{--@if($vehicle->id == old('vehicle_id')) selected @endif --}}>{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}الكمية</label>
                                        <input name="quantity" id="quantity" type="number" min="1" class="form-control input-sm" value="1{{--@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif--}}" >
                                    </div>
                                    <div class="form-group col-md-1">
                                        <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}الوحدة</label>
                                        <input name="service_unit" id="service_unit" type="text" class="form-control input-sm" readonly >
                                    </div>
                                    <div class="form-group col-md-1">
                                        <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}سعر الوحدة</label>
                                        <input name="unit_price" id="unit_price" type="text" class="form-control input-sm" readonly >
                                    </div>
                                    <div class="form-group col-md-1">
                                        <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}الإجمالى</label>
                                        <input name="total_price" id="total_price" type="text" class="form-control input-sm" readonly >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_notes')--}}الملاحظات</label>

                                        <textarea name="service_notes" id="service_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                    </div>
                                    <div class="form-group col-md-3 pt-30">
                                        <label for="attachment_notes" class="control-label mb-10">المرفق:</label>
                                        <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                            <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">إختر المرفق</span> <span class="fileinput-exists btn-text">تغيير</span>
                                                <input type="file" name="service_attachment" id="service_attachment" class="upload" >
                                            </span>
                                            <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> حذف</span></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group pt-30 col-md-2">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">مدخلات المستودع</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>وصف الخدمة</th>
                                            <th>الكمية</th>
                                            <th>رقم طلب الشراء</th>
                                            <th>رقم الفاتورة</th>
                                            <th>المورد</th>
                                            <th>سعر الحبة</th>
                                            <th>إجمالى السعر</th>
                                            <th>المركبة</th>
                                            {{--<th>جهة الشراء</th>
                                            <th>نوع الحركة</th>--}}
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($maintenanceServices as $service)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>
                                                {{ $service->purchaseInvoiceService->service_description }}
                                            </td>
                                            <td>{{$service->quantity}}</td>
                                            <td>{{$service->purchaseRequest->request_number}}</td>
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
                                            </td>
                                            {{--<td>{{$entry->purchaseRequester->purchase_requester_ar}}</td>
                                            <td>
                                                @if($entry->is_opening_balance)
                                                    {{'رصيد إفتتاحى'}}
                                                @else
                                                    {{'إدخال مواد'}}
                                                @endif
                                            </td>--}}
                                            <td>{{$service->user->name}}</td>
                                            <td>{{$service->created_at}}</td>
                                            <td>
                                                @if($service->service_attachment)
                                                    <a href="/vms/ExternalMaintenance/{{$service->id}}/download" target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-download"></i>
                                                        </button>
                                                    </a>
                                                    @else
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadAttachment('{{$service->id}}')">
                                                        <i class="fa fa-upload"></i>
                                                    </button>
                                                @endif
                                                {{--<a href="/vms/StoreItems/{{$storeItem->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>--}}
                                                <form class="inline-block frm_del_vClassification" method="post" action="/vms/ExternalMaintenance/{{$service->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                    @endforelse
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
@endsection


@section('addCustomScripts')
    <script>
        var invoiceItems = null;
        $(document).ready(function(){
            $('select#purchase_invoice_id').select2({
                placeholder: 'إختر الفاتورة',
                allowClear:true
            });
            $('button.frm_del_vClassification_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "هل تريد حقا حذف العنصر ؟",
                    text: "سيتم حذف العنصر نهائيا من النظام",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "حذف العنصر",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });

            $('select#purchase_invoice_id').change(function(){
                var invoiceID   = $(this).val();
                var csrf        = $('meta[name="csrf-token"]').attr('content');
                var quantity    = parseInt($('input#quantity').val());
                $('select#invoice_service_id').empty();
                $('input#service_unit').val('');
                $('input#unit_price').val('');
                $('input#total_price').val('');
                invoiceItems = null;
                if(invoiceID.length>0){
                    $.ajax({
                        url : '/vms/ExternalMaintenance/GetServiceItems',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            _token      : csrf,
                            invoice_id  : invoiceID
                        },
                        beforeSend: function() {
                            blockElement($('div#collapse_1'));
                        },
                        success: function(result){
                            if(result.status){
                                invoiceItems = result.serviceItems;
                                console.log(invoiceItems);
                                for(idx in result.serviceItems){
                                    $('select#invoice_service_id').append('<option value="'+result.serviceItems[idx].id+'">'+result.serviceItems[idx].service_description+'</option>');
                                    if(idx == 0){
                                        $('input#service_unit').val(result.serviceItems[idx].unit.item_unit_ar);
                                        $('input#unit_price').val(parseFloat(result.serviceItems[idx].unit_price));
                                        if(!isNaN(quantity)){
                                            $('input#total_price').val(quantity * parseFloat(result.serviceItems[idx].unit_price));
                                        }
                                    }
                                }
                            }else{
                                showError('Error',result.message);
                            }
                        },
                        error:function(reqObject,errStatus,errThrown){
                            showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
                        },
                        complete:function(){
                            $('div#collapse_1').unblock();
                        }
                    });
                }
            });

            $('select#invoice_service_id').change(function(){
                var serviceIndex = $(this).find('option:selected').index();
                var quantity     = parseInt($('input#quantity').val());
                if(invoiceItems != null){
                    $('input#service_unit').val(invoiceItems[serviceIndex].unit.item_unit_ar);
                    $('input#unit_price').val(parseFloat(invoiceItems[serviceIndex].unit_price));
                    if(!isNaN(quantity)){
                        $('input#total_price').val(quantity * parseFloat(invoiceItems[serviceIndex].unit_price));
                    }
                }
            });

            $('input#quantity').change(function () {
                var quantity    = parseInt($(this).val());
                var unitPrice   = parseFloat($('input#unit_price').val());
                if(!isNaN(quantity) && !isNaN(unitPrice)){
                    var totalPrice = unitPrice*quantity;
                    $('input#total_price').val(totalPrice);
                }
            })
        });

        function uploadAttachment(service_id) {

            action_url = '/vms/ExternalMaintenance/'+service_id+'/upload';
            $('form#frm_add_service_attachment').attr('action',action_url);
            $('div#service_attachment_modal').modal();
        }
    </script>
@endsection
@section('addScripts')
    {{--<script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>--}}
@endsection
