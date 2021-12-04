@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    @if(!$invoice->is_saved)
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
                        <form action="{{url('/einvoice')}}/Invoices/{{$invoice->id}}/addItem" method="post">
                            @csrf
                            <div class="form-body">
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">
                                            {{__('نوع الخدمة')}}
                                        </label>
                                        <select name="service_id" id="service_id" required class="select2" style="direction: ltr">
                                            @forelse($services as $service)
                                                <option value="{{$service->id}}" @if($service->id == old('service_id')) selected @endif>
                                                    {{ $service->name_ar }}
                                                </option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('وصف الخدمة')}}</label>
                                        <input name="service_description" id="service_description" type="text" class="form-control input-sm" value="@if(old('service_description')){{ old('service_description') }}@endif" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('الكمية')}}</label>
                                        <input name="quantity" id="item_quantity" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('سعر الوحدة')}}</label>
                                        <input name="unit_price" id="unit_price" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0.01'}}@endif" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('الإجمالى قبل الخصم')}}</label>
                                        <input name="total_amount" id="total_amount" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0.01'}}@endif" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('الخصم')}}</label>
                                        <input name="total_discount" id="total_discount" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0.01'}}@endif" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('الإجمالى بدون ضريبة')}}</label>
                                        <input name="total_amount_no_vat" id="total_amount_no_vat" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0.01'}}@endif" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">
                                            {{__('عملة الفاتورة')}}
                                        </label>
                                        <select name="amount_currency_id" id="amount_currency_id" required class="select2" style="direction: ltr">
                                            @forelse($currencies as $currency)
                                                <option value="{{$currency->id}}" @if($currency->is_default || $currency->id == old('amount_currency_id')) selected @endif>
                                                    {{ $currency->name_ar }} ({{ $currency->code_ar }})
                                                </option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('نسبة الضريبة')}}</label>
                                        <input name="vat_percentage" id="vat_percentage" type="number" min="0" step="0.0001" class="form-control input-sm" value="@if(old('vat_percentage')){{ old('vat_percentage') }}@else{{config('custom.percentage')}}@endif" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('قيمة الضريبة')}}</label>
                                        <input name="vat_amount" id="vat_amount" type="number" min="0" step="0.0001" class="form-control input-sm" value="@if(old('vat_amount')){{ old('vat_amount') }}@else{{'0'}}@endif" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">
                                            {{__('عملة الضريبة')}}
                                        </label>
                                        <select name="vat_currency_id" id="vat_currency_id" required class="select2" style="direction: ltr" disabled="">
                                            @forelse($currencies as $currency)
                                                <option value="{{$currency->id}}" @if($currency->is_default) selected @endif>
                                                    {{ $currency->name_ar }} ({{ $currency->code_ar }})
                                                </option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('معدل العملة')}}</label>
                                        <input name="currency_rate" id="currency_rate" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('currency_rate')){{ old('currency_rate') }}@else{{'1.00'}}@endif" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('الإجمالى مع الضريبة')}}</label>
                                        <input name="total_amount_with_vat" readonly id="total_amount_with_vat" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('total_amount_with_vat')){{ old('total_amount_with_vat') }}@else{{'1.00'}}@endif" >
                                    </div>
                                    <div class="form-group mt-30 col-md-2">
                                        <button type="submit" class="btn btn-primary btn-icon-anim">
                                            <i class="fa fa-floppy-o"></i>
                                            حفظ البيانات
                                        </button>
                                    </div>
                            </div>
                        </form>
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.items_invoice_number')}} {{$invoice->serial_number}}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{__('vms::vehicle.for_supplier')}} {{$invoice->customer->name_ar }}</h6>
                    </div>
                    {{--<div class="pull-right">
                        <a href="{{url('/vms')}}/PurchaseInvoices/{{$invoice->id}}/print" title="طباعة طلب الشراء" target="_blank">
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
                                        <th>{{__('نوع الخدمة')}}</th>
                                        <th>{{__('وصف الخدمة')}}</th>
                                        <th>{{__('الكمية')}}</th>
                                        <th>{{__('سعر الوحدة')}}</th>
                                        <th>{{__('الإجمالى قبل الخصم')}}</th>
                                        <th>{{__('الخصم')}}</th>
                                        <th>{{__('الإجمالى بدون ضريبة')}}</th>
                                        <th>{{__('عملة الفاتورة')}} </th>
                                        <th>{{__('نسبة الضريبة')}} </th>
                                        <th>{{__('قيمة الضريبة')}} </th>
                                        <th>{{__('عملة الضريبة')}} </th>
                                        <th>{{__('معدل العملة')}} </th>
                                        <th>{{__('الإجمالى مع الضريبة')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($invoice->invoice_items as $item)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $item->storeItem->item_code }}</td>
                                            <td>{{ $item->storeItem->itemType->item_type_name }}</td>
                                            <td>{{ $item->storeItem->item_specifications }}</td>
                                            <td>{{ $item->storeItem->itemUnit->item_unit_name }}</td>
                                            <td>{{ floatval($item->quantity) }}</td>
                                            <td>{{ floatval($item->unit_price_without_vat) }}</td>
                                            <td>{{ floatval($item->vat_percentage) }}</td>
                                            <td>{{ floatval($item->unit_price_vat_amount) }}</td>
                                            <td>{{ floatval($item->unit_price) }}</td>
                                            <td>{{ floatval($item->total_price_without_vat) }}</td>
                                            <td>{{ floatval($item->total_price) }}</td>
                                            <td>{{ $item->user->name }}</td>
                                            <td>{{ $item->created_at }}</td>
                                        </tr>
                                    @empty
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <hr class="light-grey-hr" />

                        <table class="table table-condensed table-bordered align-center" style="width: 30%;">
                            <tr>
                                <td style="width: 40%">{{__('vms::vehicle.total_amount')}}</td>
                                <td style="width: 35%" class="text-center">{{floatval($invoice->total_amount)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                            <tr>
                                <td>{{__('vms::vehicle.discount_val')}}</td>
                                <td class="text-center">{{floatval($invoice->total_discount)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                            <tr>
                                <td style="width: 40%">{{__('vms::vehicle.total_amount')}}</td>
                                <td style="width: 35%" class="text-center">{{floatval($invoice->total_amount_no_vat)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                            <tr>
                                <td style="width: 40%">{{__('vms::vehicle.total_no_vat')}}</td>
                                <td style="width: 35%" class="text-center">{{floatval($invoice->total_amount_without_vat)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                            <tr>
                                <td>{{__('vms::vehicle.vat_percentage')}}</td>
                                <td class="text-center">{{floatval($invoice->vat_percentage)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                            <tr>
                                <td>{{__('vms::vehicle.vat_amount')}}</td>
                                <td class="text-center">{{floatval($invoice->vat_amount)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                            <tr>
                                <td>{{__('vms::vehicle.total_with_vat')}}</td>
                                <td class="text-center">{{floatval($invoice->total_amount)}}</td>
                                <td>{{__('vms::vehicle.sar')}}</td>
                            </tr>
                        </table>
                        <hr class="light-grey-hr" />
                        <div class="row">
                            <div class="col-sm-4">
                            </div>
                            <div class="col-sm-4 text-center">
                                @if(!$invoice->is_saved)
                                    <form class="inline-block" style="width: 75%;" method="post" action="{{url('/einvoice')}}/Invoices/{{$invoice->id}}/save">
                                        @csrf
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-success btn-icon btn-icon-anim txt-dark">
                                                <span>{{__('vms::vehicle.save_invoice_data')}}</span>
                                                <i class="fa fa-save"></i>
                                            </button>
                                        </div>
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
        });
    </script>
@endsection

