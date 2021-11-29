<!-- DataTable Row -->
<div class="row">
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.stock_quantity')}}</h6>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="pills-struct">
                        {{--<ul role="tablist" class="nav nav-pills nav-pills-rounded" id="store_s_quantities_tab_menu">--}}
                            {{--<li class="active" role="presentation">--}}
                                {{--<a aria-expanded="true" data-toggle="tab"--}}
                                   {{--role="tab" id="free_quantities_tab_lnk"--}}
                                   {{--href="#free_ٍs_quantities_table_tab">الخدمات </a>--}}
                            {{--</li>--}}
                        {{--</ul>--}}
                        <div class="tab-content" id="store_s_quantities_tab">
                            <div id="free_ٍs_quantities_table_tab" class="tab-pane fade active in" role="tabpanel">
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table class="table table-condensed table-hover table-bordered display txt-center datatables">
                                            <thead class="bg-primary txt-light">
                                            <tr>
                                                <th>#</th>
                                                <th>  Service Name </th>
                                                <th>  Available Service </th>
                                                <th>  Total With Discount </th>
                                                <th>  Invoice Number </th>
                                                <th>   </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @forelse($services  as $service)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $service->service->service_name }}</td>
                                                    <td>{{ $service->s_available_quantity }}</td>
                                                    <td>{{ $service->s_total_with_discount }}</td>
                                                    <td>{{ $service->MaintenanceInvoice->invoice_number }}</td>
                                                    <td>

                                                        @if( $service->s_available_quantity > 0.01 && count($maintenance_requests))
                                                            <form onsubmit="return false" class="inline-block">
                                                                <input type="hidden" class="service_allocated"
                                                                       value="{{ $service->id }}">
                                                                <input type="hidden" class="s_allocated_qty"
                                                                       value="{{$service->s_available_quantity}}">
                                                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm btn_allocate">
                                                                    <i class="fa fa-lock"></i>
                                                                </button>
                                                            </form>
                                                        @endif

                                                        @if( $service->s_available_quantity && @$storeIssues)
                                                            <form onsubmit="return false" class="inline-block">
                                                                <input type="hidden" class="hid_service_id"
                                                                       value="{{ $service->id }}">
                                                                <input type="hidden" class="s_hid_free_qty"
                                                                       value="{{$service->s_available_quantity}}">
                                                                <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_s_issue_free_qty">
                                                                    <i class="fa fa-minus"></i>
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
        </div>
    </div>
</div>


<!-- Issue Free Material Modal -->
<div id="modal_s_issue_free_qty" class="modal fade"  role="dialog" aria-labelledby="myModalLabel"
     aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">Service Output</h5>
            </div>
            <div class="modal-body">
                <div class="form-wrap">
                    <form action="{{url('/maintenance')}}/serviceIssueFreeMaterial/{{@$storeIssues->id}}" method="post"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">  Service Name </label>
                                <select name="service_invoice_id" id="service_invoice_id" class="select2 form-control">
                                    @forelse($services as $service)
                                        <option value="{{$service->id}}" @if($service->id == old('id')) selected @endif>
                                            {{ $service->service->service_name }}
                                        </option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">   {{__('maintenance::maintenance.quantity_needed')}} </label>
                                <input name="service_quantity" id="service_quantity" type="number" min="0.0001" step="0.0001"
                                       class="form-control input-sm"
                                       value="@if(old('service_quantity')){{ old('service_quantity') }}@else{{'1'}}@endif">
                            </div>

                        </div>

                        <div class="row">

                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">   {{__('maintenance::maintenance.order_paper_serial')}} </label>
                                <input name="s_order_paper_serial" id="s_order_paper_serial" type="number" min="1" step="1"
                                       class="form-control input-sm"
                                       value="@if(old('s_order_paper_serial')){{ old('s_order_paper_serial') }}@endif" required>
                            </div>
                            {{--@if(@$storeIssues->type == 'maintenanceDaily')--}}
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.recived_by')}}</label>
                                    <select name="s_receiver" id="s_receiver" class="form-control select2"  required>
                                        <option value="">{{__('maintenance::maintenance.choose_emp')}}</option>
                                        @forelse($employees as $employee)
                                            <option value="{{$employee->id}}">{{ $employee->employee_number }} -- {{ $employee->employee_name }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            {{--@endif--}}
                        </div>

                        @if($storeIssues->type == 'maintenanceDaily')
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label class="control-label mb-10 text-left">  Machine Name </label>
                                <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2 form-control">
                                    @forelse($machines as $machine)
                                        <option value="{{$machine->id}}" @if($machine->id == old('id')) selected @endif>
                                            {{ $machine->machine_name_en }}
                                        </option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                        </div>
                        @endif
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.notes')}}</label>
                                <textarea name="service_notes" id="service_notes" class="form-control" style="resize: none;">@if(old('service_notes')){{ old('service_notes') }}@endif</textarea>
                            </div>
                        </div>

                        <div class="form-group pt-30 col-md-2">
                            <button type="submit" class="btn btn-primary btn-icon-anim">  {{__('maintenance::maintenance.add')}}</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">  {{__('maintenance::maintenance.close')}}</button>
            </div>
        </div>
    </div>
</div>
<!-- /Issue Free Material Modal -->
