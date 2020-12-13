<div id="tab_add_request_item"
     class="tab-pane fade @if(!old('service_description')) active in @endif"
     role="tabpanel">
    <div class="form-wrap">

        <form action="{{url('/maintenance')}}/purchase_requests/{{$maintenancePurchaseRequest->id}}/addItem"
              method="post">
            @csrf
            <div class="form-body">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.request_type')}} </label>
                        <select name="PRType" id="PRType" class="select2 form-control"
                                required>
                            <option value=""> {{__('maintenance::maintenance.ChooseRequestFor')}} </option>
                            <option value="stock"> {{__('maintenance::maintenance.stock')}} </option>
                            <option value="maintenancejobOrder"> {{__('maintenance::maintenance.JobOrder')}}</option>
                            <option value="maintenanceRequest"> {{__('maintenance::maintenance.MaintenanceRequest')}}</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6" id="TypeSelect"></div>
                </div>
                <div class="row">
                    <div class="form-group col-md-4">
                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.item_name')}}</label>
                        <select name="store_item_id" id="store_item_id" required
                                class="select2" style="direction: ltr">
                            <option></option>
                            @forelse($storeItems as $storeItem)
                                <option value="{{$storeItem->id}}"
                                        @if($storeItem->id == old('store_item_id')) selected @endif>
                                    {{ $storeItem->item_description }}
                                    - {{ $storeItem->item_name_ar }}
                                </option>
                            @empty
                            @endforelse
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label class="control-label mb-10 text-left"> {{__('maintenance::maintenance.unit')}}</label>
                        <select name="units" id="units" required class="select2"
                                style="direction: ltr" disabled>

                        </select>
                    </div>

                    <div class="form-group col-md-2">
                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.quantity')}} </label>
                        <input name="quantity" id="quantity" type="number" min="1"
                               onkeypress="return (event.charCode == 8 || event.charCode == 0 || event.charCode == 13) ? null : event.charCode >= 48 && event.charCode <= 57"
                               max="" class="form-control input-sm"
                               value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif">
                    </div>
                    <div class="form-group col-md-2">
                        <label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.stock_quantity')}}</label>
                        <input name="stock_quantity" id="stock_quantity" type="text"
                               readonly class="form-control input-sm">
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="control-label mb-10 text-left">{{__('maintenance::maintenance.notes')}}</label>
                        <textarea name="item_notes" id="item_notes" class="form-control"
                                  rows="3" style="resize: none;"></textarea>
                    </div>
                </div>
            </div>
            <div class="form-group mb-0">
                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                    <span> {{__('maintenance::maintenance.add_purchase_item')}}</span>
                    <i class="fa fa-plus"></i>
                </button>
            </div>
        </form>

    </div>
</div>