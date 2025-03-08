<form action="{{route('packing.store')}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">{{__('production::production.ScsJob Number')}}</label>
            <select  class="optional" required name="job_id" id="job_id">
            @foreach ($jobs as $job)
                <option value=""></option>
                <option value="{{$job->id}}">{{$job->contract->Name}}</option>
            @endforeach
            </select>
        </div>

        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">Packing Note Number</label>
            <input type="number" name="packing_note_number" class="form-control" value="{{old('packing_note_number')}}" />
        </div>
        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">Packing Date</label>
            <input type="date"  name="packing_date" class="form-control" value="{{old('packing_date')}}"/>
        </div>


        <div class="form-group col-md-3">
            <label class="control-label mb-10 text-left">Packing File</label>
            <input type="file" name="packing_attachment" class="form-control" />
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-6">
            <label class="control-label mb-10 text-left">Packing Note</label>
            <textarea name="notes" id="notes" class="form-control"></textarea>
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-2">
            <button type="submit" class="btn btn-primary btn-icon-anim mt-30">{{__('production::production.add')}}</button>
        </div>
    </div>

</form>





