<form action="{{route('deliveries.store')}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('Job Number')}}</label>
            <select  class="optional" required name="job_id" id="job_id">
            @foreach ($job as $item)
                <option value=""></option>
                <option value="{{$item->id}}">{{$item->contract->Name}}</option>
            @endforeach
            </select>
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('Vechile plate No.')}}</label>
            <select  class="optional" required name="vehicle_id" id="vehicle_id">
            @foreach ($vechiles as $item)
                <option value=""></option>
                <option value="{{$item->id}}">{{$item->plate_number}}</option>
            @endforeach
            </select>
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('Driver Name')}}</label>
            <select  class="optional" required name="driver_id" id="driver_id">
            @foreach ($drivers as $item)
                <option value=""></option>
                <option value="{{$item->id}}">{{$item->employee_identity}}-{{$item->employee_name_en}}</option>
            @endforeach
            </select>
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('Delivery Note Number')}}</label>
            <input type="number" name="delivery_note_number" class="form-control" value="{{old('delivery_note_number')}}" />
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('Delivery Date')}}</label>
            <input type="date"  name="delivery_date" class="form-control" value="{{old('delivery_date')}}"/>
        </div>

        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('Departure Date')}}</label>
            <input type="datetime-local" name="departure_date" class="form-control" value="{{old('departure_date')}}"/>
        </div>

        {{-- <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('Arrival Date')}}</label>
            <input type="datetime-local" name="arrival_date" class="form-control" value="{{old('arrival_date')}}"/>
        </div> --}}

        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('Departure kilometres')}}</label>
            <input type="number" name="departure_km" class="form-control" value="{{old('departure_km')}}"/>
        </div>
        {{-- <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('Arrival kilometres')}}</label>
            <input type="number" name="arrival_km" class="form-control" value="{{old('arrival_km')}}"/>
        </div> --}}
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('Delivery Note File')}}</label>
            <input type="file" name="delivery_note_file" class="form-control" />
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__(' Weight Onload')}}</label>
            <input type="text" name="weight_onload" class="form-control" />
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__(' Weight Noload')}}</label>
            <input type="text" name="weight_noload" class="form-control" />
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-6">
            <label class="control-label mb-10 text-left">{{__('Delivery Notes')}}</label>
            <textarea name="notes" id="delivery_notes" class="form-control"></textarea>
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-2">
            <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Add</button>
        </div>
    </div>

</form>





