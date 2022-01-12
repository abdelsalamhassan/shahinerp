@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    @if(!$invoice->saved_by)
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
                        <form action="{{url('/einvoice')}}/Invoices/{{$invoice->id}}/addItem" method="post" class="formOnce">
                            @csrf
                            <div class="form-body">
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">نوع الصنف</label>
                                        <div class="radio-list">
                                            <div class="radio-inline pl-0">
                                                <span class="radio radio-primary">
                                                    <input type="radio" class="radBillableType" name="billable_type" id="billable_type_service" value="Service" @if(is_null(old('billable_type')) || old('billable_type')=="Service")checked @endif>
                                                    <label for="billable_type_service">خدمات</label>
                                                </span>
                                            </div>
                                            <div class="radio-inline">
                                                <span class="radio radio-primary">
                                                    <input type="radio" class="radBillableType" name="billable_type" id="billable_type_product" value="Product" @if(old('billable_type')=="Product")checked @endif>
                                                    <label for="billable_type_product">مواد خام أو منتجات</label>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">
                                            {{__('إسم الصنف')}}
                                        </label>
                                        <div id="div_billable_service">
                                            <select name="billable_id" id="billable_service_id"
                                                     class="select2"
                                                     style="direction: ltr">
                                                @forelse($services as $service)
                                                    <option value="{{$service->id}}"
                                                            @if($service->id == old('billable_id') && old('billable_type')=="Service") selected @endif>
                                                        {{ $service->name_ar }}
                                                    </option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div id="div_billable_product" class="{{is_null(old('billable_type')) || old('billable_type')=="Service"?'hide':''}}">
                                            <select name="billable_id" id="billable_product_id"
                                                     class="select2"
                                                     style="direction: ltr">
                                                @forelse($products as $product)
                                                    <option value="{{$product->id}}"
                                                            @if($product->id == old('billable_id') && old('billable_type')=="Product") selected @endif>
                                                        {{ $product->name_ar }}
                                                    </option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="control-label mb-10 text-left">{{__('وصف الصنف')}}</label>
                                        <input name="service_description" id="service_description" type="text" class="form-control input-sm" value="@if(old('service_description')){{ old('service_description') }}@endif" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('الكمية')}}</label>
                                        <input name="quantity" id="quantity" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('سعر الوحدة')}}</label>
                                        <input name="unit_price" id="unit_price" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0'}}@endif" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('الإجمالى قبل الخصم')}}</label>
                                        <input name="total_amount" readonly id="total_amount" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0'}}@endif" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('إجمالى الخصم')}}</label>
                                        <input name="total_discount" id="total_discount" type="number" min="0" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0'}}@endif" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('الإجمالى بدون ضريبة')}}</label>
                                        <input name="total_amount_no_vat" readonly id="total_amount_no_vat" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0'}}@endif" >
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
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">
                                            {{__('عملة الضريبة')}}
                                        </label>
                                        <select name="vat_currency_id" id="vat_currency_id" required class="select2" style="direction: ltr">
                                            @forelse($currencies as $currency)
                                                <option value="{{$currency->id}}" @if($currency->is_default) selected @else disabled @endif>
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
                                        <label class="control-label mb-10 text-left">{{__('نسبة الضريبة')}}</label>
                                        <input name="vat_percentage" id="vat_percentage" type="number" min="0" step="0.0001" class="form-control input-sm" value="@if(old('vat_percentage')){{ old('vat_percentage') }}@else{{config('custom.percentage')}}@endif" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('قيمة الضريبة')}}</label>
                                        <input name="vat_amount" readonly id="vat_amount" type="number" min="0" step="0.0001" class="form-control input-sm" value="@if(old('vat_amount')){{ old('vat_amount') }}@else{{'0'}}@endif" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{__('الإجمالى مع الضريبة')}}</label>
                                        <input name="total_amount_with_vat" readonly id="total_amount_with_vat" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('total_amount_with_vat')){{ old('total_amount_with_vat') }}@else{{'0'}}@endif" >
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.invoice_items')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table class="table table-condensed table-hover table-bordered display txt-center dataTable" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{__('كود الصنف')}}</th>
                                        <th>{{__('وصف الصنف')}}</th>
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
                                    @forelse($invoice->invoiceItems as $item)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $item->billable->code }}</td>
                                            <td>{{ $item->service_description }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ $item->unit_price }}</td>
                                            <td>{{ $item->total_amount }}</td>
                                            <td>{{ $item->total_discount }}</td>
                                            <td>{{ $item->total_amount_no_vat }}</td>
                                            <td>{{ $item->amountCurrency->name_ar }}</td>
                                            <td>{{ $item->vat_percentage }}</td>
                                            <td>{{ $item->vat_amount }}</td>
                                            <td>{{ $item->vatCurrency->name_ar }}</td>
                                            <td>{{ $item->currency_rate }}</td>
                                            <td>{{ $item->total_amount_with_vat }}</td>
                                        </tr>
                                    @empty
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <hr class="light-grey-hr" />

                        <table class="table table-condensed table-bordered align-center">
                            <tr>
                                <td class="bg-primary" style="">{{__('إسم المورد')}}</td>
                                <td class="text-center" style=";">{{$invoice->company->name_ar}}</td>
                                <td class="bg-primary" style="">{{__('إسم العميل')}}</td>
                                <td class="text-center" style="">{{$invoice->customer->name_ar}}</td>
                                <td class="bg-primary" style="">{{__('إسم المندوب')}}</td>
                                <td class="text-center" style="">{{$invoice->salesman?$invoice->salesman->name_ar:''}}</td>
                                <td class="bg-primary" style="">{{__('إسم البائع')}}</td>
                                <td class="text-center" style="">{{$invoice->salesman2?$invoice->salesman2->name_ar:''}}</td>
                            </tr>
                            <tr>
                                <td class="bg-primary" style="">{{__('رقم الفاتورة')}}</td>
                                <td class="text-center" style="">{{$invoice->serial_number}}</td>
                                <td class="bg-primary" style="">{{__('رقم ألفا للفاتورة')}}</td>
                                <td class="text-center" style="">{{$invoice->alpha_serial_number}}</td>
                                <td class="bg-primary" style="">{{__('تاريخ الإصدار')}}</td>
                                <td class="text-center" style="">{{$invoice->issue_date}}</td>
                                <td class="bg-primary" style="">{{__('تاريخ التوريد')}}</td>
                                <td class="text-center" style="">{{$invoice->supply_date}}</td>
                            </tr>
                            <tr>
                                <td class="bg-primary" style="">{{__('نوع الفاتورة')}}</td>
                                <td class="text-center" style="">{{$invoice->invoiceType->name_ar}}</td>
                                <td class="bg-primary" style="">{{__('طرق الدفع')}}</td>
                                <td class="text-center" style="">{{$invoice->paymentTypes->pluck('name_ar')->implode(', ')}}</td>
                                <td class="bg-primary" style="">{{__('شروط الدفع')}}</td>
                                <td class="text-center" style="">{{$invoice->paymentTerm?$invoice->paymentTerm->name_ar:''}}</td>
                                <td class="bg-primary" style="">{{__('بيانات الحساب البنكى للشركة')}}</td>
                                <td class="text-center" style="">{{$invoice->companyBankAccount?$invoice->companyBankAccount->bank->name_ar.' ('.$invoice->companyBankAccount->account_iban.')':''}}</td>
                            </tr>
                            <tr>
                                <td class="bg-primary" style="">{{__('نوع الإصدار')}}</td>
                                <td class="text-center" style="">{{$invoice->issueTypes->pluck('name_ar')->implode(', ')}}</td>
                                <td class="bg-primary" style="">{{__('أنواع العمليات')}}</td>
                                <td class="text-center" style="">{{$invoice->transactionTypes->pluck('name_ar')->implode(', ')}}</td>
                                <td class="bg-primary" style="">{{__('رقم أمر الشراء')}}</td>
                                <td class="text-center" style="">{{$invoice->po_number}}</td>
                                <td class="bg-primary" style="">{{__('رقم (العقد / أمر التصنيع)')}}</td>
                                <td class="text-center" style="">{{$invoice->fabrication_number}}</td>
                            </tr>
                            <tr>
                            </tr>
                            <tr>
                                <td class="bg-primary" style="">{{__('الإجمالى قبل الخصم')}}</td>
                                <td class="text-center" style="">{{floatval($invoice->total_amount)}}</td>
                                <td class="bg-primary" style="">{{__('إجمالى الخصم')}}</td>
                                <td class="text-center" style="">{{floatval($invoice->total_discount)}}</td>
                                <td class="bg-primary" style="">{{__('نسبة الخصم(%)')}}</td>
                                <td class="text-center" style="">{{floatval($invoice->discount_percentage)}}</td>
                                <td class="bg-primary" style="">{{__('الإجمالى بدون ضريبة')}}</td>
                                <td class="text-center" style="">{{floatval($invoice->total_amount_no_vat)}} ({{$invoice->amountCurrency?$invoice->amountCurrency->code_ar:''}})</td>
                            </tr>
                            <tr>
                                <td class="bg-primary">{{__('قيمة الضريبة')}}</td>
                                <td class="text-center">{{floatval($invoice->vat_amount)}} ({{$invoice->vatCurrency?$invoice->vatCurrency->code_ar:''}})</td>
                                <td class="bg-primary">{{__('نسبة الضريبة(%)')}}</td>
                                <td class="text-center">{{floatval($invoice->vat_percentage)}}</td>
                                <td class="bg-primary">{{__('الإجمالى مع الضريبة')}}</td>
                                <td class="text-center">{{floatval($invoice->total_amount_with_vat)}}  ({{$invoice->amountCurrency?$invoice->amountCurrency->code_ar:''}})</td>
                                <td class="text-center" colspan="2">
                                    <input name="amount_in_words" form="frm_save_invoice" id="amount_in_words" type="text" class="form-control" style="height: 27px !important;" value="@if(old('amount_in_wrods')){{ old('amount_in_wrods') }}@else{{$amount_in_wrods}}@endif" @if($invoice->saved_by) readonly @endif >
                                </td>
                            </tr>
                        </table>
                        <hr class="light-grey-hr" />
                        @if(!$invoice->saved_by)
                        <form class="inline-block" style="width: 100%;" id="frm_save_invoice" method="post" action="{{url('/einvoice')}}/Invoices/{{$invoice->id}}/save">
                            @csrf
                        @endif
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-4 text-center">
                                    <div class="form-group col-md-3" style="text-align: center;">
                                        <label class="control-label mb-10 text-left">{{__('الملاحظات')}}</label>
                                        <textarea name="notes" id="notes" cols="60" rows="5" @if($invoice->saved_by) disabled @endif>{{$invoice->notes}}</textarea>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                            </div>
                        @if(!$invoice->saved_by)
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="form-group col-sm-4 center" style="text-align: center;">
                                    <button type="submit" class="btn btn-success btn-icon btn-icon-anim txt-dark">
                                        <span>{{__('vms::vehicle.save_invoice_data')}}</span>
                                        <i class="fa fa-save"></i>
                                    </button>
                                </div>
                                <div class="col-sm-4"></div>
                            </div>
                        </form>
                        @endif
                        @if($invoice->saved_by)
                                <div class="row">
                                    <div class="col-sm-4"></div>
                                    <div class="col-sm-4 center" style="text-align: center;">
                                        <form class="form-inline" style="margin:5px;margin-right: 20%;float: right;" method="post" action="{{url('/einvoice')}}/Invoices/print">
                                            @csrf
                                            <input type="hidden" name="invoice_id" value="{{$invoice->id}}">
                                            <div class="form-group center" style="text-align: center;">
                                                <button type="submit" class="btn btn-success btn-icon btn-icon-anim txt-dark">
                                                    <span>{{__('طباعة الفاتورة')}}</span>
                                                    <i class="fa fa-print"></i>
                                                </button>
                                            </div>
                                        </form>
                                        <form class="form-inline" style="margin:5px;" method="post" action="{{url('/einvoice')}}/Invoices/send">
                                            @csrf
                                            <input type="hidden" name="invoice_id" value="{{$invoice->id}}">
                                            <div class="form-group center" style="text-align: center;">
                                                <button type="submit" class="btn btn-warning btn-icon btn-icon-anim txt-dark">
                                                    <span>{{__('إرسال إلى بريد العميل')}}</span>
                                                    <i class="fa fa-envelope"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-sm-4"></div>
                                </div>
                        @endif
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
            $('form.formOnce').submit(function(e){
                $(this).find('button[type="submit"]').attr('disabled',true);
            });

            $('input[name="billable_type"]').change(function(){
                const billable_type = $('input[name="billable_type"]:checked').val();
                if(billable_type=='Service'){
                    $('div#div_billable_product').slideUp().addClass('hide');
                    $('select#billable_product_id').attr('required',false);
                    $('select#billable_product_id').attr('disabled',true);

                    $('select#billable_service_id').attr('disabled',false);
                    $('select#billable_service_id').attr('required',true);
                    $('select#billable_service_id').trigger('change');
                    $('div#div_billable_service').removeClass('hide').slideDown();
                }else{
                    $('div#div_billable_service').slideUp().addClass('hide');
                    $('select#billable_service_id').attr('required',false);
                    $('select#billable_service_id').attr('disabled',true);

                    $('select#billable_product_id').attr('disabled',false);
                    $('select#billable_product_id').attr('required',true);
                    $('select#billable_product_id').trigger('change');
                    $('div#div_billable_product').removeClass('hide').slideDown();
                }
            });

            $('select[name="billable_id"]').change(function(){
                const text = $.trim($(this).find('option:selected').text());
                $('input#service_description').val(text);
            })

            $('input[name="billable_type"]:checked').trigger('change');

            $('#quantity,#unit_price,#vat_percentage,#currency_rate,#total_discount').change(function(){
                var quantity        = parseFloat($('#quantity').val());
                var unitPriceNoVat  = parseFloat($('#unit_price').val());//($(this).val()).toFixed(2)
                var vatPercent      = parseFloat($('#vat_percentage').val());//($(this).val()).toFixed(2)
                var currencyRate    = parseFloat($('#currency_rate').val());//($(this).val()).toFixed(2)
                var discount        = parseFloat($('#total_discount').val());//($(this).val()).toFixed(2)
                if(!isNaN(quantity) && !isNaN(unitPriceNoVat) && !isNaN(vatPercent) && !isNaN(currencyRate) && !isNaN(discount) && quantity > 0 && unitPriceNoVat >= 0 && vatPercent >= 0 && currencyRate >= 0 && discount >= 0){
                    $('#quantity').val(quantity.toFixed(4));
                    $('#unit_price').val(unitPriceNoVat.toFixed(4));
                    $('#vat_percentage').val(vatPercent.toFixed(4));
                    $('#currency_rate').val(currencyRate.toFixed(4));
                    $('#total_discount').val(discount.toFixed(4));
                    const total_amount              = parseFloat(quantity * unitPriceNoVat);
                    const total_amount_no_vat       = parseFloat(total_amount - discount);
                    const vat_amount_in_orig_curr   = parseFloat(total_amount_no_vat * vatPercent / 100.00);
                    const vat_amount_in_vat_curr    = parseFloat(total_amount_no_vat * vatPercent / 100.00 * currencyRate);
                    const total_amount_with_vat     = parseFloat(total_amount_no_vat + vat_amount_in_orig_curr);

                    if(!(isNaN(total_amount) || isNaN(total_amount_no_vat) || isNaN(vat_amount_in_orig_curr) || isNaN(vat_amount_in_vat_curr) || isNaN(total_amount_with_vat))){
                        $('#total_amount').val(total_amount.toFixed(4));
                        $('#total_amount_no_vat').val(total_amount_no_vat.toFixed(4));
                        $('#vat_amount').val(vat_amount_in_vat_curr.toFixed(4));
                        $('#total_amount_with_vat').val(total_amount_with_vat.toFixed(4));
                    }else{
                        showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}');
                    }
                }else{
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}')
                }
            });
        });
    </script>
@endsection

