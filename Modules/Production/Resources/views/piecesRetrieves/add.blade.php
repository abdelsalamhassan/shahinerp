
<form action="{{route('piecesRetrieves.store')}}" method="post">
    @csrf
    <div class="form-group col-md-4">

        <label class="control-label mb-10 text-left">{{__('Select Deliver  اختر طلبيه التسليم')}}</label>

        <select name="deliver_id" id="deliver_id" class="select2" required>

            @forelse($delivers as $deliver)

                <option value="{{$deliver->id}}"

                        @if($deliver->id == old('deliver_id'))

                        selected
                        @endif>

                    {{ $deliver->deliver_number }}

                </option>
            @empty
            @endforelse
        </select>
        <br><br><br><br>

        <label class="control-label mb-10 text-left">{{__('Select Retrieve  اختر المرتجع')}}</label>

        <select name="retrieve_id" id="retrieve_id" class="select2" required>

            @forelse($retrieves as $retrieve)

                <option value="{{$retrieve->id}}"

                        @if($retrieve->id == old('retrieve_id'))

                        selected
                        @endif>

                    {{ $retrieve->return_number }}

                </option>
            @empty
            @endforelse
        </select>

        <br><br><br><br>

        <label class="control-label mb-10 text-left">{{__('Select Piece BarCode  اخترالباركودوالمارك للقطعه')}}</label>

        <select name="retrieve_id" id="retrieve_id" class="select2" required>

            @forelse($pieces as $piece)

                <option value="{{$piece->id}}"

                        @if($piece->id == old('piece_id'))

                        selected
                        @endif>

                    {{ $piece->barcode }}-{{$piece->mark_id}}

                </option>
            @empty
            @endforelse
        </select>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary mt-30">Add PieceRetrieve</button>
    </div>
</form>

