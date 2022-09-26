

<form action="{{route('deliveryAccessories.store',$delivery->id)}}" method="post" id="frmGetDvPieces">
    @csrf
    <div class="row">
        <div class="form-group col-md-2">
            <h6>: Accessory Type </h6>

            <p>
                <input type="radio" name="content_type" value="metal" id="metal_radio"
                       style="vertical-align:middle; cursor: pointer;" />&nbsp;
                <label for="">Metal</label><br>

                <input type="radio" name="content_type" value="nonMetal" id="non_metal_radio"
                       style="vertical-align:middle; cursor: pointer;" checked/>&nbsp;
                <label for="">Non Metal</label>
            </p>
        </div>
        <div id="metal_select" style="display: none" class="col-md-5">
            <label for="item_metal_id" class="control-label mb-10 text-left">{{__('Select Item')}}</label><br>
            <select name="item_metal_id"  id="item_metal_id" class="select2 item_metal_id " >
{{--                <option value=""></option>--}}
                @foreach($metals as $metal)
                    <option value="{{$metal->id}}"
                            @if($metal->id == old('item_metal_id'))selected @endif >
                        {{ $metal->product?->description }} -- Project NO :( {{ $metal->project_number }} )--  Issue Qt : ( {{$metal->count_of_pro}} )
                    </option>

                @endforeach
            </select>
        </div>

        <div id="non_metal_select" style="display: none" class="col-md-6">
            <label for="non_metal_select"
                   class="control-label mb-10 text-left">{{__('Select Item')}}</label><br>
            <select name="item_non_metal_id"  id="item_non_metal_id" class="select2 item_non_metal_id "  >
{{--                <option value=""></option>--}}
                @foreach($nonMetals as $nonMetal)
                    <option value="{{$nonMetal->id}}"
                            @if($nonMetal->id == old('item_non_metal_id'))selected @endif > {{ $nonMetal->product?->description }} -- Project NO :  ( {{ $nonMetal->project_number }} )-- Issue Qt : ( {{$nonMetal->count_of_pro}} )

                        <div class="form-group col-md-6" id="issue_quantity">

                        </div>
                    </option>
                @endforeach
            </select>
        </div>

          <input type="hidden"  name="delivery_id" class="form-control"   value="{{$delivery->id}}" >
        <div class="form-group pt-30 col-md-2">
            <button type="submit" id = "save_quantity" class="btn btn-primary btn-icon-anim">إضافة</button>
        </div>
    </div>

</form>

