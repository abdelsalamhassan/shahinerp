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
                        <form action="{{ url('/einvoice') }}/notices/{{ $invoice->id }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label>رقم الفاتورة</label>
                                    <select name="invoice_id" id="invoice_id" required class="optional"
                                            style="direction: ltr" required>
                                        <option value="{{$invoice->id}}" selected>{{$invoice->serial_number}}
                                            ({{$invoice->customer->name_ar}})
                                        </option>
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>النوع الضريبى</label>
                                    <select name="notice_type_id" id="notice_type_id" required class="optional"
                                            style="direction: ltr" disabled>
                                        <option value=""></option>
                                        @foreach ($noticeTypes as $noticeType)
                                            <option value="{{ $noticeType->id }}"
                                                {{ ($invoice->invoice_type_id == $noticeType->id) ? 'selected' : '' }}>
                                                {{ $noticeType->name_ar }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>نوع الإشعار الضريبى</label>
                                    <select name="credit_type_id" id="credit_type_id" required class="optional"
                                            style="direction: ltr">
                                        <option value=""></option>
                                        @foreach ($creditTypes as $creditType)
                                            <option value="{{ $creditType->id }}"
                                                {{ (old('credit_type_id') == $creditType->id || $creditType->id==1) ? 'selected' : '' }}>
                                                {{ $creditType->name_ar }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label class="control-label text-left">رقم ألفا للإشعار</label>
                                    <input name="alpha_serial_number" required type="text" class="form-control input-sm"
                                           value="{{ old('alpha_serial_number') }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label class="control-label text-left">تاريخ الإصدار</label>
                                    <input name="issue_date" type="date" readonly class="form-control input-sm"
                                           value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="form-group col-md-3">
                                    <label class="control-label text-left">تاريخ التوريد</label>
                                    <input name="supply_date" type="date" class="form-control input-sm"
                                           value="{{ old('supply_date')?:date('Y-m-d') }}">
                                </div>
                                <div class="form-group col-md-3">
                                    <label>طريقة الدفع</label>
                                    <select name="notice_payment_types[]" id="notice_payment_types" required multiple
                                            class="optional"
                                            style="direction: ltr">
                                        <option value=""></option>
                                        @foreach ($payTypes as $payType)
                                            <option value="{{ $payType->id }}"
                                                {{ (old('notice_payment_types') && in_array($payType->id,old('invoice_payment_types'))) || $payType->id==1 ? 'selected' : '' }}>
                                                {{ $payType->name_ar }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>شروط الدفع</label>
                                    <select name="payment_term_id" id="payment_term_id" class="optional"
                                            style="direction: ltr" required>
                                        <option value=""></option>
                                        @foreach ($payTerms as $payTerm)
                                            <option value="{{ $payTerm->id }}"
                                                {{ old('payment_term_id') == $payTerm->id ? 'selected' : '' }}>
                                                {{ $payTerm->name_ar }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label>بيانات الحساب البنكى للشركة</label>
                                    <select name="company_bank_account_id" id="company_bank_account_id" class="optional"
                                            style="direction: ltr" required>
                                        <option value=""></option>
                                        @forelse ($invoice->company->bankAccounts as $bankAccount)
                                            <option value="{{ $bankAccount->id }}"
                                                {{ old('company_bank_account_id') == $bankAccount->id ? 'selected' : '' }}>
                                                {{ $bankAccount->bank->name_ar }}
                                                : {{$bankAccount->account_iban}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label class="control-label text-left">{{__('سبب الإصدار')}}</label>
                                    <input name="alpha_serial_number" required type="text" class="form-control input-sm"
                                           value="{{ old('alpha_serial_number') }}">
                                </div>
                                <div class="form-group mt-20 col-md-2">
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
@stop
