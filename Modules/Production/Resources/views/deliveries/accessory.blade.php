
<form action="{{route('deliveryAccessories.store',$delivery->id)}}" method="post" id="frmGetDvPieces">
    @csrf
    <div class="row">
        <div class="form-group col-md-2">
            <h6>: Accesory Type</h6>
            <p>
                <input type="radio" name="content_type" value="metal" id="metal_radio"
                       style="vertical-align:middle; cursor: pointer;" />&nbsp;
                <label for="">Metal</label><br>

                <input type="radio" name="content_type" value="nonMetal" id="non_metal_radio"
                       style="vertical-align:middle; cursor: pointer;" checked/>&nbsp;
                <label for="">Non Metal</label>
            </p>
        </div>
        <div id="metal_select" style="display: none" class="col-md-4">
            <label for="metal_select" class="control-label mb-10 text-left">{{__('Select Item')}}</label><br>
            <select name="item_metal_id"  id="item_metal_id" class="select2 item_metal_id" >
                <option value=""></option>
                @foreach($metals as $metal)
                    <option value="{{$metal->id}}"
                            @if($metal->id == old('item_metal_id'))selected @endif >
                        {{ $metal->product?->description }} -- Available : ( {{$metal->count_of_pro}} )
                    </option>
                @endforeach
            </select>
        </div>

        <div id="non_metal_select" style="display: none" class="col-md-4">
            <label for="non_metal_select"
                   class="control-label mb-10 text-left">{{__('Select Item')}}</label><br>
            <select name="item_non_metal_id"  id="item_non_metal_id" class="select2 item_non_metal_id"  >
                <option value=""></option>
                @foreach($nonMetals as $nonMetal)
                    <option value="{{$nonMetal->id}}"
                            @if($nonMetal->id == old('item_non_metal_id'))selected @endif > {{ $nonMetal->product?->description }} -- Available : ( {{$nonMetal->count_of_pro}} )
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2" id="issue_quantity">
            <label for="customer_input_text1"
                   class="control-label mb-10 text-left">Qunatity</label>
            <input type="number" name="quantity" value="{{old('quantity')}}" step="1" class="form-control" required>
        </div>
        <input type="hidden"  name="delivery_id" class="form-control" hidden  value="{{$delivery->id}}" required>
        <div class="form-group pt-30 col-md-2">
            <button type="submit" id = "save_quantity" class="btn btn-primary btn-icon-anim">إضافة</button>
        </div>
    </div>
</form>






<!-- Issue Free Material Modal -->
<div id="modal_issue_free_qty" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
     aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <div class="form-wrap">
                    <form action="{{route('deliveryAccessories.store' , $delivery->id)}}" method="post"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="row">
{{--                            <div class="form-group col-md-6">--}}
{{--                                <label class="control-label mb-10 text-left">إسم الصنف</label>--}}
{{--                                <select name="item_id" id="item_id" class="select2 form-control">--}}
{{--                                    @forelse($metals as $metal)--}}
{{--                                        <option value="{{$metal->id}}" @if($metal->id == old('id')) selected @endif>--}}
{{--                                            {{ $metal->project_number }}--}}
{{--                                            - {{ $metal->count_of_pro }}--}}
{{--                                        </option>--}}
{{--                                    @empty--}}
{{--                                    @endforelse--}}
{{--                                </select>--}}
{{--                            </div>--}}
{{--                            <div class="form-group col-md-6">--}}
{{--                                <label class="control-label mb-10 text-left">إسم الصنف</label>--}}
{{--                                <select name="item_id" id="item_id" class="select2 form-control">--}}
{{--                                    @forelse($product_projects as $project)--}}
{{--                                        <option value="{{$project->id}}" @if($project->id == old('id')) selected @endif>--}}
{{--                                            {{ $project->project_number }}--}}
{{--                                        </option>--}}
{{--                                    @empty--}}
{{--                                    @endforelse--}}
{{--                                </select>--}}
{{--                            </div>--}}

                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">الكمية المتاحة</label>
                                <input name="quantity" id="quantity" type="number" min="0.0001" step="0.0001"
                                       class="form-control input-sm"
                                       value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif" disabled>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label mb-10 text-left">الكمية المطلوبة</label>
                                <input name="quantity" id="quantity" type="number" min="0.0001" step="0.0001"
                                       class="form-control input-sm"
                                       value="@if(old('quantity')){{ old('quantity') }}@else{{'1'}}@endif">
                            </div>

                        </div>

                        <div class="form-group pt-30 col-md-2">
                            <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
