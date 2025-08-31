@extends('layouts.main')

@section('pageContent')
    <!-- Form Row -->

    @if (Auth::user()->hasPermission('Einvoice Invoices', 'Create'))
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default card-view border-panel">
                    <div class="refresh-container">
                        <div class="la-anim-1"></div>
                    </div>
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">إضافة فاتورة</h6>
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
                            <div class="form-wrap">
                                <form action="{{ url('/einvoice') }}/Invoices" method="post" class="formOnce">
                                    @csrf
                                    <div class="row">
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
                                        <div class="form-group col-md-3">
                                            <label>إسم المندوب</label>
                                            <select name="salesman_id" id="salesman_id" class="optional"
                                                style="direction: ltr">

                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">رقم ألفا للفاتورة</label>
                                            <input name="alpha_serial_number" {{--'required'--}} type="text" class="form-control input-sm"
                                                value="{{ old('alpha_serial_number') }}">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">تاريخ الإصدار</label>
                                            <input name="issue_date" type="date" readonly class="form-control input-sm"
                                                value="{{ date('Y-m-d') }}" required>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">تاريخ التوريد</label>
                                            <input name="supply_date" type="date" class="form-control input-sm"
                                                value="{{ old('supply_date')?:date('Y-m-d') }}">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>إسم البائع</label>
                                            <select name="salesman2_id" id="salesman2_id" class="optional"
                                                style="direction: ltr">

                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label>نوع الفاتورةالضريبى</label>
                                            <select name="invoice_type_id" id="invoice_type_id" required class="optional"
                                                    style="direction: ltr" disabled>
                                                <option value=""></option>
                                                @foreach ($invTypes as $invType)
                                                    <option value="{{ $invType->id }}"
                                                        {{ (old('invoice_type_id') == $invType->id || $invType->id==1) ? 'selected' : '' }}>
                                                        {{ $invType->name_ar }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>طريقة الدفع</label>
                                            <select name="invoice_payment_types[]" id="payment_type_id" required multiple class="optional"
                                                    style="direction: ltr">
                                                @foreach ($payTypes as $payType)
                                                    <option value="{{ $payType->id }}"
                                                        {{ (old('invoice_payment_types') && in_array($payType->id,old('invoice_payment_types'))) || $payType->id==1 ? 'selected' : '' }}>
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
                                        <div class="form-group col-md-3">
                                            <label>بيانات الحساب البنكى للشركة</label>
                                            <select name="company_bank_account_id" id="company_bank_account_id" class="optional"
                                                    style="direction: ltr" required>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>نوع الإصدار</label>
                                            <select name="invoice_issue_types[]" id="invoice_issue_types" multiple class="optional"
                                                    style="direction: ltr" >
                                                <option value=""></option>
                                                @foreach ($issTypes as $issType)
                                                    <option value="{{ $issType->id }}"
                                                        {{ old('invoice_issue_types') && in_array($issType->id, old('invoice_issue_types')) ? 'selected' : '' }}>
                                                        {{ $issType->name_ar }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>أنواع العمليات</label>
                                            <select name="invoice_transaction_types[]" id="invoice_transaction_types" multiple class="optional"
                                                    style="direction: ltr">
                                                <option value=""></option>
                                                @foreach ($transTypes as $transType)
                                                    <option value="{{ $transType->id }}"
                                                        {{ old('invoice_transaction_types') && in_array($transType->id,old('invoice_transaction_types')) ? 'selected' : '' }}>
                                                        {{ $transType->name_ar }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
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
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">رقم أمر الشراء</label>
                                            <input name="po_number" type="text" class="form-control input-sm"
                                                value="{{ old('po_number') }}">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">رقم (العقد / أمر التصنيع)</label>
                                            <input name="fabrication_number" type="text" class="form-control input-sm"
                                                value="{{ old('fabrication_number') }}">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>تصنيف الفاتورة </label>
                                            <select name="invoice_classification" id="invoice_classification"  class="optional"
                                                    style="direction: ltr" >
                                                <option value="0">إيراد</option>
                                                <option value="1">دفعة مقدمة</option>
                                            </select>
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
        </div>
    @endif
    <!-- /Form Row -->

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">قائمة الفواتير</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1"
                                    class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>مسلسل</th>
                                            <th>تصنيف الفاتورة</th>
                                            <th>إسم العميل</th>
                                            <th>تصنيف العميل</th>
                                            <th>إسم الشركة</th>
                                            <th>رقم ألفا</th>
                                            <th>تاريخ الفاتورة</th>
                                            <th>تاريخ التوريد</th>
                                            <th>قيمة الفاتورة</th>
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>حالة الفاتورة</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($invoices as $invoice)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $invoice->serial_number }}</td>
                                                <td>
                                                    @if($invoice->invoice_classification == 0)
                                                        إيراد
                                                    @elseif($invoice->invoice_classification == 1)
                                                        دفعة مقدمة
                                                    @else
                                                        غير معروف
                                                    @endif
                                                </td>
                                                <td>{{ $invoice->customer->name_ar }}</td>
                                                <td>{{ $invoice->customer->customerType->name_ar }}</td>
                                                <td>{{ $invoice->customer->customerType->company->name_ar }}</td>
                                                <td>{{ $invoice->alpha_serial_number }}</td>
                                                <td>{{ $invoice->issue_date }}</td>
                                                <td>{{ $invoice->supply_date }}</td>
                                                <td>{{ $invoice->total_amount_with_vat }}</td>
                                                <td>{{ $invoice->creator->name }}</td>
                                                <td>{{ $invoice->created_at }}</td>
                                                <td>
                                                    <span class="{{ $invoice->saved_by ? 'txt-danger' : 'txt-success' }} font-weight-bold">{{ $invoice->saved_by ? 'مغلقة' : 'مفتوحة' }}</span>
                                                </td>
                                                <td>
                                                    @if ($invoice->saved_by)
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm" data-toggle="popover" data-placement="right" data-html="true" data-content="
                                                            <div style='font-size:15px;font-weight:bold;'>
                                                                <ul class='list-icons'>
                                                                    @forelse($invoice->notices as $notice)
                                                            <li class='mb-10'><i class='fa fa-angle-double-left text-info'></i><a class='pl-5' href='{{ url('/einvoice') }}/notices/{{ $notice->id }}' target='_blank'>إشعار رقم :({{$notice->serial_number}})</a></li>
                                                                    @empty
                                                        @endforelse
                                                            <li lass='mb-10'>
                                                                <i class='fa fa-angle-double-left text-info'></i>
                                                                <a class='pl-5' style='color:black;' href='{{ url('/einvoice') }}/notices/create/{{ $invoice->id }}' target='_blank'>
                                                                            إضافة إشعار جديد
                                                                            <!--
                                                                                <i class='fa fa-plus bold text-success'></i>-->
                                                                        </a>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        ">
                                                        <i style="cursor: pointer;" class="fa fa-file-text-o fapopover" ></i>
                                                    </button>
                                                    @endif
                                                    <a href="{{ url('/einvoice') }}/Invoices/{{ $invoice->id }}"
                                                        target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-folder-open"></i>
                                                        </button>
                                                    </a>

                                                </td>
                                            </tr>
                                        @empty
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->

    {{-- <div id="modal_add_notice" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"
        style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">Add Notice</h5>
                </div>
                <div class="modal-body">
                    <form action="{{ url('/einvoice') }}/Invoices/{{ $invoice->id }}/newNotice" method="post">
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div> --}}
@endsection

@section('addScripts')
    <script>
        $(document).ready(function() {
            $('.formOnce').submit(function(e){
                e.preventDefault();
                const types =  $('select#payment_type_id').val();
                if($.inArray('2',types) > -1 && types.length>1){
                    showError('خطأ', 'لا يمكن إختيار نوع الدفع آجل مع أنواع دفع أخرى');
                }else{
                    $(this).find('button[type="submit"]').attr('disabled',true);
                    $(this).unbind('submit').submit();
                }
            });

            $('select#payment_type_id').change(function(){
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
            $('select#payment_type_id').trigger('change');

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
        });
    </script>
@endsection
