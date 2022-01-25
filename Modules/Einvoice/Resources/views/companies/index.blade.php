
@extends('layouts.main')

@section('pageContent')
    <!-- Form Row -->
    @if (Auth::user()->hasPermission('Einvoice Companies', 'Create'))
  <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">إضافة شركة</h6>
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
                            <form action="{{url('/einvoice')}}/Companies" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">كود الشركة</label>
                                        <input name="code" type="number" class="form-control input-sm" value="{{ old('code') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">إسم الشركة بالعربية</label>
                                        <input name="name_ar" type="text" class="form-control input-sm" value="{{ old('name_ar') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">إسم الشركة بالإنجليزية</label>
                                        <input name="name_en" type="text" class="form-control input-sm" value="{{ old('name_en') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">سجل تجارى</label>
                                        <input name="cr_number" type="text" class="form-control input-sm" value="{{ old('cr_number') }}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">رقم ضريبى</label>
                                        <input name="vat_no" type="text" class="form-control input-sm" value="{{ old('vat_no') }}" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">رقم ضريبى للمجموعة</label>
                                        <input name="group_vat_no" type="text" class="form-control input-sm" value="{{ old('group_vat_no') }}" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">هاتف</label>
                                        <input name="phone_number" type="tel" class="form-control input-sm" value="{{ old('phone_number') }}" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">فاكس</label>
                                        <input name="fax_number" type="text" class="form-control input-sm" value="{{ old('fax_number') }}" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">الموقع الإلكترونى</label>
                                        <input name="website" type="url" class="form-control input-sm" value="{{ old('website') }}" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">البريد الإلكترونى</label>
                                        <input name="email" type="email" class="form-control input-sm" value="{{ old('email') }}" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">بداية مسلسل الفواتير</label>
                                        <input name="invoice_serial_start" type="number" class="form-control input-sm" value="{{ old('invoice_serial_start') }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">بداية مسلسل الإشعارات</label>
                                        <input name="notice_serial_start" type="number" class="form-control input-sm" value="{{ old('notice_serial_start') }}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="control-label mb-10 text-left">شعار كامل</label>
                                        <input type="file" name="full_logo" id="full_logo" class="form-control">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="control-label mb-10 text-left">شعار</label>
                                        <input type="file" name="logo" id="logo" class="form-control">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label class="control-label mb-10 text-left">علامة مائية</label>
                                        <input type="file" name="watermark" id="watermark" class="form-control">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label mb-10 text-left">مسؤولى الفوترة</label>
                                        <select name="invoicers[]" id="invoicers" multiple class="optional" required >
                                            <option value=""></option>
                                            @forelse($users as $user)
                                                <option value="{{$user->id}}" @if($user->id == old('invoice_user')) selected @endif>{{$user->name }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label class="control-label mb-10 text-left">مسؤولى الشركة</label>
                                        <select name="supervisors[]" id="supervisors" multiple class="optional" required>
                                            <option value=""></option>
                                            @forelse($users as $user)
                                                <option value="{{$user->id}}" @if($user->id == old('invoice_user')) selected @endif>{{$user->name }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group mt-30 col-md-3">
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
                        <h6 class="panel-title txt-dark">قائمة الشركات</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>كود الشركة</th>
                                        <th>إسم الشركة</th>
                                        <th>سجل تجارى</th>
                                        <th>رقم ضريبى</th>
                                        <th>رقم ضريبى للمجموعة</th>
                                        <th>هاتف - فاكس</th>
                                        <th>موقع - إيميل</th>
                                        <th>شعار كامل</th>
                                        <th>شعار رمز</th>
                                        <th>علامة مائية</th>
                                        <th>مسلل الفواتير</th>
                                        <th>مسلل الإشعارات</th>
                                        <th>مسؤولى الفوترة</th>
                                        <th>مسؤولى الشركة</th>
                                        <th>{{ __('einvoice::einvoice.options') }}</th>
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
                                            <td>{{$company->group_vat_no}}</td>
                                            <td>@if($company->phone_number)Tel : {{$company->phone_number}}<br>@endif @if($company->fax_number)Fax : {{$company->fax_number}}@endif</td>
                                            <td>@if($company->website)<a href="{{$company->website}}">{{$company->website}}</a> <br>@endif @if($company->email)<a href="mailto:{{$company->email}}">{{$company->email}}</a>@endif</td>
                                            <td>@if($company->full_logo) <i style="cursor: pointer;" class="fa fa-photo fa-lg fapopover txt-primary" data-toggle="popover" data-placement="auto" data-html="true" data-content="<img style='width:250px!important;height:59px;' src='{{url(Storage::url($company->full_logo))}}'>"></i>@endif</td>
                                            <td>@if($company->logo) <i style="cursor: pointer;" class="fa fa-photo fa-lg fapopover txt-primary" data-toggle="popover" data-placement="auto" data-html="true" data-content="<img style='width:45px!important;height:45px;' src='{{url(Storage::url($company->logo))}}'>"></i>@endif</td>
                                            <td>@if($company->watermark) <i style="cursor: pointer;" class="fa fa-photo fa-lg fapopover txt-primary" data-toggle="popover" data-placement="auto" data-html="true" data-content="<img style='max-width:200px!important;max-height:150px;' src='{{url(Storage::url($company->watermark))}}'>"></i>@endif</td>
                                            <td>{{$company->invoice_serial_start}}</td>
                                            <td>{{$company->notice_serial_start}}</td>
                                            <td><i style="cursor: pointer;" class="fa fa-list fapopover txt-primary" data-toggle="popover" data-placement="auto" data-html="true" data-content="<ul><li>{{$company->invoicers()->pluck('name')->implode('</li><li>')}}</li></ul>"></i></td>
                                            <td><i style="cursor: pointer;" class="fa fa-list fapopover txt-primary" data-toggle="popover" data-placement="auto" data-html="true" data-content="<ul><li>{{$company->supervisors()->pluck('name')->implode('</li><li>')}}</li></ul>"></i></td>
                                            <td>
                                                @if(Auth::user()->groups()->where('group_name','System Administrator')->count())
                                                <a href="{{url('/einvoice')}}/Companies/{{$company->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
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
    <!-- /DataTable Row -->
@endsection

@section('addScripts')
    <script>
        $(document).ready(function(){
            $('form').submit(function(e){
                $(this).find('button[type="submit"]').attr('disabled',true);
            });
            /*$('button.frm_del_vClassification_submit').click(function(){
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
            });*/
        });

        $('i.fapopover').click(function(){
            $('i.fapopover').not(this).popover('hide');
        });
    </script>
@endsection
