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
                            <form action="{{url('/vms')}}/trips/{{$trip->id}}" method="post" enctype="multipart/form-data">
                                @csrf 
                                @method('PUT')
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left" for="trip_date"> تاريخ الرحلة </label>
                                    <input name="trip_date" id="trip_date" type="date" class="form-control input-sm" value="{{ $trip->trip_date }}" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left" for="end_location"> رقم السيارة   </label>
                                    <select name="vehicle_id" id="vehicle_id" class="select2 form-control optional" >
                                        <option value=""></option>
                                        @forelse($vehicles as $vehicle)
                                            <option value="{{$vehicle->id}}" @if($vehicle->id == $trip->vehicle_id) selected @endif>
                                              ( {{$vehicle->vehicle_plate_char_ar }} -- {{$vehicle->vehicle_plate_char_en }}  )
                                              ( {{$vehicle->vehicle_plate_no_ar }} -- {{$vehicle->vehicle_plate_no_en }} )  
                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left" for="end_location">  السائق   </label>
                                    <select name="vehicle_driver_id" id="vehicle_driver_id" class="select2 form-control optional" >
                                        <option value=""></option> 
                                        @forelse($vehicleDrivers as $vehicleDriver)
                                            <option value="{{$vehicleDriver->id}}" @if($vehicleDriver->id == $trip->vehicle_driver_id) selected @endif>
                                                {{$vehicleDriver->employee_name_ar }}--{{$vehicleDriver->employee_id }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left" for="total_weight">  الوزن الكلى بالطن</label>
                                    <input name="total_weight" id="total_weight" type="number" class="form-control input-sm" value="{{ $trip->total_weight }}" >
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left" for="route_id"> مسار الرحلة</label>
                                    <select name="route_id" id="route_id" class="select2 form-control optional" >
                                        <option value=""></option>
                                        @forelse($tripRoutes as $tripRoute)
                                            <option value="{{$tripRoute->id}}" @if($tripRoute->id == $trip->route_id ) selected @endif>
                                                {{$tripRoute->startLocation->location_name_ar }} -- {{$tripRoute->endLocation->location_name_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>  
                             
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left" for="notes"> الملاحظات </label>
                                    <input name="notes" id="notice" type="text" class="form-control input-sm" value="{{ $trip->notes }}">
                                </div>
                                {{-- <div class="form-group col-md-4">
                                    <label class="control-label mb-10ext-right">    {{__('maintenance::maintenance.choose')}}</label>
                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                        <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">    {{__('maintenance::maintenance.choose')}} </span>
                                            <input type="file" name="attachment" value="{{$trip->attachment}}" >
                                        </span> <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">     {{__('maintenance::maintenance.remove')}}</span></a>
                                    </div>
                                </div> --}}
                                <div class="form-group  pt-30 col-md-2">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">edit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  
    @stop

