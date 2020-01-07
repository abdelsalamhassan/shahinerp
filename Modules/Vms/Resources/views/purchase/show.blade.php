@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    @if(!$purchaseRequest->is_saved)
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.add_purchace_request_items')}}</h6>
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
                        <div  class="pills-struct">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                                <li @if(!old('service_description')) class="active" @endif role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="tab_add_request_item_lnk" href="#tab_add_request_item">{{__('vms::vehicle.purchace_request')}}إضافة أصناف</a></li>
                                <li role="presentation" @if(old('service_description')) class="active" @endif><a  data-toggle="tab" id="tab_add_request_service_lnk" role="tab" href="#tab_add_request_service" aria-expanded="false">إضافة خدمات{{__('vms::vehicle.purchace_request')}}</a></li>
                            </ul>
                            <div class="tab-content">
                                <div id="tab_add_request_item" class="tab-pane fade @if(!old('service_description')) active in @endif" role="tabpanel">
                                    <div class="form-wrap">
                                        <form action="/vms/PurchaseRequests/{{$purchaseRequest->id}}/addItem" method="post">
                                            @csrf
                                            <div class="form-body">
                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_name')}}</label>
                                                        <select name="store_item_id" id="store_item_id" required class="select2" style="direction: ltr">
                                                            @forelse($storeItems as $storeItem)
                                                                <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                                    {{--{{ $storeItem->itemType->item_type_ar }} -
                                                                    {{ $storeItem->itemTrademark->item_trademark_ar }} -
                                                                    {{ $storeItem->item_specifications }}--}}
                                                                    {{ $storeItem->item_description_ar }} - {{ $storeItem->itemUnit->item_unit_ar }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
<<<<<<< HEAD
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_purchase')}}</label>
=======
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchace_request')}}شراء لمركبة</label>
>>>>>>> waleeed
                                                        <select name="vehicle_id" id="vehicle_id" class="form-control select2optional">
                                                            <option></option>
                                                            @forelse($vehicles as $vehicle)
                                                                <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
<<<<<<< HEAD
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.required_quantity')}}</label>
=======
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}الكمية المطلوبة</label>
>>>>>>> waleeed
                                                        <input name="quantity" id="quantity" type="number" min="1" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                                    </div>
                                                    {{--<div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">--}}{{--__('vms::vehicle.vehicle_driver_id')--}}{{--الكمية بالمستودع</label>
                                                        <input name="stock_quantity" id="stock_quantity" type="text" readonly class="form-control input-sm" value="{{ old('order_quantity') }}" >
                                                    </div>--}}
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-4">
<<<<<<< HEAD
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_notes')}}</label>
=======
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_notes')}}الملاحظات</label>
>>>>>>> waleeed

                                                        <textarea name="item_notes" id="item_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mb-0">
                                                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                                    <span>إضافة الصنف لطلب الشراء</span>
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div id="tab_add_request_service" class="tab-pane fade @if(old('service_description')) active in @endif" role="tabpanel">
                                    <div class="form-wrap">
                                        <form action="/vms/PurchaseRequests/{{$purchaseRequest->id}}/addService" method="post">
                                            @csrf
                                            <div class="form-body">
                                                <div class="row">
                                                    <div class="form-group col-md-2">
<<<<<<< HEAD
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.service_description')}}</label>
                                                        <input type="text" name="service_description" id="service_description" required class="form-control input-sm" />
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit')}}</label>
=======
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchace_request')}}وصف الخدمة المطلوبة</label>
                                                        <input type="text" name="service_description" id="service_description" required class="form-control input-sm" />
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchace_request')}}الوحدة</label>
>>>>>>> waleeed
                                                        <select name="unit_id" id="unit_id" required class="select2" style="direction: ltr">
                                                            @forelse($units as $unit)
                                                                <option value="{{$unit->id}}" @if($unit->id == old('unit_id')) selected @endif>
                                                                    {{ $unit->item_unit_ar }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
<<<<<<< HEAD
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_purchase')}}</label>
=======
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}</label>
>>>>>>> waleeed
                                                        <select name="vehicle_id" id="vehicle_id" class="form-control select2optional">
                                                            <option></option>
                                                            @forelse($vehicles as $vehicle)
                                                                <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
