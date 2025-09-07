@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    @if(!$purchaseInvoice->is_saved)
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">

            <div class="modal fade" id="invoiceItemModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" >
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                            <h5 class="modal-title" id="modalHeading"></h5>
                        </div>
                        <div class="modal-body">
                            <div class="form-wrap">
                                <form id="invoiceItemForm" action="" method="post">
                                    @csrf
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">
                                                    {{__('vms::vehicle.item_name')}}
                                                    <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Store Item" id="add_store_item_modal_btn"></i>
                                                </label>
                                                <select name="store_item_id" id="store_item_id"   tabindex="1" required class="select2 optional" style="direction: ltr">
                                                    <option></option>
                                                    @forelse($storeItems as $storeItem)
                                                        <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                            {{ $storeItem->item_code }} - {{ $storeItem->item_description }} - {{ $storeItem->itemUnit->item_unit_name }}
                                                        </option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.quantity')}}</label>
                                                <input name="quantity" id="item_quantity" tabindex="1" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'1'}}" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit_price')}}</label>
                                                <input name="unit_price_without_vat" id="item_unit_price_without_vat" tabindex="1" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'0.01'}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchase_requester')}}</label>
                                                <select name="purchase_requester_id" tabindex="1" id="item_purchase_requester_id" class="select2 optional form-control" >
                                                    <option></option>
                                                    @forelse($requesters as $requester)
                                                        <option value="{{$requester->id}}" @if($requester->id == old('purchase_requester_id')) selected @endif>{{$requester->purchase_requester_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vat_percentage')}}</label>
                                                <input name="vat_percentage" id="item_vat_percentage" tabindex="1" type="number" min="0" step="0.0001" class="form-control input-sm" value="{{config('custom.percentage')}}" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vat_amount')}}</label>
                                                <input name="unit_price_vat_amount" tabindex="1" readonly id="item_unit_price_vat_amount" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'0.01'}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.request_number')}}</label>
                                                <select name="purchase_request_id" tabindex="1" id="item_purchase_request_id" class="select2 optional form-control" >
                                                    <option></option>
                                                    @forelse($requests as $request)
                                                        <option value="{{$request->id}}" @if($request->id == old('purchase_request_id')) selected @endif>{{$request->request_number }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit_price_with_vat')}}</label>
                                                <input name="unit_price" tabindex="1" readonly id="item_unit_price" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'1.00'}}" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.total_no_vat')}}</label>
                                                <input name="total_price_without_vat" tabindex="1" readonly id="item_total_price_without_vat" class="form-control" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'1.00'}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_no')}}</label>
                                                <select name="vehicle_id" id="item_vehicle_id" tabindex="1" class="select2 optional form-control" >
                                                    <option></option>
                                                    @forelse($vehicles as $vehicle)
                                                        <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.total_with_vat')}}</label>
                                                <input name="total_price" tabindex="1" class="form-control" readonly id="item_total_price" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'1.00'}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-9">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_notes')}}</label>
                                                <textarea name="item_notes" tabindex="1" id="item_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" id="saveBtn" form="invoiceItemForm" class="btn btn-primary fa fa-plus" style="height: 40px;"></button>
                            <button type="button" class="btn btn-default" data-dismiss="modal" style="height: 40px; width: 90px;">{{__('vms::vehicle.close')}}</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="invoiceItemCompModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" >
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                            <h5 class="modal-title" id="modalHeading"></h5>
                        </div>
                        <div class="modal-body">
                            <div class="form-wrap">
                                <form id="invoiceItemCompForm" action="" method="post">
                                    @csrf
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">
                                                    {{__('vms::vehicle.item_name')}}
                                                    <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Store Item" id="add_store_item_modal_btn"></i>
                                                </label>
                                                <select name="store_item_id" id="store_item_id"   tabindex="1" required class="select2 optional" style="direction: ltr">
                                                    <option></option>
                                                    @forelse($storeItems as $storeItem)
                                                        <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                            {{ $storeItem->item_code }} - {{ $storeItem->item_description }} - {{ $storeItem->itemUnit->item_unit_name }}
                                                        </option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.quantity')}}</label>
                                                <input name="quantity" id="item_quantity" tabindex="1" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'1'}}" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit_price')}}</label>
                                                <input name="unit_price_without_vat" id="item_unit_price_without_vat" tabindex="1" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'0.01'}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchase_requester')}}</label>
                                                <select name="purchase_requester_id" tabindex="1" id="item_purchase_requester_id" class="select2 optional form-control" >
                                                    <option></option>
                                                    @forelse($requesters as $requester)
                                                        <option value="{{$requester->id}}" @if($requester->id == old('purchase_requester_id')) selected @endif>{{$requester->purchase_requester_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vat_percentage')}}</label>
                                                <input name="vat_percentage" id="item_vat_percentage" tabindex="1" type="number" min="0" step="0.0001" class="form-control input-sm" value="{{config('custom.percentage')}}" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vat_amount')}}</label>
                                                <input name="unit_price_vat_amount" tabindex="1" readonly id="item_unit_price_vat_amount" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'0.01'}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.request_number')}}</label>
                                                <select name="purchase_request_id" tabindex="1" id="item_purchase_request_id" class="select2 optional form-control" >
                                                    <option></option>
                                                    @forelse($requests as $request)
                                                        <option value="{{$request->id}}" @if($request->id == old('purchase_request_id')) selected @endif>{{$request->request_number }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit_price_with_vat')}}</label>
                                                <input name="unit_price" tabindex="1" readonly id="item_unit_price" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'1.00'}}" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.total_no_vat')}}</label>
                                                <input name="total_price_without_vat" tabindex="1" readonly id="item_total_price_without_vat" class="form-control" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'1.00'}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_no')}}</label>
                                                <select name="vehicle_id" id="item_vehicle_id" tabindex="1" class="select2 optional form-control" >
                                                    <option></option>
                                                    @forelse($vehicles as $vehicle)
                                                        <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.total_with_vat')}}</label>
                                                <input name="total_price" tabindex="1" class="form-control" readonly id="item_total_price" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'1.00'}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-9">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_notes')}}</label>
                                                <textarea name="item_notes" tabindex="1" id="item_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" id="saveBtnComp" form="invoiceItemCompForm" class="btn btn-primary fa fa-plus" style="height: 40px;"></button>
                            <button type="button" class="btn btn-default" data-dismiss="modal" style="height: 40px; width: 90px;">{{__('vms::vehicle.close')}}</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="invoiceServiceModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                            <h5 class="modal-title" id="ServicModalHeading"></h5>
                        </div>
                        <div class="modal-body">
                            <div class="form-wrap">
                                <form id="invoiceServiceForm" action="" method="post">
                                    @csrf
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit')}}</label>
                                                <select name="unit_id" tabindex="2" id="unit_id" required class="select2" style="direction: ltr">
                                                    <option ></option>
                                                    @forelse($units as $unit)
                                                        <option  value="{{$unit->id}}" @if($unit->id == old('unit_id')) selected @endif>
                                                            {{ $unit->item_unit_name }}
                                                        </option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.service_description')}}</label>
                                                <input type="text" tabindex="1" name="service_description" id="service_description" required class="form-control input-sm" value=""/>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.quantity')}}</label>
                                                <input name="quantity" tabindex="3" id="service_quantity" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'1'}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchase_requester')}}</label>
                                                <select name="purchase_requester_id" tabindex="6" id="service_purchase_requester_id" class="select2 optional form-control" >
                                                    <option></option>
                                                    @forelse($requesters as $requester)
                                                        <option value="{{$requester->id}}" @if($requester->id == old('purchase_requester_id')) selected @endif>{{$requester->purchase_requester_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit_price')}}</label>
                                                <input name="unit_price_without_vat" tabindex="3" id="service_unit_price_without_vat" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'0.01'}}" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vat_percentage')}}</label>
                                                <input name="vat_percentage" tabindex="4" id="service_vat_percentage" type="number" min="0" step="0.0001" class="form-control input-sm" value="{{config('custom.percentage')}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.request_number')}}</label>
                                                <select name="purchase_request_id" tabindex="7" name="service_purchase_request_id" class="select2 optional form-control" {{--required--}}>
                                                    <option></option>
                                                    @forelse($requests as $request)
                                                        <option value="{{$request->id}}" @if($request->id == old('purchase_request_id')) selected @endif>{{$request->request_number }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vat_amount')}}</label>
                                                <input name="unit_price_vat_amount" tabindex="5" readonly id="service_unit_price_vat_amount" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'0.01'}}" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit_price_with_vat')}}</label>
                                                <input name="unit_price" tabindex="9" readonly id="service_unit_price" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'1'}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_no')}}</label>
                                                <select name="vehicle_id" tabindex="8" id="service_vehicle_id" class="select2 optional form-control" >
                                                    <option></option>
                                                    @forelse($vehicles as $vehicle)
                                                        <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.total_no_vat')}}</label>
                                                <input name="total_price_without_vat" tabindex="10" id="service_total_price_without_vat" readonly type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'1'}}" >
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.total_with_vat')}}</label>
                                                <input name="total_price" tabindex="11" id="service_total_price" readonly type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="{{'1'}}" >
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-10">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>
                                                <textarea name="service_notes" tabindex="12" id="service_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" id="saveBtn2" form="invoiceServiceForm" class="btn btn-primary fa fa-plus" style="height: 40px;"></button>
                            <button type="button" class="btn btn-default" data-dismiss="modal" style="height: 40px; width: 90px;">{{__('vms::vehicle.close')}}</button>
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
                     <div class="pull-right">
                         @if(!$purchaseInvoice->is_saved)
                         <span class="pull-left mr-15">
                             <button type="submit" id="tab_add_request_item_lnk" class="btn btn-primary btn-icon btn-icon-anim">
                                 <span>{{__('vms::vehicle.add_items')}}</span>
                                 <i class="fa fa-plus"></i>
                             </button>

                              <button type="submit" id="tab_add_request_itemComp_lnk" class="btn btn-primary btn-icon btn-icon-anim">
                                 <span>{{__('vms::vehicle.add_compItems')}}</span>
                                 <i class="fa fa-plus"></i>
                             </button>

                             <button type="submit" id="tab_add_request_service_lnk" class="btn btn-primary btn-icon btn-icon-anim">
                                 <span>{{__('vms::vehicle.add_services')}}</span>
                                 <i class="fa fa-plus"></i>
                             </button>
                         </span>
                         @endif
                         <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                             <i class="zmdi zmdi-chevron-down"></i>
                             <i class="zmdi zmdi-chevron-up"></i>
                         </a>
                     </div>

                    <div class="clearfix"></div>

                    <div  id="collapse_1" class="panel-wrapper collapse in">
                        <div  class="panel-body">
                            <div  class="pills-struct">
                                <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                                    <li @if(!old('service_description')) class="active" @endif role="presentation">
                                        <a aria-expanded="true"  data-toggle="tab" role="tab" id="show_request_items_lnk" href="#tab_request_items_table">
                                            {{__('vms::vehicle.invoice_items')}}
                                        </a>
                                    </li>

                                    <li @if(!old('service_description') || old('service_description')) class="nonActive" @endif role="presentation">
                                        <a aria-expanded="true" data-toggle="tab" role="tab" id="show_request_itemsComp_lnk" href="#tab_request_itemsComp_table">
                                            {{__('vms::vehicle.invoice_compItems')}}
                                        </a>
                                    </li>

                                    <li role="presentation" @if(old('service_description')) class="active" @endif>
                                        <a  data-toggle="tab" id="show_request_services_lnk" role="tab" href="#tab_request_services_table" aria-expanded="false">
                                            {{__('vms::vehicle.invoice_services')}}
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div id="tab_request_items_table" class="tab-pane fade active in" role="tabpanel">
                                        <div class="table-wrap">
                                            <div class="table-responsive">
                                                <table id="tbl_invoiceItem" class="table table-condensed table-hover table-bordered display txt-center" >
                                                    <thead class="bg-primary txt-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>ID</th>
                                                        <th>{{__('كود الصنف')}}</th>
                                                        <th>{{__('vms::vehicle.item_type')}}</th>
                                                        <th>{{__('vms::vehicle.part_number')}}</th>
                                                        <th>{{__('vms::vehicle.trade_mark')}}</th>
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
                                                        <th>{{__('vms::vehicle.options')}}</th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="tab_request_itemsComp_table" class="tab-pane fade " role="tabpanel">
                                        <div class="table-wrap">
                                            <div class="table-responsive">
                                                <table id="tbl_invoiceItemComp" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%">
                                                    <thead class="bg-primary txt-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>ID</th>
                                                        <th>{{__('كود الصنف')}}</th>
                                                        <th>{{__('vms::vehicle.item_type')}}</th>
                                                        <th>{{__('vms::vehicle.part_number')}}</th>
                                                        <th>{{__('vms::vehicle.trade_mark')}}</th>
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
                                                        <th>{{__('vms::vehicle.options')}}</th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="tab_request_services_table" class="tab-pane fade" role="tabpanel">
                                        <div class="table-wrap">
                                            <div class="table-responsive">
                                                <table id="tbl_invoiceService"  class="table table-condensed table-hover table-bordered display txt-center" style="width:100%;" >
                                                    <thead class="bg-primary txt-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>ID</th>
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
                                                        <th>{{__('vms::vehicle.added_by')}}</th>
                                                        <th>{{__('vms::vehicle.added_date')}}</th>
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
                                <div class="clearfix"></div>
                            </div>
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body">
                                    <hr class="light-grey-hr" />
                                    <table id="tbl_addDiscount" class="table table-condensed table-bordered align-center" style="width: 30%;">
                                        @if($purchaseInvoice->total_discount > 0)
                                            <tr>
                                                <td style="width: 40%">{{__('vms::vehicle.total_amount')}}</td>
                                                <td id="total_amount_before_discount" style="width: 35%" class="text-center">{{floatval($purchaseInvoice->total_amount_before_discount)}}</td>
                                                <td>{{__('vms::vehicle.sar')}}</td>
                                            </tr>
                                            <tr>
                                                <td>{{__('vms::vehicle.discount_val')}}</td>
                                                <td id="total_discount" class="text-center">{{floatval($purchaseInvoice->total_discount)}}</td>
                                                <td>{{__('vms::vehicle.sar')}}</td>
                                            </tr>
                                            @else
                                            <tr>
                                                <td style="width: 40%">{{__('vms::vehicle.total_amount')}}</td>
                                                <td id="total_amount_without_vat" style="width: 35%" class="text-center">{{floatval($purchaseInvoice->total_amount_without_vat)}}</td>
                                                <td>{{__('vms::vehicle.sar')}}</td>
                                            </tr>
                                            <tr>
                                                <td>{{__('vms::vehicle.discount_val')}}</td>
                                                <td id="total_discount"  class="text-center">{{floatval($purchaseInvoice->total_discount)}}</td>
                                                <td>{{__('vms::vehicle.sar')}}</td>
                                            </tr>

                                        @endif
                                        <tr>
                                            <td style="width: 40%">{{__('vms::vehicle.total_no_vat')}}</td>
                                            <td id="total_amount_without_vat" style="width: 35%" class="text-center">{{floatval($purchaseInvoice->total_amount_without_vat)}}</td>
                                            <td>{{__('vms::vehicle.sar')}}</td>
                                        </tr>
                                        <tr>
                                            <td>{{__('vms::vehicle.vat_percentage')}}</td>
                                            <td id="vat_percentage" class="text-center">{{floatval($purchaseInvoice->vat_percentage)}}</td>
                                            <td>{{__('vms::vehicle.sar')}}</td>
                                        </tr>
                                        <tr>
                                            <td>{{__('vms::vehicle.vat_amount')}}</td>
                                            <td id="vat_amount" class="text-center">{{floatval($purchaseInvoice->vat_amount)}}</td>
                                            <td>{{__('vms::vehicle.sar')}}</td>
                                        </tr>
                                        <tr>
                                            <td>{{__('vms::vehicle.total_with_vat')}}</td>
                                            <td id="total_amount" class="text-center">{{floatval($purchaseInvoice->total_amount)}}</td>
                                            <td>{{__('vms::vehicle.sar')}}</td>
                                        </tr>
                                    </table>

                                    <hr class="light-grey-hr" />
                                    <div class="row">
                                        <div class="col-sm-4">
                                        </div>
                                        <div class="col-sm-4 text-center">
                                            @if((!$purchaseInvoice->is_saved) || ($purchaseInvoice->is_saved && !$purchaseInvoice->is_finance_approved))
                                                <form id="saveInvoiceForm" class="inline-block" style="width: 75%;" method="post" action="{{url('/vms')}}/PurchaseInvoices/{{$purchaseInvoice->id}}/@if(!$purchaseInvoice->is_saved){{'save'}}@elseif($purchaseInvoice->is_saved && !$purchaseInvoice->is_finance_approved){{'approve'}}@endif">
                                                    @csrf
                                            @endif
                                                    <input type="hidden" name="is_approved" id="is_approved" class="form-control">
                                                    <div class="form-group">
                                                        <textarea name="invoice_notes" class="form-control" rows="5" style="resize: none;" placeholder="{{__('vms::vehicle.notes')}}" @if($purchaseInvoice->is_saved){{'disabled'}}@endif>{{$purchaseInvoice->invoice_notes}}</textarea>
                                                    </div>

                                                    @if(!$purchaseInvoice->is_saved)
                                                        <div class="form-group" id="div_form_actions">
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
                                                        <button type="submit" id="saveInvoiceBtn2" class="btn btn-primary btn-sm btn-icon btn-icon-anim">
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
                    <h5 class="modal-title" id="discountModel"> </h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap form-inline">
                        <form id="addDiscountForm" action="" method="post">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left"> </label>
                                    <input name="total_discount" id="total_discount" type="number" min="0.01" step="0.01" class="form-control input-sm" required >
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="addDiscountBtn" form="addDiscountForm" class="btn btn-primary btn-icon-anim" style="width: 100px"> </button>
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100px;">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>

    @include('vms::storeItems.barcodeModal')

