
<form action="{{route('packingAccessories.saveAccessory',$packing->id)}}" method="post" id="frmGetDvAccessory">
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
        <div class="col-md-2">
            <label for="start_date"  class="control-label mb-10 text-left">From Date</label>
            <input name="from_date" id="from_date" type="date" class="form-control txt_date_input" value="{{old('from_date')}}" required>
            <input type="hidden" name="packingID" id= "packingID" value="{{$packing->id}}" >
        </div>
        <div id="metal_select" style="display: none" class="col-md-5">
            <label for="item_metal_id" class="control-label mb-10 text-left">{{__('Select Item')}}</label><br>
            <select name="item_metal_id"  id="item_metal_id" class="select2 item_metal_id " >

            </select>
        </div>

        <div id="non_metal_select" style="display: none" class="col-md-6">
            <label for="non_metal_select"
                   class="control-label mb-10 text-left">{{__('Select Item')}}</label><br>
            <select name="item_non_metal_id"  id="item_non_metal_id" class="select2 item_non_metal_id "  >

            </select>
        </div>

        <div class="form-group pt-30 col-md-2">
            <button type="submit" id = "save_quantity" class="btn btn-primary btn-icon-anim">Add Accessory</button>
        </div>
    </div>

</form>

