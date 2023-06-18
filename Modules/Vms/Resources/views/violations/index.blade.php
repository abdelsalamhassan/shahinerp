@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    <!-- Form Row -->
    {{-- <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">إضافة مخالفة جديدة</h6>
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
                            <form action="{{url('/vms')}}/TrafficViolations" method="post">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_driver_id')رقم المركبة</label>
                                            <select name="vehicle_id" id="vehicle_id" required class="select2" style="direction: ltr">
                                                @forelse($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif>{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_driver_id')إسم السائق</label>
                                            <select name="driver_id" id="driver_id" class="select2" required>
                                                @forelse($drivers as $driver)
                                                    <option value="{{$driver->id}}" @if($driver->id == old('driver_id')) selected @endif>{{$driver->employee_id.' - '.$driver->employee_name_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_driver_id')نوع المخالفة</label>
                                            <select name="violation_type_id" id="violation_type_id" required class="select2" style="direction: ltr">
                                                @forelse($violationTypes as $violationType)
                                                    <option value="{{$violationType->id}}" @if($violationType->id == old('violation_type_id')) selected @endif>{{ $violationType->violation_type_name_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم المخالفة</label>
                                            <input name="violation_number" id="violation_number" type="text" class="form-control input-sm" value="{{ old('violation_number') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ المخالفة</label>
                                            <input name="violation_date" id="violation_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('violation_date') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">قيمة المخالفة</label>
                                            <input name="violation_value" id="violation_value" type="number" class="form-control input-sm" value="{{ old('violation_value') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_owner_id')حالة السداد</label>
                                            <div class="radio-list">
                                                <div class="radio-inline pl-0">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_paid" id="is_paid_no" value="0" checked>
                                                            <label for="is_paid_no">غير مسددة</label>
                                                        </span>
                                                </div>
                                                <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_paid" id="is_paid_yes" value="1">
                                                            <label for="is_paid_yes">مسددة</label>
                                                        </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_notes')ملاحظات</label>

                                            <textarea name="violation_notes" id="violation_notes" class="form-control" rows="3" style="resize: none;">{{ old('violation_notes') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- /Form Row -->

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">المخالفات المرورية</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#violationsModal" >
                       <span>{{__('vms::vehicle.Add New violation')}}إضافة مخالفه جديده</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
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
                                            <th>رقم المخالفة</th>
                                            <th>نوع المخالفة</th>
                                            <th>رقم المركبة</th>
                                            <th>إسم السائق</th>
                                            <th>تاريخ المخالفة</th>
                                            <th>قيمة المخالفة</th>
                                            <th>حالة السداد</th>
                                            <th>الملاحظات</th>
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($violations as $violation)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$violation->violation_number}}</td>
                                            <td>{{$violation->violationType->violation_type_name_ar}}</td>
                                            <td style="padding: 0 !important;">
                                                {{$violation->vehicle->vehicle_plate_char_ar}}
                                                -
                                                {{$violation->vehicle->vehicle_plate_no_ar}}
                                                <br />
                                                {{$violation->vehicle->vehicle_plate_char_en}}
                                                -
                                                {{$violation->vehicle->vehicle_plate_no_en}}
                                            </td>
                                            <td>{{$violation->driver->employee_id.' - '.$violation->driver->employee_name_ar}}</td>
                                            <td>{{$violation->violation_date}}</td>
                                            <td>{{$violation->violation_value}}</td>
                                            <td>
                                                @if($violation->is_paid)
                                                    <span class="label label-success font-15 bold">مسددة</span>
                                                @else
                                                    <span class="label label-danger font-15 bold">غير مسددة</span>
                                                @endif
                                            </td>
                                            <td>{{$violation->violation_notes}}</td>
                                            <td>{{$violation->user->name}}</td>
                                            <td>{{$violation->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/TrafficViolations/{{$violation->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>

                                                {{-- @if(date('Y-m-d') <= $violation->end_date && !$violation->is_cancelled)
                                                    <a href="{{url('/vms')}}/Authorizations/{{$authorization->id}}/cancel" class="btn_canthel_auth">
                                                        <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-ban"></i>
                                                        </button>
                                                    </a>
                                                @endif --}}
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/TrafficViolations/{{$violation->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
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

    <div class="modal fade" id="violationsModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.Add New violation')}}إضافة مخالفه جديده</h5>
                      </td>
                      <td>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                            <span aria-hidden="true">&times;</span>
                          </button>
                      </td>
                  </tr>
              </table>
            </div>
            <div class="modal-body">
              <form id="violationsForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="vehicleAuthorizationsId" id="vehicleAuthorizationsId" class="form-control" value="0">
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}رقم المركبة</label>
                        <select name="vehicle_id" id="vehicle_id" required class="optional" style="direction: ltr">
                            <option></option>
                            @forelse($vehicles as $vehicle)
                                <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif>{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                            @empty
                            @endforelse
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}إسم السائق</label>
                        <select name="driver_id" id="driver_id" class="optional" required>
                            <option></option>
                            @forelse($drivers as $driver)
                                <option value="{{$driver->id}}" @if($driver->id == old('driver_id')) selected @endif>{{$driver->employee_id.' - '.$driver->employee_name_ar }}</option>
                            @empty
                            @endforelse
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_driver_id')--}}نوع المخالفة</label>
                        <select name="violation_type_id" id="violation_type_id" required class="optional" style="direction: ltr">
                            <option></option>
                            @forelse($violationTypes as $violationType)
                                <option value="{{$violationType->id}}" @if($violationType->id == old('violation_type_id')) selected @endif>{{ $violationType->violation_type_name_ar }}</option>
                            @empty
                            @endforelse
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">رقم المخالفة</label>
                        <input name="violation_number" id="violation_number" type="text" class="form-control input-sm" value="{{ old('violation_number') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">تاريخ المخالفة</label>
                        <input name="violation_date" id="violation_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('violation_date') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">قيمة المخالفة</label>
                        <input name="violation_value" id="violation_value" type="number" class="form-control input-sm" value="{{ old('violation_value') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_owner_id')--}}حالة السداد</label>
                        <div class="radio-list">
                            <div class="radio-inline pl-0">
                                    <span class="radio radio-primary">
                                        <input type="radio" name="is_paid" id="is_paid_no" value="0" checked>
                                        <label for="is_paid_no">غير مسددة</label>
                                    </span>
                            </div>
                            <div class="radio-inline">
                                    <span class="radio radio-primary">
                                        <input type="radio" name="is_paid" id="is_paid_yes" value="1">
                                        <label for="is_paid_yes">مسددة</label>
                                    </span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_notes')--}}ملاحظات</label>

                        <textarea name="violation_notes" id="violation_notes" class="form-control" rows="3" style="resize: none;">{{ old('violation_notes') }}</textarea>
                    </div>       
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="vehicleAuthorizationsSave" type="submit" form="vehicleAuthorizationsForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
@endsection



@section('addScripts')
    <script>
        $(document).ready(function(){

            $('input.txt_date_input').datetimepicker({
                format: 'YYYY-MM-DD'
            });

            $('a.btn_canthel_auth').click(function(e){
                e.preventDefault();
                var href = $(this).attr('href');
                swal({
                    title: "هل تريد حقا إلغاء التفويض ؟",
                    text: "سيتم تحويل حالة التفويض إلى لاغى",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "موافقة",
                    confirmButtonColor: "red",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        window.location.href=href;
                    }else{
                        return false;
                    }
                });
            });

            $('button.frm_del_vClassification_submit').click(function(){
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
