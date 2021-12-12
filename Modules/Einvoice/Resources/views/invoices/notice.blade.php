@extends('layouts.main')

@section('pageContent')

    {{-- <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{ __('einvoice::einvoice.addNewnotice') }}</h6>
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
                    <div class="form-wrap">
                        <form action="{{ url('/einvoice') }}/notices" method="POST">
                            @csrf
                            @method('POST')

                            <div class="row">

                                <div class="form-group col-md-1">
                                    <label class="control-label mb-10 text-left">
                                        Get Invoice
                                        <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;"
                                            title="Add Supplier" id="get_invoice"></i>
                                    </label>
                                </div>




                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}


    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{ __('vms::vehicle.add_invoice_elements') }}</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1"
                            aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div id="collapse_1" class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <form action="{{ url('/einvoice') }}/Invoices/{{ $notice->id }}/addNotice/" method="post">
                            @csrf
                            <div class="form-body">

                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">
                                            {{ __('نوع الخدمة') }}
                                        </label>
                                        <select name="service_id" id="service_id" required class="select2"
                                            style="direction: ltr">
                                            @forelse($services as $service)
                                                <option value="{{ $service->id }}" @if ($service->id == old('service_id')) selected @endif>
                                                    {{ $service->code }} - {{ $service->name_ar }}
                                                </option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{ __('وصف الخدمة') }}</label>
                                        <input name="service_description" id="service_description" type="text"
                                            class="form-control input-sm" value="@if (old('service_description')){{ old('service_description') }}@endif">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{ __('الكمية') }}</label>
                                        <input name="quantity" id="quantity" type="number" min="0.0001" step="0.0001"
                                            class="form-control input-sm" value="@if (old('quantity')){{ old('quantity') }}@else{{ '1' }}@endif">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{ __('سعر الوحدة') }}</label>
                                        <input name="unit_price" id="unit_price" type="number" min="0.0001" step="0.0001"
                                            class="form-control input-sm" value="@if (old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{ '0' }}@endif">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{ __('الإجمالى قبل الخصم') }}</label>
                                        <input name="total_amount" readonly id="total_amount" type="number" min="0.0001"
                                            step="0.0001" class="form-control input-sm" value="@if (old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{ '0' }}@endif">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{ __('إجمالى الخصم') }}</label>
                                        <input name="total_discount" id="total_discount" type="number" min="0" step="0.0001"
                                            class="form-control input-sm" value="@if (old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{ '0' }}@endif">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label
                                            class="control-label mb-10 text-left">{{ __('الإجمالى بدون ضريبة') }}</label>
                                        <input name="total_amount_no_vat" readonly id="total_amount_no_vat" type="number"
                                            min="0.0001" step="0.0001" class="form-control input-sm"
                                            value="@if (old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{ '0' }}@endif">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">
                                            {{ __('عملة الفاتورة') }}
                                        </label>
                                        <select name="amount_currency_id" id="amount_currency_id" required
                                            class="select2" style="direction: ltr">
                                            @forelse($currencies as $currency)
                                                <option value="{{ $currency->id }}" @if ($currency->is_default || $currency->id == old('amount_currency_id')) selected @endif>
                                                    {{ $currency->name_ar }} ({{ $currency->code_ar }})
                                                </option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{ __('نسبة الضريبة') }}</label>
                                        <input name="vat_percentage" id="vat_percentage" type="number" min="0" step="0.0001"
                                            class="form-control input-sm" value="@if (old('vat_percentage')){{ old('vat_percentage') }}@else{{ config('custom.percentage') }}@endif">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{ __('قيمة الضريبة') }}</label>
                                        <input name="vat_amount" readonly id="vat_amount" type="number" min="0"
                                            step="0.0001" class="form-control input-sm" value="@if (old('vat_amount')){{ old('vat_amount') }}@else{{ '0' }}@endif">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">
                                            {{ __('عملة الضريبة') }}
                                        </label>
                                        <select name="vat_currency_id" id="vat_currency_id" required class="select2"
                                            style="direction: ltr">
                                            @forelse($currencies as $currency)
                                                <option value="{{ $currency->id }}" @if ($currency->is_default) selected @else disabled @endif>
                                                    {{ $currency->name_ar }} ({{ $currency->code_ar }})
                                                </option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">{{ __('معدل العملة') }}</label>
                                        <input name="currency_rate" id="currency_rate" type="number" min="0.0001"
                                            step="0.0001" class="form-control input-sm" value="@if (old('currency_rate')){{ old('currency_rate') }}@else{{ '1.00' }}@endif">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label
                                            class="control-label mb-10 text-left">{{ __('الإجمالى مع الضريبة') }}</label>
                                        <input name="total_amount_with_vat" readonly id="total_amount_with_vat"
                                            type="number" min="0.0001" step="0.0001" class="form-control input-sm"
                                            value="@if (old('total_amount_with_vat')){{ old('total_amount_with_vat') }}@else{{ '0' }}@endif">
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
                                        <th>{{__('كود الخدمة')}}</th>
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
                                    @forelse($notice->noticeItems as $noticeItem)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $noticeItem->service->code }}</td>
                                            <td>{{ $noticeItem->service_description }}</td>
                                            <td>{{ $noticeItem->quantity }}</td>
                                            <td>{{ $noticeItem->unit_price }}</td>
                                            <td>{{ $noticeItem->total_amount }}</td>
                                            <td>{{ $noticeItem->total_discount }}</td>
                                            <td>{{ $noticeItem->total_amount_no_vat }}</td>
                                            <td>
                                                {{-- {{ $notice->amountCurrency->name_ar }} --}}
                                            </td>
                                            <td>{{ $noticeItem->vat_percentage }}</td>
                                            <td>{{ $noticeItem->vat_amount }}</td>
                                            <td>
                                                {{-- {{ $notice->vat_currency_id->name_ar }} --}}
                                            </td>
                                            <td>{{ $noticeItem->currency_rate }}</td>
                                            <td>{{ $noticeItem->total_amount_with_vat }}</td>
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
                                <td class="bg-primary" style="width: 17%;">{{__('إسم العميل')}}</td>
                                <td class="text-center" style="width: 16%;">{{$invoice->customer->name_ar}}</td>
                                <td class="bg-primary" style="width: 17%;">{{__('رقم الفاتورة')}}</td>
                                <td class="text-center" style="width: 16%;">{{$invoice->serial_number}}</td>
                                <td class="bg-primary" style="width: 18%;">{{__('إسم المورد')}}</td>
                                <td class="text-center" style="width: 16%;">{{$invoice->company->name_ar}}</td>
                            </tr>
                            <tr>
                                <td class="bg-primary" style="width: 18%;">{{__('الإجمالى قبل الخصم')}}</td>
                                <td class="text-center" style="width: 16%;">{{floatval($notice->total_amount)}}</td>
                                <td class="bg-primary" style="width: 17%;">{{__('إجمالى الخصم')}}</td>
                                <td class="text-center" style="width: 16%;">{{floatval($notice->total_discount)}}</td>
                                <td class="bg-primary" style="width: 17%;">{{__('الإجمالى بدون ضريبة')}}</td>
                                <td class="text-center" style="width: 16%;">{{floatval($notice->total_amount_no_vat)}}</td>
                                {{-- {{dd($notice->total_discount)}} --}}
                            </tr>
                            <tr>
                                <td class="bg-primary">{{__('قيمة الضريبة')}}</td>
                                <td class="text-center">{{floatval($notice->vat_amount)}}</td>
                                <td class="bg-primary">{{__('الإجمالى مع الضريبة')}}</td>
                                <td class="text-center">{{floatval($notice->total_amount_with_vat)}}</td>
                                <td class="text-center" colspan="2">
                                    <input name="amount_in_words" form="frm_save_invoice" id="amount_in_words" type="text" class="form-control" style="height: 27px !important;" value="@if(old('amount_in_wrods')){{ old('amount_in_wrods') }}@else{{$amount_in_wrods}}@endif" @if($notice->saved_by) readonly @endif >
                                </td>
                            </tr>
                        </table>
                        <hr class="light-grey-hr" />

                        @if(!$notice->saved_by)
                        {{-- {{dd($notice->id)}} --}}
                        <form class="inline-block" style="width: 100%;" id="frm_save_invoice" method="post" action="{{url('/einvoice')}}/Invoices/{{$notice->id}}/saveNotice">
                            @csrf
                        @endif
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-4 text-center">
                                    <div class="form-group col-md-3" style="text-align: center;">
                                        <label class="control-label mb-10 text-left">{{__('الملاحظات')}}</label>
                                        <textarea name="notes" id="notes" cols="60" rows="5" @if($notice->saved_by) disabled @endif>{{$notice->notes}}</textarea>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                            </div>
                        @if(!$notice->saved_by)
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="form-group col-sm-4 center" style="text-align: center;">
                                    <button type="submit" class="btn btn-success btn-icon btn-icon-anim txt-dark">
                                        <span>حفظ بيانات الأشعار</span>
                                        <i class="fa fa-save"></i>
                                    </button>
                                </div>
                                <div class="col-sm-4"></div>
                            </div>
                        </form>
                        @endif
                        @if($notice->saved_by)
                            {{-- <form class="inline-block" style="width: 100%;" method="post" action="{{url('/einvoice')}}/Invoices/print" target="_blank">
                                @csrf --}}
                                <input type="hidden" name="invoice_id" value="{{$notice->id}}">
                                <div class="row">
                                    <div class="col-sm-4"></div>
                                    <div class="form-group col-sm-4 center" style="text-align: center;">
                                        <button type="submit" class="btn btn-success btn-icon btn-icon-anim txt-dark">
                                            <span>{{__('طباعة الفاتورة')}}</span>
                                            <i class="fa fa-print"></i>
                                        </button>
                                    </div>
                                    <div class="col-sm-4"></div>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

