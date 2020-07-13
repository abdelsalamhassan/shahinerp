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
                        <h6 class="panel-title txt-dark">إضافة حالة مركبة</h6>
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
                            <form action="{{url('/vms')}}/VehicleInsurancePolicies" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">شركة التأمين</label>
                                    <select name="insurance_company_id" id="insurance_company_id" class="select2" required>
                                        @forelse($insuranceCompanies as $insuranceCompany)
                                            <option value="{{$insuranceCompany->id}}" @if($insuranceCompany->id == old('insurance_company_id')) selected @endif>{{$insuranceCompany->vehicle_insurance_company_ar.' - '.$insuranceCompany->vehicle_insurance_company_en }}</option>
                                            @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">رقم البوليصة</label>
                                    <input name="policy_number" type="text" class="form-control input-sm" value="{{ old('policy_number') }}" required>
                                </div>

                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">مدة الفعالية</label>
                                    <div class="input-group input-daterange">
                                        <div class="input-group-addon">من</div>
                                        <input type="text" name="start_date" id="start_date" class="form-control" value="{{ old('start_date') }}" required>
                                        <div class="input-group-addon">إلى</div>
                                        <input name="expiry_date" id="expiry_date" type="text" class="form-control" value="{{ old('expiry_date') }}" required>
                                    </div>
                                </div>
                                {{--<div class="form-group">
                                    <label class="control-label mb-10 text-left">تاريخ البدء</label>
                                    <input name="start_date" id="start_date" type="text" class="form-control input-sm" value="{{ old('start_date') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">تاريخ الإنتهاء</label>
                                    <input name="expiry_date" id="expiry_date" type="text" class="form-control input-sm" value="{{ old('expiry_date') }}" required>
                                </div>--}}
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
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
                        <h6 class="panel-title txt-dark">حالات المركبات</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>شركة التأمين</th>
                                            <th>رقم البوليصة</th>
                                            <th>تاريخ البدء</th>
                                            <th>تاريخ الإنتهاء</th>
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($insurancePolicies as $insurancePolicy)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$insurancePolicy->insuranceCompany->vehicle_insurance_company_en}}</td>
                                            <td>{{$insurancePolicy->policy_number}}</td>
                                            <td>{{$insurancePolicy->start_date}}</td>
                                            <td>{{$insurancePolicy->expiry_date}}</td>
                                            <td>{{$insurancePolicy->user->name}}</td>
                                            <td>{{$insurancePolicy->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/VehicleInsurancePolicies/{{$insurancePolicy->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vtype" method="post" action="{{url('/vms')}}/VehicleInsurancePolicies/{{$insurancePolicy->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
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
            $('input#start_date').datetimepicker({
                format: 'YYYY-MM-DD'
            });
            $('input#expiry_date').datetimepicker({
                format: 'YYYY-MM-DD',
                useCurrent: false //Important! See issue #1075
            });
            $("input#start_date").on("dp.change", function (e) {
                $('input#expiry_date').data("DateTimePicker").minDate(e.date);
            });
            $("input#expiry_date").on("dp.change", function (e) {
                $('input#start_date').data("DateTimePicker").maxDate(e.date);
            });
            $('button.frm_del_vtype_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "هل تريد حقا حذف العنصر ؟",
                    text: "سيتم حذف العنصر نهائيا من النظام",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "حذف العنصر",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });
        });
    </script>
@endsection
