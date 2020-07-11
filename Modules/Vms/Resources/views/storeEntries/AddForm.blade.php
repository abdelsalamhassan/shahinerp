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
                        <form action="{{url('/vms')}}/StoreItemEntries" method="post" enctype="multipart/form-data">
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
