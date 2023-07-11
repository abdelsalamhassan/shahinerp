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
                        {{-- <h6 class="panel-title txt-dark">{{__('vms::vehicle.add_purchace_request_items')}}</h6> --}}
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#purchaseRequestModal" >
                            <span>{{__('vms::vehicle.add_purchace_request_items')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                {{-- <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">
                        <div  class="pills-struct">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                                <li @if(!old('service_description')) class="active" @endif role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="tab_add_request_item_lnk2" href="#tab_add_request_item">{{__('vms::vehicle.add_items')}}</a></li>
                                <li role="presentation" @if(old('service_description')) class="active" @endif><a  data-toggle="tab" id="tab_add_request_service_lnk1" role="tab" href="#tab_add_request_service" aria-expanded="false">{{__('vms::vehicle.add_services')}}</a></li>
                            </ul>
                            <div class="tab-content">
                                <div id="tab_add_request_item1" class="tab-pane fade @if(!old('service_description')) active in @endif" role="tabpanel">
                                    <div class="form-wrap">
                                        <form action="{{url('/vms')}}/PurchaseRequests/{{$purchaseRequest->id}}/addItem" method="post">
                                            @csrf
                                            <div class="form-body">
                                                <div class="row">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_name')}}</label>
                                                        <select name="store_item_id" id="store_item_id" required class="select2" style="direction: ltr">
                                                            @forelse($storeItems as $storeItem)
                                                                <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                                    {{ $storeItem->itemType->item_type_ar }} -
                                                                    {{ $storeItem->itemTrademark->item_trademark_ar }} -
                                                                    {{ $storeItem->item_specifications }}
                                                                    {{ $storeItem->item_description }} - {{ $storeItem->itemUnit->item_unit_name }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_purchase')}}</label>
                                                        <select name="vehicle_id" id="vehicle_id" class="form-control select2optional">
                                                            <option></option>
                                                            @forelse($vehicles as $vehicle)
                                                                <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{ $vehicle->plate_number }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.required_quantity')}}</label>
                                                        <input name="quantity" id="quantity" type="number" min="1" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                                    </div>
                                                     <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_driver_id')الكمية بالمستودع</label>
                                                        <input name="stock_quantity" id="stock_quantity" type="text" readonly class="form-control input-sm" value="{{ old('order_quantity') }}" >
                                                    </div> 
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>

                                                        <textarea name="item_notes" id="item_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mb-0">
                                                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                                    <span>{{__('vms::vehicle.add_for_purchace')}}</span>
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div id="tab_add_request_service2" class="tab-pane fade @if(old('service_description')) active in @endif" role="tabpanel">
                                    <div class="form-wrap">
                                        <form action="{{url('/vms')}}/PurchaseRequests/{{$purchaseRequest->id}}/addService" method="post">
                                            @csrf
                                            <div class="form-body">
                                                <div class="row">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.service_description')}}</label>
                                                        <input type="text" name="service_description" id="service_description" required class="form-control input-sm" />
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit')}}</label>
                                                        <select name="unit_id" id="unit_id" required class="select2" style="direction: ltr">
                                                            @forelse($units as $unit)
                                                                <option value="{{$unit->id}}" @if($unit->id == old('unit_id')) selected @endif>
                                                                    {{ $unit->item_unit_name }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_purchase')}}</label>
                                                        <select name="vehicle_id" id="vehicle_id" class="form-control select2optional">
                                                            <option></option>
                                                            @forelse($vehicles as $vehicle)
                                                                <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.required_quantity')}}</label>
                                                        <input name="quantity" id="quantity" type="number" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>

                                                        <textarea name="service_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mb-0">
                                                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                                    <span>{{__('vms::vehicle.add_for_purchace')}}</span>
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.purchace_request_items')}} : {{$purchaseRequest->request_number}}</h6>
                    </div>
                    <div class="pull-right">
                        <a href="{{url('/vms')}}/PurchaseRequests/{{$purchaseRequest->id}}/print" title={{__('vms::vehicle.print')}} target="_blank">
                            <i class="fa fa-print fa-2x"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">

                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">{{__('vms::vehicle.purchace_request_items')}}</h6>
                        </div>

                        <div class="clearfix"></div>

                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="purchaseRequestsItemTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Id</th>
                                        <th>{{__('vms::vehicle.item_type')}}</th>
                                        <th>{{__('vms::vehicle.part_number')}}</th>
                                        <th>{{__('vms::vehicle.trade_mark')}}</th>
                                        {{--<th>{{__('vms::vehicle.item_description')}}</th>--}}
                                        <th>{{__('vms::vehicle.unit')}}</th>
                                        <th>{{__('vms::vehicle.required_quantity')}}</th>
                                        <th>{{__('vms::vehicle.stock_quantity')}}</th>
                                        <th>{{__('vms::vehicle.vehicle_no')}}</th>
                                        <th>{{__('vms::vehicle.notes')}}</th>
                                        <th>{{__('vms::vehicle.added_by')}}</th>
                                        <th>{{__('vms::vehicle.added_date')}}</th>
                                        <th>{{__('vms::vehicle.options')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($purchaseRequest->items as $item)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $item->storeItem->itemType->item_type_name }}</td>
                                            <td>{{ $item->storeItem->item_specifications }}</td>
                                            <td>@if($item->storeItem->itemTrademark){{ $item->storeItem->itemTrademark->trademark_name }}@endif</td>
                                            <td>{{ $item->storeItem->item_description }}</td>
                                            <td>{{ $item->storeItem->itemUnit->item_unit_name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ $item->stock_quantity }}</td>
                                            <td>@if($item->vehicle){{$item->vehicle->plate_number }}@else{{__('vms::vehicle.workshop_inventory')}}@endif</td>
                                            <td>{{ $item->item_notes }}</td>
                                            <td>{{ $item->user->name }}</td>
                                            <td>{{ $item->created_at }}</td>
                                            <td>
                                                @if(! $purchaseRequest->is_saved)
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/PurchaseRequestItem/{{$item->id}}">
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
                                    @endforelse --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <hr class="light-grey-hr" />


                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">{{__('vms::vehicle.purchace_request_services')}}</h6>
                        </div>

                        <div class="clearfix"></div>

                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="serviceRequestsItemTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Id</th>
                                        <th>{{__('vms::vehicle.item_description')}}</th>
                                        <th>{{__('vms::vehicle.unit')}}</th>
                                        {{-- <th>{{__('vms::vehicle.required_quantity')}}</th> --}}
                                        <th>{{__('vms::vehicle.stock_quantity')}}</th>
                                        <th>{{__('vms::vehicle.vehicle_no')}}</th>
                                        <th>{{__('vms::vehicle.notes')}}</th>
                                        <th>{{__('vms::vehicle.added_by')}}</th>
                                        <th>{{__('vms::vehicle.added_date')}}</th>
                                        <th>{{__('vms::vehicle.options')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($purchaseRequest->services as $service)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>
                                                {{ $service->service_description }}
                                            </td>
                                            <td>{{ $service->unit->item_unit_ar }}</td>
                                            <td>{{ $service->quantity }}</td>
                                            <td>--</td>
                                            <td>@if($service->vehicle){{$service->vehicle->plate_number }}@else{{__('vms::vehicle.workshop_inventory')}}@endif</td>
                                            <td>{{ $service->service_notes }}</td>
                                            <td>{{ $service->user->name }}</td>
                                            <td>{{ $service->created_at }}</td>
                                            <td>
                                                @if(! $purchaseRequest->is_saved)
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/PurchaseRequestService/{{$service->id}}">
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
                                    @endforelse --}}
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
                                    <form id="savePurchaseRequest" class="inline-block" style="width: 75%;" method="post" action="{{url('/vms')}}/PurchaseRequests/{{$purchaseRequest->id}}/@if(!$purchaseRequest->is_saved){{'save'}}@elseif($purchaseRequest->is_saved && $purchaseRequest->is_approved===null){{'approve'}}@endif">
                                        @csrf
                                @endif
                                        <div class="form-group">
                                            <textarea name="request_notes" id="request_notes" class="form-control" rows="5" style="resize: none;" placeholder={{__('vms::vehicle.notes')}} @if($purchaseRequest->is_saved){{'disabled'}}@endif>{{$purchaseRequest->request_notes}}</textarea>
                                        </div>

                                        @if(!$purchaseRequest->is_saved)
                                            <div class="form-group inline-block">
                                                <button type="submit" class="btn btn-success btn-icon btn-icon-anim">
                                                    <span>{{__('vms::vehicle.save')}}</span>
                                                    <i class="fa fa-save"></i>
                                                </button>
                                            </div>
                                        @endif
                                        @if(
                                            $purchaseRequest->is_saved && (
                                                (($purchaseRequest->is_stores_approved === null)    && Auth::user()->hasPermission('Stores Approval','Update')) ||
                                                (($purchaseRequest->is_stores_approved              && $purchaseRequest->is_purchases_approved === null)        && Auth::user()->hasPermission('Purchases Approval','Update')) ||
                                                (($purchaseRequest->is_purchases_approved           && $purchaseRequest->is_finance_approved === null           && Auth::user()->hasPermission('Finance Approval','Update'))) ||
                                                (($purchaseRequest->is_finance_approved             && $purchaseRequest->is_cfo_approved === null           && Auth::user()->hasPermission('CFO Approval','Update'))) ||
                                                (($purchaseRequest->is_cfo_approved                 && $purchaseRequest->is_approved === null)                  && Auth::user()->hasPermission('Management Approval','Update'))
                                            )
                                        )
                                            <div class="form-group inline-block">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchace_query')}}</label>
                                                <div class="radio-list">
                                                    <div class="radio-inline pl-50">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_approved" id="rad_req_rej" value="0" checked>
                                                            <label for="rad_req_rej">{{__('vms::vehicle.no')}}</label>
                                                        </span>
                                                    </div>
                                                    <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_approved" id="rad_req_app" value="1">
                                                            <label for="rad_req_app">{{__('vms::vehicle.yes')}}</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm btn-icon btn-icon-anim">
                                                <span>{{__('vms::vehicle.save')}}</span>
                                                <i class="fa fa-bolt"></i>
                                            </button>
                                        @endif

                                        @if(!$purchaseRequest->request_attachment)
                                            <div class="form-group inline-block">
                                                <button type="button" id="btn_purchase_attachment" class="btn btn-primary btn-sm btn-icon btn-icon-anim inline-block">
                                                    <span>{{__('vms::vehicle.add_attachment')}}</span>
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
                    <h5 class="modal-title">{{__('vms::vehicle.purchace_request_attachments')}}</h5>
                </div>
                <div class="modal-body">
                    <form id="frm_add_vehicle_attachment" method="post" action="" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="attachment_notes" class="control-label mb-10">:{{__('vms::vehicle.attachment')}}</label>
                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                <input type="file" name="request_attachment" id="request_attachment" class="upload" required>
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
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="purchaseRequestModal"  aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document" style="width: 50%;">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.add_purchace_request_items')}}</h5>
                      </td>
                      <td>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                            <span aria-hidden="true">&times;</span>
                          </button>
                      </td>
                  </tr>
              </table>
            </div>
            <div class="modal-body">
                <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">
                        <div  class="pills-struct">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                                <li @if(!old('service_description')) class="active" @endif role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="tab_add_request_item_lnk" href="#tab_add_request_item">{{__('vms::vehicle.add_items')}}</a></li>
                                <li role="presentation" @if(old('service_description')) class="active" @endif><a  data-toggle="tab" id="tab_add_request_service_lnk" role="tab" href="#tab_add_request_service" aria-expanded="false">{{__('vms::vehicle.add_services')}}</a></li>
                            </ul>
                            <div class="tab-content">
                                <div id="tab_add_request_item" class="tab-pane fade @if(!old('service_description')) active in @endif" role="tabpanel">
                                    <div class="form-wrap">
                                        {{-- <form action="{{url('/vms')}}/PurchaseRequests/{{$purchaseRequest->id}}/addItem" method="post" id="PurchaseRequestsItemForm"> --}}
                                        <form action="" method="post" id="PurchaseRequestsItemForm">
                                            @csrf
                                            <div class="form-body">
                                                <div class="row">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_name')}}</label>
                                                        <select name="store_item_id" id="store_item_id" required class="optional" style="direction: ltr">
                                                            <option></option>
                                                            @forelse($storeItems as $storeItem)
                                                                <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                                    {{--{{ $storeItem->itemType->item_type_ar }} -
                                                                    {{ $storeItem->itemTrademark->item_trademark_ar }} -
                                                                    {{ $storeItem->item_specifications }}--}}
                                                                    {{ $storeItem->item_description }} - {{ $storeItem->itemUnit->item_unit_name }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_purchase')}}</label>
                                                        <select name="vehicle_id" id="vehicle_id" class="optional">
                                                            <option></option>
                                                            @forelse($vehicles as $vehicle)
                                                                <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{ $vehicle->plate_number }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.required_quantity')}}</label>
                                                        <input name="quantity" id="quantity" type="number" min="1" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                                    </div>
                                                    {{--<div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">--}}{{--__('vms::vehicle.vehicle_driver_id')--}}{{--الكمية بالمستودع</label>
                                                        <input name="stock_quantity" id="stock_quantity" type="text" readonly class="form-control input-sm" value="{{ old('order_quantity') }}" >
                                                    </div>--}}
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>

                                                        <textarea name="item_notes" id="item_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mb-0">
                                                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                                    <span>{{__('vms::vehicle.add_for_purchace')}}</span>
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                                <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div id="tab_add_request_service" class="tab-pane fade @if(old('service_description')) active in @endif" role="tabpanel">
                                    <div class="form-wrap">
                                        {{-- <form action="{{url('/vms')}}/PurchaseRequests/{{$purchaseRequest->id}}/addService" method="post" id="PurchaseRequestsServicesForm"> --}}
                                        <form action="" method="post" id="PurchaseRequestsServicesForm">

                                            @csrf
                                            <div class="form-body">
                                                <div class="row">
                                                    <div class="form-group col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.service_description')}}</label>
                                                        <input type="text" name="service_description" id="service_description" required class="form-control input-sm" />
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit')}}</label>
                                                        <select name="unit_id" id="unit_id" required class="select2" style="direction: ltr">
                                                            @forelse($units as $unit)
                                                                <option value="{{$unit->id}}" @if($unit->id == old('unit_id')) selected @endif>
                                                                    {{ $unit->item_unit_name }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_purchase')}}</label>
                                                        <select name="vehicle_id" id="vehicle_id" class="form-control select2optional">
                                                            <option></option>
                                                            @forelse($vehicles as $vehicle)
                                                                <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.required_quantity')}}</label>
                                                        <input name="quantity" id="quantity" type="number" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>

                                                        <textarea name="service_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mb-0">
                                                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                                    <span>{{__('vms::vehicle.add_for_purchace')}}</span>
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                                <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>

                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="vehicleTypesSave" type="submit" form="vehicleTypesForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div> --}}
          </div>
        </div>
      </div>
@endsection

@section('addCustomScripts')
    <script>

        function resetForm(){
            $('input[type=hidden]').val('');
            $("#PurchaseRequestsItemForm")[0].reset();
            $("#PurchaseRequestsServicesForm")[0].reset();
            $("#frm_add_vehicle_attachment")[0].reset();


        }


        $(document).ready(function(){
            //Purchase Requests Item Table
            let purchaseRequestsItemTbl = $('table#purchaseRequestsItemTable').DataTable({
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
                data:{
                    table:"ITEMS"
                }
            },
            columns: [
               {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
               {data: 'id', name: 'id', visible: false},
               {data: 'store_item.item_type.item_type_ar', name: 'storeItem.itemType.item_type_ar'},
               {data: 'store_item.item_specifications', name: 'storeItem.item_specifications'},
               {data: 'store_item.item_trademark.trademark_name', name: 'storeItem.itemTrademark.trademark_name'},
               {data: 'store_item.item_unit.item_unit_ar', name: 'storeItem.itemUnit.item_unit_ar'},
               {data: 'quantity', name: 'quantity'},
               {data: 'stock_quantity', name: 'stock_quantity'},
               {data: 'vehicle.plate_number', name: 'vehicle.plate_number'},
               {data: 'item_notes', name: 'item_notes'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 


       //Services Requests Item Table
       let serviceRequestsItemTbl = $('table#serviceRequestsItemTable').DataTable({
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
                data:{
                    table:"SERVICES"
                }
            },
            columns: [
               {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
               {data: 'id', name: 'id', visible: false},
               {data: 'service_description', name: 'service_description'},
               {data: 'unit.item_unit_ar', name: 'unit.item_unit_ar'},
               {data: 'quantity', name: 'quantity'},
               {data: 'vehicle.plate_number', name: 'vehicle.plate_number'},
               {data: 'service_notes', name: 'service_notes'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 

       // Save Purchase Requist Items
       $('#PurchaseRequestsItemForm').submit(function(e){
            e.preventDefault();
            //let vehicleAttachmentTypesId = parseInt($('input#vehicleAttachmentTypesId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : '{{ url('vms/PurchaseRequests')}}/{{$purchaseRequest->id}}/addItem',
            data: {
                '_token'               : "{{csrf_token()}}" ,
                'store_item_id'        : $("select[name = 'store_item_id']").val(),
                'vehicle_id'           : $("select[name = 'vehicle_id']").val(),
                'quantity'             : $("input[name = 'quantity']").val(),
                'item_notes'           : $("textarea[name = 'item_notes']").val(),
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    resetForm();
                    purchaseRequestsItemTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
        });

         // Save Purchase Requist Services
       $('#PurchaseRequestsServicesForm').submit(function(e){
            e.preventDefault();
            //let vehicleAttachmentTypesId = parseInt($('input#vehicleAttachmentTypesId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : '{{ url('vms/PurchaseRequests')}}/{{$purchaseRequest->id}}/addService',
            data: {
                '_token'               : "{{csrf_token()}}" ,
                'service_description'  : $("input[name = 'service_description']").val(),
                'unit_id'              : $("select[name = 'unit_id']").val(),
                'vehicle_id'           : $("select[name = 'vehicle_id']").val(),
                'quantity'             : $("input[name = 'quantity']").val(),
                'service_notes'        : $("textarea[name = 'service_notes']").val(),
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    resetForm();
                    serviceRequestsItemTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
        });
        
        // Upload Attachment
        $('#frm_add_vehicle_attachment').submit(function(e){
            e.preventDefault();
            var formData = new FormData($('#frm_add_vehicle_attachment')[0]);
            formData.set('_token',$('meta[name="csrf-token"]').attr('content'));
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : '{{ url('vms/PurchaseRequests')}}/{{$purchaseRequest->id}}/upload',
            data: formData ,
            processData: false,
            cache:false,
            contentType: false,
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    resetForm();
                    //serviceRequestsItemTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
        });

                 // Save Purchase Requist 
       $('#savePurchaseRequest').submit(function(e){
            e.preventDefault();
            let url = $(this).attr('action');
            //let vehicleAttachmentTypesId = parseInt($('input#vehicleAttachmentTypesId').val());
            console.log( $("input[name = 'name']").val());
            data = {
                '_token'           : "{{csrf_token()}}"
            };

            if($("input[name  = 'is_approved']:checked").length){
                data.is_approved = parseInt($("input[name  = 'is_approved']:checked").val());
            }else{
                data.request_notes = $("textarea[name = 'request_notes']").val();
            }
            $.ajax({
            type: 'post',
            url,
            data,
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message+', Page will redirect withen 3 seconds...');
                        setTimeout(() => {
                            window.location.href = "{{url('vms/PurchaseRequests')}}";
                        }, 3000);
                    }
                    // resetForm();
                   // serviceRequestsItemTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
           })
        });


        /////////Clear Form///////////////

        $("#purchaseRequestModal").on("hidden.bs.modal", function(){
            resetForm();
        });

        //Delete Purchase Request Item
        $('body').on('click', '.deletePurchaseRequestItem', function (e) {
                e.preventDefault();
                var clickedButton = $(this);
                swal({
                    title: "{{__('vms::vehicle.Do You Want To Delete This Record?')}}", 
                    text:  "{{__('vms::vehicle.The Record will be permanently deleted from the system')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('vms::vehicle.Delete Record')}}",
                    cancelButtonText: "{{__('vms::vehicle.Cancel')}}",
                    closeOnConfirm: false
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        let actionUrl = clickedButton.closest('form').attr('action');
                        $.ajax({
                          headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: actionUrl,
                            dataType: 'json',
                            type: 'delete',
                            success: function (data) {
                                showSuccess('Success', data.message);
                                purchaseRequestsItemTbl.draw();
                            },
                            error: function (data) {
                                showError('error', data.responseJSON.message);
                            },
                            complete: function () {
                                $('body').unblock();
                            }
                        });
                    } else {
                        return false;
                    }
                });
        });

         //Delete Purchase Request Services
         $('body').on('click', '.deletePurchaseServiceRequest', function (e) {
                e.preventDefault();
                var clickedButton = $(this);
                swal({
                    title: "{{__('vms::vehicle.Do You Want To Delete This Record?')}}", 
                    text:  "{{__('vms::vehicle.The Record will be permanently deleted from the system')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('vms::vehicle.Delete Record')}}",
                    cancelButtonText: "{{__('vms::vehicle.Cancel')}}",
                    closeOnConfirm: false
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        let actionUrl = clickedButton.closest('form').attr('action');
                        $.ajax({
                          headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: actionUrl,
                            dataType: 'json',
                            type: 'delete',
                            success: function (data) {
                                showSuccess('Success', data.message);
                                serviceRequestsItemTbl.draw();
                            },
                            error: function (data) {
                                showError('error', data.responseJSON.message);
                            },
                            complete: function () {
                                $('body').unblock();
                            }
                        });
                    } else {
                        return false;
                    }
                });
        });



        var sel = $('select.select2optional').select2({
            placeholder: '{{__('vms::vehicle.without_vehicle')}}',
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

