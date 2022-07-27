
<form action="{{route('deliveries.showPieces')}}" method="post" id="frmGetDvPieces">
    @csrf
    <div class="row">
        {{-- <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Select Job')}}</label>
            <select  class="select2" required name="job_id" id="job_id">
            @foreach ($jobs as $job)
                <option value="{{$job->id}}">{{$job->contract->Name}}</option>
            @endforeach
            </select>
        </div> --}}
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Select Zone')}}</label>
            <select  class="optional" required name="zone_id" id="zone_id">
                <option value=""></option>
            @foreach ($delivery->job->zones  as $zone)
                <option value="{{$zone->id}}">{{$zone->name}}</option>
            @endforeach
            </select>
        </div>

        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Select Building')}}</label>
            <select  class="select2" required name="building_id" id="building_id">
             {{-- @foreach ($delivery->job->zones->first()->buildings as $building)
                <option value="{{$building->id}}">{{$building->name}}</option>
            @endforeach --}}
            </select> 
        </div>


    </div>


    
    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Show</button>
    </div>
    
</form>









