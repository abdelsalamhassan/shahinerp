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
                        <h6 class="panel-title txt-dark">{{__('production::production.Delivering')}}</h6>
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
                            @include('production::deliveries.addForm')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->

    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('production::production.All Deliveries')}}</h6>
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
                                        <th>{{__('production::production.Delivery Date')}}</th>
                                        <th>{{__('production::production.delivery_note_no.')}}</th>
                                        <th>{{__('production::production.Departure Date')}}</th>
                                        <th style="width: 10%">{{__('production::production.job')}}</th>
                                        <th>{{__('production::production.vechile')}}</th>
                                        <th>{{__('production::production.driver')}}</th>
                                        <th>{{__('production::production.arrival_date')}}</th>
                                        <th>{{__('production::production.Departure kilometres')}}</th>
                                        <th>{{__('production::production.arrival_kilometres')}}</th>
                                        <th>{{__('production::production.Created By')}}</th>
                                        <th>{{__('production::production.Created At')}}</th>
                                        <th>{{__('production::production.weight (Exp.)')}}</th>
                                        <th>{{__('production::production.Weight')}}</th>
                                        <th>{{__('production::production.Status')}}</th>
                                        <th>{{__('production::production.Options')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($deliveries as $item)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td >{{$item->delivery_date}}</td>
                                            <td>{{$item->delivery_note_number}}</td>
                                            <td>{{$item->departure_date}}</td>
                                            <td>{{$item->job->contract->Name}}</td>
                                            <td>@if($item->vehicle_id) {{$item->vehicle->vehicle_plate_no_ar}} @else{{$item->vehicle_name}} <br/>(خارج الشركه) @endif</td>
                                            <td>@if($item->vehicle_id) {{$item->vehicleDriver->employee_name_en}} @else{{$item->driver_name}} <br/>(خارج الشركه) @endif</td>
                                            <td>{{$item->arrival_date}}</td>
                                            <td>{{$item->departure_km}}</td>
                                            <td>{{$item->arrival_km}}</td>
                                            <td>{{$item->user->name}}</td>
                                            <td>{{$item->created_at}}</td>
                                            <td>{{$item->expected_weight}}</td>
                                            <td>{{$item->weight_onload - $item->weight_noload}}</td>

                                            <td>
                                                @if($item->saved_at)
                                                <span class="label label-danger">{{__('production::production.Closed')}}</span>
                                                @else
                                                <span class="label label-success">{{__('production::production.Open')}}</span>
                                                @endif
                                            </td>

                                            <td>
                                                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">
                                                    <i class="ti-more"></i>
                                                </button>
                                                <div class="tbl_options_div hidden">
                                                    @if(!$item->saved_at)
                                                    <a href="{{route('deliveries.edit',$item->id)}}">
                                                        <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                    </a>
                                                    {{-- <a href="{{route('deliveries.editArrival',$item->id)}}">
                                                        <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-flag-checkered"></i>
                                                        </button>
                                                    </a> --}}
                                                    <form class="inline-block frm_del_vtype" method="post" action="{{route('deliveries.destroy',$item->id)}}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                <a href="{{route('deliveries.editArrival',$item->id)}}">
                                                    <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-flag-checkered"></i>
                                                    </button>
                                                </a>
                                                  {{--    Old Route --}}
{{--                                                    <a href="{{route('deliveriesPieces.index',['delivery'=>$item->id])}}">
                                                        <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-folder-open"></i>
                                                        </button>
                                                    </a>--}}

                                                    <a href="{{route('deliveries.show',$item->id)}}">
                                                        <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-folder-open"></i>
                                                        </button>
                                                    </a>

                                                    <a href="{{route('deliveries.download', $item->id)}}" class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-download"></i>
                                                    </a>

                                                    @if($item->saved_at)
                                                    <a href="{{route('deliveries.printDelivery', $item->id)}}" class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-print"></i>
                                                    </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach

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
            $('body').on('click','button.frm_del_vtype_submit',function(){
                var clickedButton = $(this);
                swal({
                    title: "{{__('production::production.delete_query')}}",
                    text: "{{__('production::production.delete_body')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('production::production.delete_element')}}",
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

            $('#job_id').change(function() {
                var job_id = $(this).val();
                $("#zone_id").empty();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('zones.byJob')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: job_id,
                    },
                    beforeSend: function() {
                        blockElement($('body'));
                    },
                    success: function(res) {
                        $.each(res.zones, function(key, value) {
                            $('#zone_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('body').unblock();
                    }
                });
            });

            $('body').popover({
                html        : true,
                selector    : 'button.btn_options_popover',
                placement   : $('html').css('direction')=="rtl"?'right':"left",
                content     : function(){
                    return $(this).next('div').html();
                },
                animation   : true
            });

            $('body').on('click', function (e) {
                if((!$(e.target).hasClass('btn_options_popover')) &&(!$(e.target).parents('.btn_options_popover').length) && !$(e.target).hasClass('popover-content')){
                    $('button.btn_options_popover').popover('hide');
                }
            });

            // Cache the elements that will be used repeatedly
            const customerInput = $("#customer_input");
            const companySelect1 = $("#company_select1");
            const vehicleName = $("#vehicle_name");
            const driverName = $("#driver_name");
            const vehicleId = $("#vehicle_id");
            const driverId = $("#driver_id");

          // Initialize the initial state of the page
            customerInput.show();
            companySelect1.hide();
            vehicleId.val('');
            driverId.val('');

         // Listen for changes to the radio button inputs
            $("input[name=content_type]").change(function () {
                if ($("#company1").is(':checked')) {
                    companySelect1.show();
                    customerInput.hide();
                    vehicleName.val('');
                    driverName.val('');
                } else if ($("#customer1").is(':checked')) {
                    customerInput.show();
                    companySelect1.hide();
                    vehicleId.val('');
                    driverId.val('');
                }
            });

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