@endsection

@section('addCustomScripts')
    <script src="{{asset('vendors/bower_components/barCode/JsBarcode.all.min.js')}}"></script>
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>
    <script>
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
                }/*else{
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}')
                }*/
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
                }/*else{
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}')
                }*/
            });

            $('body').on('click','button#btn_add_discount',function(){
                $("#addDiscountForm")[0].reset();
                $('input#total_discount').val('');

                $("#discountModel").html("{{__('vms::vehicle.add_discount_val')}}");
                $("#addDiscountBtn").html(" {{__('vms::vehicle.add')}}");
                $('div#modal_add_discount').modal();
            });

            $('#addDiscountForm').submit(function (e) {
                e.preventDefault();
                var formData = new FormData($('#addDiscountForm')[0]);
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: '{{ route('PurchaseInvoice.addInvoiceDiscount',['purchaseInvoice'=>$purchaseInvoice->id]) }}',
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            $('#addDiscountForm')[0].reset();
                            $('input#total_discount').val('');
                            $('div#modal_add_discount').modal('hide');

                            updateInvoiceAmounts(data.data.invoice);
                            if(data.data.invoice.total_discount > 0){
                                if($('button#btn_add_discount').length){
                                    $('button#btn_add_discount').remove();
                                }
                                if(!$('a#del_discount_lnk').length){
                                    $('div#div_form_actions').append(`<a href="{{url('/vms')}}/PurchaseInvoices/{{$purchaseInvoice->id}}/removeDiscount" id="del_discount_lnk" class="btn btn-warning btn-icon btn-icon-anim txt-dark">
                                        <span>{{__('vms::vehicle.rmv_discount_val')}}</span>
                                        <i class="fa fa-times"></i>
                                    </a>`);
                                }
                            }
                            showSuccess("Success", data.message);
                        }
                    },
                    error: function (error) {
                        var err = JSON.parse(error.responseText);
                        if (typeof err.errors[0] !== "undefined")
                            showError('error', err.errors[0]);
                        else
                            showError('error', err.message);
                    }
                });
            });

            $('body').on('click','a#del_discount_lnk',function(event){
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
                            $.ajax({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                url: del_discount_lnk,
                                dataType: 'json',
                                type: 'get',
                                success: function (data) {
                                    updateInvoiceAmounts(data.data.invoice);
                                    if(data.success){
                                         if(data.data.invoice.total_discount == 0){
                                             if($('a#del_discount_lnk').length){
                                                 $('a#del_discount_lnk').remove();
                                             }
                                             if(!$('button#btn_add_discount').length){
                                                 $('div#div_form_actions').append(`<button type="button" id="btn_add_discount" class="btn btn-primary btn-icon btn-icon-anim">
                                                        <span>{{__('vms::vehicle.add_discount_val')}}</span>
                                                        <i class="fa fa-scissors"></i>
                                                    </button>`);
                                             }
                                         }
                                     } else {
                                         alert("Removing Discount Failed");
                                     }
                                    showSuccess('Success',data.message);
                                },
                                error: function (error) {
                                    if(typeof error.responseJSON.message !== "undefined"){
                                        showError('error', error.responseJSON.message);
                                    }else{
                                        showError('error', 'Unexpected error occurred');
                                    }
                                }
                            });
                    }else{
                        return false;
                    }
                });
            });
        });

        function resetItemForm(){
            $("#invoiceItemForm")[0].reset();
            $('select#store_item_id').trigger('change');
            $('input#item_quantity').val(1);
            $('input#item_unit_price_without_vat').val(0.01);
            $('input#item_vat_percentage').val('{{config('custom.percentage')}}');
            $('input#item_unit_price_vat_amount').val(0.01);
            $('input#item_unit_price').val(1);
            $('select#item_purchase_requester_id').trigger('change');
            $('select#item_purchase_request_id').trigger('change');
            $('select#item_vehicle_id').trigger('change');
            $('input#item_total_price_without_vat').val(1);
            $('input#item_total_price').val(1);
            $('input#item_notes').val('');
        }

        function resetItemCompForm(){
            $("#invoiceItemCompForm")[0].reset();
            $('select#store_item_id').trigger('change');
            $('input#item_quantity').val(1);
            $('input#item_unit_price_without_vat').val(0.01);
            $('input#item_vat_percentage').val('{{config('custom.percentage')}}');
            $('input#item_unit_price_vat_amount').val(0.01);
            $('input#item_unit_price').val(1);
            $('select#item_purchase_requester_id').trigger('change');
            $('select#item_purchase_request_id').trigger('change');
            $('select#item_vehicle_id').trigger('change');
            $('input#item_total_price_without_vat').val(1);
            $('input#item_total_price').val(1);
            $('input#item_notes').val('');
        }

        function resetServiceForm(){
            $("#invoiceServiceForm")[0].reset();
            $('input#service_description').val('');
            $('select#unit_id').trigger('change');
            $('input#service_quantity').val(1);
            $('input#service_unit_price_without_vat').val(0.01);
            $('input#service_vat_percentage').val('{{config('custom.percentage')}}');
            $('input#service_unit_price_vat_amount').val(0.01);
            $('select#service_purchase_requester_id').trigger('change');
            $('select#service_purchase_request_id').trigger('change');
            $('select#service_vehicle_id').trigger('change');
            $('input#service_unit_price').val(1);
            $('input#service_total_price_without_vat').val(1);
            $('input#service_total_price').val(1);
            $('input#service_notes').val('');
        }

        function updateInvoiceAmounts(invoice){
            $('#total_amount_before_discount').text(invoice.total_amount_before_discount);
            $('#total_discount').text(invoice.total_discount);
            $('#total_amount_without_vat').text(invoice.total_amount_without_vat);
            $('#vat_percentage').text(invoice.vat_percentage);
            $('#vat_amount').text(invoice.vat_amount);
            $('#total_amount').text(invoice.total_amount);
        }

        $(document).ready(function(){

            $('#tab_add_request_item_lnk').click(function (e) {
                    e.preventDefault();
                    resetItemForm();
                    $("#modalHeading").html("{{__('vms::vehicle.adding_invoiceItem')}}");
                    $("#saveBtn").html(" {{__('vms::vehicle.add_item_to_invoice')}}");
                    $('#invoiceItemModel').modal('show');
                });

            $('#tab_add_request_itemComp_lnk').click(function(e){
                e.preventDefault();
                resetItemCompForm();
                $("#modalHeading").html("{{__('vms::vehicle.adding_invoiceItem')}}");
                {{--$("#saveBtnComp").html(" {{__('vms::vehicle.add_item_to_invoice')}}");--}}
                $("#saveBtnComp").html(" {{__('vms::vehicle.add_item_to_invoice')}}");
                $('#invoiceItemCompModel').modal('show');
            });

            $('#invoiceItemForm').submit(function (e) {
                    e.preventDefault();

                    var formData = new FormData($('#invoiceItemForm')[0]);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data:formData, //get all values from Form and then pass this Form to URL.
                        url: '{{ route('PurchaseInvoice.addPurchaseInvoiceItem',['purchaseInvoice'=>$purchaseInvoice->id]) }}',
                        type:"POST",
                        dataType:'json',
                        processData: false,
                        contentType: false,
                        cache: false,
                        success: function (data) {
                            if (data.success) {
                                resetItemForm();
                                invoiceItemTbl.draw();
                                updateInvoiceAmounts(data.data.invoice);
                                showSuccess("Success", data.message);
                                $('#invoiceItemModel').modal('hide');
                            }
                        },
                        error: function (error) {
                            var err = JSON.parse(error.responseText);
                            if (typeof err.errors[0] !== "undefined")
                                showError('error', err.errors[0]);
                            else
                                showError('error', err.message);
                        },
                    });
                });

            $('#invoiceItemCompForm').submit(function (e) {
                e.preventDefault();

                var formData = new FormData($('#invoiceItemCompForm')[0]);
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: '{{ route('PurchaseInvoice.addPurchaseInvoiceItemComp',['purchaseInvoice'=>$purchaseInvoice->id]) }}',
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            resetItemCompForm();
                            invoiceItemCompTbl.draw();
                            updateInvoiceAmounts(data.data.invoice);
                            showSuccess("Success", data.message);
                            $('#invoiceItemCompModel').modal('hide');
                        }
                    },
                    error: function (error) {
                        var err = JSON.parse(error.responseText);
                        if (typeof err.errors[0] !== "undefined")
                            showError('error', err.errors[0]);
                        else
                            showError('error', err.message);
                    },
                });
            });

            let invoiceItemTbl =  $('table#tbl_invoiceItem').DataTable({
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
                serverSide:true,
                processing:true,
                ajax:{
                    url : window.location.href,
                    data: {
                        table_id : 'tbl_invoiceItem'
                    }
                },
                columns:[
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                    {data:'id',name:'id',visible:false},
                    {data:'store_item.item_code',name:'storeItem.item_code'},
                    {data: 'store_item.item_type.item_type_name', name: 'storeItem.itemType.item_type_name'},
                    {data:'store_item.item_specifications', name:'storeItem.item_specifications'},

                    {data:'store_item.item_trademark.trademark_name', name:'storeItem.itemTrademark.trademark_name'},
                    //{data:'storeItem.item_description', name:'storeItem.item_description'},
                    {data:'store_item.item_unit.item_unit_name', name:'storeItem.itemUnit.item_unit_name'},
                    {data:'quantity', name:'quantity'},
                    {data:'unit_price_without_vat', name:'unit_price_without_vat'},
                    {data:'vat_percentage', name:'vat_percentage'},
                    {data:'unit_price_vat_amount', name:'unit_price_vat_amount'},
                    {data:'unit_price', name:'unit_price'},
                    {data:'total_price_without_vat', name:'total_price_without_vat'},
                    {data:'total_price', name:'total_price'},

                    {data:'purchase_request.request_number', name:'purchaseRequest.request_number'},
                    {data:'vehicle.plate_number', name:'vehicle.plate_number'},
                    {data:'item_notes', name:'item_notes'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]],
            });

            let invoiceItemCompTbl =  $('table#tbl_invoiceItemComp').DataTable({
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
                    serverSide:true,
                    processing:true,
                    ajax:{
                        url : window.location.href,
                        data: {
                            table_id : 'tbl_invoiceItemComp'
                        }
                    },
                    columns:[
                        {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                        {data:'id',name:'id',visible:false},
                        {data:'store_item.item_code',name:'storeItem.item_code'},
                        {data: 'store_item.item_type.item_type_name', name: 'storeItem.itemType.item_type_name'},
                        {data:'store_item.item_specifications', name:'storeItem.item_specifications'},

                        {data:'store_item.item_trademark.trademark_name', name:'storeItem.itemTrademark.trademark_name'},
                        //{data:'storeItem.item_description', name:'storeItem.item_description'},
                        {data:'store_item.item_unit.item_unit_name', name:'storeItem.itemUnit.item_unit_name'},
                        {data:'quantity', name:'quantity'},
                        {data:'unit_price_without_vat', name:'unit_price_without_vat'},
                        {data:'vat_percentage', name:'vat_percentage'},
                        {data:'unit_price_vat_amount', name:'unit_price_vat_amount'},
                        {data:'unit_price', name:'unit_price'},
                        {data:'total_price_without_vat', name:'total_price_without_vat'},
                        {data:'total_price', name:'total_price'},

                        {data:'purchase_request.request_number', name:'purchaseRequest.request_number'},
                        {data:'vehicle.plate_number', name:'vehicle.plate_number'},
                        {data:'item_notes', name:'item_notes'},
                        {data:'options',name:'options'},
                    ],
                    order: [[ 1, "desc" ]],
                });

            $('#tab_add_request_service_lnk').click(function (e) {
                e.preventDefault();

                resetServiceForm();

                $("#ServicModalHeading").html("{{__('vms::vehicle.adding_invoice_service')}}");
                $("#saveBtn2").html(" {{__('vms::vehicle.add_service_to_invoice')}}");
                $('#invoiceServiceModel').modal('show');
            });

            $('#invoiceServiceForm').submit(function (e) {
                e.preventDefault();

                var formData = new FormData($('#invoiceServiceForm')[0]);
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: '{{ route('PurchaseInvoice.addPurchaseInvoiceService',['purchaseInvoice'=>$purchaseInvoice->id]) }}',
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            resetServiceForm();
                            invoiceServiceTbl.draw();
                            updateInvoiceAmounts(data.data.invoice);

                            showSuccess("Success", data.message);
                            $('#invoiceServiceModel').modal('hide');
                        }
                    },
                    error: function (error) {
                        var err = JSON.parse(error.responseText);
                        if (typeof err.errors[0] !== "undefined")
                            showError('error', err.errors[0]);
                        else
                            showError('error', err.message);
                    },
                });
            });

            let invoiceServiceTbl =  $('table#tbl_invoiceService').DataTable({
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
                serverSide:true,
                processing:true,
                ajax:{
                    url : window.location.href,
                    data: {
                        table_id : 'tbl_invoiceService'
                    }
                },
                columns:[
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                    {data:'id',name:'id',visible:false},
                    {data:'service_description',name:'service_description'},
                    {data:'unit.item_unit_name',name:'unit.item_unit_name'},
                    {data:'quantity', name:'quantity'},

                    {data:'unit_price_without_vat', name:'unit_price_without_vat'},
                    {data:'vat_percentage', name:'vat_percentage'},
                    {data:'unit_price_vat_amount', name:'unit_price_vat_amount'},
                    {data:'unit_price', name:'unit_price'},
                    {data:'total_price_without_vat', name:'total_price_without_vat'},
                    {data:'total_price', name:'total_price'},

                    {data:'purchase_request.request_number', name:'purchaseRequest.request_number'},
                    {data:'vehicle.plate_number', name:'vehicle.plate_number'},

                    {data:'service_notes', name:'service_notes'},
                    {data:'user.name', name:'user.name'},
                    {data:'created_at', name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]],
            });

            $('#saveInvoiceForm').submit(function (e) {
                e.preventDefault();
                let url = $(this).attr('action');
                var is_approved = parseInt($('input[name="is_approved"]:checked').val());

                //////// if any checked radio when document ready
                 if ((!isNaN(is_approved)) && (is_approved === 0 || is_approved === 1)) {
                     // console.log(is_approved);
                     $data = {is_approved};
                 }else {
                     $data= $(this).serialize();
                 }
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        // data:{
                        //     is_approved
                        // },
                        data: $data,
                        url,
                        type: "POST",
                        dataType: 'json',
                        success: function (data) {
                            if (data.success) {
                                $('.frm_del_vClassification').remove();
                                $('#saveInvoiceForm').remove();
                                if ((!isNaN(is_approved)) && (is_approved === 0 || is_approved === 1)) {
                                    $('input#rad_req_app').val('');
                                    $('input#rad_req_rej').val('');
                                }
                                showSuccess("Success", data.message);
                                setTimeout(()=>{
                                    window.location.href="{{url('vms/PurchaseInvoices/')}}"
                                },3000);
                            }
                        },
                        error: function (error) {
                            var err = JSON.parse(error.responseText);
                            if (typeof err.errors[0] !== "undefined"){
                                showError('error', err.errors[0]);
                                setTimeout(()=>{
                                    window.location.href="{{url('vms/PurchaseInvoices/')}}"
                                },3000);
                            }else{
                                showError('error', err.message);
                            }
                        },
                    });
            });

            $('body').on('click', 'button.frm_del_vClassification_submit', function () {
                    var clickedButton = $(this);
                    swal({
                        title: "{{__('vms::vehicle.delete_query')}}",
                        text: "{{__('vms::vehicle.delete_body')}}",
                        type: "warning",
                        showCancelButton: true,
                        dangerMode: true,
                        confirmButtonText: "{{__('vms::vehicle.delete_element')}}",
                        cancelButtonText: "{{__('vms::vehicle.cancel')}}",
                        closeOnConfirm: false
                    }, function(isConfirmed){
                        if(isConfirmed){
                            let actionUrl = clickedButton.closest('form').attr('action');
                            $.ajax({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                url: actionUrl,
                                dataType: 'json',
                                type: 'delete',
                                success: function (data) {
                                    if(data.success){
                                        invoiceItemTbl.draw(); //Make automatic refresh for yajra table in index page after
                                        invoiceItemCompTbl.draw();
                                                               // deleting record to show remaining values.
                                        invoiceServiceTbl.draw();
                                        updateInvoiceAmounts(data.data.invoice);
                                        showSuccess('Success',data.message);
                                    }
                                },
                                error: function (error) {
                                    if(typeof error.responseJSON.message !== "undefined"){
                                        showError('error', error.responseJSON.message);
                                    }else{
                                        showError('error', 'Unexpected error occurred');
                                    }
                                },
                                complete: function () {
                                    $('body').unblock();
                                }
                            });
                        }else{
                            return false;
                        }
                    });
                });
        });
    </script>
@endsection

