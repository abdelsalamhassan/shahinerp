
<div class="form-body">
    <div class="row">
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">نوع الصنف</label>
            <div class="radio-list">
                <div class="radio-inline pl-0">
                                                <span class="radio radio-primary">
                                                    <input type="radio" class="radBillableType" name="billable_type" id="billable_type_service" value="Service" @if(is_null(old('billable_type')) || old('billable_type')=="Service")checked @endif>
                                                    <label for="billable_type_service">خدمات</label>
                                                </span>
                </div>
                <div class="radio-inline">
                                                <span class="radio radio-primary">
                                                    <input type="radio" class="radBillableType" name="billable_type" id="billable_type_product" value="Product" @if(old('billable_type')=="Product")checked @endif>
                                                    <label for="billable_type_product">مواد خام أو منتجات</label>
                                                </span>
                </div>
            </div>
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">
                {{__('إسم الصنف')}}
            </label>
            <div id="div_billable_service">
                <select name="billable_id" id="billable_service_id"
                        class="select2"
                        style="direction: ltr">
                    @forelse($services as $service)
                        <option value="{{$service->id}}"
                                @if($service->id == old('billable_id') && old('billable_type')=="Service") selected @endif>
                            {{ $service->name_ar }}
                        </option>
                    @empty
                    @endforelse
                </select>
            </div>
            <div id="div_billable_product" class="{{is_null(old('billable_type')) || old('billable_type')=="Service"?'hide':''}}">
                <select name="billable_id" id="billable_product_id"
                        class="select2"
                        style="direction: ltr">
                    @forelse($products as $product)
                        <option value="{{$product->id}}"
                                @if($product->id == old('billable_id') && old('billable_type')=="Product") selected @endif>
                            {{ $product->name_ar }}
                        </option>
                    @empty
                    @endforelse
                </select>
            </div>
        </div>
        <div class="form-group col-md-6">
            <label class="control-label mb-10 text-left">{{__('وصف الصنف')}}</label>
            <input name="service_description" id="service_description" type="text" class="form-control input-sm" value="@if(old('service_description')){{ old('service_description') }}@endif" >
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('الكمية')}}</label>
            <input name="quantity" id="quantity" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" >
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('سعر الوحدة')}}</label>
            <input name="unit_price" id="unit_price" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0'}}@endif" >
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('الإجمالى قبل الخصم')}}</label>
            <input name="total_amount" readonly id="total_amount" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0'}}@endif" >
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('إجمالى الخصم')}}</label>
            <input name="total_discount" id="total_discount" type="number" min="0" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0'}}@endif" >
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('الإجمالى بدون ضريبة')}}</label>
            <input name="total_amount_no_vat" readonly id="total_amount_no_vat" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('unit_price_without_vat')){{ old('unit_price_without_vat') }}@else{{'0'}}@endif" >
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">
                {{__('عملة الفاتورة')}}
            </label>
            <select name="amount_currency_id" id="amount_currency_id" required class="select2" style="direction: ltr">
                @forelse($currencies as $currency)
                    <option value="{{$currency->id}}" @if($currency->is_default || $currency->id == old('amount_currency_id')) selected @endif>
                        {{ $currency->name_ar }} ({{ $currency->code_ar }})
                    </option>
                @empty
                @endforelse
            </select>
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">
                {{__('عملة الضريبة')}}
            </label>
            <select name="vat_currency_id" id="vat_currency_id" required class="select2" style="direction: ltr">
                @forelse($currencies as $currency)
                    <option value="{{$currency->id}}" @if($currency->is_default) selected @else disabled @endif>
                        {{ $currency->name_ar }} ({{ $currency->code_ar }})
                    </option>
                @empty
                @endforelse
            </select>
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('معدل العملة')}}</label>
            <input name="currency_rate" id="currency_rate" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('currency_rate')){{ old('currency_rate') }}@else{{'1.00'}}@endif" >
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('نسبة الضريبة')}}</label>
            <input name="vat_percentage" id="vat_percentage" type="number" min="0" step="0.0001" class="form-control input-sm" value="@if(old('vat_percentage')){{ old('vat_percentage') }}@else{{config('custom.percentage')}}@endif" >
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('قيمة الضريبة')}}</label>
            <input name="vat_amount" readonly id="vat_amount" type="number" min="0" step="0.0001" class="form-control input-sm" value="@if(old('vat_amount')){{ old('vat_amount') }}@else{{'0'}}@endif" >
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('الإجمالى مع الضريبة')}}</label>
            <input name="total_amount_with_vat" readonly id="total_amount_with_vat" type="number" min="0.0001" step="0.0001" class="form-control input-sm" value="@if(old('total_amount_with_vat')){{ old('total_amount_with_vat') }}@else{{'0'}}@endif" >
        </div>
        <div class="form-group mt-30 col-md-2">
            <button type="submit" class="btn btn-primary btn-icon-anim">
                <i class="fa fa-floppy-o"></i>
                حفظ البيانات
            </button>
        </div>
    </div>
</div>
