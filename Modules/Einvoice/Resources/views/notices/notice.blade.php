@extends('layouts.main')

@section('pageContent')
    @if(!$notice->saved_by)
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{ __('إضافة عناصر الإشعار') }}</h6>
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
                        <form action="{{ url('/einvoice') }}/notices/{{ $notice->id }}/addNoticeItem" method="post">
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

     <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('محتويات الإشعار')}}</h6>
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
                                        <th>{{__('einvoice::einvoice.options')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($notice->noticeItems as $noticeItem)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $noticeItem->billable->code }}</td>
                                            <td>{{ $noticeItem->service_description }}</td>
                                            <td>{{ $noticeItem->quantity }}</td>
                                            <td>{{ $noticeItem->unit_price }}</td>
                                            <td>{{ $noticeItem->total_amount }}</td>
                                            <td>{{ $noticeItem->total_discount }}</td>
                                            <td>{{ $noticeItem->total_amount_no_vat }}</td>
                                            <td>{{ $notice->amountCurrency->name_ar }}</td>
                                            <td>{{ $noticeItem->vat_percentage }}</td>
                                            <td>{{ $noticeItem->vat_amount }}</td>
                                            <td>{{ $notice->vatCurrency->name_ar }}</td>
                                            <td>{{ $noticeItem->currency_rate }}</td>
                                            <td>{{ $noticeItem->total_amount_with_vat }}</td>
                                            <td>
                                            @if(!$notice->saved_by)
                                                @if(Auth::user()->groups()->where('group_name','System Administrator')->count())
                                                <form class="inline-block frm_del_vClassification" method="post"
                                                      action="{{url('/einvoice')}}/notices/{{$noticeItem->id}}/deleteItem">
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
                                <td class="bg-primary" style="">{{__('رقم الإشعار')}}</td>
                                <td class="text-center" style="">{{$notice->serial_number}}</td>
                                <td class="bg-primary" style="">{{__('رقم ألفا للإشعار')}}</td>
                                <td class="text-center" style="">{{$notice->alpha_serial_number}}</td>
                                <td class="bg-primary" style="">{{__('رقم الفاتورة')}}</td>
                                <td class="text-center" style="">{{$notice->invoice?$notice->invoice->serial_number:''}}</td>
                                <td class="bg-primary" style="">{{__('رقم ألفا للفاتورة')}}</td>
                                <td class="text-center" style="">{{$notice->invoice?$notice->invoice->alpha_serial_number:''}}</td>
                            </tr>
                            <tr>
                                <td class="bg-primary" style="">{{__('تاريخ الإصدار')}}</td>
                                <td class="text-center" style="">{{$notice->issue_date}}</td>
                                <td class="bg-primary" style="">{{__('تاريخ التوريد')}}</td>
                                <td class="text-center" style="">{{$notice->supply_date}}</td>
                                <td class="bg-primary" style="">{{__('إسم المورد')}}</td>
                                <td class="text-center" style=";">{{$notice->company->name_ar}}</td>
                                <td class="bg-primary" style="">{{__('إسم العميل')}}</td>
                                <td class="text-center" style="">{{$notice->customer->name_ar}}</td>
                            </tr>
                            <tr>
                                <td class="bg-primary" style="">{{__('نوع الإشعار الضريبى')}}</td>
                                <td class="text-center" style="">{{$notice->noticeType->name_ar}}</td>
                                <td class="bg-primary" style="">{{__('نوع الإشعار')}}</td>
                                <td class="text-center" style="">{{$notice->creditType->name_ar}}</td>
                                <td class="bg-primary" style="">{{__('نوع الفاتورة')}}</td>
                                <td class="text-center" style="">{{$notice->invoice?$notice->invoice->invoiceType->name_ar:''}}</td>
                                <td class="bg-primary" style="">{{__('طرق الدفع')}}</td>
                                <td class="text-center" style="">{{$notice->paymentTypes->pluck('name_ar')->implode(', ')}}</td>
                            </tr>
                            <tr>
                                <td class="bg-primary" style="">{{__('شروط الدفع')}}</td>
                                <td class="text-center" style="">{{$notice->paymentTerm?$notice->paymentTerm->name_ar:''}}</td>
                                <td class="bg-primary" style="">{{__('نوع الإصدار')}}</td>
                                <td class="text-center" style="">{{$notice->issueTypes->pluck('name_ar')->implode(', ')}}</td>
                                <td class="bg-primary" style="">{{__('أنواع العمليات')}}</td>
                                <td class="text-center" style="">{{$notice->transactionTypes->pluck('name_ar')->implode(', ')}}</td>
                                <td class="bg-primary" style="">{{__('بيانات الحساب البنكى للشركة')}}</td>
                                <td class="text-center" style="">{{$notice->companyBankAccount?$notice->companyBankAccount->bank->name_ar.' ('.$notice->companyBankAccount->account_iban.')':''}}</td>
                            </tr>
                            <tr>
                            </tr>
                            <tr>
                                <td class="bg-primary" style="">{{__('الإجمالى قبل الخصم')}}</td>
                                <td class="text-center" style="">{{floatval($notice->total_amount)}}</td>
                                <td class="bg-primary" style="">{{__('إجمالى الخصم')}}</td>
                                <td class="text-center" style="">{{floatval($notice->total_discount)}}</td>
                                <td class="bg-primary" style="">{{__('نسبة الخصم(%)')}}</td>
                                <td class="text-center" style="">{{floatval($notice->discount_percentage)}}</td>
                                <td class="bg-primary" style="">{{__('الإجمالى بدون ضريبة')}}</td>
                                <td class="text-center" style="">{{floatval($notice->total_amount_no_vat)}} ({{$notice->amountCurrency?$notice->amountCurrency->code_ar:''}})</td>
                            </tr>
                            <tr>
                                <td class="bg-primary">{{__('قيمة الضريبة')}}</td>
                                <td class="text-center">{{floatval($notice->vat_amount)}} ({{$notice->vatCurrency?$notice->vatCurrency->code_ar:''}})</td>
                                <td class="bg-primary">{{__('نسبة الضريبة(%)')}}</td>
                                <td class="text-center">{{floatval($notice->vat_percentage)}}</td>
                                <td class="bg-primary">{{__('الإجمالى مع الضريبة')}}</td>
                                <td class="text-center">{{floatval($notice->total_amount_with_vat)}}  ({{$notice->amountCurrency?$notice->amountCurrency->code_ar:''}})</td>
                                <td class="text-center" colspan="2">
                                    <input name="amount_in_words" form="frm_save_invoice" id="amount_in_words" type="text" class="form-control" style="height: 27px !important;" value="@if(old('amount_in_wrods')){{ old('amount_in_wrods') }}@else{{$amount_in_wrods}}@endif" @if($notice->saved_by) readonly @endif >
                                </td>
                                <tr>
                                    <td colspan="1" class="bg-primary">{{__('تم إرسالها الى هيئة الزكاه : ')}}</td>
                                    <td class="text-center" colspan="1">{{$notice->is_signed ? 'نعم' : 'لا' }}
                                </tr>
                            </tr>
                        </table>

                        <hr class="light-grey-hr" />

                        @if(!$notice->saved_by)
                        <form class="inline-block" style="width: 100%;" id="frm_save_invoice" method="post" action="{{url('/einvoice')}}/notices/{{$notice->id}}/saveNotice">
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
                                        <span>حفظ بيانات الإشعار</span>
                                        <i class="fa fa-save"></i>
                                    </button>
                                </div>
                                <div class="col-sm-4"></div>
                            </div>
                        </form>
                        @endif
                        @if($notice->saved_by)
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-4" style="text-align: center; margin-right: 19px;">
                                    <form class="form-inline" style="float: right;margin-right: 15px;" method="post" action="{{url('/einvoice')}}/notices/send">
                                        @csrf
                                        <input type="hidden" name="notice_id" value="{{$notice->id}}">
                                        <div class="form-group center" style="text-align: center;">
                                            <button type="submit" class="btn btn-warning btn-icon btn-icon-anim txt-dark">
                                                <span>{{__('إرسال إلى بريد العميل')}}</span>
                                                <i class="fa fa-envelope"></i>
                                            </button>
                                        </div>
                                    </form>
                                    <form class=form-inline" style="float: right;margin-right: 15px;" method="post" action="{{url('/einvoice')}}/notices/print" target="_blank">
                                        @csrf
                                        <input type="hidden" name="notice_id" value="{{$notice->id}}">
                                        <div class="form-group" style="text-align: center;">
                                            <button type="submit" class="btn btn-success btn-icon btn-icon-anim txt-dark">
                                                <span>{{__('طباعة الإشعار')}}</span>
                                                <i class="fa fa-print"></i>
                                            </button>
                                        </div>
                                    </form>

                                    <a href="{{ url('/einvoice') }}/Invoices/{{ $notice->invoice?$notice->invoice->id:'' }}"
                                       target="_blank" style="float: right;margin-right: 15px;">
                                        <button class="btn btn-default btn-icon btn-icon-anim">
                                            <span>{{__('الرجوع للفاتورة')}}</span>
                                            <i class="fa fa-arrow-left bold text-success"></i>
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

@stop

@section('addCustomScripts')
    @include('einvoice::invoices.jScript')
@endsection
