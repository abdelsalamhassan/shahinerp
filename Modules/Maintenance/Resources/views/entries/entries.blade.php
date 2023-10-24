
 <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
{{--                        <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.stock_quantity')}}</h6>--}}
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="pills-struct">
                            {{--<ul role="tablist" class="nav nav-pills nav-pills-rounded" id="store_quantities_tab_menu">--}}
                                {{--<li class="active" role="presentation">--}}
                                    {{--<a aria-expanded="true" data-toggle="tab"--}}
                                       {{--role="tab" id="free_quantities_tab_lnk"--}}
                                       {{--href="#free_quantities_table_tab">مواد المستودع</a>--}}
                                {{--</li>--}}
                            {{--</ul>--}}
                            <div class="tab-content" id="store_quantities_tab">
                                <div id="free_quantities_table_tab" class="tab-pane fade active in" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="entriesTbl" class="table table-condensed table-hover table-bordered display txt-center" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Id</th>
                                                    <th>  {{__('maintenance::maintenance.entry_code')}}          </th>
                                                    <th>  {{__('maintenance::maintenance.alpha_code')}}          </th>
                                                    <th>  {{__('maintenance::maintenance.item_name')}}           </th>
                                                    <th>  {{__('maintenance::maintenance.avillableQuantities')}} </th>
                                                    <th>  {{__('maintenance::maintenance.entriesQuantities')}}   </th>
                                                    <th>  {{__('maintenance::maintenance.total_with_discount')}} </th>
                                                    <th>  {{__('maintenance::maintenance.storage')}}             </th>
                                                    <th>  {{__('maintenance::maintenance.invoice_number')}}      </th>
                                                    <th>  {{__('maintenance::maintenance.output')}}              </th>
                                                </tr>
                                                </thead>
                                                <tbody>
{{--                                                @forelse($entries as $entry)--}}
{{--                                                    <tr>--}}
{{--                                                        <td>{{ $loop->iteration }}</td>--}}
{{--                                                        <td>{{ $entry->code }}</td>--}}
{{--                                                        <td>{{ $entry->item->alpha_code }}</td>--}}
{{--                                                        <td>{{ $entry->item->item_name_ar." / ".$entry->item->item_name_en }}</td>--}}
{{--                                                        <td>{{ $entry->available_secondary_quantity." ".$entry->item->itemSecondaryUnit->unit_name_ar."/".$entry->item->itemSecondaryUnit->unit_name_en }}</td>--}}
{{--                                                        <td>{{ $entry->secondary_unit_quantity." ".$entry->item->itemSecondaryUnit->unit_name_ar."/".$entry->item->itemSecondaryUnit->unit_name_en }}</td>--}}
{{--                                                        <td>{{ $entry->price_discount }}</td>--}}
{{--                                                        <td>{{ $entry->storage->storage_name_en ."/". @$entry->shelve->shelve_name_en }}</td>--}}
{{--                                                        <td>{{ $entry->MaintenanceInvoice->invoice_number }}</td>--}}
{{--                                                        <td>--}}

{{--                                                            @if( count($entry->issues) || count($entry->allocations) )--}}
{{--                                                            <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/entries/details/{{$entry->id}}">--}}
{{--                                                                    @csrf--}}
{{--                                                                    @method('post')--}}
{{--                                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">--}}
{{--                                                                            <i class="fa-spin fa fa-info-circle "></i>--}}
{{--                                                                    </button>--}}
{{--                                                            </form>--}}
{{--                                                            @endif--}}

{{--                                                            @if( $entry->available_secondary_quantity  > 0.01 && $entry->entry_code )--}}
{{--                                                                <form onsubmit="return false" class="inline-block">--}}
{{--                                                                    <input type="hidden" class="entry_id" value="{{ $entry->id }}">--}}
{{--                                                                    <input type="hidden" class="entry_code" value="{{$entry->item->item_description}}">--}}
{{--                                                                    <input type="hidden" class="code" value="{{$entry->code}}">--}}
{{--                                                                     <input type="hidden" class="code" value="{{$entry->item->alpha_code }}">--}}

{{--                                                                    <button class="btn btn-warning btn-icon-anim btn-square btn-xsm print" >--}}
{{--                                                                        <i class="glyphicon glyphicon-barcode"></i>--}}
{{--                                                                    </button>--}}
{{--                                                                </form>--}}
{{--                                                            @endif--}}

{{--                                                            @if( $entry->available_secondary_quantity > 0.01 && count($maintenance_requests))--}}
{{--                                                                <form onsubmit="return false" class="inline-block">--}}
{{--                                                                    <input type="hidden" class="entry_allocated"--}}
{{--                                                                           value="{{ $entry->id }}">--}}
{{--                                                                    <input type="hidden" class="allocated_qty"--}}
{{--                                                                           value="{{$entry->available_secondary_quantity}}">--}}
{{--                                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm btn_allocate">--}}
{{--                                                                        <i class="fa fa-lock"></i>--}}
{{--                                                                    </button>--}}
{{--                                                                </form>--}}
{{--                                                            @endif--}}

{{--                                                            @if( $entry->available_secondary_quantity && @$storeIssues)--}}
{{--                                                                <form onsubmit="return false" class="inline-block">--}}
{{--                                                                    <input type="hidden" class="hid_entry_id"--}}
{{--                                                                           value="{{ $entry->id }}">--}}
{{--                                                                    <input type="hidden" class="hid_free_qty"--}}
{{--                                                                           value="{{$entry->available_secondary_quantity}}">--}}
{{--                                                                    <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_issue_free_qty">--}}
{{--                                                                        <i class="fa fa-minus"></i>--}}
{{--                                                                    </button>--}}
{{--                                                                </form>--}}
{{--                                                            @endif--}}
{{--                                                            <a href="{{url('/maintenance')}}/Invoices/{{$entry->MaintenanceInvoice->id}}/download" target="_blank">--}}
{{--                                                                <button class="btn btn-default btn-icon-anim btn-square btn-xsm">--}}
{{--                                                                    <i class="fa fa-download"></i>--}}
{{--                                                                </button>--}}
{{--                                                            </a>--}}
{{--                                                        </td>--}}
{{--                                                    </tr>--}}
{{--                                                @empty--}}
{{--                                                @endforelse--}}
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

    <!-- Print Material Modal -->
    <div id="modal_bar_code" class="modal fade" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">  {{__('maintenance::maintenance.print_barcode')}} </h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        <div class="row" align="center" id="barPrint">
                                <div  align="center">
                                      <svg id="barCode"></svg>
                                 </div>
                                <div  align="center" id="code" style="font-family:fantasy;font-option:italic;font-size:16px;color:#000"></div>
                                <br>
                        </div>
                        <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label mb-10">{{__('vms::vehicle.bar_printer_type')}}</label>
                                <div class="radio-list">
                                    <div class="radio-inline pl-0">
                                        <span class="radio radio-primary">
                                            <input type="radio" name="barcode_printer_type" id="prntr_type_barcode" value="barcode" checked>
                                            <label for="prntr_type_barcode">{{__('vms::vehicle.bar_printer')}}</label>
                                        </span>
                                    </div>
                                    <div class="radio-inline">
                                        <span class="radio radio-primary">
                                            <input type="radio" name="barcode_printer_type" id="prntr_type_normal" value="normal">
                                            <label for="prntr_type_normal">{{__('vms::vehicle.norm_printer')}}</label>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                        <div class="form-group pt-30 col-md-2">
                            <button type="button" class="btn btn-primary btn-icon-anim" id="print">  {{__('maintenance::maintenance.print')}}</button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">  {{__('maintenance::maintenance.close')}}</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /Print Material Modal-->

   {{-- @if(@$storeIssues) --}}
     <!-- Issue Free Material Modal -->
    <div id="modal_issue_free_qty" class="modal fade"  role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('maintenance::maintenance.material_output')}}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        <form action="{{url('/maintenance')}}/issueFreeMaterial/{{@$storeIssues->id}}" method="post"
                              enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.item_name')}} </label>
                                    <select name="entry_id" id="entry_id" class="select2 form-control">
                                        @forelse($entries as $entry)
                                            <option value="{{$entry->id}}" @if($entry->id == old('id')) selected @endif>
                                                {{ $entry->item->item_description }}
                                                - {{ $entry->item->itemSecondaryUnit->unit_name_ar }}
                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">   {{__('maintenance::maintenance.quantity_needed')}} </label>
                                    <input name="quantity" id="quantity" type="number" min="0.0001" step="0.0001"
                                           class="form-control input-sm"
                                           value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif">
                                </div>

                            </div>

                            <div class="row">

                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">   {{__('maintenance::maintenance.order_paper_serial')}} </label>
                                    <input name="order_paper_serial" id="order_paper_serial" type="number" min="1" step="1"
                                           class="form-control input-sm"
                                           value="@if(old('order_paper_serial')){{ old('order_paper_serial') }}@endif" required>
                                </div>
                                {{--@if(@$storeIssues->type == 'maintenanceDaily')--}}
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.recived_by')}}</label>
                                    <select name="receiver" id="receiver" class="form-control select2"  required>
                                        <option value="">{{__('maintenance::maintenance.choose_emp')}}</option>
                                        @forelse($employees as $employee)
                                            <option value="{{$employee->id}}">{{ $employee->employee_number }} -- {{ $employee->employee_name }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                {{--@endif--}}
                            </div>

                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.notes')}}</label>
                                    <textarea name="issue_notes" id="issue_notes" class="form-control" rows="3" style="resize: none;">@if(old('issue_notes')){{ old('issue_notes') }}@endif</textarea>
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
   {{-- @endif --}}


     <!-- Allocating Material Modal -->
    <div id="modal_allocate" class="modal fade"  role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">   {{__('maintenance::maintenance.reserve_material_to_maintenance_order')}} </h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap" id="allocate">

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">  {{__('maintenance::maintenance.close')}}</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /Allocating Material Modal -->
