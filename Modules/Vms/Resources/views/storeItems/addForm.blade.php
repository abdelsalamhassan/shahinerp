<form action="{{url('/vms')}}/StoreItems" method="post">
    @csrf
    <div class="row">
        <div class="form-group col-md-2">

            <label class="control-label mb-10 text-left">
                {{__('vms::vehicle.item_type')}}
                <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Item Type" id="add_item_type_modal_btn"></i>
            </label>

            <select name="item_type_id" id="item_type_id" class="select2 form-control" >
                @forelse($itemTypes as $itemType)
                    <option value="{{$itemType->id}}" @if($itemType->id == old('item_type_id')) selected @endif>{{$itemType->item_type_name }}</option>
                @empty
                @endforelse
            </select>
        </div>
        {{--<div class="form-group col-md-2">

			<label class="control-label mb-10 text-left">{{__('vms::vehicle.trade_mark')}}</label>

			<select name="item_trademark_id" id="item_trademark_id" class="select2 form-control" >
				@forelse($itemTrademarks as $itemTrademark)
					<option value="{{$itemTrademark->id}}" @if($itemTrademark->id == old('item_trademark_id')) selected @endif>{{$itemTrademark->trademark_name }}</option>
				@empty
				@endforelse
			</select>
		</div>
		<div class="form-group col-md-2">

			<label class="control-label mb-10 text-left">{{__('vms::vehicle.item_descriptions')}}</label>

			<input name="item_specifications" id="item_specifications" type="text" class="form-control input-sm" value="{{ old('item_specifications') }}">
		</div>--}}
        <div class="form-group col-md-2">

            <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_code')}}</label>

            <input name="item_code" id="item_code" type="text" class="form-control input-sm" value="{{ old('item_code') }}" required >
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-2">

            <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_description')}}</label>
            <input name="item_desc" id="item_desc" type="text" class="form-control input-sm" value="{{ old('item_desc') }}" readonly required >
        </div>
        <div class="form-group col-md-2">
            <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_unit')}}</label>

            <select name="item_unit_id" name="item_unit_id" class="select2 form-control" >
                @forelse($units as $itemUnit)
                    <option value="{{$itemUnit->id}}" @if($itemUnit->id == old('item_unit_id')) selected @endif>{{$itemUnit->item_unit_name }}</option>
                @empty
                @endforelse
            </select>
        </div>
        <div class="form-group col-md-2">

            <label class="control-label mb-10 text-left">{{__('vms::vehicle.maxQuantity')}}</label>

            <input name="maximum_quantity" type="number" step="1" class="form-control input-sm" value="{{ old('maximum_quantity') }}" >
        </div>
        <div class="form-group pt-30 col-md-2">
            <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
        </div>
    </div>
</form>
