@extends('layouts.main')

@section('pageContent')

  <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">تعديل بيانات شركة</h6>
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
                            <form action="{{url('/einvoice')}}/Companies/{{ $company->id }}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">كود الشركة</label>
                                        <input name="code" type="number" class="form-control input-sm" value="{{ $company->code }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">إسم الشركة بالعربية</label>
                                        <input name="name_ar" type="text" class="form-control input-sm" value="{{ $company->name_ar }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">إسم الشركة بالإنجليزية</label>
                                        <input name="name_en" type="text" class="form-control input-sm" value="{{ $company->name_en }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">سجل تجارى</label>
                                        <input name="cr_number" type="text" class="form-control input-sm" value="{{ $company->cr_number}}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">رقم ضريبى</label>
                                        <input name="vat_no" type="text" class="form-control input-sm" value="{{ $company->vat_no}}" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">رقم ضريبى للمجموعة</label>
                                        <input name="group_vat_no" type="text" class="form-control input-sm" value="{{ $company->group_vat_no }}" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">هاتف</label>
                                        <input name="phone_number" type="tel" class="form-control input-sm" value="{{ $company->phone_number }}" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">فاكس</label>
                                        <input name="fax_number" type="text" class="form-control input-sm" value="{{ $company->fax_number }}" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">الموقع الإلكترونى</label>
                                        <input name="website" type="url" class="form-control input-sm" value="{{ $company->website }}" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">البريد الإلكترونى</label>
                                        <input name="email" type="email" class="form-control input-sm" value="{{ $company->email }}" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">بداية مسلسل الفواتير</label>
                                        <input name="invoice_serial_start" type="number" class="form-control input-sm" value="{{ $company->invoice_serial_start }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">بداية مسلسل الإشعارات</label>
                                        <input name="notice_serial_start" type="number" class="form-control input-sm" value="{{ $company->notice_serial_start }}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">شعار كامل</label>
                                        <input type="file" name="full_logo" id="full_logo" class="form-control">
                                        {{-- <input type="file" name="full_logo" >{{Storage::url($company->full_logo)}} --}}
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">شعار</label>
                                        <input type="file" name="logo" id="logo" class="form-control">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">علامة مائية</label>
                                        <input type="file" name="watermark" id="watermark" class="form-control">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="control-label mb-10 text-left">مسؤولى الفوترة</label>
                                        <select name="invoicers[]" id="invoicers" multiple class="optional" >
                                            <option value=""></option>
                                            @forelse($users as $user)
                                                <option value="{{$user->id}}" 
                                                @if ($company->invoicers->contains('id',$user->id)) selected @endif
                                                >{{$user->name }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label class="control-label mb-10 text-left">مسؤولى الشركة</label>
                                        <select name="supervisors[]" id="supervisors" multiple class="optional" >
                                            <option value=""></option>
                                            @forelse($users as $user)
                                                <option value="{{$user->id}}" 
                                                    @if ($company->supervisors->contains('id',$user->id)) selected @endif > {{$user->name }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div><br>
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



@stop

@section('addScripts')
    <script>
        $(document).ready(function(){
            $('form').submit(function(e){
                $(this).find('button[type="submit"]').attr('disabled',true);
            });
            
        });
    </script>
@endsection
