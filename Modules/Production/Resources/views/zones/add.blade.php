
<form action="{{route('zones.store')}}" method="post">
    @csrf
    <div class="form-group col-md-4">
        <label class="control-label mb-10 text-left">{{__('Select Job')}}</label>
        <select name="job_id" id="job_id" class="select2" required>
            @forelse($jobs as $job)

                <option value="{{$job->id}}"

                        @if($job->id == old('job_id'))

                        selected
                        @endif>

                    {{ $job->contract->Name }}

                    @if($job->contract && $job->contract->customer)

                        - {{$job->contract->customer->Name}}
                    @endif
                </option>
            @empty
            @endforelse
        </select>
     </div>
    <div class="form-group col-md-4">
        <label class="control-label mb-10 text-left">{{__('Zone name')}}</label>
        <input type="text" name="name" class="form-control"  placeholder="Enter your zone Here!">
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary mt-30">Add Zone</button>
    </div>
</form>

