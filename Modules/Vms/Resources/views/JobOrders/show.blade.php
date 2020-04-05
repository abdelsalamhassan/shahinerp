@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    @if(true)
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.add_invoice_elements')}}</h6>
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
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table class="table table-condensed table-hover table-bordered display txt-center" >
                                    {{--<thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{__('vms::vehicle.invoice_number')}}</th>
                                        <th>{{__('vms::vehicle.supplier')}}</th>
                                        <th>{{__('vms::vehicle.invoice_date')}}</th>
                                        <th>{{__('vms::vehicle.invoice_cost')}}</th>
                                        <th>{{__('vms::vehicle.invoice_status')}}</th>
                                        <th>{{__('vms::vehicle.notes')}}</th>
                                        <th>{{__('vms::vehicle.added_by')}}</th>
                                        <th>{{__('vms::vehicle.added_date')}}</th>
                                        <th>{{__('vms::vehicle.options')}}</th>
                                    </tr>
                                    </thead>--}}

                                    <tbody>
                                        <tr>
                                            <th style="width:11%;" class="bg-primary txt-light">{{__('vms::vehicle.vjob_number')}}</th>
                                            <td style="width:22%;">{{ $card->job_order_number }}</td>
                                            <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.plate_number')}}</th>
                                            <td style="width:22%;direction: ltr !important;" >{{ $card->vehicle->plate_number }}</td>
                                            <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.vehicle_type_id')}}</th>
                                            <td>{{ $card->vehicle->vehicleType->type_name }}</td>
                                        </tr>
                                        <tr>
                                            <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.vehicle_model_id')}}</th>
                                            <td style="width:22%;">{{ $card->vehicle->vehicleModel->model_name }}</td>
                                            <th style="width:11%;" class="bg-primary txt-light">{{__('vms::vehicle.vehicle_manufacturing_year')}}</th>
                                            <td style="width:22%;">{{ $card->vehicle->vehicle_manufacturing_year }}</td>
                                            <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.vehicle_service_location_id')}}</th>
                                            <td>{{ $card->vehicle->serviceLocation->location_name }}</td>
                                        </tr>
                                        <tr>
                                            <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.vjob_km_read')}}</th>
                                            <td>{{ $card->km_reading }}</td>
                                            <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.driver_name')}}</th>
                                            <td>{{ $card->driver->employee_name }}</td>
                                            <th style="width:11%;"  class="bg-primary txt-light">{{__('vms::vehicle.driver_id')}}</th>
                                            <td>{{ $card->driver->employee_id }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="form-wrap">
                            <form action="/vms/JobOrders/{{$card->id}}/save" method="post">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.job_order_problem')}}</label>
                                            <textarea name="job_order_problem" id="job_order_problem" class="form-control" rows="3" style="resize: none;"></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.inspection_before_work')}}</label>
                                            <textarea name="inspection_before_work" id="inspection_before_work" class="form-control" rows="3" style="resize: none;"></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <div class="table-wrap">
                                                <div class="table-responsive">
                                                    <table class="table table-condensed table-hover table-bordered display txt-center dataTable" >
                                                        <thead class="bg-primary txt-light">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>{{__('vms::vehicle.item_description')}}</th>
                                                            <th>{{__('vms::vehicle.item_unit')}}</th>
                                                            <th>{{__('vms::vehicle.quantity')}}</th>
                                                            <th>{{__('vms::vehicle.piece_price')}} </th>
                                                            <th>{{__('vms::vehicle.total_price')}}</th>
                                                            <th>{{__('vms::vehicle.notes')}}</th>
                                                        </tr>
                                                        </thead>

                                                        <tbody>
                                                        @forelse($card->issues as $issue)
                                                            <tr>
                                                                <td>{{$loop->iteration}}</td>
                                                                <td>{{ $issue->storeItem->itemType->item_description }}</td>
                                                                <td>{{ $issue->storeItem->itemUnit->item_unit_name }}</td>
                                                                <td>{{ $issue->quantity }}</td>
                                                                <td>{{ $issue->unit_price }}</td>
                                                                <td>{{ $issue->total_price }}</td>
                                                                <td>{{ $issue->item_notes }}</td>
                                                            </tr>
                                                        @empty
                                                        @endforelse

                                                        @forelse($card->services as $service)
                                                            <tr>
                                                                <td>{{$loop->iteration}}</td>
                                                                <td>{{ $service->service_description }}</td>
                                                                <td>{{ $service->unit->item_unit_name }}</td>
                                                                <td>{{ $service->quantity }}</td>
                                                                <td>{{ $service->unit_price }}</td>
                                                                <td>{{ $service->total_price }}</td>
                                                                <td>{{ $service->service_notes }}</td>
                                                            </tr>
                                                        @empty
                                                        @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.work_performed')}}</label>
                                            <textarea name="work_performed" id="work_performed" class="form-control" rows="3" style="resize: none;"></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.inspection_after_work')}}</label>
                                            <textarea name="inspection_after_work" id="inspection_after_work" class="form-control" rows="3" style="resize: none;"></textarea>
                                        </div>
                                    </div>
                                    {{--<div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.الملاحظات')}}</label>
                                            <textarea name="job_order_notes" id="job_order_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                        </div>
                                    </div>--}}
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                        <span>{{__('vms::vehicle.save')}}</span>
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
    @endif
@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $('#item_quantity,#item_unit_price').change(function(){
                var quantity    = parseInt($('#item_quantity').val());
                var unitPrice   = parseFloat($('#item_unit_price').val());//($(this).val()).toFixed(2)
                if(!isNaN(quantity) && !isNaN(unitPrice) && quantity > 0 && unitPrice > 0){
                    $('#item_unit_price').val(unitPrice.toFixed(2));
                    var totalPrice  = parseFloat(quantity*unitPrice).toFixed(2);
                    $('#item_total_price').val(totalPrice);
                }else{
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}')
                }
            });
            $('#service_quantity,#service_unit_price').change(function(){
                var quantity    = parseInt($('#service_quantity').val());
                var unitPrice   = parseFloat($('#service_unit_price').val());
                if(!isNaN(quantity) && !isNaN(unitPrice) && quantity > 0 && unitPrice > 0){
                    $('#service_unit_price').val(unitPrice.toFixed(2));
                    var totalPrice  = parseFloat(quantity*unitPrice).toFixed(2);
                    $('#service_total_price').val(totalPrice);
                }else{
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}')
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
                confirmButtonColor: "red",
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
    </script>
@endsection

