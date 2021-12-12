@extends('layouts.main')
@section('pageContent')

    <!-- Form Row -->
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
                        <form action="{{ url('/einvoice') }}/Invoices/{{ $invoice->id }}/storeNewNotice" method="post">
                            @csrf
                            <div class="form-group ">
                                <input name="invoice_id" type="hidden" class="form-control input-sm"
                                    value="{{ $invoice->id }}">
                            </div>
                            <div class="form-group ">
                                <label class="control-label mb-10 text-left">Serial Number</label>
                                <input name="serial_number" id="serial_number" type="text" class="form-control input-sm"
                                    value="{{ old('serial_number') }}">
                            </div>
                            <div class="form-group ">
                                <label class="control-label mb-10 text-left">alpha Serial Number</label>
                                <input name="alpha_serial_number" id="alpha_serial_number" type="text"
                                    class="form-control input-sm" value="{{ old('alpha_serial_number') }}">
                            </div>
                            <div class="form-group mb-0">
                                <button type="submit"
                                    class="btn btn-primary btn-icon-anim">{{ __('einvoice::einvoice.add') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->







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
                                    @forelse($invoice->notices as $notice)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $notice->service->code }}</td>
                                            <td>{{ $notice->service_description }}</td>
                                            <td>{{ $notice->quantity }}</td>
                                            <td>{{ $notice->unit_price }}</td>
                                            <td>{{ $notice->total_amount }}</td>
                                            <td>{{ $notice->total_discount }}</td>
                                            <td>{{ $notice->total_amount_no_vat }}</td>
                                            <td>{{ $notice->amountCurrency->name_ar }}</td>
                                            <td>{{ $notice->vat_percentage }}</td>
                                            <td>{{ $notice->vat_amount }}</td>
                                            <td>{{ $notice->vatCurrency->name_ar }}</td>
                                            <td>{{ $notice->currency_rate }}</td>
                                            <td>{{ $notice->total_amount_with_vat }}</td>
                                        </tr>
                                    @empty
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <hr class="light-grey-hr" />

                        {{-- <table class="table table-condensed table-bordered align-center">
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
                                <td class="text-center" style="width: 16%;">{{floatval($invoice->total_amount)}}</td>
                                <td class="bg-primary" style="width: 17%;">{{__('إجمالى الخصم')}}</td>
                                <td class="text-center" style="width: 16%;">{{floatval($invoice->total_discount)}}</td>
                                <td class="bg-primary" style="width: 17%;">{{__('الإجمالى بدون ضريبة')}}</td>
                                <td class="text-center" style="width: 16%;">{{floatval($invoice->total_amount_no_vat)}}</td>
                            </tr>
                            <tr>
                                <td class="bg-primary">{{__('قيمة الضريبة')}}</td>
                                <td class="text-center">{{floatval($invoice->vat_amount)}}</td>
                                <td class="bg-primary">{{__('الإجمالى مع الضريبة')}}</td>
                                <td class="text-center">{{floatval($invoice->total_amount_with_vat)}}</td>
                                <td class="text-center" colspan="2">
                                    <input name="amount_in_words" form="frm_save_invoice" id="amount_in_words" type="text" class="form-control" style="height: 27px !important;" value="@if (old('amount_in_wrods')){{ old('amount_in_wrods') }}@else{{$amount_in_wrods}}@endif" @if ($invoice->saved_by) readonly @endif >
                                </td>
                            </tr>
                        </table>
    <hr class="light-grey-hr" />
    {{-- @if (!$invoice->saved_by)
                        <form class="inline-block" style="width: 100%;" id="frm_save_invoice" method="post" action="{{url('/einvoice')}}/Invoices/{{$invoice->id}}/save">
                            @csrf
                        @endif
                            <div class="row">`
                                <div class="col-sm-4"></div>
                                <div class="col-sm-4 text-center">
                                    <div class="form-group col-md-3" style="text-align: center;">
                                        <label class="control-label mb-10 text-left">{{__('الملاحظات')}}</label>
                                        <textarea name="notes" id="notes" cols="60" rows="5" @if ($invoice->saved_by) disabled @endif>{{$invoice->notes}}</textarea>
                                    </div>
                                </div>
                                <div class="col-sm-4"></div>
                            </div>
                        @if (!$invoice->saved_by)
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
                        @endif --}}
    {{-- @if ($invoice->saved_by)
                            <form class="inline-block" style="width: 100%;" method="post" action="{{url('/einvoice')}}/Invoices/print" target="_blank">
                                @csrf
                                <input type="hidden" name="invoice_id" value="{{$invoice->id}}">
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
                        @endif --}}
    </div>
    </div>
    </div>
    </div>
    </div> --}}
    <!-- /DataTable Row -->

@stop
