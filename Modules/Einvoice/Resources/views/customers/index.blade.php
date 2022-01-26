@extends('layouts.main')

@section('pageContent')
    <!-- Form Row -->
    @if (Auth::user()->hasPermission('Einvoice Customers ', 'Create'))
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default card-view border-panel">
                    <div class="refresh-container">
                        <div class="la-anim-1"></div>
                    </div>
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">إضافة عميل</h6>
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
                                <form action="{{ url('/einvoice') }}/Customers" method="post">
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
                                            <label class="control-label mb-10 text-left">كود العميل</label>
                                            <input name="code" type="number" class="form-control input-sm"
                                                value="{{ old('code') }}" required>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">البريد الإلكترونى</label>
                                            <input name="email" type="email" class="form-control input-sm"
                                                value="{{ old('email') }}">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">نوع العميل</label>
                                            <div class="radio-list">
                                                <div class="radio-inline pl-0">
                                                    <span class="radio radio-primary">
                                                        <input type="radio" class="radCustType" name="is_individual"
                                                            id="is_individual_true" value="1" @if (is_null(old('is_individual')) || old('is_individual'))checked @endif>
                                                        <label for="is_individual_true">أفراد</label>
                                                    </span>
                                                </div>
                                                <div class="radio-inline">
                                                    <span class="radio radio-primary">
                                                        <input type="radio" class="radCustType" name="is_individual"
                                                            id="is_individual_false" value="0" @if((!is_null(old('is_individual'))&&(!old('is_individual'))))checked @endif>
                                                        <label for="is_individual_false">منشآت</label>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">إسم العميل بالعربية</label>
                                            <input name="name_ar" type="text" class="form-control input-sm"
                                                value="{{ old('name_ar') }}" required>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">إسم العميل بالإنجليزية</label>
                                            <input name="name_en" type="text" class="form-control input-sm"
                                                value="{{ old('name_en') }}" required>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">هاتف</label>
                                            <input name="phone_number" type="tel" class="form-control input-sm"
                                                value="{{ old('phone_number') }}">
                                        </div>
                                    </div>
                                    <div class="row" id="div_individual_customer">
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">الإقامة أو الهوية</label>
                                            <input type="text" name="identification_number" id="identification_number"
                                                class="form-control input-sm" value="{{ old('identification_number') }}">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">الوظيفة</label>
                                            <input type="text" name="job_title" id="job_title" class="form-control input-sm"
                                                value="{{ old('job_title') }}">
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">محل العمل</label>
                                            <input type="text" name="work_place" id="work_place"
                                                class="form-control input-sm" value="{{ old('work_place') }}">
                                        </div>
                                    </div>
                                    <div class="row hide" id="div_business_customer">
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">سجل تجارى</label>
                                            <input name="cr_number" id="cr_number" type="text" class="form-control input-sm"
                                                value="{{ old('cr_number') }}" required disabled>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">رقم ضريبى</label>
                                            <input name="vat_no" id="vat_no" type="text" class="form-control input-sm"
                                                value="{{ old('vat_no') }}" disabled>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">رقم ضريبى للمجموعة</label>
                                            <input name="group_vat_no" type="text" class="form-control input-sm"
                                                value="{{ old('group_vat_no') }}" disabled>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">شخص التواصل</label>
                                            <input type="text" name="contact_person_name" id="contact_person_name"
                                                class="form-control input-sm" value="{{ old('contact_person_name') }}"
                                                disabled>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">الوظيفة</label>
                                            <input type="text" name="contact_person_job" id="contact_person_job"
                                                class="form-control input-sm" value="{{ old('contact_person_job') }}"
                                                disabled>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">هاتف</label>
                                            <input name="contact_person_phone" type="tel" class="form-control input-sm"
                                                value="{{ old('contact_person_phone') }}" disabled>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">البريد الإلكترونى</label>
                                            <input name="contact_person_email" type="email" class="form-control input-sm"
                                                value="{{ old('contact_person_email') }}" disabled>
                                        </div>
                                    </div>
                                    <div class="row">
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
        <!-- /Form Row -->
    @endif

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">قائمة العملاء</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="pills-struct">
                            <ul role="tablist" class="nav nav-pills" id="myTabs_6">
                                <li class="" role="presentation"><a aria-expanded="false" data-toggle="tab"
                                        role="tab" id="individual_customers_tab_lnk" href="#individual_customers_tab">عملاء
                                        الأفراد</a></li>
                                <li role="presentation" class="active"><a data-toggle="tab"
                                        id="business_customers_tab_lnk" role="tab" href="#business_customers_tab"
                                        aria-expanded="true">عملاء المنشآت</a></li>
                            </ul>
                            <div class="tab-content" id="customers_tab">
                                <div id="individual_customers_tab" class="tab-pane fade" role="tabpanel">

                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="datable_1"
                                                class="table table-condensed table-hover table-bordered display txt-center">
                                                <thead class="bg-primary txt-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>كود العميل</th>
                                                        <th>إسم العميل</th>
                                                        <th>تصنيف العميل</th>
                                                        <th>إسم الشركة</th>
                                                        <th>رقم الهاتف</th>
                                                        <th>البريد الإلكترونى</th>
                                                        <th>الإقامة أو الهوية</th>
                                                        <th>الوظيفة</th>
                                                        <th>محل العمل</th>
                                                        <th> {{ __('أضيف بواسطة') }}</th>
                                                        <th> {{ __('توقيت الإضافة') }}</th>
                                                        <th> {{ __('einvoice::einvoice.options') }}
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @forelse($iCustomers as $customer)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>{{ $customer->code }}</td>
                                                            <td>{{ $customer->name_ar }}<br>{{ $customer->name_en }}</td>
                                                            <td>{{ $customer->customerType->name_ar }}<br>{{ $customer->customerType->name_en }}
                                                            </td>
                                                            <td>{{ $customer->customerType->company->name_ar }}<br>{{ $customer->customerType->company->name_en }}
                                                            </td>
                                                            <td>{{ $customer->phone_number }}</td>
                                                            <td><a
                                                                    href="mailto:{{ $customer->email }}">{{ $customer->email }}</a>
                                                            </td>
                                                            <td>{{ $customer->individualCustomer->identification_number }}
                                                            </td>
                                                            <td>{{ $customer->individualCustomer->job_title }}</td>
                                                            <td>{{ $customer->individualCustomer->work_place }}</td>
                                                            <td>{{ $customer->creator->name }}</td>
                                                            <td style="direction: ltr;">{{ $customer->created_at }}</td>
                                                            <td>
                                                                @if(Auth::user()->groups()->where('group_name','System Administrator')->count())
                                                                <a href="{{ url('/einvoice') }}/Customers/{{ $customer->id }}/edit">
                                                                    <button
                                                                        class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                                        <i class="fa fa-pencil"></i>
                                                                    </button>
                                                                </a>
                                                                @else
                                                                    <i class="fa fa-pencil"></i>
                                                                @endif
                                                            </td>
                                                        </tr>

                                                    @empty
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="business_customers_tab" class="tab-pane fade active in" role="tabpanel">

                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="datable_1"
                                                class="table table-condensed table-hover table-bordered display txt-center">
                                                <thead class="bg-primary txt-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>كود العميل</th>
                                                        <th>إسم العميل</th>
                                                        <th>تصنيف العميل</th>
                                                        <th>إسم الشركة</th>
                                                        <th>رقم الهاتف</th>
                                                        <th>البريد الإلكترونى</th>
                                                        <th>سجل تجارى</th>
                                                        <th>رقم ضريبى</th>
                                                        <th>شخص التواصل</th>
                                                        <th>الوظيفة</th>
                                                        <th>رقم الهاتف</th>
                                                        <th>البريد الإلكترونى</th>
                                                        <th> {{ __('أضيف بواسطة') }}</th>
                                                        <th> {{ __('توقيت الإضافة') }}</th>
                                                        <th> {{ __('einvoice::einvoice.options') }}
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @forelse($bCustomers as $customer)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>{{ $customer->code }}</td>
                                                            <td>{{ $customer->name_ar }}<br>{{ $customer->name_en }}</td>
                                                            <td>{{ $customer->customerType->name_ar }}<br>{{ $customer->customerType->name_en }}
                                                            </td>
                                                            <td>{{ $customer->customerType->company->name_ar }}<br>{{ $customer->customerType->company->name_en }}
                                                            </td>
                                                            <td>{{ $customer->phone_number }}</td>
                                                            <td><a
                                                                    href="mailto:{{ $customer->email }}">{{ $customer->email }}</a>
                                                            </td>
                                                            <td>{{ $customer->businessCustomer->cr_number }}</td>
                                                            <td>{{ $customer->businessCustomer->vat_no }}</td>
                                                            <td>{{ $customer->businessCustomer->contact_person_name }}</td>
                                                            <td>{{ $customer->businessCustomer->contact_person_job }}</td>
                                                            <td>{{ $customer->businessCustomer->contact_person_phone }}
                                                            </td>
                                                            <td><a
                                                                    href="mailto:{{ $customer->businessCustomer->contact_person_email }}">{{ $customer->businessCustomer->contact_person_email }}</a>
                                                            </td>
                                                            <td>{{ $customer->creator->name }}</td>
                                                            <td style="direction: ltr;">{{ $customer->created_at }}</td>
                                                            <td>
                                                                @if(Auth::user()->groups()->where('group_name','System Administrator')->count())
                                                                    <a href="{{ url('/einvoice') }}/Customers/{{ $customer->id }}/edit">
                                                                        <button
                                                                            class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                                            <i class="fa fa-pencil"></i>
                                                                        </button>
                                                                    </a>
                                                                @else
                                                                    <i class="fa fa-pencil"></i>
                                                                @endif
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
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->
@endsection

