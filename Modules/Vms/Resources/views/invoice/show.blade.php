@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    @if(!$purchaseInvoice->is_saved)
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.add_invoice_elements')}}</h6>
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
                                <li @if(!old('service_description')) class="active" @endif role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="tab_add_request_item_lnk" href="#tab_add_request_item">{{__('vms::vehicle.add_items')}}</a></li>
                                <li role="presentation" @if(old('service_description')) class="active" @endif><a  data-toggle="tab" id="tab_add_request_service_lnk" role="tab" href="#tab_add_request_service" aria-expanded="false">{{__('vms::vehicle.add_services')}}</a></li>
                            </ul>
                            <div class="tab-content">
                                <div id="tab_add_request_item" class="tab-pane fade @if(!old('service_description')) active in @endif" role="tabpanel">
                                    <div class="form-wrap">
                                        <form action="{{url('/vms')}}/PurchaseInvoices/{{$purchaseInvoice->id}}/addItem" method="post">
                                            @csrf
                                            <div class="form-body">
                                                <div class="row">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">
                                                            {{__('vms::vehicle.item_name')}}
                                                            <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Store Item" id="add_store_item_modal_btn"></i>
                                                        </label>
                                                        <select name="store_item_id" id="store_item_id" required class="select2" style="direction: ltr">
                                                            @forelse($storeItems as $storeItem)
                                                                <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                                    {{--{{ $storeItem->itemType->item_type_ar }} -
                                                                    {{ $storeItem->itemTrademark->item_trademark_ar }} -
                                                                    {{ $storeItem->item_specifications }}--}}
                                                                    {{ $storeItem->item_code }} - {{ $storeItem->item_description }} - {{ $storeItem->itemUnit->item_unit_name }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.quantity')}}</label>
                                                        <input name="quantity" id="item_quantity" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit_price')}}</label>
                                                        <input name="unit_price_without_vat" id="item_unit_price_without_vat" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0.01'}}@endif" >
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vat_percentage')}}</label>
                                                        <input name="vat_percentage" id="item_vat_percentage" type="number" min="0" step="0.0001" class="form-control input-sm" value="@if(old('vat_percentage')){{ old('vat_percentage') }}@else{{config('vat.percentage')}}@endif" >
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vat_amount')}}</label>
                                                        <input name="unit_price_vat_amount" readonly id="item_unit_price_vat_amount" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_vat_amount')){{ old('unit_price_vat_amount') }}@else{{'0.01'}}@endif" >
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit_price_with_vat')}}</label>
                                                        <input name="unit_price" readonly id="item_unit_price" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price')){{ old('unit_price') }}@else{{'1.00'}}@endif" >
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchase_requester')}}</label>
                                                        <select name="purchase_requester_id" id="item_purchase_requester_id" class="select2optional form-control" >
                                                            <option></option>
                                                            @forelse($requesters as $requester)
                                                                <option value="{{$requester->id}}" @if($requester->id == old('purchase_requester_id')) selected @endif>{{$requester->purchase_requester_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.request_number')}}</label>
                                                        <select name="purchase_request_id" id="item_purchase_request_id" class="select2optional form-control" {{--required--}}>
                                                            <option></option>
                                                            @forelse($requests as $request)
                                                                <option value="{{$request->id}}" @if($request->id == old('purchase_request_id')) selected @endif>{{$request->request_number }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_no')}}</label>
                                                        <select name="vehicle_id" id="item_vehicle_id" class="select2optional form-control" >
                                                            <option></option>
                                                            @forelse($vehicles as $vehicle)
                                                                <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.total_no_vat')}}</label>
                                                        <input name="total_price_without_vat" readonly id="item_total_price_without_vat" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('total_price_without_vat')){{ old('total_price_without_vat') }}@else{{'1.00'}}@endif" >
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.total_with_vat')}}</label>
                                                        <input name="total_price" readonly id="item_total_price" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('total_price')){{ old('total_price') }}@else{{'1.00'}}@endif" >
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_notes')}}</label>
                                                        <textarea name="item_notes" id="item_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mb-0">
                                                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                                    <span>{{__('vms::vehicle.add_item_to_invoice')}}</span>
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div id="tab_add_request_service" class="tab-pane fade @if(old('service_description')) active in @endif" role="tabpanel">
                                    <div class="form-wrap">
                                        <form action="{{url('/vms')}}/PurchaseInvoices/{{$purchaseInvoice->id}}/addService" method="post">
                                            @csrf
                                            <div class="form-body">
                                                <div class="row">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.service_description')}}</label>
                                                        <input type="text" name="service_description" id="service_description" required class="form-control input-sm" value="@if(old('service_description')){{ old('service_description') }}@endif"/>
                                                    </div>
                                                    <div class="form-group col-md-1">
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
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.quantity')}}</label>
                                                        <input name="quantity" id="service_quantity" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit_price')}}</label>
                                                        <input name="unit_price_without_vat" id="service_unit_price_without_vat" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0.01'}}@endif" >
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vat_percentage')}}</label>
                                                        <input name="vat_percentage" id="service_vat_percentage" type="number" min="0" step="0.0001" class="form-control input-sm" value="@if(old('vat_percentage')){{ old('vat_percentage') }}@else{{config('vat.percentage')}}@endif" >
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vat_amount')}}</label>
                                                        <input name="unit_price_vat_amount" readonly id="service_unit_price_vat_amount" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_vat_amount')){{ old('unit_price_vat_amount') }}@else{{'0.01'}}@endif" >
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchase_requester')}}</label>
                                                        <select name="purchase_requester_id" id="service_purchase_requester_id" class="select2optional form-control" >
                                                            <option></option>
                                                            @forelse($requesters as $requester)
                                                                <option value="{{$requester->id}}" @if($requester->id == old('purchase_requester_id')) selected @endif>{{$requester->purchase_requester_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.request_number')}}</label>
                                                        <select name="purchase_request_id" name="service_purchase_request_id" class="select2optional form-control" {{--required--}}>
                                                            <option></option>
                                                            @forelse($requests as $request)
                                                                <option value="{{$request->id}}" @if($request->id == old('purchase_request_id')) selected @endif>{{$request->request_number }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_no')}}</label>
                                                        <select name="vehicle_id" id="service_vehicle_id" class="select2 form-control" >
                                                            @forelse($vehicles as $vehicle)
                                                                <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit_price_with_vat')}}</label>
                                                        <input name="unit_price" readonly id="service_unit_price" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price')){{ old('unit_price') }}@else{{'1'}}@endif" >
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.total_no_vat')}}</label>
                                                        <input name="total_price_without_vat" id="service_total_price_without_vat" readonly type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('total_price_without_vat')){{ old('total_price_without_vat') }}@else{{'1'}}@endif" >
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.total_with_vat')}}</label>
                                                        <input name="total_price" id="service_total_price" readonly type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('total_price')){{ old('total_price') }}@else{{'1'}}@endif" >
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
                                                    <span>{{__('vms::vehicle.add_service_to_invoice')}}</span>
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.items_invoice_number')}} {{$purchaseInvoice->invoice_number}}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{__('vms::vehicle.for_supplier')}} {{$purchaseInvoice->supplier->supplier_name }}</h6>
                    </div>
                    {{--<div class="pull-right">
                        <a href="{{url('/vms')}}/PurchaseInvoices/{{$purchaseInvoice->id}}/print" title="طباعة طلب الشراء" target="_blank">
                            <i class="fa fa-print fa-2x"></i>
                        </a>
                    </div>--}}
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">

                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">{{__('vms::vehicle.invoice_items')}}</h6>
                        </div>

                        <div class="clearfix"></div>

                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table class="table table-condensed table-hover table-bordered display txt-center dataTable" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{__('كود الصنف')}}</th>
                                        <th>{{__('vms::vehicle.item_type')}}</th>
                                        <th>{{__('vms::vehicle.part_number')}}</th>
                                        <th>{{__('vms::vehicle.trade_mark')}}</th>
                                        {{--<th>{{__('vms::vehicle.item_description')}}</th>--}}
                                        <th>{{__('vms::vehicle.unit')}}</th>
                                        <th>{{__('vms::vehicle.quantity')}}</th>
                                        <th>{{__('vms::vehicle.unit_price')}} </th>
                                        <th>{{__('vms::vehicle.vat_percentage')}} </th>
                                        <th>{{__('vms::vehicle.vat_amount')}} </th>
                                        <th>{{__('vms::vehicle.unit_price_with_vat')}} </th>
                                        <th>{{__('vms::vehicle.total_no_vat')}} </th>
                                        <th>{{__('vms::vehicle.total_price')}}</th>
                                        <th>{{__('vms::vehicle.request_number')}}</th>
                                        <th>{{__('vms::vehicle.purchase_for')}}</th>
                                        <th>{{__('vms::vehicle.notes')}}</th>
                                        {{--<th>{{__('vms::vehicle.added_by')}}</th>--}}
                                        {{--<th>{{__('vms::vehicle.added_date')}}</th>--}}
                                        <th>{{__('vms::vehicle.options')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($purchaseInvoice->items as $item)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $item->storeItem->item_code }}</td>
                                            <td>{{ $item->storeItem->itemType->item_type_name }}</td>
                                            <td>{{ $item->storeItem->item_specifications }}</td>
                                            <td>@if($item->storeItem->itemTrademark){{ $item->storeItem->itemTrademark->trademark_name }}@endif</td>
                                            {{--<td>{{ $item->storeItem->item_description }}</td>--}}
                                            <td>{{ $item->storeItem->itemUnit->item_unit_name }}</td>
                                            <td>{{ floatval($item->quantity) }}</td>
                                            <td>{{ floatval($item->unit_price_without_vat) }}</td>
                                            <td>{{ floatval($item->vat_percentage) }}</td>
                                            <td>{{ floatval($item->unit_price_vat_amount) }}</td>
                                            <td>{{ floatval($item->unit_price) }}</td>
                                            <td>{{ floatval($item->total_price_without_vat) }}</td>
                                            <td>{{ floatval($item->total_price) }}</td>
                                            <td>
                                                @if($item->purchaseRequest)
                                                    {{ $item->purchaseRequest->request_number }}
                                                @else
                                                    {{'--'}}
                                                @endif
                                            </td>
                                            <td>
                                                @if($item->vehicle)
                                                    {{ $item->vehicle->plate_number }}
                                                @else
                                                    {{__('vms::vehicle.workshop')}}
                                                @endif
                                            </td>
                                            <td>{{ $item->item_notes }}</td>
                                            {{--<td>{{ $item->user->name }}</td>--}}
                                            {{--<td>{{ $item->created_at }}</td>--}}
                                            <td>
                                                @if(! $purchaseInvoice->is_saved)
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/PurchaseInvoiceItem/{{$item->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                                @endif
                                                <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm" title="Print Item Barcode" onclick="print_vms_item_barcode('{{$item->storeItem->item_code}}','{{$item->storeItem->item_description}}')">
                                                    <i class="fa fa-barcode"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <hr class="light-grey-hr" />


                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">{{__('vms::vehicle.invoice_services')}}</h6>
                        </div>

                        <div class="clearfix"></div>

                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table class="table table-condensed table-hover table-bordered display txt-center dataTable" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{__('vms::vehicle.item_description')}}</th>
                                        <th>{{__('vms::vehicle.item_unit')}}</th>
                                        <th>{{__('vms::vehicle.quantity')}}</th>
                                        <th>{{__('vms::vehicle.unit_price')}} </th>
                                        <th>{{__('vms::vehicle.vat_percentage')}} </th>
                                        <th>{{__('vms::vehicle.vat_amount')}} </th>
                                        <th>{{__('vms::vehicle.unit_price_with_vat')}} </th>
                                        <th>{{__('vms::vehicle.total_no_vat')}} </th>
                                        <th>{{__('vms::vehicle.total_price')}}</th>
                                        <th>{{__('vms::vehicle.request_number')}}</th>
                                        <th>{{__('vms::vehicle.purchase_for')}}</th>
                                        <th>{{__('vms::vehicle.notes')}}</th>
                                        {{--<th>{{__('vms::vehicle.added_by')}}</th>--}}
                                        {{--<th>{{__('vms::vehicle.added_date')}}</th>--}}
                                        <th>{{__('vms::vehicle.options')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($purchaseInvoice->services as $service)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $service->service_description }}</td>
                                            <td>{{ $service->unit->item_unit_name }}</td>
                                            <td>{{ floatval($service->quantity) }}</td>
                                            <td>{{ floatval($service->unit_price_without_vat) }}</td>
                                            <td>{{ floatval($service->vat_percentage) }}</td>
                                            <td>{{ floatval($service->unit_price_vat_amount) }}</td>
                                            <td>{{ floatval($service->unit_price) }}</td>
                                            <td>{{ floatval($service->total_price_without_vat) }}</td>
                                            <td>{{ floatval($service->total_price) }}</td>
                                            <td>
                                                @if($service->purchaseRequest)
                                                    {{ $service->purchaseRequest->request_number }}
                                                @else
                                                    {{'--'}}
                                                @endif
                                            </td>
                                            <td>
                                                @if($service->vehicle)
                                                    {{ $service->vehicle->plate_number }}
                                                @else
                                                    {{__('vms::vehicle.workshop')}}
                                                @endif
                                            </td>
                                            <td>{{ $service->service_notes }}</td>
                                            {{--<td>{{ $service->user->name }}</td>--}}
                                            {{--<td>{{ $service->created_at }}</td>--}}
                                            <td>
                                                @if(! $purchaseInvoice->is_saved)
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/PurchaseInvoiceService/{{$service->id}}">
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
                        <table class="table table-condensed table-bordered align-center" style="width: 30%;">
                            @if($purchaseInvoice->total_discount > 0)
                                <tr>
                                    <td style="width: 40%">{{__('vms::vehicle.total_amount')}}</td>
                                    <td style="width: 35%" class="text-center">{{floatval($purchaseInvoice->total_amount_before_discount)}}</td>
                                    <td>{{__('vms::vehicle.sar')}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('vms::vehicle.discount_val')}}</td>
                                    <td class="text-center">{{floatval($purchaseInvoice->total_discount)}}</td>
                                    <td>{{__('vms::vehicle.sar')}}</td>
                                </tr>
                                @else
                                <tr>
                                    <td style="width: 40%">{{__('vms::vehicle.total_amount')}}</td>
                                    <td style="width: 35%" class="text-center">{{floatval($purchaseInvoice->total_amount_without_vat)}}</td>
                                    <td>{{__('vms::vehicle.sar')}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('vms::vehicle.discount_val')}}</td>
                                    <td class="text-center">{{floatval($purchaseInvoice->total_discount)}}</td>
                                    <td>{{__('vms::vehicle.sar')}}</td>
                                </tr>

                            @endif
                            <tr>
                                <td style="width: 40%">{{__('vms::vehicle.total_no_vat')}}</td>
                                <td style="width: 35%" class="text-center">{{floatval($purchaseInvoice->total_amount_without_vat)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                            <tr>
                                <td>{{__('vms::vehicle.vat_percentage')}}</td>
                                <td class="text-center">{{floatval($purchaseInvoice->vat_percentage)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                            <tr>
                                <td>{{__('vms::vehicle.vat_amount')}}</td>
                                <td class="text-center">{{floatval($purchaseInvoice->vat_amount)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                            <tr>
                                <td>{{__('vms::vehicle.total_with_vat')}}</td>
                                <td class="text-center">{{floatval($purchaseInvoice->total_amount)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                        </table>
                        <hr class="light-grey-hr" />
                        <div class="row">
                            <div class="col-sm-4">
                            </div>
                            <div class="col-sm-4 text-center">
                                @if((!$purchaseInvoice->is_saved) || ($purchaseInvoice->is_saved && !$purchaseInvoice->is_finance_approved))
                                    <form class="inline-block" style="width: 75%;" method="post" action="{{url('/vms')}}/PurchaseInvoices/{{$purchaseInvoice->id}}/@if(!$purchaseInvoice->is_saved){{'save'}}@elseif($purchaseInvoice->is_saved && !$purchaseInvoice->is_finance_approved){{'approve'}}@endif">
                                        @csrf
                                @endif
                                        <div class="form-group">
                                            <textarea name="invoice_notes" class="form-control" rows="5" style="resize: none;" placeholder="{{__('vms::vehicle.notes')}}" @if($purchaseInvoice->is_saved){{'disabled'}}@endif>{{$purchaseInvoice->invoice_notes}}</textarea>
                                        </div>

                                        @if(!$purchaseInvoice->is_saved)
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-success btn-icon btn-icon-anim txt-dark">
                                                    <span>{{__('vms::vehicle.save_invoice_data')}}</span>
                                                    <i class="fa fa-save"></i>
                                                </button>
                                                @if($purchaseInvoice->total_discount > 0)
                                                    <a href="{{url('/vms')}}/PurchaseInvoices/{{$purchaseInvoice->id}}/removeDiscount" id="del_discount_lnk" class="btn btn-warning btn-icon btn-icon-anim txt-dark">
                                                        <span>{{__('vms::vehicle.rmv_discount_val')}}</span>
                                                        <i class="fa fa-times"></i>
                                                    </a>
                                                @else
                                                <button type="button" id="btn_add_discount" class="btn btn-primary btn-icon btn-icon-anim">
                                                    <span>{{__('vms::vehicle.add_discount_val')}}</span>
                                                    <i class="fa fa-scissors"></i>
                                                </button>
                                                @endif
                                            </div>
                                        @endif

                                        @if( $purchaseInvoice->is_saved && (( !$purchaseInvoice->is_finance_approved) && Auth::user()->hasPermission('Kitchen Invoice Finance Approval','Update')) )
                                            <div class="form-group inline-block">
                                                <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_owner_id')--}}هل توافق على فاتورة الشراء المدخلة ؟</label>
                                                <div class="radio-list">
                                                    <div class="radio-inline pl-50">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_approved" id="rad_req_rej" value="0" checked>
                                                            <label for="rad_req_rej">لا</label>
                                                        </span>
                                                    </div>
                                                    <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_approved" id="rad_req_app" value="1">
                                                            <label for="rad_req_app">نعم</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm btn-icon btn-icon-anim">
                                                <span>حفظ</span>
                                                <i class="fa fa-floppy-o"></i>
                                            </button>
                                        @endif

                                @if((!$purchaseInvoice->is_saved) || ($purchaseInvoice->is_saved && !$purchaseInvoice->is_finance_approved))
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

    <!-- Add Discount Modal -->
    <div id="modal_add_discount" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.add_discount_val')}}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap form-inline">
                        <form action="{{url('/vms')}}/PurchaseInvoices/{{$purchaseInvoice->id}}/addDiscount" method="post">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.discount_val')}}</label>
                                    <input name="total_discount" id="total_discount" type="number" min="0.01" step="0.01" class="form-control input-sm" required >
                                </div>
                            </div>
                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Issue Free Material Modal -->
    <div id="modal_add_store_item" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog" style="width: 70%;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.storeItems')}}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        @include('vms::storeItems.addForm')
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Issue Free Material Modal -->
    <div id="modal_add_item_type" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.item_classification')}}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        @include('vms::itemTypes.addForm')
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Print Material Modal -->
    <div id="modal_barcode" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('maintenance::maintenance.print_barcode')}}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        <div class="row" align="center" id="div_item_barcode_print">
                            <div  align="center" id="co_title" style="font-family:fantasy;font-option:italic;font-size:17px;color:#000">AL SHAHIN METAL INDUSTRIES</div>
                            <div  align="center" id="store_title" style="font-family:fantasy;font-option:italic;font-size:15px;color:#000">Vehicles Wrokshop Store</div>
                            <div  align="center">
                                <svg id="item_barcode"></svg>
                            </div>
                            <div  align="center" id="item_code" style="font-family:fantasy;font-option:italic;font-size:17px;color:#000"></div>
                            <br>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label mb-10">{{__('vms::vehicle.bar_printer_type')}}</label>
                                    <div class="radio-list">
                                        <div class="radio-inline pl-0">
                                            <span class="radio radio-primary">
                                                <input type="radio" name="barcode_printer_type" id="prntr_type_barcode" value="barcode" checked>
                                                <label for="prntr_type_barcode">{{__('vms::vehicle.bar_printer')}}</label>
                                            </span>
                                        </div>
                                        <div class="radio-inline">
                                            <span class="radio radio-primary">
                                                <input type="radio" name="barcode_printer_type" id="prntr_type_normal" value="normal">
                                                <label for="prntr_type_normal">{{__('vms::vehicle.norm_printer')}}</label>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group pt-30 col-md-2">
                            <button type="button" class="btn btn-primary btn-icon-anim" id="item_barcode_print">  {{__('maintenance::maintenance.print')}}</button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-icon-anim" data-dismiss="modal" style="margin-right: 35px;">{{__('maintenance::maintenance.close')}}</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /Print Material Modal-->
@endsection

@section('addCustomScripts')
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>
    <script src="{{asset('vendors/bower_components/barCode/JsBarcode.all.min.js')}}"></script>
    <script>
        function print_vms_item_barcode(code,desc){
            JsBarcode("#item_barcode", code, {
                format: "CODE128",
                width: 1.5,
                height:50,
                lineColor: "#000",
                fontOptions:"normal",
                font:"arial",
                fontSize:17
            });
            $('div#item_code').text(desc);
            $('div#modal_barcode').modal();
        }
        $(document).ready(function(){
            $('#item_quantity,#item_unit_price_without_vat,#item_vat_percentage').change(function(){
                var quantity        = parseFloat($('#item_quantity').val());
                var unitPriceNoVat  = parseFloat($('#item_unit_price_without_vat').val());//($(this).val()).toFixed(2)
                var vatPercent      = parseFloat($('#item_vat_percentage').val());//($(this).val()).toFixed(2)
                if(!isNaN(quantity) && !isNaN(unitPriceNoVat) && !isNaN(vatPercent) && quantity > 0 && unitPriceNoVat > 0 && vatPercent >= 0){
                    $('#item_quantity').val(quantity.toFixed(4));
                    $('#item_unit_price_without_vat').val(unitPriceNoVat.toFixed(4));
                    $('#item_vat_percentage').val(vatPercent.toFixed(4));
                    unit_price_vat_amount   = parseFloat(unitPriceNoVat*vatPercent/100.00).toFixed(4);
                    $('#item_unit_price_vat_amount').val(unit_price_vat_amount);
                    item_unit_price         = parseFloat(unitPriceNoVat+parseFloat(unit_price_vat_amount)).toFixed(4);
                    $('#item_unit_price').val(item_unit_price);
                    var totalNoVat  = parseFloat(quantity*unitPriceNoVat).toFixed(4);
                    $('#item_total_price_without_vat').val(totalNoVat);
                    var totalPrice  = parseFloat(quantity*parseFloat(item_unit_price)).toFixed(4);
                    $('#item_total_price').val(totalPrice);
                }else{
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}')
                }
            });
            $('#service_quantity,#service_unit_price_without_vat,#service_vat_percentage').change(function(){
                var quantity        = parseInt($('#service_quantity').val());
                var unitPriceNoVat  = parseFloat($('#service_unit_price_without_vat').val());//($(this).val()).toFixed(2)
                var vatPercent      = parseFloat($('#service_vat_percentage').val());//($(this).val()).toFixed(2)
                if(!isNaN(quantity) && !isNaN(unitPriceNoVat) && !isNaN(vatPercent) && quantity > 0 && unitPriceNoVat > 0 && vatPercent >= 0){
                    $('#service_quantity').val(quantity);
                    $('#service_unit_price_without_vat').val(unitPriceNoVat.toFixed(4));
                    $('#service_vat_percentage').val(vatPercent.toFixed(4));
                    unit_price_vat_amount   = parseFloat(unitPriceNoVat*vatPercent/100.00).toFixed(4);
                    $('#service_unit_price_vat_amount').val(unit_price_vat_amount);
                    item_unit_price         = parseFloat(unitPriceNoVat+parseFloat(unit_price_vat_amount)).toFixed(4);
                    $('#service_unit_price').val(item_unit_price);
                    var totalNoVat  = parseFloat(quantity*parseFloat(unitPriceNoVat)).toFixed(4);
                    $('#service_total_price_without_vat').val(totalNoVat);
                    var totalPrice  = parseFloat(quantity*parseFloat(item_unit_price)).toFixed(4);
                    $('#service_total_price').val(totalPrice);
                }else{
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}')
                }
            });
            $('button#btn_add_discount').click(function(){
                $('div#modal_add_discount').modal();
            });
            $('a#del_discount_lnk').click(function(event){
                event.preventDefault();
                var del_discount_lnk=$(this).attr('href');
                swal({
                    title: '{{__('vms::vehicle.rmv_discount_conf')}}',
                    text: '{{__('')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.yes')}}',
                    confirmButtonColor: "red",
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                       window.location.href=del_discount_lnk;
                    }else{
                        return false;
                    }
                });
            });
            $('i#add_store_item_modal_btn').click(function () {
                $('div#modal_add_store_item').modal();
            });

            $('select#item_type_id,select#item_trademark_id,input#item_specifications').change(function(){
                var type        = $('select#item_type_id option:selected').text();
                var trademark   = $('select#item_trademark_id option:selected').text();
                var specs       = $.trim($('input#item_specifications').val());

                var desc = [type,trademark,specs].join(' ');
                $('input#item_desc').val(desc);
            });

            $('i#add_item_type_modal_btn').click(function () {
                $('div#modal_add_item_type').modal();
            });

            $('select#item_type_id').select2({
                dropdownParent: $('#modal_add_store_item')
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
                    confirmButtonColor: "red",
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

            $('#item_barcode_print').on('click', function() {
                var divContents     = $('div#div_item_barcode_print').html();
                var is_bar_printer  = $('input#prntr_type_barcode').is(':checked');
                var a = window.open();
                a.document.write('<html>');
                a.document.write('<body>');
                if(is_bar_printer){
                    a.document.write('<div>');
                    a.document.write(divContents);
                    a.document.write('</div>');
                }else{
                    a.document.write('<table style="width: 100%;">');
                    for(rcount=1;rcount<=6;rcount++){
                        a.document.write('<tr>');
                        for(ccount=1;ccount<=3;ccount++){
                            a.document.write('<td>');
                            a.document.write(divContents);
                            a.document.write('</td>');
                        }
                        a.document.write('</tr>');
                    }
                    a.document.write('</table>');
                }
                a.document.write('</body></html>');
                a.document.close();
                a.print();
            });
        });
    </script>
@endsection

