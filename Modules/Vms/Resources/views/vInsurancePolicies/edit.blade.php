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
                        <h6 class="panel-title txt-dark">تعديل حالة مركبة</h6>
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
                            <form action="{{url('/vms')}}/VehicleInsurancePolicies/{{ $vehicleInsurancePolicy->id }}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">شركة التأمين</label>
                                    <select name="insurance_company_id" id="insurance_company_id" class="select2" required>
                                        @forelse($insuranceCompanies as $insuranceCompany)
                                            <option value="{{$insuranceCompany->id}}" @if($insuranceCompany->id == $vehicleInsurancePolicy->insurance_company_id) selected @endif>{{$insuranceCompany->vehicle_insurance_company_ar.' - '.$insuranceCompany->vehicle_insurance_company_en }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">رقم البوليصة</label>
                                    <input name="policy_number" type="text" class="form-control input-sm" value="{{ $vehicleInsurancePolicy->policy_number }}" required>
                                </div>

                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">مدة الفعالية</label>
                                    <div class="input-group input-daterange">
                                        <div class="input-group-addon">من</div>
                                        <input type="text" name="start_date" id="start_date" class="form-control" value="{{ $vehicleInsurancePolicy->start_date }}" required>
                                        <div class="input-group-addon">إلى</div>
                                        <input name="expiry_date" id="expiry_date" type="text" class="form-control" value="{{ $vehicleInsurancePolicy->expiry_date }}" required>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">حفظ</button>
                                    <a href="{{url('/vms')}}/VehicleInsurancePolicies" class="btn btn-default ml-10 btn-icon-anim">
                                        إلغاء
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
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


            $('input#start_date').trigger('dp.change');
            $('input#expiry_date').trigger('dp.change');
        });
    </script>
@endsection
