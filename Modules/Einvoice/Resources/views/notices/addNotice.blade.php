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
                        <form action="{{ url('/einvoice') }}/notices/create" method="post" class="formOnce">
                            @csrf
                            <div class="row">
                                @if($invoice)
                                    <div class="form-group col-md-3">
                                        <label>رقم الفاتورة</label>
                                        <select name="invoice_id" id="invoice_id" required class="optional"
                                                style="direction: ltr">
                                            @if($invoice)
                                                <option value="{{$invoice->id}}" selected>{{$invoice->serial_number}}
                                                    ({{$invoice->customer->name_ar}})
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                @else
                                    <div class="form-group col-md-3">
                                        <label>إسم الشركة</label>
                                        <select name="company_id" id="company_id" required class="optional"
                                                style="direction: ltr" required>
                                            <option value=""></option>
                                            @foreach ($companies as $company)
                                                <option value="{{ $company->id }}"
                                                    {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                                    {{ $company->name_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>تصنيف العميل</label>
                                        <select name="customer_type_id" id="customer_type_id" required
                                                class="optional" style="direction: ltr">

                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>إسم العميل</label>
                                        <select name="customer_id" id="customer_id" required class="optional"
                                                style="direction: ltr">

                                        </select>
                                    </div>
                                @endif
                                <div class="form-group col-md-3">
                                    <label>النوع الضريبى</label>
                                    <select name="notice_type_id" id="notice_type_id" required class="optional"
                                            style="direction: ltr" {{$invoice?'disabled':''}}>
                                        <option value=""></option>
                                        @foreach ($noticeTypes as $noticeType)
                                            <option value="{{ $noticeType->id }}"
                                                {{ ($invoice && $invoice->invoice_type_id == $noticeType->id) ? 'selected' : '' }}>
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
                                    <input name="alpha_serial_number" type="text" class="form-control input-sm"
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
                                                {{ (old('notice_payment_types') && in_array($payType->id,old('notice_payment_types'))) || $payType->id==1 ? 'selected' : '' }}>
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
                                        @if($invoice)
                                        @forelse ($invoice->company->bankAccounts as $bankAccount)
                                            <option value="{{ $bankAccount->id }}"
                                                {{ old('company_bank_account_id') == $bankAccount->id ? 'selected' : '' }}>
                                                {{ $bankAccount->bank->name_ar }}
                                                : {{$bankAccount->account_iban}}</option>
                                        @empty
                                        @endforelse
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group col-md-9">
                                    <label class="control-label text-left">{{__('سبب الإصدار')}}</label>
                                    <input name="issue_reason" required type="text" class="form-control input-sm"
                                           value="{{ old('issue_reason') }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>نوع الإصدار</label>
                                    <select name="notice_issue_types[]" id="notice_issue_types" multiple class="optional"
                                            style="direction: ltr" >
                                        <option value=""></option>
                                        @foreach ($issTypes as $issType)
                                            <option value="{{ $issType->id }}"
                                                {{ old('notice_issue_types') && in_array($issType->id, old('notice_issue_types')) ? 'selected' : '' }}>
                                                {{ $issType->name_ar }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>أنواع العمليات</label>
                                    <select name="notice_transaction_types[]" id="notice_transaction_types" multiple class="optional"
                                            style="direction: ltr">
                                        <option value=""></option>
                                        @foreach ($transTypes as $transType)
                                            <option value="{{ $transType->id }}"
                                                {{ old('notice_transaction_types') && in_array($transType->id,old('notice_transaction_types')) ? 'selected' : '' }}>
                                                {{ $transType->name_ar }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @if(!$invoice)
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label>عنوان الشركة</label>
                                        <select name="company_address_id" id="company_address_id" required class="optional"
                                                style="direction: ltr" required>
                                            <option value=""></option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>معرف أخر للشركة</label>
                                        <select name="company_identifier_id" id="company_identifier_id" class="optional"
                                                style="direction: ltr">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>عنوان العميل</label>
                                        <select name="customer_address_id" id="customer_address_id" class="optional"
                                                style="direction: ltr">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>معرف أخر للعميل</label>
                                        <select name="customer_identifier_id" id="customer_identifier_id" class="optional"
                                                style="direction: ltr">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                </div>
                            @endif
                            <div class="row">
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


@section('addScripts')
    <script>
        $(document).ready(function() {
            $('.formOnce').submit(function(e){
                e.preventDefault();
                const types =  $('select#notice_payment_types').val();
                if($.inArray('2',types) > -1 && types.length>1){
                    showError('خطأ', 'لا يمكن إختيار نوع الدفع آجل مع أنواع دفع أخرى');
                }else{
                    $(this).find('button[type="submit"]').attr('disabled',true);
                    $(this).unbind('submit').submit();
                }
            });

            $('select#notice_payment_types').change(function(){
                const types = $(this).val();
                if($.inArray('2',types)==-1){
                    $('select#payment_term_id').val('');
                    $('select#payment_term_id').attr('required',false);
                    $('select#payment_term_id').attr('disabled',true);
                    $('select#payment_term_id').trigger('change');

                    $('select#company_bank_account_id').val('');
                    $('select#company_bank_account_id').attr('required',false);
                    $('select#company_bank_account_id').attr('disabled',true);
                    $('select#company_bank_account_id').trigger('change');
                }else{
                    $('select#payment_term_id').attr('required',true);
                    $('select#payment_term_id').attr('disabled',false);
                    $('select#payment_term_id').val('');
                    $('select#payment_term_id').trigger('change');

                    $('select#company_bank_account_id').attr('required',true);
                    $('select#company_bank_account_id').attr('disabled',false);
                    $('select#company_bank_account_id').val('');
                    $('select#company_bank_account_id').trigger('change');
                }
            });

            $('select#notice_payment_types').trigger('change');

            @if(!$invoice)
            $('select#company_id').change(function() {
                const company = $(this).val();
                const csrf = $('meta[name="csrf-token"]').attr('content');
                const blockElm = $(this).closest('div.form-wrap');
                $('select#customer_type_id').empty();
                $('select#customer_type_id').append('<option value=""></option>');
                $('select#salesman_id').empty();
                $('select#salesman_id').append('<option value=""></option>');
                $('select#salesman2_id').empty();
                $('select#salesman2_id').append('<option value=""></option>');

                $('select#customer_id').empty();
                $('select#customer_id').append('<option value=""></option>');

                $('select#company_bank_account_id').empty();
                $('select#company_bank_account_id').append('<option value=""></option>');

                $('select#company_address_id').empty();
                $('select#company_address_id').append('<option value=""></option>');

                $('select#company_identifier_id').empty();
                $('select#company_identifier_id').append('<option value=""></option>');

                $('select#invoice_type_id').val('');
                $('select#invoice_type_id').trigger('change');
                if (company) {
                    $.ajax({
                        url: sys_base_url + '/einvoice/GetCompanyDetails',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            _token: csrf,
                            company_id: company
                        },
                        beforeSend: function() {
                            blockElement(blockElm);
                        },
                        success: function(result) {
                            if (result.status) {
                                for (idx in result.company.customer_types) {
                                    $('select#customer_type_id').append('<option value="'
                                        + result.company.customer_types[idx].id + '"'+ (idx===0?' selected':'')+ '>'
                                        + result.company.customer_types[idx].name_ar
                                        + '</option>');
                                }
                                if (typeof(result.company.customer_types[0])!= "undefined" && typeof(result.company.customer_types[0].customers)!= "undefined") {
                                    for (idx in result.company.customer_types[0].customers) {
                                        $('select#customer_id').append('<option value="'
                                            + result.company.customer_types[0].customers[idx].id + '">'
                                            + result.company.customer_types[0].customers[idx].name_ar
                                            + '</option>');
                                    }
                                }
                                for (idx in result.company.bank_accounts) {
                                    $('select#company_bank_account_id').append('<option value="'
                                        + result.company.bank_accounts[idx].id + '">'
                                        + result.company.bank_accounts[idx].bank.name_ar + ' : '
                                        + result.company.bank_accounts[idx].account_iban
                                        + '</option>');
                                }
                                for (idx in result.company.salesmen) {
                                    $('select#salesman_id').append('<option value="'
                                        + result.company.salesmen[idx].id + '">'
                                        + result.company.salesmen[idx].name_ar + '</option>');
                                    $('select#salesman2_id').append('<option value="'
                                        + result.company.salesmen[idx].id + '">'
                                        + result.company.salesmen[idx].name_ar
                                        + '</option>');
                                }

                                if (result.company.address ) {
                                    $('select#company_address_id').append('<option value="' +
                                        result.company.address.id + '">'
                                        + result.company.address.po_box_number+ ' '
                                        + result.company.address.city.city_name_ar+ ', '
                                        + result.company.address.postal_code+ ' '
                                        + result.company.address.district_name+ ', '
                                        + result.company.address.street_name+ ', '
                                        + result.company.address.building_number
                                        + '</option>');
                                }

                                if (result.company.identifier) {
                                    $('select#company_identifier_id').append('<option value="' +
                                        result.company.identifier.id + '">'
                                        + result.company.identifier.identifier_type.name_ar+ ' : '
                                        + result.company.identifier.value
                                        + '</option>');
                                }

                                $('select#payment_type_id').trigger('change');
                            } else {
                                showError('Error', result.message);
                            }
                        },
                        error: function(reqObject, errStatus, errThrown) {
                            showError('Unexpected Error', 'Code(' + errStatus + ') : ' +
                                errThrown + ', Please Contact System Admin.');
                        },
                        complete: function() {
                            $(blockElm).unblock();
                        }
                    });
                }
            });

            $('select#customer_type_id').change(function() {
                const type = $(this).val();
                const csrf = $('meta[name="csrf-token"]').attr('content');
                const blockElm = $(this).closest('div.form-wrap');
                $('select#customer_id').empty();
                $('select#customer_id').append('<option value=""></option>');

                $('select#invoice_type_id').val('');
                $('select#invoice_type_id').trigger('change');
                if (type) {
                    $.ajax({
                        url: sys_base_url + '/einvoice/GetCustomers',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            _token: csrf,
                            type_id: type
                        },
                        beforeSend: function() {
                            blockElement(blockElm);
                        },
                        success: function(result) {
                            if (result.status) {
                                for (idx in result.customers) {
                                    $('select#customer_id').append('<option value="' + result
                                        .customers[idx].id + '">' + result.customers[idx]
                                        .name_ar + '</option>');
                                }
                            } else {
                                showError('Error', result.message);
                            }
                        },
                        error: function(reqObject, errStatus, errThrown) {
                            showError('Unexpected Error', 'Code(' + errStatus + ') : ' +
                                errThrown + ', Please Contact System Admin.');
                        },
                        complete: function() {
                            $(blockElm).unblock();
                        }
                    });
                }
            });

            $('select#customer_id').change(function() {
                const customer = $(this).val();
                const csrf = $('meta[name="csrf-token"]').attr('content');
                const blockElm = $(this).closest('div.form-wrap');
                $('select#customer_address_id').empty();
                $('select#customer_address_id').append('<option value=""></option>');
                $('select#customer_identifier_id').empty();
                $('select#customer_identifier_id').append('<option value=""></option>');
                if (customer) {
                    $.ajax({
                        url: sys_base_url + '/einvoice/GetCustomerDetails',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            _token: csrf,
                            customer_id: customer
                        },
                        beforeSend: function() {
                            blockElement(blockElm);
                        },
                        success: function(result) {
                            if (result.status) {

                                if (result.customer.address ) {
                                    $('select#customer_address_id').append('<option value="' +
                                        result.customer.address.id + '">'
                                        + result.customer.address.po_box_number+ ' '
                                        + result.customer.address.city.city_name_ar+ ', '
                                        + result.customer.address.postal_code+ ' '
                                        + result.customer.address.district_name+ ', '
                                        + result.customer.address.street_name+ ', '
                                        + result.customer.address.building_number
                                        + '</option>');
                                }

                                if (result.customer.identifier) {
                                    $('select#customer_identifier_id').append('<option value="' +
                                        result.customer.identifier.id + '">'
                                        + result.customer.identifier.identifier_type.name_ar+ ' : '
                                        + result.customer.identifier.value
                                        + '</option>');
                                }

                                if(result.customer.is_individual){
                                    $('select#invoice_type_id').val(2);
                                    $('select#invoice_type_id').trigger('change');

                                    $('select#customer_address_id').attr('required',false);
                                }else{
                                    $('select#invoice_type_id').val(1);
                                    $('select#invoice_type_id').trigger('change');

                                    $('select#customer_address_id').attr('required',true);
                                }
                            } else {
                                showError('Error', result.message);
                            }
                        },
                        error: function(reqObject, errStatus, errThrown) {
                            showError('Unexpected Error', 'Code(' + errStatus + ') : ' +
                                errThrown + ', Please Contact System Admin.');
                        },
                        complete: function() {
                            $(blockElm).unblock();
                        }
                    });
                }
            });
            @endif
        });
    </script>
@endsection
