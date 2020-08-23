<form action="{{url('/vms')}}/StoreItemTypes" method="post">
    @csrf
    <div class="form-group">
        <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_classification')}}</label>
        <select name="item_classification_id" name="item_classification_id" class="select2 form-control" >
            @forelse($itemClassifications as $itemClassification)
                <option value="{{$itemClassification->id}}" @if($itemClassification->id == old('item_classification_id')) selected @endif>{{$itemClassification->item_class_name }}</option>
            @empty
            @endforelse
        </select>
    </div>
    <div class="form-group">
        <label class="control-label mb-10 text-left">{{__('vms::vehicle.ItemTypeAR')}}</label>
        <input name="item_type_ar" type="text" class="form-control input-sm" value="{{ old('item_type_ar') }}" required>
    </div>
    <div class="form-group">
        <label class="control-label mb-10 text-left">{{__('vms::vehicle.ItemTypeEN')}}</label>
        <input name="item_type_en" type="text" class="form-control input-sm" value="{{ old('item_type_en') }}" required>
    </div>
    <div class="form-group mb-0">
        <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.save')}}</button>
    </div>
</form>