<<<<<<< HEAD
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.required_quantity')}}</label>
=======
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}الكمية المطلوبة</label>
>>>>>>> waleeed
                                                        <input name="quantity" id="quantity" type="number" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-4">
<<<<<<< HEAD
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_notes')}}</label>
=======
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_notes')}}الملاحظات</label>
>>>>>>> waleeed

                                                        <textarea name="service_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mb-0">
                                                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
<<<<<<< HEAD
                                                    <span>{{__('vms::vehicle.add_for_purchace')}}</span>
=======
                                                    <span>{{__('vms::vehicle.purchace_request')}}إضافة الخدمة لطلب الشراء</span>
>>>>>>> waleeed
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
    @endif

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
<<<<<<< HEAD
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.purchace_request_items')}} : {{$purchaseRequest->request_number}}</h6>
                    </div>
                    <div class="pull-right">
                        <a href="/vms/PurchaseRequests/{{$purchaseRequest->id}}/print" title={{__('vms::vehicle.print')}} target="_blank">
=======
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.purchace_request')}}عناصر طلب الشراء رقم : {{$purchaseRequest->request_number}}</h6>
                    </div>
                    <div class="pull-right">
                        <a href="/vms/PurchaseRequests/{{$purchaseRequest->id}}/print" title={{__('vms::vehicle.purchace_request')}}"طباعة طلب الشراء" target="_blank">
>>>>>>> waleeed
                            <i class="fa fa-print fa-2x"></i>
                        </a>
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
<<<<<<< HEAD
                                        <th>{{__('vms::vehicle.item_description')}}</th>
                                        <th>{{__('vms::vehicle.unit')}}</th>
                                        <th>{{__('vms::vehicle.required_quantity')}}</th>
                                        <th>{{__('vms::vehicle.stock_quantity')}}</th>
                                        <th>{{__('vms::vehicle.vehicle_no')}}</th>
                                        <th>{{__('vms::vehicle.notes')}}</th>
                                        <th>{{__('vms::vehicle.added_by')}}</th>
                                        <th>{{__('vms::vehicle.added_date')}}</th>
                                        <th>{{__('vms::vehicle.options')}}</th>
=======
                                        <th>وصف الصنف أو الخدمة{{__('vms::vehicle.purchace_request')}}</th>
                                        <th>الوحدة{{__('vms::vehicle.purchace_request')}}</th>
                                        <th>الكمية المطلوبة{{__('vms::vehicle.purchace_request')}}</th>
                                        <th>الكمية بالمستودع{{__('vms::vehicle.purchace_request')}}</th>
                                        <th>رقم المركبة{{__('vms::vehicle.purchace_request')}}</th>
                                        <th>ملاحظات{{__('vms::vehicle.purchace_request')}}</th>
                                        <th>أضيف بواسطة{{__('vms::vehicle.purchace_request')}}</th>
                                        <th>أضيف بتاريخ{{__('vms::vehicle.purchace_request')}}</th>
                                        <th>الخيارات{{__('vms::vehicle.purchace_request')}}</th>
