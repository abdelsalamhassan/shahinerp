
<form action="{{route('foremen.store')}}" method="post">
    @csrf
    <div class="form-group col-md-4">
        <label class="control-label mb-10 text-left">{{__('Select Foreman')}}</label>

            <select name="user_id" id="user_id" class="select2" required>

                @forelse($users as $user)

                    <option value="{{$user->id}}" @if($user->id == old('user_id'))    selected   @endif>

                        {{ $user->name }}

                    </option>
                @empty
                @endforelse
            </select>
    </div>
    <div class="form-group col-md-4">
        <label class="control-label mb-10 text-left">{{__('Select Area')}}</label>

            <select name="area_id" id="area_id" class="select2" required>

                @forelse($areas as $area)

                    <option value="{{$area->id}}"  @if($area->id == old('area_id'))  selected   @endif>

                        {{$area->ar_name}}

                    </option>
                @empty
                @endforelse
            </select>
    </div>

    <div class="form-group">

        <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Add</button>
    </div>
</form>

