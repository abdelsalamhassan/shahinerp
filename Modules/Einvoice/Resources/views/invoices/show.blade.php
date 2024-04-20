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
                            @include('einvoice::invoices.addItem')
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
                                        <th>{{__('einvoice::einvoice.options')}}</th>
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
                                            <td>
                                            @if(! $invoice->saved_by)
                                                @if(Auth::user()->groups()->where('group_name','System Administrator')->count())
                                                    <form class="inline-block frm_del_vClassification" method="post" action="{{url('/einvoice')}}/Invoices/{{$item->id}}/deleteItem">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <i class="fa fa-trash"></i>
                                                @endif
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
                            <tr>
                                <td colspan="1" class="bg-primary">{{__('تم إرسالها الى هيئة الزكاه : ')}}</td>
                                <td class="text-center" colspan="1">{{$invoice->is_signed ? 'نعم' : 'لا' }}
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
                                    <div class="col-sm-4 center" style="text-align: center; margin-right: 19px;">
                                        <form class="form-inline" style="float: right;" method="post" action="{{url('/einvoice')}}/Invoices/print">
                                            @csrf
                                            <input type="hidden" name="invoice_id" value="{{$invoice->id}}">
                                            <div class="form-group center" style="text-align: center;">
                                                <button type="submit" class="btn btn-success btn-icon btn-icon-anim txt-dark">
                                                    <span>{{__('طباعة الفاتورة')}}</span>
                                                    <i class="fa fa-print"></i>
                                                </button>
                                            </div>
                                        </form>
                                        <form class="form-inline" style="float: right;margin-right: 15px;" method="post" action="{{url('/einvoice')}}/Invoices/send">
                                            @csrf
                                            <input type="hidden" name="invoice_id" value="{{$invoice->id}}">
                                            <div class="form-group center" style="text-align: center;">
                                                <button type="submit" class="btn btn-warning btn-icon btn-icon-anim txt-dark">
                                                    <span>{{__('إرسال إلى بريد العميل')}}</span>
                                                    <i class="fa fa-envelope"></i>
                                                </button>
                                            </div>
                                        </form>
                                        <a href="{{ url('/einvoice') }}/notices/create/{{ $invoice->id }}"
                                           target="_blank" style="float: right;margin-right: 15px;">
                                            <button class="btn btn-default btn-icon btn-icon-anim">
                                                <span>{{__('إنشاء إشعار جديد')}} @if($invoice->notices->count())({{$invoice->notices->count()}})@endif</span>
                                                <i class="fa fa-plus bold text-success"></i>
                                            </button>
                                        </a>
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
    @include('einvoice::invoices.jScript')
@endsection