>>>>>>> waleeed
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($purchaseRequest->items as $item)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>
                                               
                                                {{ $item->storeItem->item_description_ar }}
                                            </td>
                                            <td>{{ $item->storeItem->itemUnit->item_unit_ar }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ $item->stock_quantity }}</td>
                                            <td>@if($item->vehicle){{$item->vehicle->vehicle_plate_no_ar.' '.$item->vehicle->vehicle_plate_char_ar }}@else{{__('vms::vehicle.purchace_request')}}@endif</td>
                                            <td>{{ $item->item_notes }}</td>
                                            <td>{{ $item->user->name }}</td>
                                            <td>{{ $item->created_at }}</td>
                                            <td>
                                                @if(! $purchaseRequest->is_saved)
                                                <form class="inline-block frm_del_vClassification" method="post" action="/vms/PurchaseRequestItem/{{$item->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                                @else
                                                    {{'--'}}
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse

                                    @forelse($purchaseRequest->services as $service)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>
                                                {{ $service->service_description }}
                                            </td>
                                            <td>{{ $service->unit->item_unit_ar }}</td>
                                            <td>{{ $service->quantity }}</td>
                                            <td>--</td>
                                            <td>@if($service->vehicle){{$service->vehicle->vehicle_plate_no_ar.' '.$service->vehicle->vehicle_plate_char_ar }}@else{{__('vms::vehicle.purchace_request')}}@endif</td>
                                            <td>{{ $service->service_notes }}</td>
                                            <td>{{ $service->user->name }}</td>
                                            <td>{{ $service->created_at }}</td>
                                            <td>
                                                @if(! $purchaseRequest->is_saved)
                                                <form class="inline-block frm_del_vClassification" method="post" action="/vms/PurchaseRequestService/{{$service->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                                    @else
                                                    {{'--'}}
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <hr class="light-grey-hr" />
                        <div class="row">
                            <div class="col-sm-4">
                            </div>
                            <div class="col-sm-4 text-center">
                                @if((!$purchaseRequest->is_saved) || ($purchaseRequest->is_saved && $purchaseRequest->is_approved===null))
                                    <form class="inline-block" style="width: 75%;" method="post" action="/vms/PurchaseRequests/{{$purchaseRequest->id}}/@if(!$purchaseRequest->is_saved){{'save'}}@elseif($purchaseRequest->is_saved && $purchaseRequest->is_approved===null){{__('vms::vehicle.purchace_request')}}@endif">
                                        @csrf
                                @endif
                                        <div class="form-group">
                                            <textarea name="request_notes" class="form-control" rows="5" style="resize: none;" placeholder={{__('vms::vehicle.purchace_request')}} @if($purchaseRequest->is_saved){{'disabled'}}@endif>{{$purchaseRequest->request_notes}}</textarea>
                                        </div>

                                        @if(!$purchaseRequest->is_saved)
                                            <div class="form-group inline-block">
                                                <button type="submit" class="btn btn-success btn-icon btn-icon-anim">
<<<<<<< HEAD
                                                    <span>{{__('vms::vehicle.save')}}</span>
=======
                                                    <span>حفظ طلب الشراء{{__('vms::vehicle.purchace_request')}}</span>
>>>>>>> waleeed
                                                    <i class="fa fa-save"></i>
                                                </button>
                                            </div>
                                        @endif
                                        @if(
                                            $purchaseRequest->is_saved && (
                                                (($purchaseRequest->is_stores_approved === null)    && Auth::user()->hasPermission('Stores Approval','Update')) ||
                                                (($purchaseRequest->is_stores_approved              && $purchaseRequest->is_purchases_approved === null)        && Auth::user()->hasPermission('Purchases Approval','Update')) ||
                                                (($purchaseRequest->is_purchases_approved           && $purchaseRequest->is_finance_approved === null           && Auth::user()->hasPermission('Finance Approval','Update'))) ||
                                                (($purchaseRequest->is_finance_approved           && $purchaseRequest->is_cfo_approved === null           && Auth::user()->hasPermission('CFO Approval','Update'))) ||
                                                (($purchaseRequest->is_cfo_approved             && $purchaseRequest->is_approved === null)                  && Auth::user()->hasPermission('Management Approval','Update'))
                                            )
                                        )
                                            <div class="form-group inline-block">
<<<<<<< HEAD
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchace_query')}}</label>
=======
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_owner_id')}}هل توافق على أمر الشراء ؟</label>
>>>>>>> waleeed
                                                <div class="radio-list">
                                                    <div class="radio-inline pl-50">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_approved" id="rad_req_rej" value="0" checked>
