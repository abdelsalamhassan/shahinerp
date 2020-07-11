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
                        <h6 class="panel-title txt-dark">تعديل بيانات مخالفة</h6>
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
                            <form action="{{url('/vms')}}/TrafficViolations/{{$trafficViolation->id}}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}رقم المركبة</label>
                                            <select name="vehicle_id" id="vehicle_id" required class="select2" style="direction: ltr">
                                                @forelse($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}" @if($vehicle->id == $trafficViolation->vehicle_id) selected @endif>{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}إسم السائق</label>
                                            <select name="driver_id" id="driver_id" class="select2" required>
                                                @forelse($drivers as $driver)
                                                    <option value="{{$driver->id}}" @if($driver->id == $trafficViolation->driver_id) selected @endif>{{$driver->employee_id.' - '.$driver->employee_name_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}نوع المخالفة</label>
                                            <select name="violation_type_id" id="violation_type_id" required class="select2" style="direction: ltr">
                                                @forelse($violationTypes as $violationType)
                                                    <option value="{{$violationType->id}}" @if($violationType->id == $trafficViolation->violation_type_id) selected @endif>{{ $violationType->violation_type_name_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم المخالفة</label>
                                            <input name="violation_number" id="violation_number" type="text" class="form-control input-sm" value="{{ $trafficViolation->violation_number }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ المخالفة</label>
                                            <input name="violation_date" id="violation_date" type="text" class="form-control input-sm txt_date_input" value="{{ $trafficViolation->violation_date }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">قيمة المخالفة</label>
                                            <input name="violation_value" id="violation_value" type="number" class="form-control input-sm" value="{{ $trafficViolation->violation_value }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_owner_id')--}}حالة السداد</label>
                                            <div class="radio-list">
                                                <div class="radio-inline pl-0">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_paid" id="is_paid_no" value="0" @if(!$violationType->is_paid) checked @endif>
                                                            <label for="is_paid_no">غير مسددة</label>
                                                        </span>
                                                </div>
                                                <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_paid" id="is_paid_yes" value="1" @if($violationType->is_paid) checked @endif>
                                                            <label for="is_paid_yes">مسددة</label>
                                                        </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_notes')--}}ملاحظات</label>

                                            <textarea name="violation_notes" id="violation_notes" class="form-control" rows="3" style="resize: none;">{{ $trafficViolation->violation_notes }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">حفظ</button>
                                    <a href="{{url('/vms')}}/TrafficViolations" class="btn btn-default ml-10 btn-icon-anim">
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

            $('input.txt_date_input').datetimepicker({
                format: 'YYYY-MM-DD'
            });

        });
    </script>
@endsection
