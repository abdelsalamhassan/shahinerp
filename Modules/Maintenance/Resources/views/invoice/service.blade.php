{{-- Start Add Service --}}
<div id="tab_add_service" class="tab-pane fade @if(old('service_description')) active in @endif" role="tabpanel">
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div id="collapse_1" class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="form-wrap" >

                        <form action="{{url('/maintenance')}}/Invoices/{{$purchaseInvoice->id}}/addService"
                              method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('POST')

                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label for="s_service_id" class="control-label mb-10 text-left"> Services </label>
                                    <select name="service_id" id="service_id" required class="select2 service_id" style="direction: ltr" >
                                        @forelse($services as $service)
                                            <option value="{{$service->id}}" @if($service->id == old('service_id')) selected @endif>{{$service->service_name}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.request_number')}}</label>
                                    <input name="s_pr_paper_serial" id="s_pr_paper_serial" type="number"
                                           min="0" step="1"
                                           class="form-control input-sm txt_date_input"
                                           value="{{ old('s_pr_paper_serial') }}">
                                </div>
                                <div class="form-group col-md-4 ">
                                    <label for="maintenance_machine_id" class="control-label mb-10 text-left"> Machines </label>
                                    <select name="maintenance_machine_id"  class="select2 maintenance_machine_id" id="maintenance_machine_id"
                                            style="direction: ltr">
                                        <option></option>
                                        @forelse($machines as $machine)
                                            <option value="{{$machine->id}}"
                                                    @if($machine->id == old('maintenance_machine_id')) selected @endif>{{$machine->machine_name_en }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>

                            <div class="row">

                            </div>
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">Unit Quantity </label>
                                    <input name="s_unit_quantity"
                                           id="s_unit_quantity"
                                           type="text" step="0.0001" required
                                           class="form-control input-sm"
                                           value="@if(old('s_unit_quantity')){{ old('s_unit_quantity') }}@else{{'1'}}@endif">
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">Unit Price </label>
                                    <input name="s_unit_quantity_price"
                                           id="s_unit_quantity_price" type="text"
                                           step="0.0001"
                                           required class="form-control input-sm"
                                           value="@if(old('s_unit_quantity_price')){{ old('s_unit_quantity_price') }}@else{{'1'}}@endif">
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.total_price')}}</label>
                                    <input name="s_total_price" readonly id="s_total_price" type="text"
                                           step="0.0001" required
                                           class="form-control input-sm"
                                           value="@if(old('s_total_price')) {{old('s_total_price')}} @else {{'1.00'}} @endif ">
                                </div>

                            </div>

                            <div class="row">
                                <div class="form-group col-md-4 pull-left">
                                    <label class="form-group  mb-20 pull-left col-sm-3 control-label"> {{__('maintenance::maintenance.discounted')}}</label>
                                    <div class="form-group  pull-left"
                                         style="direction:rtl !important; ">
                                        <label for="s_discounted"> {{__('maintenance::maintenance.hasDiscount')}}  </label>
                                        <input name="s_discounted" id="s_discounted" type="checkbox"
                                               value="1" class="js-switch js-switch-2"
                                               data-color="#76c880"/>
                                        <label for="s_discounted">{{__('maintenance::maintenance.noDiscount')}} </label>
                                    </div>
                                </div>
                                <div class="form-group col-md-4 s_discount hide">
                                    <label class="control-label mb-6">{{__('maintenance::maintenance.discount')}}</label>
                                    <input name="s_discount" id="s_discount" type="text" step="0.0001"
                                           class="form-control input-sm"
                                           value=" @if(old('s_discount')){{ old('s_discount') }}@else{{'0'}}@endif" placeholder="0">
                                </div>
                                <div class="form-group col-md-4 s_discount hide">
                                    <label class="control-label mb-6 text-left">{{__('maintenance::maintenance.total_with_discount')}}</label>
                                    <input name="s_total_with_discount" readonly
                                           id="s_total_with_discount" type="text" step="0.0001"
                                           required class="form-control input-sm"
                                           value="@if(old('s_total_with_discount')){{ old('s_total_with_discount') }}@else{{'1'}}@endif">
                                </div>
                            </div>


                            <div class="row">
                                <div class="form-group col-md-4 pull-left">
                                    <label class="form-group  mb-20 pull-left col-sm-3 control-label"> {{__('maintenance::maintenance.taxed')}}</label>
                                    <div class="form-group  pull-left"
                                         style="direction:rtl !important; ">
                                        <label for="s_taxed"> {{__('maintenance::maintenance.hasTaxes')}}  </label>
                                        <input name="s_taxed" id="s_taxed" type="checkbox" value="1"
                                               class="js-switch js-switch-2"
                                               data-color="#76c880" {{ $purchaseInvoice->is_vated ? 'checked' : ''}} {{ $purchaseInvoice->is_vated  ? 'readonly': ""}}/>
                                        <label for="s_taxed">{{__('maintenance::maintenance.noTaxes')}} </label>
                                    </div>
                                </div>

                                <div class="form-group col-md-6 s_tax hide">
                                    <label class="control-label mb-6">{{__('maintenance::maintenance.taxes')}}</label>
                                    <select name="s_tax[]" id="s_tax"
                                            class="select2 select2-multiple hide"
                                            multiple="multiple" data-placeholder="Choose">
                                        @forelse($taxes as $key=>$value)

                                            <optgroup label="{{$key}}">
                                                @forelse($value as $tax)
                                                    <option value="{{$tax->id}}" tax="{{$tax->tax}}"
                                                            type="{{$tax->tax_type}}" {{ collect(old('s_tax'))->contains($tax->id) ? 'selected':'' }} {{ $purchaseInvoice->invoiceTaxes->contains($tax->id) ? 'selected disabled':'' }}>{{$tax->tax}}{{$key == "Percentage" ? "%" : "SAR"}}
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
                                <div class="form-group col-md-4 s_tax hide">
                                    <label class="control-label mb-10 text-left">Price With Vat</label>
                                    <input name="s_price_with_vat" readonly
                                           id="s_price_with_vat" type="number" min="0.0001"
                                           step="0.0001" class="form-control input-sm"
                                           value="@if(old('s_price_with_vat')){{ old('s_price_with_vat') }}@else{{'1'}}@endif">
                                </div>

                                <div class="form-group col-md-4 s_tax hide">
                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.vat_amount')}}</label>
                                    <input name="s_vat_price" readonly id="s_vat_price" type="number"
                                           min="0.0001" step="0.0001" class="form-control input-sm"
                                           value="@if(old('s_vat_price')){{ old('s_vat_price') }}@else{{'1'}}@endif">
                                </div>

                                <div class="form-group col-md-4 s_tax hide">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.total_with_vat')}}</label>
                                    <input name="s_vat_total_price" id="s_vat_total_price" readonly
                                           type="number" min="0.0001" step="0.0001"
                                           class="form-control input-sm"
                                           value="@if(old('s_vat_total_price')){{ old('s_vat_total_price') }}@else{{'1'}}@endif">
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label for="service_notes" class="control-label mb-10 text-left">Notes</label>
                                    <textarea type="" name="service_notes"
                                              class="form-control input-sm"
                                              value="{{old('service_notes')}}" rows="3"
                                              style="resize: none;"></textarea>
                                </div>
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