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
                        <h6 class="panel-title txt-dark">إضافة عميل</h6>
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
                        <div class="form-wrap">
                            <form action="{{url('/einvoice')}}/Customers" method="post">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label>إسم الشركة</label>
                                        <select name="company_id" id="company_id" required class="optional" style="direction: ltr" required>
                                            <option value=""></option>
                                            @foreach ($companies as $company)
                                            <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>تصنيف العميل</label>
                                        <select name="customer_type_id" id="customer_type_id" required class="optional" style="direction: ltr">

                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">كود العميل</label>
                                        <input name="code" type="number" class="form-control input-sm" value="{{ old('code') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">البريد الإلكترونى</label>
                                        <input name="email" type="email" class="form-control input-sm" value="{{ old('email') }}" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">إسم العميل بالعربية</label>
                                        <input name="name_ar" type="text" class="form-control input-sm" value="{{ old('name_ar') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">إسم العميل بالإنجليزية</label>
                                        <input name="name_en" type="text" class="form-control input-sm" value="{{ old('name_en') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">هاتف</label>
                                        <input name="phone_number" type="tel" class="form-control input-sm" value="{{ old('phone_number') }}" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">نوع العميل</label>
                                        <div class="radio-list">
                                            <div class="radio-inline pl-0">
                                                <span class="radio radio-primary">
                                                    <input type="radio" name="is_individual" id="is_individual_true" value="1" checked>
                                                    <label for="is_individual_true">أفراد</label>
                                                </span>
                                            </div>
                                            <div class="radio-inline">
                                                <span class="radio radio-primary">
                                                    <input type="radio" name="is_individual" id="is_individual_false" value="0">
                                                    <label for="is_individual_false">منشآت</label>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="div_individual_customer" >
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">الإقامة أو الهوية</label>
                                        <input type="text" name="identification_number" id="identification_number" class="form-control input-sm" value="{{ old('identification_number') }}">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">الوظيفة</label>
                                        <input type="text" name="job_title" id="job_title" class="form-control input-sm" value="{{ old('job_title') }}">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">محل العمل</label>
                                        <input type="text" name="work_place" id="work_place" class="form-control input-sm" value="{{ old('work_place') }}">
                                    </div>
                                </div>
                                <div class="row hide" id="div_business_customer">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">سجل تجارى</label>
                                        <input name="cr_number" type="text" class="form-control input-sm" value="{{ old('cr_number') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">رقم ضريبى</label>
                                        <input name="vat_no" type="text" class="form-control input-sm" value="{{ old('vat_no') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">شخص التواصل</label>
                                        <input type="text" name="contact_person_name" id="contact_person_name" class="form-control input-sm" value="{{ old('contact_person_name') }}">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">الوظيفة</label>
                                        <input type="text" name="contact_person_job" id="contact_person_job" class="form-control input-sm" value="{{ old('contact_person_job') }}">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">هاتف</label>
                                        <input name="contact_person_phone" type="tel" class="form-control input-sm" value="{{ old('contact_person_phone') }}" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">البريد الإلكترونى</label>
                                        <input name="contact_person_email" type="email" class="form-control input-sm" value="{{ old('contact_person_email') }}" >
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
                        <div class="pills-struct mt-40">
                            <ul role="tablist" class="nav nav-pills" id="myTabs_6">
                                <li class="" role="presentation"><a aria-expanded="false" data-toggle="tab" role="tab" id="individual_customers_tab_lnk" href="#individual_customers_tab">individual_customers</a></li>
                                <li role="presentation" class="active"><a data-toggle="tab" id="business_customers_tab_lnk" role="tab" href="#business_customers_tab" aria-expanded="true">business_customers</a></li>
                            </ul>
                            <div class="tab-content" id="customers_tab">
                                <div id="individual_customers_tab" class="tab-pane fade" role="tabpanel">

                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>كود الشركة</th>
                                                    <th>إسم الشركة</th>
                                                    <th>سجل تجارى</th>
                                                    <th>رقم ضريبى</th>
                                                    <th>هاتف - فاكس</th>
                                                    <th>موقع - إيميل</th>
                                                    <th>شعار كامل</th>
                                                    <th>شعار رمز</th>
                                                    <th>علامة مائية</th>
                                                    <th>مسلل الفواتير</th>
                                                    <th>مسؤول الفوترة</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                @forelse($companies as $company)
                                                    <tr>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>{{$company->code}}</td>
                                                        <td>{{$company->name_ar}}<br>{{$company->name_en}}</td>
                                                        <td>{{$company->cr_number}}</td>
                                                        <td>{{$company->vat_no}}</td>
                                                        <td>Tel:{{$company->phone_number}}<br>Fax:{{$company->fax_number}}</td>
                                                        <td><a href="{{$company->website}}">{{$company->website}}</a> <br> <a href="mailto:{{$company->email}}">{{$company->email}}</a></td>
                                                        <td>@if($company->full_logo) <img class="img-responsive img-rounded" src="{{url(Storage::url($company->full_logo))}}" alt="">@endif</td>
                                                        <td>@if($company->logo) <img class="img-responsive img-rounded"  src="{{Storage::url($company->logo)}}" alt="">@endif</td>
                                                        <td>@if($company->watermark) <img class="img-responsive img-rounded"  src="{{Storage::url($company->watermark)}}" alt="">@endif</td>
                                                        <td>{{$company->invoice_serial_start}}</td>
                                                        <td>{{$company->invoicer->name}}</td>
                                                    <!--                                            <td>
                                                <a href="{{url('/vms')}}/StoreItemClassifications/{{$company->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/StoreItemClassifications/{{$company->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>-->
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
                                            <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>كود الشركة</th>
                                                    <th>إسم الشركة</th>
                                                    <th>سجل تجارى</th>
                                                    <th>رقم ضريبى</th>
                                                    <th>هاتف - فاكس</th>
                                                    <th>موقع - إيميل</th>
                                                    <th>شعار كامل</th>
                                                    <th>شعار رمز</th>
                                                    <th>علامة مائية</th>
                                                    <th>مسلل الفواتير</th>
                                                    <th>مسؤول الفوترة</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                @forelse($companies as $company)
                                                    <tr>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>{{$company->code}}</td>
                                                        <td>{{$company->name_ar}}<br>{{$company->name_en}}</td>
                                                        <td>{{$company->cr_number}}</td>
                                                        <td>{{$company->vat_no}}</td>
                                                        <td>Tel:{{$company->phone_number}}<br>Fax:{{$company->fax_number}}</td>
                                                        <td><a href="{{$company->website}}">{{$company->website}}</a> <br> <a href="mailto:{{$company->email}}">{{$company->email}}</a></td>
                                                        <td>@if($company->full_logo) <img class="img-responsive img-rounded" src="{{url(Storage::url($company->full_logo))}}" alt="">@endif</td>
                                                        <td>@if($company->logo) <img class="img-responsive img-rounded"  src="{{Storage::url($company->logo)}}" alt="">@endif</td>
                                                        <td>@if($company->watermark) <img class="img-responsive img-rounded"  src="{{Storage::url($company->watermark)}}" alt="">@endif</td>
                                                        <td>{{$company->invoice_serial_start}}</td>
                                                        <td>{{$company->invoicer->name}}</td>
                                                    <!--                                            <td>
                                                <a href="{{url('/vms')}}/StoreItemClassifications/{{$company->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/StoreItemClassifications/{{$company->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>-->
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
        /*$(document).ready(function(){
            $('button.frm_del_vClassification_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "{{__('vms::vehicle.delete_query')}}",
                    text: "{{__('vms::vehicle.delete_body')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('vms::vehicle.delete_element')}}",
                    cancelButtonText: "{{__('vms::vehicle.cancel')}}",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });
        });*/
    </script>
@endsection
