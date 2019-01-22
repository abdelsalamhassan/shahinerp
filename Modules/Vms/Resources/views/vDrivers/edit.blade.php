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
                        <h6 class="panel-title txt-dark">تعديل بيانات سائق مركبة</h6>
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
                            <form action="/vms/VehicleDrivers/{{$vehicleDriver->id}}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">الرقم الوظيفى</label>
                                    <input name="employee_id" type="text" class="form-control input-sm" value="{{ $vehicleDriver->employee_id }}" required maxlength="10">
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">إسم السائق - عربى</label>
                                    <input name="employee_name_ar" type="text" class="form-control input-sm" value="{{ $vehicleDriver->employee_name_ar }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">إسم السائق - إنجليزي</label>
                                    <input name="employee_name_en" type="text" class="form-control input-sm" value="{{ $vehicleDriver->employee_name_en }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">رقم الهوية - الإقامة</label>
                                    <input name="employee_identity" type="text" class="form-control input-sm" value="{{ $vehicleDriver->employee_identity }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">رقم الجوال</label>
                                    <input name="employee_mobile_number" type="text" class="form-control input-sm" value="{{ $vehicleDriver->employee_mobile_number }}" required maxlength="10">
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">حفظ</button>
                                    <a href="/vms/VehicleDrivers" class="btn btn-default ml-10 btn-icon-anim">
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
