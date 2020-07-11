@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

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
                        <h6 class="panel-title txt-dark">{{__('vms::كروت الصيانة')}}</h6>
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
                            <form action="{{url('/vms')}}/JobOrders" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.plate_number')}}</label>
                                            <select name="vehicle_id" id="vehicle_id" required class="select2" style="direction: ltr">
                                                @forelse($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif>{{$vehicle->plate_number}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.driver_name')}}</label>
                                            <select name="driver_id" id="driver_id" required class="select2" style="direction: ltr">
                                                @forelse($drivers as $driver)
                                                    <option value="{{$driver->id}}" @if($driver->id == old('driver_id')) selected @endif>{{ $driver->employee_name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.vjob_km_read')}}</label>
                                            <input name="km_reading" id="km_reading" type="number" min="1" class="form-control input-sm" value="@if(old('km_reading')){{ old('km_reading') }}@else{{'1'}}@endif" >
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
                                    {{--<div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>

                                            <textarea name="job_order_notes" id="job_order_notes" class="form-control" rows="3" style="resize: none;">{{ old('card_notes') }}</textarea>
                                        </div>
                                    </div>--}}
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim"><span>{{__('vms::vehicle.add')}}</span> <i class="fa fa-plus"></i> </button>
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.invoices')}}</h6>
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
                                            <th>{{__('vms::vehicle.vjob_number')}}</th>
                                            <th>{{__('vms::vehicle.plate_number')}}</th>
                                            <th>{{__('vms::vehicle.vjob_km_read')}}</th>
                                            <th>{{__('vms::vehicle.driver_name')}}</th>
                                            <th>{{__('vms::vehicle.vjob_date')}}</th>
                                            <th>{{__('vms::vehicle.vjob_status')}}</th>
                                            {{--<th>{{__('vms::vehicle.notes')}}</th>--}}
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($cards as $card)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$card->job_order_number }} </td>
                                            <td>{{$card->vehicle->plate_number}}</td>
                                            <td>{{$card->km_reading}}</td>
                                            <td>{{$card->driver->employee_name}}</td>
                                            <td>{{$card->job_order_date}}</td>
                                            <td>
                                                @if($card->is_closed)
                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.vjob_closed')}}</span>
                                                    @else
                                                    <span class="label label-success font-15 bold">{{__('vms::vehicle.vjob_open')}}</span>
                                                @endif
                                            </td>
                                            {{--<td>{{$card->card_notes}}</td>--}}
                                            <td>{{$card->user->name}}</td>
                                            <td>{{$card->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/JobOrders/{{$card->id}}" target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-folder-open"></i>
                                                    </button>
                                                </a>
                                                <a href="{{url('/vms')}}/JobOrders/{{$card->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <a href="{{url('/vms')}}/JobOrders/{{$card->id}}/download" target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-download"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/JobOrders/{{$card->id}}">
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
                    title: "{{__('vms::vehicle.delete_permission')}}",
                    text: "{{__('vms::vehicle.delete_permission_query')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.agree')}}',
                    confirmButtonColor: "red",
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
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
                    title: '{{__('vms::vehicle.delete_query')}}',
                    text: '{{__('vms::vehicle.delete_body')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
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
