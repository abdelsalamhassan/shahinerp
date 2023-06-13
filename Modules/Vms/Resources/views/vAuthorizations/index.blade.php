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
                        <h6 class="panel-title txt-dark">إضافة تفويض جديد</h6>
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
                            <form action="{{url('/vms')}}/Authorizations" method="post">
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
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}</label>
                                            <select name="driver_id" id="driver_id" class="select2" required>
                                                @forelse($drivers as $driver)
                                                    <option value="{{$driver->id}}" @if($driver->id == old('driver_id')) selected @endif>{{$driver->employee_id.' - '.$driver->employee_name_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ البدء</label>
                                            <input name="start_date"  id="start_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('start_date') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ الإنتهاء</label>
                                            <input name="end_date" id="end_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('end_date') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_owner_id')نوع التفويض</label>
                                            <div class="radio-list">
                                                <div class="radio-inline pl-0">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_international" id="auth_type_int" value="0" checked>
                                                            <label for="auth_type_int">محلى</label>
                                                        </span>
                                                </div>
                                                <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_international" id="auth_type_loc" value="1">
                                                            <label for="auth_type_loc">دولى</label>
                                                        </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_notes')ملاحظات</label>

                                            <textarea name="notes" class="form-control" rows="3" style="resize: none;">{{ old('notes') }}</textarea>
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
                        <h6 class="panel-title txt-dark">التفاويض على المركبات</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#vehicleAuthorizationsModal" >
                       <span>{{__('vms::vehicle.Add New Authorizations')}}إضافة تفويض جديد</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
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
                                            <th>رقم المركبة</th>
                                            <th>إسم السائق</th>
                                            <th>تاريخ البداية</th>
                                            <th>تاريخ الإنتهاء</th>
                                            <th>نوع التفويض</th>
                                            <th>حالة التفويض</th>
                                            <th>الملاحظات</th>
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($authorizations as $authorization)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td style="padding: 0 !important;">
                                                @if($authorization->vehicle)
                                                {{$authorization->vehicle->vehicle_plate_char_ar}}
                                                 -
                                                {{$authorization->vehicle->vehicle_plate_no_ar}}
                                                <br />
                                                {{$authorization->vehicle->vehicle_plate_char_en}}
                                                 -
                                                {{$authorization->vehicle->vehicle_plate_no_en}}
                                                @endif
                                            </td>
                                            <td>{{$authorization->driver->employee_id.' - '.$authorization->driver->employee_name_ar}}</td>
                                            <td>{{$authorization->start_date}}</td>
                                            <td>{{$authorization->end_date}}</td>
                                            <td>
                                                @if($authorization->is_international)
                                                    <span class="label label-success font-15 bold">دولى</span>
                                                @else
                                                    <span class="label label-success font-15 bold">محلى</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($authorization->is_cancelled)
                                                    <span class="label label-danger font-15 bold">لاغى</span>
                                                @elseif(date('Y-m-d') >= $authorization->start_date && date('Y-m-d') <= $authorization->end_date)
                                                    <span class="label label-success font-15 bold">فعال</span>
                                                @elseif(date('Y-m-d') > $authorization->end_date)
                                                    <span class="label label-default font-15 bold">منتهى</span>
                                                @else
                                                    <span class="label label-warning font-15 bold">غير معرف</span>
                                                @endif
                                            </td>
                                            <td>{{$authorization->notes}}</td>
                                            <td>{{$authorization->user->name}}</td>
                                            <td>{{$authorization->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/Authorizations/{{$authorization->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>

                                                @if(date('Y-m-d') <= $authorization->end_date && !$authorization->is_cancelled)
                                                    <a href="{{url('/vms')}}/Authorizations/{{$authorization->id}}/cancel" class="btn_canthel_auth">
                                                        <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-ban"></i>
                                                        </button>
                                                    </a>
                                                @endif
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/Authorizations/{{$authorization->id}}">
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

    <div class="modal fade" id="vehicleAuthorizationsModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.Add Vehicle Attachment Type')}}</h5>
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
              <form id="vehicleAuthorizationsForm" method="POST" role="form">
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
                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}</label>
                    <select name="driver_id" id="driver_id" class="optional" required>
                        <option></option>
                        @forelse($drivers as $driver)
                            <option value="{{$driver->id}}" @if($driver->id == old('driver_id')) selected @endif>{{$driver->employee_id.' - '.$driver->employee_name_ar }}</option>
                        @empty
                        @endforelse
                    </select>
                 </div>
                 <div class="form-group">
                    <label class="control-label mb-10 text-left">تاريخ البدء</label>
                    <input name="start_date"  id="start_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('start_date') }}" required>
                </div>
                <div class="form-group">
                    <label class="control-label mb-10 text-left">تاريخ الإنتهاء</label>
                    <input name="end_date" id="end_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('end_date') }}" required>
                </div>
                <div class="form-group">
                    <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_owner_id')--}}نوع التفويض</label>
                    <div class="radio-list">
                        <div class="radio-inline pl-0">
                                <span class="radio radio-primary">
                                    <input type="radio" name="is_international" id="auth_type_int" value="0" checked>
                                    <label for="auth_type_int">محلى</label>
                                </span>
                        </div>
                        <div class="radio-inline">
                                <span class="radio radio-primary">
                                    <input type="radio" name="is_international" id="auth_type_loc" value="1">
                                    <label for="auth_type_loc">دولى</label>
                                </span>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_notes')--}}ملاحظات</label>
                    <textarea name="notes" class="form-control" rows="3" style="resize: none;">{{ old('notes') }}</textarea>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="vehicleAttachmentTypesSave" type="submit" form="vehicleAttachmentTypesForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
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
