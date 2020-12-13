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

                <div id="collapse_1" class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="pills-struct">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                                <li @if(!old('service_description')) class="active" @endif role="presentation"><a
                                            aria-expanded="true" data-toggle="tab" role="tab" id="tab_add_request_item"
                                            href="#tab_add_item">{{__('vms::vehicle.add_items')}}</a></li>
                                <li role="presentation" @if(old('service_description')) class="active" @endif><a
                                            data-toggle="tab" id="tab_add_request_service" role="tab"
                                            href="#tab_add_service"
                                            aria-expanded="false">{{__('vms::vehicle.add_services')}}</a></li>
                            </ul>
                            <div class="tab-content">
                                {{-- Start Add Items --}}
                                <div id="tab_add_item" class="tab-pane fade @if(!old('service_description')) active in @endif" role="tabpanel"><div class="form-wrap">

                                        <form action="{{url('/maintenance')}}/Invoices/{{$purchaseInvoice->id}}/addItem"
                                              method="post">
                                            @csrf

                                            <div class="form-body col-md-12">
                                                <div class="row">
                                                    <div class="form-group col-md-5">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_name')}}</label>
                                                        <select name="item_id" id="item_id" required class="select2"
                                                                style="direction: ltr">
                                                            @forelse($storeItems as $storeItem)
                                                                <option value="{{$storeItem->id}}"
                                                                        @if($storeItem->id == old('store_item_id')) selected @endif>
                                                                    {{ $storeItem->item_description }} -
                                                                    ({{ $storeItem->itemPrimaryUnit->unit_name_en }}
                                                                    : {{ $storeItem->itemSecondaryUnit->unit_name_en }})
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>

                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.request_number')}}</label>
                                                        <input name="pr_paper_serial" id="pr_paper_serial" type="number"
                                                               min="0" step="1"
                                                               class="form-control input-sm txt_date_input"
                                                               value="{{ old('pr_paper_serial') }}">

                                                        {{--<select name="request_id" name="request_id" class="select2 form-control" >--}}
                                                        {{--<option value="">Choose {{__('vms::vehicle.request_number')}}</option>--}}
                                                        {{--@forelse($requests as $request)--}}
                                                        {{--<option value="{{$request->id}}" @if($request->id == old('purchase_request_id')) selected @endif>{{$request->request_number }}</option>--}}
                                                        {{--@empty--}}
                                                        {{--@endforelse--}}
                                                        {{--</select>--}}

                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.ExpirationDate')}}</label>
                                                        <input name="expiry_date" id="expiry_date" type="text"
                                                               class="form-control input-sm txt_date_input"
                                                               value="{{ old('invoice_date') }}">
                                                    </div>


                                                </div>

                                                <div class="row">
                                                    <div class="form-group col-md-6">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.storage')}}  </label>
                                                        <select name="storage" id="storage" required class="select2"
                                                                style="direction: ltr">
                                                            <option>     {{__('maintenance::maintenance.choose')}}  </option>
                                                            @forelse($storages as $storage)
                                                                <option value="{{$storage->id}}">{{$storage->storage_name_en}}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    {{--           End of Item Storage       --}}
                                                    <div class="form-group col-md-6">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.shelve')}}  </label>
                                                        <select name="shelve" id="shelve" required class="select2"
                                                                style="direction: ltr">
                                                            <option>     {{__('maintenance::maintenance.choose')}}  </option>
                                                        </select>
                                                    </div>
                                                    {{--           End of Item Shelve       --}}
                                                </div>

                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.QuantityPrimaryUnit')}}</label>
                                                        <input name="primary_unit_quantity" id="primary_unit_quantity"
                                                               type="text" step="0.0001" required
                                                               class="form-control input-sm"
                                                               value="@if(old('primary_unit_quantity')){{ old('primary_unit_quantity') }}@else{{'1'}}@endif">
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.ConversionFactor')}}</label>
                                                        <input name="unit_quantity_coefficient"
                                                               id="unit_quantity_coefficient" type="text" step="0.0001"
                                                               required class="form-control input-sm"
                                                               value="@if(old('unit_quantity_coefficient')){{ old('unit_quantity_coefficient') }}@else{{'1'}}@endif">
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.QuantitySecondaryUnit')}}</label>
                                                        <input name="secondary_unit_quantity"
                                                               id="secondary_unit_quantity" type="text" step="0.0001"
                                                               required class="form-control input-sm"
                                                               value="@if(old('secondary_unit_quantity')){{ old('secondary_unit_quantity') }}@else{{'1'}}@endif">
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.PricePrimaryUnit')}}</label>
                                                        <input name="primary_unit_price" id="primary_unit_price"
                                                               type="text" step="0.0001" required
                                                               class="form-control input-sm"
                                                               value="@if(old('primary_unit_price')){{ old('primary_unit_price') }}@else{{'1.00'}}@endif">
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.PriceSecondaryUnit')}}</label>
                                                        <input name="secondary_unit_price" id="secondary_unit_price"
                                                               type="text" step="0.0001" required
                                                               class="form-control input-sm"
                                                               value="@if(old('secondary_unit_price')){{ old('secondary_unit_price') }}@else{{'1.00'}}@endif">
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.total_price')}}</label>
                                                        <input name="total_price" readonly id="total_price" type="text"
                                                               step="0.0001" required class="form-control input-sm"
                                                               value="@if(old('total_price')){{ old('total_price') }}@else{{'1.00'}}@endif">
                                                    </div>
                                                </div>


                                                <div class="row">
                                                    <div class="form-group col-md-6 pull-left">
                                                        <label class="form-group  mb-20 pull-left col-sm-3 control-label"> {{__('maintenance::maintenance.discounted')}}</label>
                                                        <div class="form-group  pull-left"
                                                             style="direction:rtl !important; ">
                                                            <label for="discounted"> {{__('maintenance::maintenance.hasDiscount')}}  </label>
                                                            <input name="discounted" id="discounted" type="checkbox"
                                                                   value="1" class="js-switch js-switch-1"
                                                                   data-color="#76c880"/>
                                                            <label for="discounted">{{__('maintenance::maintenance.noDiscount')}} </label>
                                                        </div>
                                                    </div>

                                                    <div class="form-group col-md-3 discount hide">
                                                        <label class="control-label mb-6">{{__('maintenance::maintenance.discount')}}</label>
                                                        <input name="discount" id="discount" type="text" step="0.0001"
                                                               class="form-control input-sm"
                                                               value="@if(old('discount')){{ old('discount') }}@else{{'0'}}@endif">
                                                    </div>

                                                    <div class="form-group col-md-3 discount hide">
                                                        <label class="control-label mb-6 text-left">{{__('maintenance::maintenance.total_with_discount')}}</label>
                                                        <input name="total_with_discount" readonly
                                                               id="total_with_discount" type="text" step="0.0001"
                                                               required class="form-control input-sm"
                                                               value="@if(old('total_with_discount')){{ old('total_with_discount') }}@else{{'1'}}@endif">
                                                    </div>
                                                </div>


                                                <div class="row">
                                                    <div class="form-group col-md-6 pull-left">
                                                        <label class="form-group  mb-20 pull-left col-sm-3 control-label"> {{__('maintenance::maintenance.taxed')}}</label>
                                                        <div class="form-group  pull-left"
                                                             style="direction:rtl !important; ">
                                                            <label for="taxed"> {{__('maintenance::maintenance.hasTaxes')}}  </label>
                                                            <input name="taxed" id="taxed" type="checkbox" value="1"
                                                                   class="js-switch js-switch-1"
                                                                   data-color="#76c880" {{ $purchaseInvoice->is_vated ? 'checked' : ''}} {{ $purchaseInvoice->is_vated  ? 'readonly': ""}}/>
                                                            <label for="taxed">{{__('maintenance::maintenance.noTaxes')}} </label>
                                                        </div>
                                                    </div>

                                                    <div class="form-group col-md-6 tax hide">
                                                        <label class="control-label mb-6">{{__('maintenance::maintenance.taxes')}}</label>
                                                        <select name="tax[]" id="tax"
                                                                class="select2 select2-multiple hide"
                                                                multiple="multiple" data-placeholder="Choose">
                                                            @forelse($taxes as $key=>$value)

                                                                <optgroup label="{{$key}}">
                                                                    @forelse($value as $tax)
                                                                        <option value="{{$tax->id}}" tax="{{$tax->tax}}"
                                                                                type="{{$tax->tax_type}}" {{ collect(old('tax'))->contains($tax->id) ? 'selected':'' }} {{ $purchaseInvoice->invoiceTaxes->contains($tax->id) ? 'selected disabled':'' }}>{{$tax->tax}}{{$key == "Percentage" ? "%" : "SAR"}}
                                                                            -{{$tax->ar_name}}
                                                                            -{{$tax->en_name}}</option>

                                                                    @empty
                                                                    @endforelse
                                                                </optgroup>
                                                            @empty
                                                            @endforelse

                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="form-group col-md-3 tax hide">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.primary_price_with_vat')}}</label>
                                                        <input name="primary_price_with_vat" readonly
                                                               id="primary_price_with_vat" type="number" min="0.0001"
                                                               step="0.0001" class="form-control input-sm"
                                                               value="@if(old('primary_price_with_vat')){{ old('primary_price_with_vat') }}@else{{'1'}}@endif">
                                                    </div>

                                                    <div class="form-group col-md-3 tax hide">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.secondary_price_with_vat')}}</label>
                                                        <input name="secondary_price_with_vat" readonly
                                                               id="secondary_price_with_vat" type="number" min="0.0001"
                                                               step="0.0001" class="form-control input-sm"
                                                               value="@if(old('secondary_price_with_vat')){{ old('secondary_price_with_vat') }}@else{{'1'}}@endif">
                                                    </div>

                                                    <div class="form-group col-md-3 tax hide">
                                                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.vat_amount')}}</label>
                                                        <input name="vat_price" readonly id="vat_price" type="number"
                                                               min="0.0001" step="0.0001" class="form-control input-sm"
                                                               value="@if(old('vat_price')){{ old('vat_price') }}@else{{'1'}}@endif">
                                                    </div>

                                                    <div class="form-group col-md-3 tax hide">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.total_with_vat')}}</label>
                                                        <input name="vat_total_price" id="vat_total_price" readonly
                                                               type="number" min="0.0001" step="0.0001"
                                                               class="form-control input-sm"
                                                               value="@if(old('vat_total_price')){{ old('vat_total_price') }}@else{{'1'}}@endif">
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="form-group col-md-12">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>
                                                        <textarea name="entry_notes" id="entry_notes"
                                                                  class="form-control" rows="3"
                                                                  style="resize: none;">@if(old('entry_notes')){{ old('entry_notes') }}@endif</textarea>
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
                                {{--End Added Items--}}

                                {{-- Start Add Service --}}
                                <div id="tab_add_service" class="tab-pane fade @if(old('service_description')) active in @endif" role="tabpanel">
                                    <div class="col-md-12">
                                        <div class="panel panel-default card-view border-panel">
                                            <div class="refresh-container">
                                                <div class="la-anim-1"></div>
                                            </div>
                                            <div id="collapse_1" class="panel-wrapper collapse in">
                                                <div class="panel-body">
                                                    <div class="form-wrap" style="padding-right: 100px;">

                                                        <form action="{{url('/maintenance')}}/Invoices/{{$purchaseInvoice->id}}/addService"
                                                              method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            @method('POST')
                                                            <div class="row">
                                                                <div class="form-group col-md-6">
                                                                    <label for="service_description" class="control-label mb-10 text-left">Service
                                                                        Description</label>
                                                                    <input type="text" name="service_description"
                                                                           class="form-control input-sm"
                                                                           value="{{old('service_description')}}">
                                                                </div>
                                                                <div class="form-group col-md-3">
                                                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.request_number')}}</label>
                                                                    <input name="pr_paper_serial" id="pr_paper_serial"
                                                                           type="number"
                                                                           min="0" step="1"
                                                                           class="form-control input-sm txt_date_input"
                                                                           value="{{ old('pr_paper_serial') }}">
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="form-group col-md-3">
                                                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.QuantityPrimaryUnit')}}</label>
                                                                    <input name="primary_unit_quantity"
                                                                           id="primary_unit_quantity2"
                                                                           type="text" step="0.0001" required
                                                                           class="form-control input-sm"
                                                                           value="@if(old('primary_unit_quantity')){{ old('primary_unit_quantity') }}@else{{'1'}}@endif">
                                                                </div>
                                                                <div class="form-group col-md-3">
                                                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.ConversionFactor')}}</label>
                                                                    <input name="unit_quantity_coefficient"
                                                                           id="unit_quantity_coefficient2" type="text"
                                                                           step="0.0001"
                                                                           required class="form-control input-sm"
                                                                           value="@if(old('unit_quantity_coefficient')){{ old('unit_quantity_coefficient') }}@else{{'1'}}@endif">
                                                                </div>
                                                                <div class="form-group col-md-3">
                                                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.QuantitySecondaryUnit')}}</label>
                                                                    <input name="secondary_unit_quantity"
                                                                           id="secondary_unit_quantity2" type="text"
                                                                           step="0.0001"
                                                                           required class="form-control input-sm"
                                                                           value="@if(old('secondary_unit_quantity')){{ old('secondary_unit_quantity') }}@else{{'1'}}@endif">
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="form-group col-md-3">
                                                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.PricePrimaryUnit')}}</label>
                                                                    <input name="primary_unit_price"
                                                                           id="primary_unit_price2"
                                                                           type="text" step="0.0001" required
                                                                           class="form-control input-sm"
                                                                           value="@if(old('primary_unit_price')){{ old('primary_unit_price') }}@else{{'1.00'}}@endif">
                                                                </div>
                                                                <div class="form-group col-md-3">
                                                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.PriceSecondaryUnit')}}</label>
                                                                    <input name="secondary_unit_price"
                                                                           id="secondary_unit_price2"
                                                                           type="text" step="0.0001" required
                                                                           class="form-control input-sm"
                                                                           value="@if(old('secondary_unit_price')){{ old('secondary_unit_price') }}@else{{'1.00'}}@endif">
                                                                </div>
                                                                <div class="form-group col-md-3">
                                                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.total_price')}}</label>
                                                                    <input name="total_price" readonly id="total_price2"
                                                                           type="text"
                                                                           step="0.0001" required
                                                                           class="form-control input-sm"
                                                                           value="@if(old('total_price')){{ old('total_price') }}@else{{'1.00'}}@endif">
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="form-group col-md-9">
                                                                    <label for="service_notes" class="control-label mb-10 text-left">Notes</label>
                                                                    <textarea type="" name="service_notes"
                                                                              class="form-control input-sm"
                                                                              value="{{old('service_notes')}}" rows="3"
                                                                              style="resize: none;"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="row">

                                                                {{--<div class="form-group col-md-9">--}}
                                                                    {{--<label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>--}}
                                                                    {{--<div class="fileinput fileinput-new input-group"--}}
                                                                         {{--data-provides="fileinput">--}}
                                                                        {{--<div class="form-control"--}}
                                                                             {{--data-trigger="fileinput"><i--}}
                                                                                    {{--class="glyphicon glyphicon-file fileinput-exists"></i>--}}
                                                                            {{--<span class="fileinput-filename"></span>--}}
                                                                        {{--</div>--}}
                                                                        {{--<span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i--}}
                                                                                    {{--class="fa fa-upload"></i> <span--}}
                                                                                    {{--class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span--}}
                                                                                    {{--class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>--}}
                                            {{--<input type="file" name="service_attachment" id="service_attachment"/>--}}
                                        {{--</span><a href="#"--}}
                                                  {{--class="input-group-addon btn btn-danger btn-anim fileinput-exists"--}}
                                                  {{--data-dismiss="fileinput"><i class="fa fa-trash"></i><span--}}
                                                                                    {{--class="btn-text">{{__('vms::vehicle.delete')}}</span></a>--}}
                                                                    {{--</div>--}}
                                                                {{--</div>--}}

                                                            </div>
                                                            <div class="form-group pt-30 col-md-2">
                                                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.add')}}</button>
                                                            </div>
                                                        </form>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{--End Add Service--}}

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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.items_invoice_number')}}{{$purchaseInvoice->invoice_number}} {{__('vms::vehicle.for_supplier')}}{{$purchaseInvoice->supplier->supplier_name_ar}}</h6>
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
                                        <th>{{__('maintenance::maintenance.alpha_code')}}</th>
                                        <th>{{__('maintenance::maintenance.item_name')}}</th>
                                        <th>{{__('maintenance::maintenance.PurchaseOrderNumber')}}</th>
                                        <th>{{__('maintenance::maintenance.QuantityPrimaryUnit')}}</th>
                                        <th>{{__('maintenance::maintenance.QuantitySecondaryUnit')}}</th>
                                        <th>{{__('maintenance::maintenance.PricePrimaryUnit')}}</th>
                                        <th>{{__('maintenance::maintenance.PriceSecondaryUnit')}}</th>
                                        <th>{{__('maintenance::maintenance.total_price')}}</th>
                                        <th>{{__('maintenance::maintenance.discount')}}</th>
                                        <th>{{__('maintenance::maintenance.invoiceTotalDiscount')}}</th>
                                        <th>{{__('maintenance::maintenance.total_with_discount')}}</th>
                                        <th>{{__('vms::vehicle.vat_amount')}}</th>
                                        <th>{{__('vms::vehicle.vat_percentage')}}</th>
                                        <th>{{__('vms::vehicle.total_with_vat')}}</th>
                                        {{-- <th>{{__('vms::vehicle.notes')}}</th>
                                        <th>{{__('vms::vehicle.added_by')}}</th>
                                        <th>{{__('vms::vehicle.added_date')}}</th> --}}
                                        @if(! $purchaseInvoice->is_saved)
                                        <th>{{__('vms::vehicle.options')}}</th>
                                        @endif
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($purchaseInvoice->entryItems as $item)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $item->item->alpha_code }}</td>
                                            <td>{{ $item->item->item_description }}</td>
                                            <td>{{ @$item->PurchaseRequest ?  $item->PurchaseRequest->request_number : $item->pr_paper_serial}}</td>
                                            <td>{{ $item->primary_unit_quantity }} {{$item->item->itemPrimaryUnit->unit_name_en}}</td>
                                            <td>{{ $item->secondary_unit_quantity }} {{$item->item->itemSecondaryUnit->unit_name_en}}</td>
                                            <td>{{ $item->primary_unit_price }}</td>
                                            <td>{{ $item->secondary_unit_price }}</td>
                                            <td>{{ $item->total_price }}</td>
                                            <td>{{ $item->discount }}</td>
                                            <td>{{ $item->invoice_discount }}</td>
                                            <td>{{ $item->price_discount }}</td>
                                            <td>{{ $item->vat_amount }}</td>
                                            <td>{{ $item->vat_percentage }}</td>
                                            <td>{{ $item->price_with_taxes }}</td>
                                            {{-- <td>{{ $item->entry_notes }}</td>
                                            <td>{{ $item->user->name }}</td>
                                            <td>{{ $item->created_at }}</td> --}}
                                            @if(! $purchaseInvoice->is_saved)
                                                <td>
                                                    <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/Invoices/{{$item->id}}/deleteItem">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            @endif

                                        </tr>
                                    @empty
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                                <br><br>
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th> Service Description </th>
                                        <th>{{__('maintenance::maintenance.PurchaseOrderNumber')}}</th>
                                        <th>{{__('maintenance::maintenance.QuantityPrimaryUnit')}}</th>
                                        <th>{{__('maintenance::maintenance.QuantitySecondaryUnit')}}</th>
                                        <th>{{__('maintenance::maintenance.PricePrimaryUnit')}}</th>
                                        <th>{{__('maintenance::maintenance.PriceSecondaryUnit')}}</th>
                                        <th>{{__('maintenance::maintenance.total_price')}}</th>
                                        @if(! $purchaseInvoice->is_saved)
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        @endif
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($purchaseInvoice->service as $service)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $service->service_description }}</td>
                                            <td>{{ $service-> pr_paper_serial }}</td>
                                            <td>{{ $service->primary_unit_quantity }}</td>
                                            <td>{{ $service->secondary_unit_quantity }} </td>
                                            <td>{{ $service->primary_unit_price }}</td>
                                            <td>{{ $service->secondary_unit_price }}</td>
                                            <td>{{ $service->total_price }}</td>
                                            @if(! $purchaseInvoice->is_saved)
                                                <td>
                                                    <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/Invoices/{{$service->id}}/deleteService">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            @endif

                                        </tr>
                                    @empty
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>



                        <hr class="light-grey-hr" />


                        <h6>{{__('maintenance::maintenance.The total value of the invoice')}}</h6>
                        {{-- <h6>{{__('maintenance::maintenance.The total value of the invoice')}} {{$purchaseInvoice->total_amount}}  {{__('vms::vehicle.sar')}}</h6> --}}
                        <hr class="light-grey-hr" />
                        {{-- <h6>{{__('vms::vehicle.discount_val')}} {{$purchaseInvoice->discount}}  {{__('vms::vehicle.sar')}}</h6>
                        <hr class="light-grey-hr" /> --}}
                        <table class="table table-condensed table-bordered align-center" style="width: 30%;">
                            <tr>
                                <td style="width: 65%">{{__('vms::vehicle.total_price')}}</td>
                                <td style="width: 25%" class="text-center">{{floatval($purchaseInvoice->total_amount)}}</td>
                                <td style="width: 10%">{{__('vms::vehicle.sar')}}</td>
                            </tr>
                            <tr>
                                <td>{{__('vms::vehicle.discount_val')}} @if($purchaseInvoice->is_discounted && !$purchaseInvoice->is_saved)(Pending : {{floatval($purchaseInvoice->discount)}})@endif</td>
                                    <td class="text-center">{{floatval($purchaseInvoice->entryItems->sum('discount')+$purchaseInvoice->entryItems->sum('invoice_discount'))}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                            <tr>
                                <td style="width: 65%">{{__('maintenance::maintenance.total_with_discount')}}</td>
                                <td style="width: 25%" class="text-center">{{floatval($purchaseInvoice->price_discount)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                            @if(floatval($purchaseInvoice->vat_percentage)>0)
                            <tr>
                                <td>{{__('vms::vehicle.vat_percentage')}}</td>
                                <td class="text-center">{{floatval($purchaseInvoice->vat_percentage)}}</td>
                                <td>%%</td>
                            </tr>
                            @endif
                            <tr>
                                <td>{{__('vms::vehicle.vat_amount')}}</td>
                                <td class="text-center">{{floatval($purchaseInvoice->vat_amount)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                            <tr>
                                <td>{{__('vms::vehicle.total_with_vat')}}</td>
                                <td class="text-center">{{floatval($purchaseInvoice->price_with_vat)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                        </table>
                        <hr class="light-grey-hr" />
                        <div class="row">
                            <div class="col-sm-4">
                            </div>
                            <div class="col-sm-4 text-center">
                                @if((!$purchaseInvoice->is_saved) || ($purchaseInvoice->is_saved && !$purchaseInvoice->is_finance_approved))
                                    <form class="inline-block" style="width: 75%;" method="post" action="{{url('/maintenance')}}/Invoices/{{$purchaseInvoice->id}}/@if(!$purchaseInvoice->is_saved){{'save'}}@elseif($purchaseInvoice->is_saved && !$purchaseInvoice->is_finance_approved){{'approve'}}@endif">
                                        @csrf
                                @endif
                                        <div class="form-group">
                                            <textarea name="invoice_notes" class="form-control" rows="5" style="resize: none;" placeholder="{{__('vms::vehicle.notes')}}" @if($purchaseInvoice->is_saved){{'disabled'}}@endif>{{$purchaseInvoice->invoice_notes}}</textarea>
                                        </div>

                                        @if(!$purchaseInvoice->is_saved)
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-success btn-icon btn-icon-anim">
                                                    <span>{{__('vms::vehicle.save_invoice_data')}}</span>
                                                    <i class="fa fa-save"></i>
                                                </button>
                                            </div>
                                        @endif

                                        @if( $purchaseInvoice->is_saved && ((!$purchaseInvoice->is_finance_approved) && Auth::user()->hasPermission('Maintenance Invoice Finance Approval','Update')) )
                                            <div class="form-group inline-block">
                                                <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.Do you agree with the entered purchase invoice?')}}</label>
                                                <div class="radio-list">
                                                    <div class="radio-inline pl-50">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_approved" id="rad_req_rej" value="0" checked>
                                                            <label for="rad_req_rej">{{__('maintenance::maintenance.No')}}</label>
                                                        </span>
                                                    </div>
                                                    <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_approved" id="rad_req_app" value="1">
                                                            <label for="rad_req_app">{{__('maintenance::maintenance.Yes')}}</label>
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

                                    @if($purchaseInvoice->is_finance_approved)
                                        <div class="pull-center">
                                            <a href="{{url('/maintenance')}}/Invoices/{{$purchaseInvoice->id}}/print"
                                               title="{{__('maintenance::maintenance.print')}}" target="_blank"
                                               class="btn btn-primary btn-icon-anim ">
                                                Print Invoice
                                            </a>
                                        </div>
                                    @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
    <!-- /DataTable Row -->



@endsection


@section('addCustomScripts')
    <script>
        $(document).ready(function(){

            // Start OF Initialize Section

            $('.js-switch-1').each(function() {
                new Switchery($(this)[0], {
                    color: '#7c8bc7', jackColor: '#9decff' ,disabled:false
                });
            });


            $(document).on('change', '#storage', function () {
                var storage = $("#storage").val();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{url('/maintenance')}}/shelves/by/storage",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        storage: storage,
                    },
                    success: function (res) {
                        $("#shelve").empty();
                        $.each(res,function(key,value){
                            $('#shelve').append($("<option/>", {
                                value: value.id,
                                text: value.shelve_name_en,
                            }));
                        });
                    },
                    error: function () {}
                });
            });

            $('input#expiry_date').datetimepicker({
                format: 'YYYY-MM-DD'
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
        });

    </script>
    @include('maintenance::invoice.calculateScript')
@endsection

