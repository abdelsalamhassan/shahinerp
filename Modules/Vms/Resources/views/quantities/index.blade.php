@extends('layouts.main')

@section('pageContent')

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.StoreItemQuantities')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div  class="pills-struct">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="store_quantities_tab_menu">
                                <li class="active" role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="free_quantities_tab_lnk" href="#free_quantities_table_tab">{{__('vms::vehicle.StoreQuantities')}}</a></li>
                                <li role="presentation"><a  data-toggle="tab" id="reserved_quantities_table_lnk" role="tab" href="#reserved_quantities_table_tab" aria-expanded="false">{{__('vms::vehicle.VehicleItems')}}</a></li>
                            </ul>
                            <div class="tab-content" id="store_quantities_tab">
                                <div id="free_quantities_table_tab" class="tab-pane fade active in" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table class="table table-condensed table-hover table-bordered display txt-center datatables" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{__('vms::vehicle.item_type')}}</th>
                                                    <th>{{__('vms::vehicle.part_number')}}</th>
                                                    <th>{{__('vms::vehicle.trade_mark')}}</th>
                                                    {{--<th>{{__('vms::vehicle.item_name')}}</th>--}}
                                                    <th>{{__('vms::vehicle.unit')}}</th>
                                                    <th>{{__('vms::vehicle.quantity')}}</th>
                                                    <th>{{__('vms::vehicle.options')}}</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @forelse($itemsFreeQuantities as $freeQuantity)
                                                    <tr>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>{{ $freeQuantity->itemType->item_type_name }}</td>
                                                        <td>{{ $freeQuantity->item_specifications }}</td>
                                                        <td>{{ $freeQuantity->itemTrademark->trademark_name }}</td>
                                                        {{--<td>{{ $freeQuantity->item_description }}</td>--}}
                                                        <td>{{ $freeQuantity->itemUnit->item_unit_name }}</td>
                                                        <td>{{ floatval($freeQuantity->itemFreeQuantity())}}</td>
                                                        <td>
                                                            {{--<a href="/vms/StoreItemQuantities/{{$freeQuantity->id}}/newEntry" target="_blank" title="{{__('vms::vehicle.add_quantity')}}">
                                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                                    <i class="fa fa-plus"></i>
                                                                </button>
                                                            </a>--}}
                                                            @if( $freeQuantity->itemFreeQuantity() )
                                                                <form onsubmit="return false" class="inline-block">
                                                                    <input type="hidden" class="hid_store_item_id" value="{{ $freeQuantity->id }}">
                                                                    <input type="hidden" class="hid_free_qty" value="{{ intval($freeQuantity->itemFreeQuantity())}}">
                                                                    <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_issue_free_qty">
                                                                        <i class="fa fa-minus"></i>
                                                                    </button>
                                                                </form>
                                                                @else
                                                                {{'--'}}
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
                                <div id="reserved_quantities_table_tab" class="tab-pane fade" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table class="table table-condensed table-hover table-bordered display txt-center datatables" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{__('vms::vehicle.item_type')}}</th>
                                                    <th>{{__('vms::vehicle.part_number')}}</th>
                                                    <th>{{__('vms::vehicle.trade_mark')}}</th>
                                                    {{--<th>{{__('vms::vehicle.item_name')}}</th>--}}
                                                    <th>{{__('vms::vehicle.unit')}}</th>
                                                    <th>{{__('vms::vehicle.quantity')}}</th>
                                                    <th>{{__('vms::vehicle.itemFor')}}</th>
                                                    <th>{{__('vms::vehicle.options')}}</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @forelse($itemsReservations as $reservation)
                                                    @foreach($reservation->itemReservedQuantities as $reservedQuantity)
                                                    <tr>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>{{ $reservation->itemType->item_type_name }}</td>
                                                        <td>{{ $reservation->item_specifications }}</td>
                                                        <td>{{ $reservation->itemTrademark->trademark_name }}</td>
                                                        {{--<td>{{ $reservation->item_description }}</td>--}}
                                                        <td>{{ $reservation->itemUnit->item_unit_name }}</td>
                                                        <td>{{ floatval($reservedQuantity->available_quantity) }}</td>
                                                        <td>
                                                            {{ $reservedQuantity->vehicle->plate_number }}</td>
                                                        <td>
                                                            @if( $reservedQuantity->available_quantity )
                                                                <form onsubmit="return false" class="inline-block">
                                                                    <input type="hidden" class="hid_item_id" value="{{ $reservation->id }}">
                                                                    <input type="hidden" class="hid_vehicle_id" value="{{ $reservedQuantity->vehicle->id }}">
                                                                    <input type="hidden" class="hid_qty_id" value="{{ $reservedQuantity->id }}">
                                                                    <input type="hidden" class="hid_qty" value="{{ $reservedQuantity->available_quantity}}">
                                                                    <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_issue_reserved_qty">
                                                                        <i class="fa fa-minus"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @endforeach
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
    <!-- /DataTable Row -->

    @include('vms::storeIssues.issuesTable')

    <!-- Issue Free Material Modal -->
    <div id="modal_issue_free_qty" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.issueStoreItems')}}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        <form action="/vms/StoreItemIssues/IssueFreeMaterial" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_name')}}</label>
                                    <select name="store_item_id" id="store_item_id" class="select2 form-control" >
                                        @forelse($storeItems as $storeItem)
                                            <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>

                                                {{ $storeItem->item_description }} - {{ $storeItem->itemUnit->item_unit_name }}
                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.issueFor')}}</label>
                                    <select name="vehicle_id" id="vehicle_id" class="form-control select2">
                                        @forelse($vehicles as $vehicle)
                                            <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{ $vehicle->plate_number }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.required_quantity')}}</label>
                                    <input name="quantity" id="quantity" type="number" min="1" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="attachment_notes" class="control-label mb-10">{{__('vms::vehicle.attachment')}}</label>
                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                        <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                        <input type="file" name="issue_attachment" id="issue_attachment" class="upload" >
                                    </span>
                                        <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}} </span></a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>

                                    <textarea name="issue_notes" id="issue_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                </div>
                            </div>
                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Issue Reserved Material Modal -->
    <div id="modal_issue_reserved_qty" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.issueStoreItems')}}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        <form action="/vms/StoreItemIssues/IssueReservedMaterial" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="quantity_id" id="hid_issue_qty_id" required >
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_name')}}</label>
                                    <select disabled name="store_item_id" id="issue_store_item_id" class="select2 form-control" >
                                        @forelse($storeItems as $storeItem)
                                            <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                {{ $storeItem->item_description }} - {{ $storeItem->itemUnit->item_unit_name }}
                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{trans('issueFor')}}</label>
                                    <select name="vehicle_id" id="issue_vehicle_id" class="form-control select2">
                                        @forelse($vehicles as $vehicle)
                                            <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{ $vehicle->plate_number }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.request_quantity')}}</label>
                                    <input name="quantity" id="quantity" type="number" min="1" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="attachment_notes" class="control-label mb-10">{{__('vms::vehicle.attachment')}}</label>
                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                        <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                        <input type="file" name="issue_attachment" id="issue_attachment" class="upload" >
                                    </span>
                                        <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> {{__('vms::vehicle.delete')}}</span></a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}}</label>

                                    <textarea name="issue_notes" id="issue_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                </div>
                            </div>
                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $('body').on('click','button.btn_issue_free_qty',function () {
                var item_id = parseInt($(this).parent().find('input.hid_store_item_id').val());
                var qty     = parseInt($(this).parent().find('input.hid_free_qty').val());
                if(isNaN(item_id) || isNaN(qty) || item_id < 1 || qty <1){
                    showError('{{__('vms::vehicle.wrong')}}','{{__('vms::vehicle.failure_message')}}');

                }else{
                    $('select#store_item_id option').attr('disabled',true);
                    $("select#store_item_id option[value='"+item_id+"']").attr('disabled',false);
                    $('select#store_item_id').val(item_id).select2().trigger('change');
                    $('input#quantity').attr('max',qty).val(qty);
                    $('div#modal_issue_free_qty').modal();
                }
            });

            $('body').on('click','button.btn_issue_reserved_qty',function () {
                var item_id     = parseInt($(this).parent().find('input.hid_item_id').val());
                var vehicle_id  = parseInt($(this).parent().find('input.hid_vehicle_id').val());
                var qty_id      = parseInt($(this).parent().find('input.hid_qty_id').val());
                var qty         = parseInt($(this).parent().find('input.hid_qty').val());
                if(isNaN(item_id) || isNaN(vehicle_id) || isNaN(qty_id) || isNaN(qty) || item_id < 1 || vehicle_id <1 || qty_id < 1 || qty <1){
                    showError('{{__('vms::vehicle.wrong')}}','{{__('vms::vehicle.failure_message')}}');

                }else{
                    $('select#issue_store_item_id').val(item_id).trigger('change');

                    $('select#issue_vehicle_id option').attr('disabled',true);
                    $("select#issue_vehicle_id option[value='"+vehicle_id+"']").attr('disabled',false);
                    $('select#issue_vehicle_id').val(vehicle_id).select2().trigger('change');

                    $('input#hid_issue_qty_id').val(qty_id);
                    $('input#quantity').attr('max',qty).val(qty);
                    $('div#modal_issue_reserved_qty').modal();
                }
            });
        });
    </script>
    @include('vms::storeIssues.jscript')
@endsection
