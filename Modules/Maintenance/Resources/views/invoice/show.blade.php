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
                        <div class="form-wrap">
                            <form action="{{url('/maintenance')}}/Invoices/{{$purchaseInvoice->id}}/addItem" method="post">
                                @csrf
                                
                                <div class="form-body col-md-12">
                                    <div class="row">
                                        <div class="form-group col-md-5">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_name')}}</label>
                                            <select name="item_id" id="item_id" required class="select2" style="direction: ltr">
                                                @forelse($storeItems as $storeItem)
                                                    <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                        {{ $storeItem->item_description }} - ({{ $storeItem->itemPrimaryUnit->unit_name_en }} : {{ $storeItem->itemSecondaryUnit->unit_name_en }})
                                                        </option>
                                                    @empty
                                                @endforelse
                                            </select>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.request_number')}}</label>
                                            <input name="pr_paper_serial" id="pr_paper_serial" type="number" min="0" step="1" class="form-control input-sm txt_date_input" value="{{ old('pr_paper_serial') }}">

                                            {{--<select name="request_id" name="request_id" class="select2 form-control" >--}}
                                                {{--<option value="">Choose {{__('vms::vehicle.request_number')}}</option>--}}
                                                {{--@forelse($requests as $request)--}}
                                                    {{--<option value="{{$request->id}}" @if($request->id == old('purchase_request_id')) selected @endif>{{$request->request_number }}</option>--}}
                                                {{--@empty--}}
                                                {{--@endforelse--}}
                                            {{--</select>--}}

                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.ExpirationDate')}}</label>
                                            <input name="expiry_date" id="expiry_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('invoice_date') }}">
                                        </div>


                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-5">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.storage')}}  </label>
                                            <select name="storage" id="storage" required class="select2" style="direction: ltr" >
                                                <option>     {{__('maintenance::maintenance.choose')}}  </option>
                                                @forelse($storages as $storage)
                                                    <option value="{{$storage->id}}" @if($storage->id == old('storage')) selected @endif>{{$storage->storage_name_en}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        {{--           End of Item Storage       --}}
                                        <div class="form-group col-md-5">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.shelve')}}  </label>
                                            <select name="shelve" id="shelve" required class="select2" style="direction: ltr"   >
                                            <option>     {{__('maintenance::maintenance.choose')}}  </option>
                                            </select>
                                        </div>
                                        {{--           End of Item Shelve       --}}
                                    </div>
                                    
                                    <div class="row">       
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.QuantityPrimaryUnit')}}</label>
                                            <input name="primary_unit_quantity" id="primary_unit_quantity" type="text" step="0.0001" required class="form-control input-sm" value="@if(old('primary_unit_quantity')){{ old('primary_unit_quantity') }}@else{{'1'}}@endif" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.ConversionFactor')}}</label>
                                            <input name="unit_quantity_coefficient" id="unit_quantity_coefficient" type="text" step="0.0001" required class="form-control input-sm" value="@if(old('unit_quantity_coefficient')){{ old('unit_quantity_coefficient') }}@else{{'1'}}@endif" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.QuantitySecondaryUnit')}}</label>
                                            <input name="secondary_unit_quantity" id="secondary_unit_quantity" type="text" readonly step="0.0001" required class="form-control input-sm" value="@if(old('secondary_unit_quantity')){{ old('secondary_unit_quantity') }}@else{{'1'}}@endif" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.PricePrimaryUnit')}}</label>
                                            <input name="primary_unit_price" id="primary_unit_price" type="text" step="0.0001" required class="form-control input-sm" value="@if(old('primary_unit_price')){{ old('primary_unit_price') }}@else{{'1.00'}}@endif" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.PriceSecondaryUnit')}}</label>
                                            <input name="secondary_unit_price" id="secondary_unit_price" type="text" step="0.0001" required class="form-control input-sm" value="@if(old('secondary_unit_price')){{ old('secondary_unit_price') }}@else{{'1.00'}}@endif" >
                                        </div> 
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-6 pull-left">
                                            <label class="form-group  mb-20 pull-left col-sm-3 control-label" > {{__('maintenance::maintenance.taxed')}}</label>
                                            <div class="form-group  pull-left" style="direction:rtl !important; ">
                                                <label for="taxed"> {{__('maintenance::maintenance.hasTaxes')}}  </label>
                                                <input name="taxed" id="taxed" type="checkbox"  value ="1" class="js-switch js-switch-1"  data-color="#76c880" {{ $purchaseInvoice->taxes ? 'checked' : ''}} {{ $purchaseInvoice->taxes !==null ? 'disabled': ""}}/>
                                                <label for="taxed">{{__('maintenance::maintenance.noTaxes')}} </label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-4 tax hide">
                                            <label class="control-label mb-6">{{__('maintenance::maintenance.taxes')}}</label>
                                            <select name="tax" id="tax" class="select2 select2-multiple hide" multiple="multiple" data-placeholder="Choose">
                                                @forelse($taxes as $key=>$value)
                                                
                                                <optgroup label="{{$key}}">
                                                    @forelse($value as $tax)
                                                <option value="{{$tax->id}}" tax="{{$tax->tax}}" type="{{$tax->tax_type}}">{{$tax->tax}}{{$key == "Percentage" ? "%" : "SAR"}}-{{$tax->ar_name}}-{{$tax->en_name}}</option>
                                                    @empty
                                                    @endforelse
                                                </optgroup>
                                                @empty
                                                @endforelse
                                                
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-6 pull-left">
                                            <label class="form-group  mb-20 pull-left col-sm-3 control-label" > {{__('maintenance::maintenance.discounted')}}</label>
                                            <div class="form-group  pull-left" style="direction:rtl !important; ">
                                                <label for="discounted"> {{__('maintenance::maintenance.hasDiscount')}}  </label>
                                                <input name="discounted" id="discounted" type="checkbox"  value ="1" class="js-switch js-switch-1"  data-color="#76c880" {{ $purchaseInvoice->discount ? 'checked' : ''}} {{ $purchaseInvoice->discount !==null ? 'disabled': ""}}/>
                                                <label for="discounted">{{__('maintenance::maintenance.noDiscount')}} </label>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-4 discount hide">
                                            <label class="control-label mb-6">{{__('maintenance::maintenance.discount')}}</label>
                                            <input name="discount" id="discount" type="text" step="0.0001"  class="form-control input-sm" value="@if(old('discount')){{ old('discount') }}@else{{'1'}}@endif" >
                                        </div>
                                    </div>

                                    <div class="row">      
                                        <div class="form-group col-md-2 tax hide">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.primary_price_with_vat')}}</label>
                                            <input name="primary_price_with_vat" readonly id="primary_price_with_vat" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price')){{ old('unit_price') }}@else{{'1'}}@endif" >
                                        </div>

                                        <div class="form-group col-md-2 tax hide">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.secondary_price_with_vat')}}</label>
                                            <input name="secondary_price_with_vat" readonly id="secondary_price_with_vat" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price')){{ old('unit_price') }}@else{{'1'}}@endif" >
                                        </div>

                                        <div class="form-group col-md-2 tax hide">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.vat_amount')}}</label>
                                            <input name="vat_price" readonly id="vat_price" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_vat_amount')){{ old('unit_price_vat_amount') }}@else{{'0.01'}}@endif" >
                                        </div>

                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.total_no_vat')}}</label>
                                            <input name="total_price" readonly id="total_price" type="text" step="0.0001" required class="form-control input-sm" value="@if(old('total_price')){{ old('total_price') }}@else{{'1.00'}}@endif" >
                                        </div>
                                        
                                        <div class="form-group col-md-2 tax hide">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.total_with_vat')}}</label>
                                            <input name="vat-total_price" id="vat_total_price" readonly type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('total_price')){{ old('total_price') }}@else{{'1'}}@endif" >
                                        </div> 
                                    </div>

                                    <div class="row">
                                        <div class="form-group col-md-10">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>
                                            <textarea name="entry_notes" id="entry_notes" class="form-control" rows="3" style="resize: none;">@if(old('entry_notes')){{ old('entry_notes') }}@endif</textarea>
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
                                        <th> {{__('maintenance::maintenance.QuantityPrimaryUnit')}}</th>
                                        <th>{{__('maintenance::maintenance.QuantitySecondaryUnit')}}</th>
                                        <th>{{__('maintenance::maintenance.PricePrimaryUnit')}} </th>
                                        <th>{{__('maintenance::maintenance.PriceSecondaryUnit')}}</th>
                                        <th>{{__('vms::vehicle.total_price')}}</th>
                                        <th>{{__('vms::vehicle.notes')}}</th>
                                        <th>{{__('vms::vehicle.added_by')}}</th>
                                        <th>{{__('vms::vehicle.added_date')}}</th>
                                        <th>{{__('vms::vehicle.options')}}</th>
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
                                            <td>{{ $item->entry_notes }}</td>
                                            <td>{{ $item->user->name }}</td>
                                            <td>{{ $item->created_at }}</td>
                                            <td>
                                                @if(! $purchaseInvoice->is_saved)
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/Invoices/{{$item->id}}/deleteItem">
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
                        <h6>{{__('maintenance::maintenance.The total value of the invoice')}} {{$purchaseInvoice->total_amount}}  {{__('vms::vehicle.sar')}}</h6>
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
@section('addScripts')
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
                                text: value.shelve_name_ar,
                            }));
                        });
                    },
                    error: function () {}
                });
            });

            $('input#expiry_date').datetimepicker({
                format: 'YYYY-MM-DD'
            });

            if($('#taxed').is(':checked'))
            {
                $('.tax').removeClass('hide');
            }

            if($('#discounted').is(':checked'))
            {
                $('.discount').removeClass('hide');
            }

            $('#discounted').change(function(){    
                if($('#discounted').is(':checked'))
                {
                    $('.discount').removeClass('hide');
                    
                   
                }
                else{
                    $('.discount').addClass('hide');
                    $('#discount').val('');
                }
            });

           

            $('#taxed').change(function(){    
                if($('#taxed').is(':checked'))
                {
                    $('.tax').removeClass('hide');
                    
                   
                }
                else{
                    $('.tax').addClass('hide');
                    $('#tax').val('');
                }
            });

            // End Of Initialize Section

            // Start Caculate Vat
            function calculateVat(){
                
                // primary_price_with_vat,secondary_price_with_vat,total_price-service_total_price,primary_price_with_vat,secondary_price_with_vat
                var taxes  = $('#tax option:selected');
                var fixed = 0 ; 
                var percentage = 0 ;
                $.each(taxes,function(key,value){
                 
                    if($(this).attr('type') == "Percentage"){
                        percentage += Number($(this).attr('tax'));
                    }else if ($(this).attr('type') == "Fixed"){
                        fixed += Number($(this).attr('tax'));
                    }
                }); 
                console.log(percentage,fixed); 
                alert(percentage,fixed);

            }
            // End Caculate Vat

            // Start Caculate Discount
            function calculateDiscount(){
                
                alert('Discount :'+ $('#discount').val());

            }

            // End Caculate Discount


            // Start Changing of Vat
            $('#tax').change(function(){    
               
                calculateVat()

            });
            // End Changing of Vat

             // Start Changing of Discount
             $('#discount').change(function(){    
               
                calculateDiscount();

            });
            // End Changing of Discount


          

           

            $('#primary_unit_quantity,#primary_unit_price,#unit_quantity_coefficient').change(function(){
               
                var pquantity   = parseFloat($('#primary_unit_quantity').val());
                var coefficient = parseFloat($('#unit_quantity_coefficient').val());
                var pprice      = parseFloat($('#primary_unit_price').val());
                if(isNaN(pquantity)|| isNaN(coefficient)|| isNaN(pprice)|| pquantity <= 0 || coefficient <= 0  || pprice <= 0){
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}');
                }else{
                    var squantity   = parseFloat(pquantity * coefficient);
                    var sprice      = parseFloat(pquantity * pprice / squantity);
                    var tprice      = pprice * pquantity;
                    $('#secondary_unit_quantity').val(squantity);
                    $('#secondary_unit_price').val(sprice);
                    $('#total_price').val(tprice);
                }
            });
            $('#secondary_unit_quantity,#secondary_unit_price').change(function(){
               
                var coefficient = parseFloat($('#unit_quantity_coefficient').val());
                var squantity   = parseFloat($('#secondary_unit_quantity').val());
                var sprice      = parseFloat($('#secondary_unit_price').val());
                if(isNaN(squantity)||isNaN(coefficient)||isNaN(sprice) || squantity <= 0 || coefficient <= 0 || sprice <= 0){
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}');
                }else{
                    var pquantity   = parseFloat(squantity / coefficient);
                    var pprice      = parseFloat(sprice * coefficient);
                    var tprice      = squantity * sprice;
                    $('#primary_unit_quantity').val(pquantity);
                    $('#primary_unit_price').val(pprice);
                    $('#total_price').val(tprice);
                }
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
@endsection

