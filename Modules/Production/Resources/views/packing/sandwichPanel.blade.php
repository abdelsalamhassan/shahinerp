
<form action="{{route('packingSandwichPanel.saveSandwichPanel',$packing->id)}}" method="post" id="frmGetDvPieces">
    @csrf
    <div class="row">
        <div id="sandwich_select" class="col-md-8">
            <label for="sp_item_id" class="control-label mb-10 text-left">{{__('Select Item')}}</label><br>
            <select name="sp_item_id"  id="sp_item_id" class="optional" >
                <option value=""></option>
                @foreach($sandwiches as $sandwich)
                    <option value="{{$sandwich->id}}"
                            @if($sandwich->id == old('sp_item_id'))selected @endif >
                        {{ $sandwich->product?->title_ar }} --  Issue Qt : ( {{$sandwich->count_of_pro}} )
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group pt-30 col-md-2">
            <button type="submit" id = "save_quantity" class="btn btn-primary btn-icon-anim">إضافة</button>
        </div>
    </div>

</form>

