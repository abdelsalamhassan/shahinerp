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
                        <h6 class="panel-title txt-dark">Adding New Retrieve</h6>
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
                        <h6 class="panel-title txt-dark">All Retrieves</h6>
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
                                        <th>Retrieve File Name</th>

                                        <th>Job Name</th>
                                        <th>Customer Name</th>
                                        <th>Vehicle Plate</th>
                                        <th>Driver Name</th>

                                        <th>Return Note Number</th>
                                        <th>Return Date</th>
                                        <th>Departure KM</th>
                                        <th>Arrival KM</th>
                                        <th>Departure Date</th>
                                        <th>Arrival Date</th>
                                        <th>Weight NO Load</th>
                                        <th>Weight ON Load</th>
                                        <th>Return Reason</th>

                                        <th>Notes</th>

                                        <th>Created By</th>
                                        <th>Created At</th>

                                        <th>Customer Vehicle</th>
                                        <th>Customer Driver</th>
                                        <th>Options</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($retrieves as $retrieve)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$retrieve->retrieve_file_name}}</td>

                                            <td>{{$retrieve->job->contract->Name}}- </td>
                                            <td>{{$retrieve->job->contract->customer->Name}}</td>

                                            <td>{{$retrieve->vehicle->plate_number}}</td>
                                            <td>{{$retrieve->driver->employee_name}}</td>

                                            <td>{{$retrieve->return_number}}</td>
                                            <td>{{$retrieve->return_date}}</td>
                                            <td>{{$retrieve->departure_km}}</td>
                                            <td>{{$retrieve->arrival_km}}</td>
                                            <td>{{$retrieve->departure_date}}</td>
                                            <td>{{$retrieve->arrival_date}}</td>
                                            <td>{{$retrieve->weight_no_load}}</td>
                                            <td>{{$retrieve->weight_on_load}}</td>
                                            <td>{{$retrieve->return_reason}}</td>

                                            <td>{{$retrieve->notes}}</td>

                                            <td>{{$retrieve->user->name}}</td>
                                            <td>{{$retrieve->created_at}}</td>

                                            <td>{{$retrieve->vehicle_name}}</td>
                                            <td>{{$retrieve->driver_name}}</td>
                                            <td>

                                                <a href="{{route('piecesRetrieves.index',$retrieve->id)}}">
                                                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa-apple"></i>
                                                    </button>
                                                </a>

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

                                                <a href="{{route('retrieves.download',$retrieve->id)}}" class="btn btn-primary btn-icon-anim btn-square btn-xsm" >
                                                    <i class="fa fa-download"></i>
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

        $(document).ready(function () {
            $("input[name=content_type]").change(function(){

                if($("#company1").is(':checked')){
                    $("#company_select1").show();
                    $("#customer_input_text1").hide();
                }
                else if($("#customer1").is(':checked')){
                    $("#customer_input_text1").show();
                    $("#company_select1").hide();
                }
                else if($("#company2").is(':checked')){
                    $("#company_select2").show();
                    $("#customer_input_text2").hide();
                }
                else if($("#customer2").is(':checked')){
                    $("#customer_input_text2").show();
                    $("#company_select2").hide();
                }
            });
        });

    </script>
@endsection
