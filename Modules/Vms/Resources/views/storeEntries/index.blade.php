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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.enter_material_quantity_for_inventory')}}</h6>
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
                            <form action="/vms/StoreItemEntries" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.store_item_name')}}</label>
                                        <select name="store_item_id" name="store_item_id" class="select2 form-control" >
                                            @forelse($storeItems as $storeItem)
                                                <option value="{{$storeItem->id}}" @if($storeItem->id == old('store_item_id')) selected @endif>
                                                    {{--{{ $storeItem->itemType->item_type_ar }} -
                                                    {{ $storeItem->itemTrademark->item_trademark_ar }} -
                                                    {{ $storeItem->item_specifications }}--}}
                                                    {{ $storeItem->item_description_ar }} - {{ $storeItem->itemUnit->item_unit_ar }}
                                                </option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchase_requester')}}</label>
                                        <select name="purchase_requester_id" name="purchase_requester_id" class="select2 form-control" >
                                            @forelse($requesters as $requester)
                                                <option value="{{$requester->id}}" @if($requester->id == old('purchase_requester_id')) selected @endif>{{$requester->purchase_requester_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.request_number')}}</label>
                                        <select name="purchase_request_id" name="purchase_request_id" class="select2 form-control" >
                                            @forelse($requests as $request)
                                                <option value="{{$request->id}}" @if($request->id == old('purchase_request_id')) selected @endif>{{$request->request_number }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.invoice_number')}}</label>
                                        <select name="purchase_invoice_id" name="purchase_invoice_id" class="select2 form-control" >
                                            @forelse($invoices as $invoice)
                                                <option value="{{$invoice->id}}" @if($invoice->id == old('purchase_invoice_id')) selected @endif>{{$invoice->invoice_number }} - {{$invoice->supplier->supplier_name_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.using_for')}}</label>
                                        <select name="vehicle_id" id="vehicle_id" class="form-control" >
                                            <option></option>
                                            @forelse($vehicles as $vehicle)
                                                <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif >{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.quantity')}}</label>
                                        <input name="quantity" id="quantity" type="number" min="1" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="attachment_notes" class="control-label mb-10">{{__('vms::vehicle.attachment')}}</label>
                                        <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                            <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                <input type="file" name="entry_attachment" id="entry_attachment" class="upload" >
                                            </span>
                                            <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}} </span></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.notes')}} </label>

                                        <textarea name="entry_notes" id="entry_notes" class="form-control" rows="3" style="resize: none;"></textarea>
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
        </div>
    </div>
    <!-- /Form Row -->

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.inventory_entries')}}</h6>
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
                                            {{--<th>{{__('vms::vehicle.store_item_name')}}</th>--}}
                                            <th>{{__('vms::vehicle.item_type')}}</th>
                                            <th>{{__('vms::vehicle.part_number')}}</th>
                                            <th>{{__('vms::vehicle.trade_mark')}}</th>
                                            <th>{{__('vms::vehicle.quantity')}}</th>
                                            <th>{{__('vms::vehicle.request_number')}}</th>
                                            <th>{{__('vms::vehicle.invoice_number')}}</th>
                                            <th>{{__('vms::vehicle.supplier')}}</th>
                                            <th>{{__('vms::vehicle.piece_price')}}</th>
                                            <th>{{__('vms::vehicle.total_price')}}</th>
                                            <th>{{__('vms::vehicle.purchase_for')}}</th>
                                            <th>{{__('vms::vehicle.purchase_requester')}}</th>
                                            <th>{{__('vms::vehicle.process_type')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($storeEntries as $entry)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $entry->storeItem->itemType->item_type_name }}</td>
                                            <td>{{ $entry->storeItem->item_specifications }}</td>
                                            <td>{{ $entry->storeItem->itemTrademark->trademark_name }}</td>
                                            {{--<td>{{ $entry->storeItem->item_description_ar }}</td>--}}
                                            <td>{{$entry->quantity}}</td>
                                            <td>{{$entry->purchaseRequest->request_number}}</td>
                                            <td>{{$entry->purchaseInvoice->invoice_number}}</td>
                                            <td>{{$entry->purchaseInvoice->supplier->supplier_name_ar}}</td>
                                            <td>{{$entry->unit_price}}</td>
                                            <td>{{$entry->total_price}}</td>
                                            <td>
                                                @if($entry->vehicle)
                                                    {{$entry->vehicle->vehicle_plate_no_ar.' '.$entry->vehicle->vehicle_plate_char_ar }}
                                                @else
                                                    {{__('vms::vehicle.workshop')}}
                                                @endif
                                            </td>
                                            <td>@if($entry->purchaseRequester){{$entry->purchaseRequester->purchase_requester_ar}}@else{{__('--')}}@endif</td>
                                            <td>
                                                @if($entry->is_opening_balance)
                                                 {{__('vms::vehicle.opening_balance')}}
                                                @else
                                                    {{__('vms::vehicle.material_entry')}}
                                                @endif
                                            </td>
                                            <td>{{$entry->user->name}}</td>
                                            <td>{{$entry->created_at}}</td>
                                            <td>
                                                @if($entry->entry_attachment)
                                                    <a href="/vms/StoreItemEntries/{{$entry->id}}/download" target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-download"></i>
                                                        </button>
                                                    </a>
                                                    @else
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm" onclick="uploadAttachment('{{$entry->id}}')">
                                                        <i class="fa fa-upload"></i>
                                                    </button>
                                                @endif
                                                {{--<a href="/vms/StoreItems/{{$storeItem->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>--}}
                                                <form class="inline-block frm_del_vClassification" method="post" action="/vms/StoreItemEntries/{{$entry->id}}">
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


    <!-- Vehicle Attachments Modal -->
    <div id="entry_attachment_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.attachments_material_entry')}}</h5>
                </div>
                <div class="modal-body">
                    <form id="frm_add_entry_attachment" method="post" action="" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="attachment_notes" class="control-label mb-10">{{__('vms::vehicle.attachment')}}</label>
                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                <input type="file" name="add_entry_attachment" id="add_entry_attachment" class="upload" required>
                            </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add_attachment')}}</button>
                        </div>
                    </form>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $('select#vehicle_id').select2({
                placeholder: '{{__('vms::vehicle.workshop_inventory')}}',
                allowClear:true
            }).trigger('change');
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

        function uploadAttachment(entry_id) {

            action_url = '/vms/StoreItemEntries/'+entry_id+'/upload';
            $('form#frm_add_entry_attachment').attr('action',action_url);
            $('div#entry_attachment_modal').modal();
        }
    </script>
@endsection
@section('addScripts')
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>
@endsection
