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
                        <h6 class="panel-title txt-dark">{{ trans('production::production.adding_new_retrieve')}}</h6>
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
                            @include('production::retrieves.add')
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
                        <label class="panel-title txt-dark">{{__('production::production.all_retrieves')}}</label>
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
                                        <th>{{__('production::production.job_name')}}</th>
                                        <th>{{__('production::production.customer_name')}}</th>
                                        <th>{{__('production::production.vehicle_plate')}}</th>
                                        <th>{{__('production::production.driver_name')}}</th>
                                        <th>{{__('production::production.return_number')}}</th>
                                        <th>{{__('production::production.return_date')}}</th>
                                        <th>{{__('production::production.departure_km')}}</th>
                                        <th>{{__('production::production.arrival_km')}}</th>
                                        <th>{{__('production::production.departure_date')}}</th>
                                        <th>{{__('production::production.arrival_date')}}</th>

                                        <th>{{__('production::production.status')}}</th>
                                        <th>{{__('production::production.return_reason')}}</th>
                                        <th>{{__('production::production.notes')}}</th>
                                        <th>{{__('production::production.created_by')}}</th>
                                        <th>{{__('production::production.created_at')}}</th>
                                        <th>{{__('production::production.expected_weight')}}</th>
                                        <th>{{__('production::production.actual_weight')}}</th>
                                        <th>{{__('production::production.options')}}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($retrieves as $retrieve)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$retrieve->job->contract->Name}}- </td>
                                            <td>{{$retrieve->job->contract->customer->Name}}</td>
                                            <td>{{$retrieve->vehicle?$retrieve->vehicle->plate_number:$retrieve->vehicle_name}}</td>
                                            <td>{{$retrieve->driver?$retrieve->driver->employee_name:$retrieve->driver_name}}</td>
                                            <td>{{$retrieve->return_number}}</td>
                                            <td>{{$retrieve->return_date}}</td>
                                            <td>{{$retrieve->departure_km}}</td>
                                            <td>{{$retrieve->arrival_km}}</td>
                                            <td>{{$retrieve->departure_date}}</td>
                                            <td>{{$retrieve->arrival_date}}</td>
                                            <td>
                                            @if(!$retrieve->saved_at)
                                                <span class="label label-success">
                                                    <i>{{__('production::production.opened')}}</i>
                                                </span>
                                            @else
                                                <span class="label label-danger">
                                                    <i>{{__('production::production.closed')}}</i>
                                                </span>
                                            @endif
                                            </td>
                                            <td><i class="fa fa-lg fa-info-circle text-danger" data-toggle="tooltip" data-trigger="click" data-placement="top" title="" data-original-title="{{$retrieve->return_reason}}"></i></td>
                                            <td><i class="fa fa-lg fa-info-circle text-warning" data-toggle="tooltip" data-trigger="click" data-placement="top" title="" data-original-title="{{$retrieve->notes}}"></i></td>
                                            <td>{{$retrieve->user->name}}</td>
                                            <td>{{$retrieve->created_at}}</td>
                                            <td>{{$retrieve->expected_weight}}</td>
                                            <td>{{$retrieve->weight_on_load-$retrieve->weight_no_load}}</td>
                                            <td>
                                                <a href="{{route('piecesRetrieves.index',$retrieve->id)}}">
                                                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-folder-open"></i>
                                                    </button>
                                                </a>
                                                @if(!$retrieve->saved_at)
                                                <a href="{{route('retrieves.edit',$retrieve->id)}}">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vtype" method="post" action="{{route('retrieves.delete',$retrieve->id)}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                                @else
                                                        <button class="btn btn-success btn-icon-anim btn-square btn-xsm" disabled>
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit" disabled>
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                @endif

                                                <a href="{{route('retrieves.download',$retrieve->id)}}" class="btn btn-primary btn-icon-anim btn-square btn-xsm" >
                                                    <i class="fa fa-download"></i>
                                                </a>


                                                <a href="{{route('print',$retrieve->id)}}">
                                                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-print"></i>
                                                    </button>
                                                </a>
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
            $('button.frm_del_vtype_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "{{__('production::production.delete_element')}}",
                    text: "{{__('production::production.remove_element_completely')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('production::production.remove_element')}}",
                    cancelButtonText: "{{__('production::production.cancel')}}",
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

        $(document).ready(function () {
            $("input[name=content_type]").change(function(){

                if($("#company1").is(':checked')){
                    $("#company_select1").show();
                    $("#customer_input_text1").hide();
                    $("#company_select2").show();
                    $("#customer_input_text2").hide()
                    $("#customer_input_text3").hide();
                }
                else if($("#customer1").is(':checked')){
                    $("#customer_input_text1").show();
                    $("#company_select1").hide();
                    $("#customer_input_text2").show();
                    $("#customer_input_text3").show();
                    $("#company_select2").hide();
                }
            });

            // $('#diff_load_NoLoad').val('');
            $(".diff_load").on("keyup", function () {
                let weight_on_load = parseInt($('#weight_on_load').val()) ;
                let weight_no_load = parseInt($('#weight_no_load').val()) ;
                if( !isNaN(weight_on_load) && !isNaN(weight_no_load))
                {
                    $('#diff_load_NoLoad').val  ( weight_on_load - weight_no_load);
                }
            });
        });

    </script>
@endsection
