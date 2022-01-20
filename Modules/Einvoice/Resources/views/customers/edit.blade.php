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
                        <h6 class="panel-title txt-dark">تعديل عميل</h6>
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
                            <form action="{{url('/einvoice')}}/Customers/{{ $customer->id }}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label>إسم الشركة</label>
                                        <select name="company_id" id="company_id" required class="optional" style="direction: ltr" required>
                                            <option value=""></option>
                                            @foreach ($companies as $company)
                                            <option value="{{ $company->id }}" {{ $customer->customerType->company_id == $company->id ? 'selected' : '' }}>{{ $company->name_ar }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>تصنيف العميل</label>
                                        <select name="customer_type_id" id="customer_type_id" required class="optional" style="direction: ltr">
                                            <option value="{{$customer->customer_type_id}}">{{$customer->customerType->name_ar}}</option>

                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">كود العميل</label>
                                        <input name="code" type="number" class="form-control input-sm" value="{{ $customer->code }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">البريد الإلكترونى</label>
                                        <input name="email" type="email" class="form-control input-sm" value="{{ $customer->email }}" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">نوع العميل</label>
                                        <div class="radio-list">
                                            <div class="radio-inline pl-0">
                                                <span class="radio radio-primary">
                                                    <input type="radio" class="radCustType" name="is_individual" id="is_individual_true" value="1" @if(is_null($customer->is_individual) || $customer->is_individual)checked @endif>
                                                    <label for="is_individual_true">أفراد</label>
                                                </span>
                                            </div>
                                            <div class="radio-inline">
                                                <span class="radio radio-primary">
                                                    <input type="radio" class="radCustType" name="is_individual" id="is_individual_false" value="0" @if((!is_null($customer->is_individual)&&(!$customer->is_individual)))checked @endif>
                                                    <label for="is_individual_false">منشآت</label>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">إسم العميل بالعربية</label>
                                        <input name="name_ar" type="text" class="form-control input-sm" value="{{ $customer->name_ar }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">إسم العميل بالإنجليزية</label>
                                        <input name="name_en" type="text" class="form-control input-sm" value="{{ $customer->name_en }}" required>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">هاتف</label>
                                        <input name="phone_number" type="tel" class="form-control input-sm" value="{{ $customer->phone_number }}" >
                                    </div>
                                </div>
                                <div class="row" id="div_individual_customer" >
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">الإقامة أو الهوية</label>
                                        <input type="text" name="identification_number" id="identification_number" class="form-control input-sm" value="
                                        {{ $customer->is_individual  ? $customer->individualCustomer->identification_number :''}}">
                                    </div>
                                    
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">الوظيفة</label>
                                        <input type="text" name="job_title" id="job_title" class="form-control input-sm" 
                                        value="
                                        {{ $customer->is_individual ? $customer->individualCustomer->job_title : ''}}
                                        ">
                                    </div>
                                    
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">محل العمل</label>
                                        <input type="text" name="work_place" id="work_place" class="form-control input-sm" 
                                        value="
                                        {{ $customer->is_individual ? $customer->individualCustomer->work_place : '' }}
                                        ">
                                    </div>
                                </div>
                                <div class="row hide" id="div_business_customer">
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">سجل تجارى</label>
                                        <input name="cr_number" id="cr_number" type="text" class="form-control input-sm" 
                                        value="  {{ !$customer->is_individual ? $customer->businessCustomer->cr_number : '' }}  " 
                                        required disabled>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">رقم ضريبى</label>
                                        <input name="vat_no" id="vat_no" type="text" class="form-control input-sm" 
                                        value="{{ !$customer->is_individual ? $customer->businessCustomer->vat_no : '' }}"  disabled>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">رقم ضريبى للمجموعة</label>
                                        <input name="group_vat_no" type="text" class="form-control input-sm"
                                        value="{{ !$customer->is_individual ? $customer->businessCustomer->group_vat_no : '' }}" disabled>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">شخص التواصل</label>
                                        <input type="text" name="contact_person_name" id="contact_person_name" class="form-control input-sm" 
                                        value="{{ !$customer->is_individual ? $customer->businessCustomer->contact_person_name : ''}}" disabled>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">الوظيفة</label>
                                        <input type="text" name="contact_person_job" id="contact_person_job" class="form-control input-sm" 
                                        value="{{ !$customer->is_individual ? $customer->businessCustomer->contact_person_job :'' }}" disabled>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">هاتف</label>
                                        <input name="contact_person_phone" type="tel" class="form-control input-sm" 
                                        value="{{ !$customer->is_individual ? $customer->businessCustomer->contact_person_phone : '' }}" disabled>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label class="control-label mb-10 text-left">البريد الإلكترونى</label>
                                        <input name="contact_person_email" type="email" class="form-control input-sm" 
                                        value="{{ !$customer->is_individual ? $customer->businessCustomer->contact_person_email : ''}}" disabled>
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
@stop
    @section('addScripts')
    <script>
        $(document).ready(function(){
            $('form').submit(function(e){
                $(this).find('button[type="submit"]').attr('disabled',true);
            });


            $('input[name="is_individual"]').change(function(){
                const isIndividual = $('input[name="is_individual"]:checked').val();
                if(isIndividual==1){
                    $('div#div_business_customer').slideUp().addClass('hide');
                    $('div#div_business_customer input').attr('disabled',true);
                    $('div#div_individual_customer').removeClass('hide').slideDown();
                    $('div#div_individual_customer input').attr('disabled',false);
                }else{
                    $('div#div_individual_customer').slideUp('slow').addClass();
                    $('div#div_individual_customer input').attr('disabled',true);
                    $('div#div_business_customer').removeClass('hide').slideDown();
                    $('div#div_business_customer input').attr('disabled',false);
                }
            });

            $('input[name="is_individual"]:checked').trigger('change');

            $('select#company_id').change(function(){
                const company   = $(this).val();
                const csrf      = $('meta[name="csrf-token"]').attr('content');
                const blockElm  = $(this).closest('div.form-wrap');
                $('select#customer_type_id').empty();
                if(company){
                    $.ajax({
                        url : sys_base_url+'/einvoice/GetCompanyDetails',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            _token      : csrf,
                            company_id   : company
                        },
                        beforeSend: function() {
                            blockElement(blockElm);
                        },
                        success: function(result){
                            if(result.status){
                                for(idx in result.company.customer_types){
                                    $('select#customer_type_id').append('<option value="'+result.company.customer_types[idx].id+'">'+result.company.customer_types[idx].name_ar+'</option>');
                                }
                            }else{
                                showError('Error',result.message);
                            }
                        },
                        error:function(reqObject,errStatus,errThrown){
                            showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
                        },
                        complete:function(){
                            $(blockElm).unblock();
                        }
                    });
                }
            });
           
        });
    </script>
@endsection