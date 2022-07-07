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
                        <h6 class="panel-title txt-dark">Insert New Retrieve</h6>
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

                            <form action="{{route('retrieves.update',$retrieve->id)}}" method="post">
                                @csrf
                                @method('put')
                                <div class="form-group col-md-4">

                                    <label class="control-label mb-10 text-left">{{__('Select Job اختر المشروع')}}</label>
                                    <select name="job_id" id="job_id" class="select2" required>
                                        @forelse($jobs as $job)

                                            <option value="{{$job->id}}"

                                                    @if($job->id == $retrieve->job_id)

                                                    selected
                                                    @endif>

                                                {{ $job->contract->Name }}

                                                @if($job->contract && $job->contract->customer)

                                                    - {{$job->contract->customer->Name}}
                                                @endif
                                            </option>
                                        @empty
                                        @endforelse
                                    </select>

                                    <br><br><br><br>

                                    <label class="control-label mb-10 text-left">{{__('Select Vehicle  اختر المركبة')}}</label>
                                    <select name="vehicle_id" id="vehicle_id" class="select2" required>

                                        @forelse($vehicles as $vehicle)

                                            <option value="{{$vehicle->id}}"

                                                    @if($vehicle->id == $retrieve->vehicle_id)

                                                    selected
                                                    @endif>

                                                {{ $vehicle->plate_number }}

                                            </option>
                                        @empty
                                        @endforelse
                                    </select>

                                    <br><br><br><br>

                                    <label class="control-label mb-10 text-left">{{__('Select Driver  اختر السائق')}}</label>
                                    <select name="driver_id" id="driver_id" class="select2" required>

                                        @forelse($vehicle_drivers as $vehicle_driver)

                                            <option value="{{$vehicle_driver->id}}"

                                                    @if($vehicle_driver->id == $retrieve->driver_id)

                                                    selected
                                                    @endif>

                                                {{ $vehicle_driver->employee_name}}

                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>

                                <div class="form-group col-md-2">

                                    <label class="control-label mb-10 text-left">{{__('Return Note Number')}}</label>
                                    <input type="text" name="return_number" class="form-control"  value={{$retrieve->return_number}}>
                                    <br>

                                    <label class="control-label mb-10 text-left">{{__('Return Date')}}</label>
                                    <input type="date" name="return_date" class="form-control"  value={{$retrieve->return_date}}>
                                    <br>

                                    <label class="control-label mb-10 text-left">{{__('Departure_date')}}</label>
                                    <input type="datetime-local" name="departure_date" class="form-control"  value={{$retrieve->departure_date}}>
                                    <br>

                                    <label class="control-label mb-10 text-left">{{__('Arrival_date')}}</label>
                                    <input type="datetime-local" name="arrival_date" class="form-control"  value={{$retrieve->arrival_date}}>
                                    <br>


                                    <label class="control-label mb-10 text-left">{{__('Departure_km')}}</label>
                                    <input type="text" name="departure_km" class="form-control"  value={{$retrieve->departure_km}}>
                                    <br>

                                    <label class="control-label mb-10 text-left">{{__('Arrival_km')}}</label>
                                    <input type="text" name="arrival_km" class="form-control"  value={{$retrieve->arrival_km}}>

                                </div>

                                <div class="form-group col-md-2">

                                    <label class="control-label mb-10 text-left">{{__('Weight_no_load')}}</label>
                                    <input type="text" name="weight_no_load" class="form-control"  value={{$retrieve->weight_no_load}}>
                                    <br>

                                    <label class="control-label mb-10 text-left">{{__('Weight_on_load')}}</label>
                                    <input type="text" name="weight_on_load" class="form-control"  value={{$retrieve->weight_on_load}}>
                                    <br>

                                    <label class="control-label mb-10 text-left">{{__('Return Reason')}}</label>
                                    <input type="text" name="return_reason" class="form-control"  value={{$retrieve->return_reason}}>
                                    <br>

                                    <label class="control-label mb-10 text-left">{{__('Vehicle Name اسم المركبه المغتربه')}}</label>
                                    <input type="text" name="vehicle_name" value="{{$retrieve->vehicle_name}}" class="form-control"  placeholder="Enter your Vehicle Name Here!">
                                    <br>

                                    <label class="control-label mb-10 text-left">{{__('Driver Name اسم السائق المغترب')}}</label>
                                    <input type="text" name="driver_name" value="{{$retrieve->driver_name}}" class="form-control"  placeholder="Enter your Driver Name Here!">

                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-icon-anim mt-30"><span>Update Retrieve</span><i class="fa fa-floppy-o"></i></button>
                                    <a href="{{route('retrieves.index')}}" class="btn btn-default btn-icon-anim mt-30">
                                        <span>Cancel</span>
                                        <i class="fa fa-ban"></i>
                                    </a>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection