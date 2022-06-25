<form action="{{route('deliveries.store')}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="form-group col-sm-4">
            <label class="control-label mb-10 text-left">{{__('Delivery Date')}}</label>
            <input type="date"  name="delivery_date" class="form-control" />
        </div>
        <div class="form-group col-sm-4">
            <label class="control-label mb-10 text-left">{{__('Delivery Note Number')}}</label>
            <input type="number" name="delivery_note_number" class="form-control" />
        </div>
        {{-- <div class="form-group col-sm-4">
            <label class="control-label mb-10 text-left">{{__('Departure Date')}}</label>
            <input type="datetime-local" name="departure_date" class="form-control" />
        </div> --}}
        <div class="form-group col-sm-4">
            <label class="control-label mb-10 text-left">{{__('Departure Date')}}</label>
            <input type="datetime-local" name="departure_date" class="form-control" />
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Select Vechile')}}</label>
            <select  class="select2" required name="vehicle_id" id="vehicle_id">
            @foreach ($vechiles as $item)
                <option value="{{$item->id}}">{{$item->plate_number}}</option>
            @endforeach
            </select>
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Select Driver')}}</label>
            <select  class="select2" required name="driver_id" id="driver_id">
            @foreach ($drivers as $item)
                <option value="{{$item->id}}">{{$item->employee_identity}}-{{$item->employee_name_en}}</option>
            @endforeach
            </select>
        </div>
        <div class="form-group col-sm-4">
            <label class="control-label mb-10 text-left">{{__('Arrival Date')}}</label>
            <input type="datetime-local" name="arrival_date" class="form-control" />
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Departure kilometres')}}</label>
            <input type="number" name="departure_km" class="form-control" />
        </div>
        <div class="form-group col-sm-4">
            <label class="control-label mb-10 text-left">{{__('Arrival kilometres')}}</label>
            <input type="number" name="arrival_km" class="form-control" />
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Delivery Note File')}}</label>
            <input type="file" name="delivery_note_file" class="form-control" />
        </div>
    </div>



    
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Add</button>
    </div>


</form>





