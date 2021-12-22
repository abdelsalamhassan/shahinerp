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
                                <form action="{{ url('/einvoice') }}/Invoices" method="post">
                                    @csrf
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
                                            <select name="company_identifier_id" id="company_identifier_id" required class="optional"
                                                    style="direction: ltr" required>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>نوع الفاتورة</label>
                                            <select name="invoice_type_id" id="invoice_type_id" required class="optional"
                                                    style="direction: ltr" required>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>عنوان العميل</label>
                                            <select name="customer_address_id" id="customer_address_id" required class="optional"
                                                    style="direction: ltr" required>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>إسم الشركة</label>
                                            <select name="customer_identifier_id" id="customer_identifier_id" required class="optional"
                                                    style="direction: ltr" required>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>إسم الشركة</label>
                                            <select name="payment_type_id" id="payment_type_id" required class="optional"
                                                    style="direction: ltr" required>
                                                <option value=""></option>
                                                @foreach ($payTypes as $payType)
                                                    <option value="{{ $payType->id }}"
                                                        {{ old('payment_type_id') == $payType->id ? 'selected' : '' }}>
                                                        {{ $payType->name_ar }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label>إسم الشركة</label>
                                            <select name="payment_term_id" id="payment_term_id" required class="optional"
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
                                            <label>إسم الشركة</label>
                                            <select name="company_bank_account_id" id="company_bank_account_id" required class="optional"
                                                    style="direction: ltr" required>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <!-- *************************************************** -->
                                        <!-- *************************************************** -->
                                        <!-- *************************************************** -->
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
                                            <input name="alpha_serial_number" type="text" class="form-control input-sm"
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
                                                value="{{ old('supply_date') }}">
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
                                            <label class="control-label mb-10 text-left">رقم أمر الشراء</label>
                                            <input name="po_number" type="text" class="form-control input-sm"
                                                value="{{ old('po_number') }}">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">رقم أمر التصنيع</label>
                                            <input name="fabrication_number" type="text" class="form-control input-sm"
                                                value="{{ old('fabrication_number') }}">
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
                                            <th>إسم العميل</th>
                                            <th>تصنيف العميل</th>
                                            <th>إسم الشركة</th>
                                            <th>رقم ألفا</th>
                                            <th>تاريخ الفاتورة</th>
                                            <th>تاريخ التوريد</th>
                                            <th>قيمة الفاتورة</th>
                                            <th> أضيف بواسطة</th>
                                            <th>حالة الفاتورة</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($invoices as $invoice)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $invoice->serial_number }}</td>
                                                <td>{{ $invoice->customer->name_ar }}</td>
                                                <td>{{ $invoice->customer->customerType->name_ar }}</td>
                                                <td>{{ $invoice->customer->customerType->company->name_ar }}</td>
                                                <td>{{ $invoice->alpha_serial_number }}</td>
                                                <td>{{ $invoice->issue_date }}</td>
                                                <td>{{ $invoice->supply_date }}</td>
                                                <td>{{ $invoice->total_amount }}</td>
                                                <td>{{ $invoice->creator->name }}</td>

                                                <td>
                                                    <span
                                                        class="{{ $invoice->saved_by ? 'txt-danger' : 'txt-success' }} font-weight-bold">{{ $invoice->saved_by ? 'مغلقة' : 'مفتوحة' }}</span>
                                                </td>
                                                <td>
                                                    <a href="{{ url('/einvoice') }}/Invoices/{{ $invoice->id }}"
                                                        target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-folder-open"></i>
                                                        </button>
                                                    </a>
                                                    @if ($invoice->saved_by)
                                                         <a href="{{ url('/einvoice') }}/notices/{{ $invoice->id }}/create"
                                                        target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-plus bold text-success"></i>
                                                        </button>
                                                    </a>
                                                    @endif


                                                        {{-- <lable> Add Notice
                                                            <i class="fa fa-plus bold text-success"
                                                            style="cursor: pointer;font-size: larger;" title="Add Notice"
                                                            id="add_notice" ></i>
                                                            </lable> --}}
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
                                for (idx in result.customerTypes) {
                                    $('select#customer_type_id').append('<option value="' +
                                        result.customerTypes[idx].id + '">' + result
                                        .customerTypes[idx].name_ar + '</option>');
                                }
                                for (idx in result.salesmen) {
                                    $('select#salesman_id').append('<option value="' + result
                                        .salesmen[idx].id + '">' + result.salesmen[idx]
                                        .name_ar + '</option>');
                                    $('select#salesman2_id').append('<option value="' + result
                                        .salesmen[idx].id + '">' + result.salesmen[idx]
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
            $('select#customer_type_id').change(function() {
                const type = $(this).val();
                const csrf = $('meta[name="csrf-token"]').attr('content');
                const blockElm = $(this).closest('div.form-wrap');
                $('select#customer_id').empty();
                $('select#customer_id').append('<option value=""></option>');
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
        });
    </script>






@endsection
