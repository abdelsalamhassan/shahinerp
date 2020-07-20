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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.edit_invoice_elements')}}</h6>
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
                            <form action="{{url('/vms')}}/JobOrders/{{$card->id}}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.plate_number')}}</label>
                                            <select name="vehicle_id" id="vehicle_id" required class="select2" style="direction: ltr">
                                                @forelse($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}" @if($vehicle->id == $card->vehicle_id) selected @endif>{{$vehicle->plate_number}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.driver_name')}}</label>
                                            <select name="driver_id" id="driver_id" required class="select2" style="direction: ltr">
                                                @forelse($drivers as $driver)
                                                    <option value="{{$driver->id}}" @if($driver->id == $card->driver_id) selected @endif>{{ $driver->employee_name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.vjob_km_read')}}</label>
                                            <input name="km_reading" id="km_reading" type="number" min="1" class="form-control input-sm" value="@if(old('km_reading')){{ old('km_reading') }}@else{{$card->km_reading}}@endif" >
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>
                                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                                <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                    <input type="file" name="job_order_attachment" id="job_order_attachment" />
                                                </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>

                                            <textarea name="job_order_notes" id="job_order_notes" class="form-control" rows="3" style="resize: none;">{{ $card->card_notes }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.save')}}</button>
                                    <a href="{{url('/vms')}}/JobOrders" class="btn btn-default ml-10 btn-icon-anim">
                                        {{__('vms::vehicle.cancel')}}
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