@section('addScripts')
    <script>
        $(document).ready(function() {
            $('form').submit(function(e) {
                $(this).find('button[type="submit"]').attr('disabled', true);
            });


            $('input[name="is_individual"]').change(function() {
                const isIndividual = $('input[name="is_individual"]:checked').val();
                if (isIndividual == 1) {
                    $('div#div_business_customer').slideUp().addClass('hide');
                    $('div#div_business_customer input').attr('disabled', true);
                    $('div#div_individual_customer').removeClass('hide').slideDown();
                    $('div#div_individual_customer input').attr('disabled', false);
                } else {
                    $('div#div_individual_customer').slideUp('slow').addClass();
                    $('div#div_individual_customer input').attr('disabled', true);
                    $('div#div_business_customer').removeClass('hide').slideDown();
                    $('div#div_business_customer input').attr('disabled', false);
                }
            });

            $('input[name="is_individual"]:checked').trigger('change');

            $('select#company_id').change(function() {
                const company = $(this).val();
                const csrf = $('meta[name="csrf-token"]').attr('content');
                const blockElm = $(this).closest('div.form-wrap');
                $('select#customer_type_id').empty();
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
                                    $('select#customer_type_id').append('<option value="' +
                                        result.company.customer_types[idx].id + '">' +
                                        result.company.customer_types[idx].name_ar +
                                        '</option>');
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
            /*$('button.frm_del_vClassification_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "{{ __('vms::vehicle.delete_query') }}",
                    text: "{{ __('vms::vehicle.delete_body') }}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{ __('vms::vehicle.delete_element') }}",
                    cancelButtonText: "{{ __('vms::vehicle.cancel') }}",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });*/
        });
    </script>
@endsection
