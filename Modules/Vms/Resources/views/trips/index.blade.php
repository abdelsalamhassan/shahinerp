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
                        <h6 class="panel-title txt-dark">مسار الرحلة</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">
                        <div class="form-wrap">
                            <form action="{{url('/vms')}}/trips" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left" for="trip_date"> تاريخ الرحلة </label>
                                    <input name="trip_date" id="trip_date" type="date" class="form-control input-sm" value="{{ old('trip_date') }}" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left" for="end_location"> رقم السيارة   </label>
                                    <select name="vehicle_id" id="vehicle_id" class="select2 form-control optional" required>
                                        <option value=""></option>
                                        @forelse($vehicles as $vehicle)
                                            <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif>
                                              ( {{$vehicle->vehicle_plate_no_ar }}  {{$vehicle->vehicle_plate_no_en }}    --
                                                {{$vehicle->vehicle_plate_char_ar }}  {{$vehicle->vehicle_plate_char_en }} )
                                                {{$vehicle->vehicleType->vehicle_type_ar }}
                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left" for="end_location">  السائق   </label>
                                    <select name="vehicle_driver_id" id="vehicle_driver_id" class="select2 form-control optional" required>
                                        <option value=""></option>
                                        @forelse($vehicleDrivers as $vehicleDriver)
                                            <option value="{{$vehicleDriver->id}}" @if($vehicleDriver->id == old('vehicle_driver_id')) selected @endif>
                                                {{$vehicleDriver->employee_name_ar }}--{{$vehicleDriver->employee_id }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left" for="total_weight">  الوزن الكلى بالطن</label>
                                    <input name="total_weight" id="total_weight" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ old('total_weight') }}" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left" for="route_id"> مسار الرحلة</label>
                                    <select name="route_id" id="route_id" class="select2 form-control optional" required>
                                        <option value=""></option>
                                        @forelse($tripRoutes as $tripRoute)
                                            <option value="{{$tripRoute->id}}" @if($tripRoute->id == old('route_id')) selected @endif>
                                                {{$tripRoute->startLocation->location_name_ar }} -- {{$tripRoute->endLocation->location_name_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>

                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left" for="notes"> الملاحظات </label>
                                    <input name="notes" id="notice" type="text" class="form-control input-sm" value="{{ old('notes') }}">
                                </div>

                                <div class="form-group  pt-25 col-md-2">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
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
                        <h6 class="panel-title txt-dark"> الرحلات</h6>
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
                                            <th>تاريخ الرحلة</th>
                                            <th>إسم السائق</th>
                                            <th>رقم السيارة</th>
                                            <th>الوزن الكلى</th>
                                            <th>التكلفة الكلية</th>
                                             <th>مسار الرحلة</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>

                                            <th>{{__('vms::vehicle.notes')}}
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($trips as $trip)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $trip->trip_date }}</td>
                                            <td>{{$trip->vehicleDriver->employee_id }}--{{$trip->vehicleDriver->employee_name_ar}}</td>
                                            <td>{{$trip->vehicle->vehicle_plate_char_ar}}--{{ $trip->vehicle->vehicle_plate_no_ar}}</td>
                                            <td>{{$trip->total_weight }}</td>
                                            <td>{{$trip->total_cost}}</td>
                                            <td>{{$trip->route->startLocation->location_name_ar}} -- {{$trip->route->endLocation->location_name_ar}} </td>
                                            <td>{{$trip->user->name}}</td>

                                            <td>{{$trip->notes }}</td>

                                            <td>
                                                <a href="{{url('/vms')}}/trips/{{$trip->id}}"
                                                    target="_blank">
                                                     <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                         <i class="fa fa-folder-open"></i>
                                                     </button>
                                                 </a>
                                                 @if($trip->saved_by)
                                                 <a href="{{url('/vms')}}/trips/print/{{$trip->id}}">

                                                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm ">
                                                        <i class="fa icon-printer"></i>
                                                    </button>
                                                </a>
                                                    @if(Auth::user()->groups()->where('group_name','System Administrator')->count() || !$trip->attachment)
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadTripAttachment('{{$trip->id}}')">
                                                        <i class="fa fa-upload"></i>
                                                    </button>
                                                    @endif
                                                    @if($trip->attachment)
                                                        <a href="{{url('/vms')}}/trips/{{$trip->id}}/download">
                                                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                                <i class="fa fa-download"></i>
                                                            </button>
                                                        </a>
                                                    @endif
                                                @endif
                                                @if (!$trip->saved_by)
                                                <a href="{{url('/vms')}}/trips/{{$trip->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>


                                                    <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/trips/{{$trip->id}}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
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
    @stop
    <div id="trip_attachment_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title"> مرفق الرحلة </h5>
                </div>
                <div class="modal-body">
                    <form id="add_trip_attachment" method="post" action="" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>
                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                <div class="form-control" data-trigger="fileinput">
                                    <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                    <span class="fileinput-filename"></span>
                                </div>
                                <span class="input-group-addon fileupload btn btn-default btn-anim btn-file">
                                    <i class="fa fa-upload"></i>
                                    <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span>
                                    <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                    <input type="file" name="attachment" id="add_trip_attachment" />
                                </span>
                                <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                                    <i class="fa fa-trash"></i>
                                    <span class="btn-text">{{__('vms::vehicle.delete')}}</span>
                                </a>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-icon-anim">إضافة المرفق</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @section('addScripts')
        <script>
            $(document).ready(function(){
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
            function uploadTripAttachment(trip_id) {
            action_url = sys_base_url+'/vms/trips/'+trip_id+'/upload';
            $('form#add_trip_attachment').attr('action',action_url);
            $('div#trip_attachment_modal').modal();
        }
        </script>
    @endsection