@stop




@section('addCustomScripts')
    <script>
        $(document).ready(function() {
            $('#quantity,#unit_price,#vat_percentage,#currency_rate,#total_discount').change(function() {
                var quantity = parseFloat($('#quantity').val());
                var unitPriceNoVat = parseFloat($('#unit_price').val()); //($(this).val()).toFixed(2)
                var vatPercent = parseFloat($('#vat_percentage').val()); //($(this).val()).toFixed(2)
                var currencyRate = parseFloat($('#currency_rate').val()); //($(this).val()).toFixed(2)
                var discount = parseFloat($('#total_discount').val()); //($(this).val()).toFixed(2)
                if (!isNaN(quantity) && !isNaN(unitPriceNoVat) && !isNaN(vatPercent) && !isNaN(
                    currencyRate) && !isNaN(discount) && quantity > 0 && unitPriceNoVat > 0 && vatPercent >=
                    0 && currencyRate >= 0 && discount >= 0) {
                    $('#quantity').val(quantity.toFixed(4));
                    $('#unit_price').val(unitPriceNoVat.toFixed(4));
                    $('#vat_percentage').val(vatPercent.toFixed(4));
                    $('#currency_rate').val(currencyRate.toFixed(4));
                    $('#total_discount').val(discount.toFixed(4));
                    const total_amount = parseFloat(quantity * unitPriceNoVat);
                    const total_amount_no_vat = parseFloat(total_amount - discount);
                    const vat_amount_in_orig_curr = parseFloat(total_amount_no_vat * vatPercent / 100.00);
                    const vat_amount_in_vat_curr = parseFloat(total_amount_no_vat * vatPercent / 100.00 *
                        currencyRate);
                    const total_amount_with_vat = parseFloat(total_amount_no_vat + vat_amount_in_orig_curr);

                    if (!(isNaN(total_amount) || isNaN(total_amount_no_vat) || isNaN(
                            vat_amount_in_orig_curr) || isNaN(vat_amount_in_vat_curr) || isNaN(
                            total_amount_with_vat))) {
                        $('#total_amount').val(total_amount.toFixed(4));
                        $('#total_amount_no_vat').val(total_amount_no_vat.toFixed(4));
                        $('#vat_amount').val(vat_amount_in_vat_curr.toFixed(4));
                        $('#total_amount_with_vat').val(total_amount_with_vat.toFixed(4));
                    } else {
                        showError('{{ __('vms::vehicle.error') }}',
                        '{{ __('vms::vehicle.data_error') }}');
                    }
                } else {
                    showError('{{ __('vms::vehicle.error') }}', '{{ __('vms::vehicle.data_error') }}')
                }
            });
        });
    </script>
@endsection
