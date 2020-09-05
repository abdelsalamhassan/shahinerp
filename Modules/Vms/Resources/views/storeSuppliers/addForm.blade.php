<form action="{{url('/vms')}}/StoreSuppliers" method="post">
    @csrf
    <div class="form-group">
        <label class="control-label mb-10 text-left">{{__('vms::vehicle.arabic_supplier_name')}}</label>
        <input name="supplier_name_ar" type="text" class="form-control input-sm" value="{{ old('supplier_name_ar') }}" required>
    </div>
    <div class="form-group">
        <label class="control-label mb-10 text-left">{{__('vms::vehicle.english_supplier_name')}} </label>
        <input name="supplier_name_en" type="text" class="form-control input-sm" value="{{ old('supplier_name_en') }}" required>
    </div>
    <div class="form-group">
        <label class="control-label mb-10 text-left">{{__('vms::vehicle.supplier_address')}}</label>
        <input name="supplier_address" type="text" class="form-control input-sm" value="{{ old('supplier_address') }}" >
    </div>
    <div class="form-group">
        <label class="control-label mb-10 text-left">{{__('vms::vehicle.supplier_phone_number')}}</label>
        <input name="supplier_phone" type="text" class="form-control input-sm" value="{{ old('supplier_phone') }}" >
    </div>
    <div class="form-group mb-0">
        <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
    </div>
</form>
