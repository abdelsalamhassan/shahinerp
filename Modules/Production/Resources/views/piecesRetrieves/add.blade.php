
<form action="{{route('piecesRetrieves.store',$retrieve->id)}}" method="post">
    @csrf
    <div class="row">
    <div class="form-group col-md-4">
        <label class="control-label mb-10 text-left">{{__('Select Deliver')}}</label>

        <select name="deliver_id" id="deliver_id" class="select2" required>

            @forelse($delivers as $deliver)

                <option value="{{$deliver->id}}"

                        @if($deliver->id == old('deliver_id'))

                        selected
                        @endif >

                    {{ $deliver->delivery_note_number }}

                </option>
            @empty
            @endforelse
        </select>
    </div>

        <div class="form-group col-md-4">
        <label class="control-label mb-10 text-left">{{__('Select Piece BarCode')}}</label>

        <select name="piece_id" id="piece_id" class="select2" required>

            @forelse($pieces as $piece)

                <option value="{{$piece->id}}"

                        @if($piece->id == old('piece_id'))

                        selected
                        @endif
                >

                    {{ $piece->barcode }}-{{$piece->mark_id}}

                </option>
            @empty
            @endforelse
        </select>
    </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <button type="submit" class="btn btn-primary mt-30">Add PieceRetrieve</button>

                <a href="{{route('retrieves.index')}}" class="btn btn-default btn-icon-anim mt-30">
                    <span>Back To Retrieve Page</span>
                    <i class="fa fa-ban"></i>
                </a>
            </div>
        </div>
    </div>
</form>