<<<<<<< HEAD
                                                            <label for="rad_req_rej">{{__('vms::vehicle.no')}}</label>
=======
                                                            <label for="rad_req_rej">لا{{__('vms::vehicle.purchace_request')}}</label>
>>>>>>> waleeed
                                                        </span>
                                                    </div>
                                                    <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_approved" id="rad_req_app" value="1">
<<<<<<< HEAD
                                                            <label for="rad_req_app">{{__('vms::vehicle.yes')}}</label>
=======
                                                            <label for="rad_req_app">نعم{{__('vms::vehicle.purchace_request')}}</label>
>>>>>>> waleeed
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm btn-icon btn-icon-anim">
<<<<<<< HEAD
                                                <span>{{__('vms::vehicle.save')}}</span>
=======
                                                <span>حفظ{{__('vms::vehicle.purchace_request')}}</span>
>>>>>>> waleeed
                                                <i class="fa fa-bolt"></i>
                                            </button>
                                        @endif

                                        @if(!$purchaseRequest->request_attachment)
                                            <div class="form-group inline-block">
                                                <button type="button" id="btn_purchase_attachment" class="btn btn-primary btn-sm btn-icon btn-icon-anim inline-block">
<<<<<<< HEAD
                                                    <span>{{__('vms::vehicle.add_attachment')}}</span>
=======
                                                    <span>إضافة المرفق{{__('vms::vehicle.purchace_request')}}</span>
>>>>>>> waleeed
                                                    <i class="fa fa-paperclip"></i>
                                                </button>
                                            </div>
                                        @endif

                                @if((!$purchaseRequest->is_saved) || ($purchaseRequest->is_saved && $purchaseRequest->is_approved===null))
                                    </form>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->


    <!-- Vehicle Attachments Modal -->
    <div id="purchase_attachment_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
<<<<<<< HEAD
                    <h5 class="modal-title">{{__('vms::vehicle.purchace_request_attachments')}}</h5>
=======
                    <h5 class="modal-title">مرفقات طلب الشراء{{__('vms::vehicle.purchace_request')}}</h5>
>>>>>>> waleeed
                </div>
                <div class="modal-body">
                    <form id="frm_add_vehicle_attachment" method="post" action="/vms/PurchaseRequests/{{$purchaseRequest->id}}/upload" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
<<<<<<< HEAD
                            <label for="attachment_notes" class="control-label mb-10">:{{__('vms::vehicle.attachment')}}</label>
=======
                            <label for="attachment_notes" class="control-label mb-10">المرفق:{{__('vms::vehicle.purchace_request')}}</label>
>>>>>>> waleeed
                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">إختر المرفق{{__('vms::vehicle.purchace_request')}}</span> <span class="fileinput-exists btn-text">تغيير{{__('vms::vehicle.purchace_request')}}</span>
                                <input type="file" name="request_attachment" id="request_attachment" class="upload" required>
                            </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> حذف{{__('vms::vehicle.purchace_request')}}</span></a>
                            </div>
                        </div>
                        <div class="form-group">
<<<<<<< HEAD
                            <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add_attachment')}}</button>
=======
                            <button type="submit" class="btn btn-primary btn-icon-anim">إضافة المرفق{{__('vms::vehicle.purchace_request')}}</button>
>>>>>>> waleeed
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
        $(document).ready(function(){
            var sel = $('select.select2optional').select2({
<<<<<<< HEAD
                placeholder: '{{__('vms::vehicle.without_vehicle')}}',
=======
                placeholder: 'بدون مركبة','{{__('vms::vehicle.purchace_request')}}',
>>>>>>> waleeed
                allowClear:true
            }).trigger('change');
            $('button#btn_purchase_attachment').click(function () {
                $('div#purchase_attachment_modal').modal();
            })
        });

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
                confirmButtonColor: "red",       
                closeOnConfirm: false
            }, function(isConfirmed){
                if(isConfirmed){
                    clickedButton.closest('form').submit();
                }else{
                    return false;
                }
            });
        });
    </script>
@endsection

