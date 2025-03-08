<form action="{{route('deliveries.store')}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.ScsJob Number')}}</label>
            <select  class="optional" required name="job_id" id="job_id">
            @foreach ($job as $item)
                <option value=""></option>
                <option value="{{$item->id}}">{{$item->contract->Name}}</option>
            @endforeach
            </select>
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.Delivery Note Number')}}</label>
            <input type="number" name="delivery_note_number" class="form-control" value="{{old('delivery_note_number')}}" />
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.Delivery Date')}}</label>
            <input type="date"  name="delivery_date" class="form-control" value="{{old('delivery_date')}}"/>
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.Departure Date')}}</label>
            <input type="datetime-local" name="departure_date" class="form-control" value="{{old('departure_date')}}"/>
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.Departure kilometres')}}</label>
            <input type="number" name="departure_km" class="form-control" value="{{old('departure_km')}}"/>
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.Delivery Note File')}}</label>
            <input type="file" name="delivery_note_file" class="form-control" />
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.Weight Noload')}}</label>
            <input type="text" name="weight_noload" id="weight_no_load" class="form-control diff_load" value="{{old('weight_noload')}}"/>
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.Weight Onload')}}</label>
            <input type="text" name="weight_onload" id="weight_on_load" class="form-control diff_load" value="{{old('weight_onload')}}" />
        </div>

        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Diff')}}</label>
            <input type="text" name="diff_load_noLoad" id="diff_load_NoLoad" value="{{old('diff_load_noLoad')}}" class="form-control"
                   disabled>
        </div>
    </div>
    <div class="row">
            <div class="form-group col-md-4">
                <label class="control-label mb-10 text-left">{{__('production::production.driver_and_vehicle')}}:</label>
                <p>
                    <input type="radio" name="content_type" id='company1' value="{{old('content_type')}}"
                           style="vertical-align:middle; cursor: pointer;"/>&nbsp;
                    <label for="internal_company" class="control-label mb-10 text-left">{{__('production::production.company')}}</label>
                    <br>
                    <input type="radio" name="content_type" value="{{old('content_type')}}" id='customer1'
                           style="vertical-align:middle; cursor: pointer;" checked/>&nbsp;
                    <label for="customer" class="control-label mb-10 text-left">{{__('production::production.customer')}}</label>
                </p>
            </div>

        <div class="row" id="company_select1" style="display: flex; flex-wrap: wrap;">
            <div class="col-md-6">
                <label for="company_select1" class="control-label mb-10 text-left">{{__('production::production.select_vehicle_plate')}}</label><br>
                <select name="vehicle_id" id="vehicle_id" class="optional">
                    @forelse($vechiles as $vehicle)
                        <option value=""></option>
                        <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif> {{ $vehicle->plate_number }}</option>
                    @empty
                    @endforelse
                </select>
            </div>
            <div  class="col-md-6">
                <label for="company_select2" class="control-label mb-10 text-left">{{__('production::production.select_driver')}}</label>
                <select name="driver_id" id="driver_id" class="optional">
                    @forelse($drivers as $driver)
                        <option value=""></option>
                        <option value="{{$driver->id}}" @if($driver->id == old('driver_id')) selected @endif> {{ $driver->employee_name}}</option>
                    @empty
                    @endforelse
                </select>
            </div>
        </div>

        <div class="row" id="customer_input"  style="display: flex; flex-wrap: wrap;">
            <div class="col-md-6">
                <label class="control-label mb-10 text-left">{{__('production::production.customer_vehicle_plate')}}</label>
                <input type="text" name="vehicle_name" id="vehicle_name" value="{{old('vehicle_name')}}" class="form-control" placeholder=" ">
            </div>
            <div class="col-md-6" >
                <label class="control-label mb-10 text-left">{{__('production::production.customer_driver')}}</label>
                <input type="text" name="driver_name" id="driver_name" value="{{old('driver_name')}}" class="form-control" placeholder=" ">
            </div>
        </div>

    </div>

    <div class="row">
        <div class="form-group col-md-6">
            <label class="control-label mb-10 text-left">{{__('production::production.Delivery Notes')}}</label>
            <textarea name="notes" id="delivery_notes" class="form-control"></textarea>
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-2">
            <button type="submit" class="btn btn-primary btn-icon-anim mt-30">{{__('production::production.add')}}</button>
        </div>
    </div>

</form>





