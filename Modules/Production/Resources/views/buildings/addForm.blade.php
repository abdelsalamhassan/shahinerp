<form action="{{route('building.store')}}" method="post">
    @csrf
    <div class="row">
        <div class="form-group col-sm-4">
            <label class="control-label mb-10 text-left">{{__('Select ScsJob')}}</label>
            <select  class="select2" required name="job_id" id="job_id">
            @foreach ($jobs as $item)
                <option value="{{$item->id}}">{{$item->contract->Name}}</option>
            @endforeach
            </select>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Select Zone')}}</label>
            <select  class="select2" required name="zone_id" id="zone_id">
            @foreach ($zones as $item)
                <option value="{{$item->id}}">{{$item->name}}</option>
            @endforeach
            </select>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
            <input type="text" name="name" class="form-control" />
        </div>
    </div>



    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Add</button>
    </div>

</form>





