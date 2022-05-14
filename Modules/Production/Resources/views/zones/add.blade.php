
<form action="{{route('zones.store')}}" method="post">
    @csrf
    <div class="form-group col-md-4">

        <label class="control-label mb-10 text-left">{{__('Add Zones')}}</label>

    <div class="panel-wrapper collapse in">
        <div class="panel-body">
                <div class="table-responsive">
                    <table  width="600" border="0" cellspacing="0" cellpadding="0" id="datable_1" class="table table-condensed table-hover table-bordered display txt-center">
                        <thead class="bg-primary txt-light">
                            <tr>
                                <td colspan="4" align="center">Enter Your Zones Here</td>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td align="right"><label for="job">Select Your Job:</label></td>
                                <td>
                                    <select name="job_id" id="job_id" class="select2" required>
                                        @forelse($jobs as $job)

                                            <option value="{{$job->id}}"

                                                    @if($job->id == old('job_id'))

                                                    selected
                                                    @endif>

                                                {{ $job->Name }}

                                                @if($job->customer)

                                                    - {{$job->customer->Name}}
                                                @endif
                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </td>
                                <td align="right">
                                    <label for="zone">Enter Your Zone Here:</label>
                                </td>
                                <td>
                                    <input type="text" name="zone" size="40" placeholder="Enter your zone">
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

            </div>
        </div>
     </div>
</form>

