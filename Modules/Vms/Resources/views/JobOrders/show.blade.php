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
                <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_data')}}</label>
                            </div>
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="job_order_details" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                                        <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>{{__('vms::vehicle.vjob_number')}}</th>
                                            <th>{{__('vms::vehicle.plate_number')}}</th>
                                            <th>{{__('vms::vehicle.vehicle_type_id')}}</th>
                                            <th>{{__('vms::vehicle.vehicle_model_id')}}</th>
                                            <th>{{__('vms::vehicle.vehicle_manufacturing_year')}}</th>
                                            <th>{{__('vms::vehicle.vehicle_service_location_id')}}</th>
                                            <th>{{__('vms::vehicle.vjob_km_read')}}</th>
                                            <th>{{__('vms::vehicle.driver_name')}}</th>
                                            <th class="bg-primary txt-light">{{__('vms::vehicle.driver_id')}}</th>
                                            <th>{{__('vms::vehicle.job_order_problem')}}</th>
                                            <th>{{__('vms::vehicle.inspection_before_work')}}</th>
                                            <th>{{__('vms::vehicle.Work Performed')}}</th>
                                            <th>{{__('vms::vehicle.inspection_after_work')}}</th>

                                        </tr>
                                        </thead>

                                        <tbody>
                                            <tr>
                                                {{-- <td>{{$card->id}}</td> --}}
                                                <td>{{$card->job_order_number}}</td>
                                                <td>{{$card->vehicle->plate_number}}</td>
                                                <td>{{$card->vehicle->vehicleType->type_name}}</td>
                                                <td>{{$card->vehicle->vehicleModel->model_name}}</td>
                                                <td>{{$card->vehicle->vehicle_manufacturing_year}}</td>
                                                <td>{{$card->vehicle->serviceLocation->location_name}}</td>
                                                <td>{{$card->km_reading}}</td>
                                                <td>{{$card->driver->employee_name}}</td>
                                                <td>{{$card->driver->employee_id}}</td>
                                                <td id="td_job_order_problem">{{$card->job_order_problem}}</td>
                                                <td id="td_inspection_before_work">{{$card->inspection_before_work}}</td>  
                                                <td id="td_work_performed">{{$card->work_performed}}</td>           
                                                <td id="td_inspection_after_work">{{$card->inspection_after_work}}</td>

                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="form-wrap">
                                <div class="form-body">
                                    <div class="row">
                                    </div>
                                </div>
                            </div>
                            @if(!$card->is_closed)
                            <div class="seprator-block"></div>
                            <div>
                                <h5 style="text-align:{{($lang=='ar')?'right':'left'}};">{{__('vms::vehicle.Add Spare Parts and Services')}}</h5>
                                <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                                    <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#jobOrderProblemModal" >
                                        <span>{{__('vms::vehicle.job_order_problem')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                                    </button>
                                    <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#inspectionBeforeWorkModal" >
                                        <span>{{__('vms::vehicle.inspection_before_work')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                                    </button>
                                    <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#workPerformedModal" >
                                       <span>{{__('vms::vehicle.Work Performed')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                                    </button>
                                   <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#inspectionAfterWorkModal" >
                                      <span>{{__('vms::vehicle.Final examination and inspection')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                                   </button>
                                </div>
                            </div>
                            <br />
                            <br />
                            <div  class="pills-struct">
                                <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="job_order_add_work_menu">
                                    <li class="active" role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="issue_quantities_tab_lnk" href="#issue_quantities_table_tab">{{__('vms::vehicle.Exchange of materials and spare parts')}}</a></li>
                                    @if(count($invoices))<li role="presentation"><a  data-toggle="tab" id="add_external_maintenance_table_lnk" role="tab" href="#add_external_maintenance_table_tab" aria-expanded="false">{{__('vms::vehicle.External maintenance of spare parts')}}</a></li>@endif
                                    <li role="presentation"><a  data-toggle="tab" id="add_human_work_table_lnk" role="tab" href="#add_human_work_table_tab" aria-expanded="false">{{__('vms::vehicle.Human staff')}}</a></li>
                                </ul>
                                <div class="tab-content" id="job_order_add_work_tab">
                                    <div id="issue_quantities_table_tab" class="tab-pane fade active in" role="tabpanel">
                                        @include('vms::quantities.quantities')
                                    </div>
                                    @if(count($invoices))
                                    <div id="add_external_maintenance_table_tab" class="tab-pane fade" role="tabpanel">
                                        <div class="form-wrap">
                                            <form action="{{url('/vms')}}/ExternalMaintenance" method="post" enctype="multipart/form-data" id="externalMaintenanceForm">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="job_order_id" value="{{$card->id}}">
                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchase_invoice_number')}}</label>
                                                        <select name="purchase_invoice_id" id="purchase_invoice_id" class="form-control optional" >
                                                            <option></option>
                                                            @forelse($invoices as $invoice)
                                                                <option value="{{$invoice->id}}" {{--@if($invoice->id == old('purchase_invoice_id')) selected @endif--}}>{{$invoice->invoice_number }} - {{$invoice->supplier->supplier_name_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.Vehicle Number')}}</label>
                                                        <select name="service_vehicle_id" readonly id="service_vehicle_id" class="form-control select2" >
                                                            @forelse($vehicles as $vehicle)
                                                                <option value="{{$vehicle->id}}" {{--@if($vehicle->id == old('vehicle_id')) selected @endif --}}>{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.maintenance_component')}}</label>
                                                        <select name="invoice_service_id" id="invoice_service_id" class="optional form-control" >
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.quantity')}}</label>
                                                        <input name="quantity" id="service_quantity" readonly type="number" min="1" class="form-control input-sm" >
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit')}}</label>
                                                        <input name="service_unit" id="service_unit" type="text" class="form-control input-sm" readonly >
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.unit_price')}}</label>
                                                        <input name="unit_price" id="service_unit_price" type="text" class="form-control input-sm" readonly >
                                                    </div>
                                                    <div class="form-group col-md-1">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.total')}}</label>
                                                        <input name="total_price" id="service_total_price" type="text" class="form-control input-sm" readonly >
                                                    </div>
                                                    <div class="form-group col-md-3">
                                                        <label for="attachment_notes" class="control-label mb-10">{{__('vms::vehicle.attachment')}}</label>
                                                        <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                            <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                                            <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                                <input type="file" name="service_attachment" id="service_attachment" class="upload" required >
                                                            </span>
                                                            <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>

                                                        <textarea name="service_notes" id="service_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                                    </div>
                                                </div>
                                                <div class="form-group pt-30 col-md-2">
                                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    @endif
                                    <div id="add_human_work_table_tab" class="tab-pane fade" role="tabpanel">
                                        <div class="form-wrap">
                                            <form action="{{url('/vms')}}/JobOrders/{{$card->id}}/addHumanWork" method="post"{{-- enctype="multipart/form-data"--}} id="addHumanWork">
                                                @csrf
                                                <div class="row">
                                                    <div class="form-group col-md-4 form-inline">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.employee_name')}}</label>
                                                        <select name="employee_id" id="job_work_employee_id" class="form-control optional" required>
                                                            <option></option>
                                                            @forelse($employees as $employee)
                                                                <option value="{{$employee->id}}" {{--@if($invoice->id == old('purchase_invoice_id')) selected @endif--}}>{{$employee->employee_number }} - {{$employee->employee_name }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.duration_time')}}</label>
                                                        <div class="form-inline">
                                                            <input name="work_hours" id="work_hours" type="number" min="0"  class="form-control input-sm float-left" placeholder="HH" required >
                                                            <span class="bold">:</span>
                                                            <input name="work_minutes" id="work_minutes" type="number" min="0" max="59" class="form-control input-sm" placeholder="MM" required >
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.Work Performed')}}</label>
                                                        <textarea name="work_description" id="work_description" class="form-control" rows="3" style="resize: none;" required></textarea>
                                                    </div>
                                                </div>
                                                <div class="form-group pt-30 col-md-2">
                                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            @endif
                            <div class="seprator-block"></div>
                            <h6>{{__('vms::vehicle.Spare parts and services')}}</h6>
                            <hr class="light-grey-hr" />
                            <div  class="pills-struct">
                                <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="job_order_work_menu">
                                    <li class="active" role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="issued_quantities_tab_lnk" href="#issued_quantities_table_tab">{{__('vms::vehicle.StoreQuantities')}}</a></li>
                                    <li role="presentation"><a  data-toggle="tab" id="external_maintenance_table_lnk" role="tab" href="#external_maintenance_table_tab" aria-expanded="false">{{__('vms::vehicle.ext_maintenance')}} </a></li>
                                    <li role="presentation"><a  data-toggle="tab" id="human_work_table_lnk" role="tab" href="#human_work_table_table_tab" aria-expanded="false">{{__('vms::vehicle.Work Performed')}}</a></li>
                                </ul>
                                <div class="tab-content" id="job_order_work_tab">
                                    <div id="issued_quantities_table_tab" class="tab-pane fade active in" role="tabpanel">
                                        @include('vms::storeIssues.issuesTable')
                                    </div>
                                    <div id="external_maintenance_table_tab" class="tab-pane fade" role="tabpanel">
                                        @include('vms::vMaintenance.servicesTable')
                                    </div>
                                    <div id="human_work_table_table_tab" class="tab-pane fade" role="tabpanel">
                                        <div class="table-wrap">
                                            <div class="table-responsive">
                                                <table id="orderWork" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                                                    <thead class="bg-primary txt-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Id</th>
                                                        <th>{{__('vms::vehicle.employee_details')}}</th>
                                                        <th>{{__('vms::vehicle.Work Performed')}}</th>
                                                        <th>{{__('vms::vehicle.duration_of_work')}}</th>
                                                        <th>{{__('vms::vehicle.cost_per_hour_of_work')}}</th>
                                                        <th>{{__('vms::vehicle.total_cost')}}</th>
                                                        <th>{{__('vms::vehicle.added_by')}}</th>
                                                        <th>{{__('vms::vehicle.added_date')}}</th>
                                                        <th>{{__('vms::vehicle.options')}}</th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    {{-- @forelse($works as $work)
                                                        <tr>
                                                            <td>{{$loop->iteration}}</td>
                                                            <td>{{$work->employee->employee_number}} - {{$work->employee->employee_name}}</td>
                                                            <td>{{$work->work_description}}</td>
                                                            <td style="direction: ltr !important;">{{str_pad($work->work_hours,2,'0',STR_PAD_LEFT)}} : {{str_pad($work->work_minutes,2,'0',STR_PAD_LEFT)}}</td>
                                                            <td>{{$work->hour_salary}}</td>
                                                            <td>{{$work->total_work_cost}}</td>
                                                            <td>{{$work->user->name}}</td>
                                                            <td>{{$work->created_at}}</td>
                                                            <td>
                                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/JobWork/{{$work->id}}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                    @endforelse --}}
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
{{--                            <div  class="pills-struct">
                                <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="job_order_work_menu">
                                    <li class="active" role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="issue_quantities_tab_lnk" href="#issue_quantities_table_tab">{{__('vms::vehicle.StoreQuantities')}}</a></li>
                                    <li role="presentation"><a  data-toggle="tab" id="external_maintenance_table_lnk" role="tab" href="#external_maintenance_table_tab" aria-expanded="false">{{__('vms::vehicle.VehicleItems')}}</a></li>
                                </ul>
                                <div class="tab-content" id="job_order_work_tab">
                                    <div id="issue_quantities_table_tab" class="tab-pane fade active in" role="tabpanel">
                                    </div>
                                    <div id="external_maintenance_table_tab" class="tab-pane fade" role="tabpanel">
                                    </div>
                                </div>
                            </div>--}}
                            <div class="form-wrap">
                                @if(!$card->is_closed)
                                <form action="{{url('/vms')}}/JobOrders/{{$card->id}}/save" method="post" name="frm_save_job_data" id="frm_save_job_data">
                                    @csrf
                                {{-- @endif
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.work_performed')}}</label>
                                                <textarea name="work_performed" id="work_performed" class="form-control" rows="5" style="resize: none;" @if($card->is_closed) disabled @endif>{{$card->work_performed}}</textarea>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.inspection_after_work')}}</label>
                                                <textarea name="inspection_after_work" id="inspection_after_work" class="form-control" rows="5" style="resize: none;" @if($card->is_closed) disabled @endif>{{$card->inspection_after_work}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                @if(!$card->is_closed)
                                    <div class="form-group mb-0 text-center">
                                        <button type="submit" class="btn btn-success btn-icon btn-icon-anim">
                                            <span>{{__('vms::vehicle.save')}}</span>
                                            <i class="fa fa-save"></i>
                                        </button>
                                    </div> --}}
                                </form>
                                    @else
                                    <form action="{{url('/vms')}}/JobOrders/{{$card->id}}/print" method="post" name="frm_print_job_data" id="frm_print_job_data">
                                        @csrf
                                        <div class="form-group mb-0 text-center">
                                            <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                                <span>{{--__('vms::vehicle.print')--}}طباعة أمر العمل</span>
                                                <i class="fa fa-print"></i>
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                            @if(!$card->is_closed)
                            <div class="form-wrap pt-30">
                                <form action="{{url('/vms')}}/JobOrders/{{$card->id}}/close" method="post" name="frm_close_job_order" id="frm_close_job_order">
                                    @csrf
                                    <div class="form-group mb-0 text-center">
                                        <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                                            <span>{{__('vms::vehicle.close')}}</span>
                                            <i class="fa fa-archive"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
    @include('vms::storeIssues.issueFreeModal')
    @include('vms::storeIssues.issueReservedModal')
    @endif

    <div id="jobOrderProblemModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.job_order_problem')}}</h5>
                </div>
                <div class="modal-body">
                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.job_order_problem')}}</label>
                    <textarea name="job_order_problem" id="job_order_problem" class="form-control" rows="5" style="resize: none;" form="frm_save_job_data" @if($card->is_closed) disabled @endif>{{$card->job_order_problem}}</textarea>
                </div>
                <div class="modal-footer">
                    <button id="jobOrderProblemSave"   class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Save')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    
    <div id="inspectionBeforeWorkModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.inspection_before_work')}}</h5>
                </div>
                <div class="modal-body">
                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.inspection_before_work')}}</label>
                    <textarea name="inspection_before_work" id="inspection_before_work" class="form-control" rows="5" style="resize: none;" form="frm_save_job_data" @if($card->is_closed) disabled @endif>{{$card->inspection_before_work}}</textarea>
                </div>
                <div class="modal-footer">
                    <button id="inspectionBeforeWorkSave"  class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Save')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <div id="workPerformedModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">العمل المنجز</h5>
                </div>
                <div class="modal-body">
                    <label class="control-label mb-10 text-left">العمل المنجز</label>
                    <textarea name="work_performed" id="work_performed" class="form-control" rows="5" style="resize: none;" form="frm_save_job_data" @if($card->is_closed) disabled @endif>{{$card->work_performed}}</textarea>
                </div>
                <div class="modal-footer">
                    <button id="workPerformedSave" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Save')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div id="inspectionAfterWorkModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">الفحص والمعاينه النهائيه</h5>
                </div>
                <div class="modal-body">
                    <label class="control-label mb-10 text-left">الفحص والمعاينه النهائيه</label>
                    <textarea name="inspection_after_work" id="inspection_after_work" class="form-control" rows="5" style="resize: none;" form="frm_save_job_data" @if($card->is_closed) disabled @endif>{{$card->inspection_after_work}}</textarea>
                </div>
                <div class="modal-footer">
                    <button id="inspectionAfterWorkSave"  class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Save')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection



@section('addCustomScripts')
@parent
    <script src="{{asset('vendors/bower_components/barCode/JsBarcode.all.min.js')}}"></script>
    <script src="{{asset('vendors/bower_components/onScan/onscan.min.js')}}"></script>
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

            $('select#purchase_invoice_id').select2({
                placeholder: 'إختر الفاتورة',
                allowClear:true
            });

            $('select#purchase_invoice_id').off('change').on('change',function(){
                var invoiceID   = parseInt($(this).val());
                var vehicleId   = parseInt($('#service_vehicle_id').val());
                // var quantity    = parseInt($('input#quantity').val());
                $('select#invoice_service_id').empty();
                $('input#service_unit').val('');
                $('input#service_unit_price').val('');
                $('input#service_total_price').val('');
                if(isNaN(invoiceID) || isNaN(vehicleId)){
                    return false;
                }else{
                    invoiceItems = null;
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url : sys_base_url+'/vms/ExternalMaintenance/GetServiceItems',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            invoice_id  : invoiceID,
                            vehicle_id  : vehicleId
                        },
                        beforeSend: function() {
                            blockElement($('div#collapse_1'));
                        },
                        success: function(result){
                            if(result.status){
                                invoiceItems = result.serviceItems;
                                console.log(invoiceItems);
                                for(idx in result.serviceItems){
                                    $('select#invoice_service_id').append('<option value="'+result.serviceItems[idx].id+'">'+result.serviceItems[idx].service_description+'</option>');
                                    if(idx == 0){
                                        $('input#service_unit').val(result.serviceItems[idx].unit.item_unit_ar);
                                        $('input#service_unit_price').val(parseFloat(result.serviceItems[idx].unit_price));
                                        $('input#service_quantity').val(parseFloat(result.serviceItems[idx].quantity));
                                        $('input#service_total_price').val(parseFloat(result.serviceItems[idx].total_price));
                                        // if(!isNaN(quantity)){
                                        //     $('input#total_price').val(quantity * parseFloat(result.serviceItems[idx].unit_price));
                                        // }
                                    }
                                }
                            }else{
                                showError('Error',result.message);
                            }
                        },
                        error:function(reqObject,errStatus,errThrown){
                            showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
                        },
                        complete:function(){
                            $('div#collapse_1').unblock();
                        }
                    });
                }
            });

            $('select#invoice_service_id').change(function(){
                var serviceIndex = $(this).find('option:selected').index();
                // var quantity     = parseInt($('input#service_quantity').val());
                console.log(serviceIndex);
                console.log(invoiceItems[serviceIndex]);
                if(invoiceItems != null){
                    $('input#service_unit').val(invoiceItems[serviceIndex].unit.item_unit_ar);
                    $('input#service_unit_price').val(parseFloat(invoiceItems[serviceIndex].unit_price));
                    $('input#service_quantity').val(parseFloat(invoiceItems[serviceIndex].quantity));
                    $('input#service_total_price').val(parseFloat(invoiceItems[serviceIndex].total_price));
                }
            });


        // Save Job Order Problem
        $('button#jobOrderProblemSave').click(function(e){
            e.preventDefault();
            let txt = $("textarea[name = 'job_order_problem']").val();
            $.ajax({
            type: 'post',
            url : '{{ url('vms/JobOrders')}}/'+'{{$card->id}}/'+'save',
            data: {
                '_token'                  : "{{csrf_token()}}" ,
                'job_order_problem'       : txt
            },
            success: function(data){
                  if (data.success) {
                        $('td#td_job_order_problem').text(txt);
                        $('div#jobOrderProblemModal').modal('hide');
                        showSuccess("Success", data.message);
                        //$("#job_order_problem").val('');
                    }
                   //  resetForm();
                    // storeItemTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
         });

        // Save Inspection Before Work
         $('button#inspectionBeforeWorkSave').click(function(e){
            e.preventDefault();
            //let storeItemId = parseInt($('input#storeItemId').val());
            // let url = "{{url('/vms/JobOrders')}}/{{$card->id}}/save"
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : '{{ url('vms/JobOrders')}}/'+'{{$card->id}}/'+'save',
            data: {
                '_token'                  : "{{csrf_token()}}" ,
                'inspection_before_work'  : $("textarea[name = 'inspection_before_work']").val(),
            },
            success: function(data){
                  if (data.success) {
                        $('td#td_inspection_before_work').text($("textarea[name = 'inspection_before_work']").val());
                        showSuccess("Success", data.message);
                        $('div#inspectionBeforeWorkModal').modal('hide');

                    }

                   //  resetForm();
                  // storeItemTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
         });

         // Save Work Performed
         $('button#workPerformedSave').click(function(e){
            e.preventDefault();
            //let storeItemId = parseInt($('input#storeItemId').val());
            // let url = "{{url('/vms/JobOrders')}}/{{$card->id}}/save"
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : '{{ url('vms/JobOrders')}}/'+'{{$card->id}}/'+'save',
            data: {
                '_token'          : "{{csrf_token()}}" ,
                'work_performed'  : $("textarea[name = 'work_performed']").val(),
            },
            success: function(data){
                  if (data.success) {
                        $('td#td_work_performed').text($("textarea[name = 'work_performed']").val());
                        showSuccess("Success", data.message);
                        $('div#workPerformedModal').modal('hide');
                        //$("#work_performed").val('');

                    }
                    
                   //  resetForm();
                  // storeItemTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
         });

          // Save inspection After Work
          $('button#inspectionAfterWorkSave').click(function(e){
            e.preventDefault();
            //let storeItemId = parseInt($('input#storeItemId').val());
            // let url = "{{url('/vms/JobOrders')}}/{{$card->id}}/save"
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : '{{ url('vms/JobOrders')}}/'+'{{$card->id}}/'+'save',
            data: {
                '_token'                 : "{{csrf_token()}}" ,
                'inspection_after_work'  : $("textarea[name = 'inspection_after_work']").val(),
            },
            success: function(data){
                  if (data.success) {
                        $('td#td_inspection_after_work').text($("textarea[name = 'inspection_after_work']").val());
                        showSuccess("Success", data.message);
                        $('div#inspectionAfterWorkModal').modal('hide');
                       // $("#inspection_after_work").val('');
                   }

                   //  resetForm();
                  // storeItemTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
         });





         let orderWorkTbl = $('table#orderWork').DataTable({
           dom: 'Blfrtip',
           buttons: [
               //Copy Table
               {
                   extend: 'copyHtml5',
                   text: '<i class="fa fa-copy"></i>',
                   titleAttr: 'Copy'
               },
               //EXCEl Sheet
               {
                   extend: 'excelHtml5',
                   text: '<i class="fa fa-file-excel-o"></i>',
                   titleAttr: 'Excel'
               },
               {
                   extend: 'print',
                   text: '<i class="fa fa-print"></i>',
                   exportOptions: {
                       columns: ':visible'
                   },
                   customize: function (win) {
                       $(win.document.body)
                           .css('font-size', '10pt')
                   }
               },
               //JSON Collection
               {
                   text: '<i class="fa fa-file-code-o"></i>',
                   titleAttr: 'JSON Collection',
                   action: function (e, dt, button, config) {
                       var data = dt.buttons.exportData();

                       $.fn.dataTable.fileSave(
                           new Blob([JSON.stringify(data)]),
                           'Export.json'
                       );
                   }
               },
               //HIDE Colmuns
               {
                   extend: 'colvis',
                   colvis: 'Change columns',
                   columnText: function (dt, idx, title) {
                       return (idx + 1) + ': ' + title;
                   },
                   text: '<i class="fa fa-spin fa-eye-slash"></i>',
                   titleAttr: 'Column visibility'
               },

           ],
           stateSave: true,
           lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
           processing: true,
           serverSide: true,
           //ajax: window.location.href,//sys_base_url+'/strumis/customers',
           ajax: {
                url:'{{ url('vms/JobOrders')}}/'+'{{$card->id}}',
                data:{
                    table:"orderWork"
                }
            },
           columns: [
               {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
               {data: 'id', name: 'id', visible: false},
               {data: 'employee.employee_name', name: 'employee.employee_name'},
               {data: 'work_description', name: 'work_description'},
               {data: 'work_duration', name: 'work_duration'},
               {data: 'hour_salary', name: 'hour_salary'},
               {data: 'total_work_cost', name: 'total_work_cost'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 

         
        // Save Job Data
        $('form#addHumanWork').submit(function(e){
            e.preventDefault();
            //let storeItemId = parseInt($('input#storeItemId').val());
            let url = $(this).attr('action');
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url ,
            data: {
                '_token'                  : "{{csrf_token()}}" ,
                //'id'                      : $("input[name = 'storeItemId']").val(),
                'employee_id'             : $("select[name   = 'employee_id']").val(),
                'work_hours'              : $("input[name    = 'work_hours']").val(),
                'work_minutes'            : $("input[name    = 'work_minutes']").val(),
                'work_description'        : $("textarea[name = 'work_description']").val(),
              //  '_method'                 : (!isNaN(storeItemId) && storeItemId > 0)?"PUT":"POST"
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    // if ((!isNaN(storeItemId)) && storeItemId > 0) {
                    //     $('div#storeItemModal').modal('hide');
                    // }
                    // resetForm();
                 orderWorkTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
         });


           //////////Save External Maintenance /////////////////
       $('form#externalMaintenanceForm').submit(function(e){
            e.preventDefault();
            let externalMaintenanceTbl = $('table#externalMaintenanceTable').DataTable();
            var formData = new FormData($('#externalMaintenanceForm')[0]);
            let url = $(this).attr('action');
            $.ajax({
            type: 'POST',
            enctype: 'multipart/form-data',
            url ,
            data: formData,
            processData: false,
            cache:false,
            contentType: false,
            // beforeSend: function () {
            // blockElement($('form#externalMaintenanceForm'));
            // },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                        externalMaintenanceTbl.draw();
                    }
                   // resetForm();
                   
            }, error:function(reject){
                showError('Error',reject.responseJSON.message)
            },
        
           })
        });


         //////////Save Issue Free Material/////////////////
      /* $('form#issueFreeMaterialForm').submit(function(e){
            e.preventDefault();
            let itemsFreeQuantitiesTbl = $('table#itemsFreeQuantitiesTable').DataTable();
            var formData = new FormData($('#issueFreeMaterialForm')[0]);            
            formData.set('_token',$('meta[name="csrf-token"]').attr('content'));
            let url = $(this).attr('action');
            $.ajax({
            type: 'post',
            enctype: 'multipart/form-data',
            url ,
            data: formData,
            processData: false,
            cache:false,
            contentType: false,
            // beforeSend: function () {
            // blockElement($('#jobOrderForm'));
            //  },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                        itemsFreeQuantitiesTbl.draw();
                        resetForm();
                    }
                   // jobOrderTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            },
        //     complete: function () {
        //     $('#jobOrderForm').unblock();
        //  }
        
           })
        }); */


         //////////Save Issue Reserved Material/////////////////

       /*  $('form#issueReservedMaterialForm').submit(function(e){
            e.preventDefault();
            let itemsVehicleQuantitiesTable = $('table#itemsVehicleQuantitiesTable').DataTable();
            var formData = new FormData($('#issueReservedMaterialForm')[0]);            
            formData.set('_token',$('meta[name="csrf-token"]').attr('content'));
            let url = $(this).attr('action');
            $.ajax({
            type: 'post',
            enctype: 'multipart/form-data',
            url ,
            data: formData,
            processData: false,
            cache:false,
            contentType: false,
            // beforeSend: function () {
            // blockElement($('#jobOrderForm'));
            //  },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                        itemsVehicleQuantitiesTable.draw();
                        resetForm();
                    }
                   // jobOrderTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            },
        //     complete: function () {
        //     $('#jobOrderForm').unblock();
        //  }
        
           })
        }); */


        //    //Delete Record
        //    $('body').on('click', '.deleteJobOrders', function (e) {
        //     e.preventDefault();
        //     var clickedButton = $(this);
        //     swal({
        //         title: "هل تريد حقا حذف العنصر ؟",
        //         text: "سيتم حذف العنصر نهائيا من النظام",
        //         type: "warning",
        //         showCancelButton: true,
        //         dangerMode: true,
        //         confirmButtonText: "حذف العنصر",
        //         cancelButtonText: "إلغاء",
        //         closeOnConfirm: false
        //     }, function (isConfirmed) {
        //         if (isConfirmed) {
        //             let actionUrl = clickedButton.closest('form').attr('action');
        //             $.ajax({
        //                 headers: {
        //                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //                 },
        //                 url: actionUrl,
        //                 dataType: 'json',
        //                 type: 'delete',
        //                 success: function (data) {
        //                     showSuccess('Success', data.message);
        //                     jobOrderTbl.draw();
        //                 },
        //                 error: function (data) {
        //                     showError('error', data.responseJSON.message);
        //                 },
        //                 complete: function () {
        //                     $('body').unblock();
        //                 }
        //             });
        //         } else {
        //             return false;
        //         }
        //     });
        // });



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
    @include('vms::quantities.jscript')
    @include('vms::storeIssues.jscript')
    @include('vms::vMaintenance.jscript')
@endsection

