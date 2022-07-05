
<form method="post" action="{{route('retrieves.store')}}" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="form-group col-md-4">
            <br><br><br>

                <label class="control-label mb-10 text-left">{{__('Select Job اختر المشروع')}}</label>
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

            <br><br><br><br><br><br><br>

            <label class="control-label mb-10 text-left">{{__('Select Vehicle  اختر المركبة')}}</label>
            <select name="vehicle_id" id="vehicle_id" class="select2" required>

                @forelse($vehicles as $vehicle)

                    <option value="{{$vehicle->id}}"

                            @if($vehicle->id == old('vehicle_id'))

                            selected
                            @endif>

                        {{ $vehicle->plate_number }}

                    </option>
                @empty
                @endforelse
            </select>

            <br><br><br><br><br><br><br>

            <label class="control-label mb-10 text-left">{{__('Select Driver  اختر السائق')}}</label>
            <select name="driver_id" id="driver_id" class="select2" required>

                @forelse($vehicle_drivers as $vehicle_driver)

                    <option value="{{$vehicle_driver->id}}"

                            @if($vehicle_driver->id == old('driver_id'))

                            selected
                            @endif>

                        {{ $vehicle_driver->employee_name}}

                    </option>
                @empty
                @endforelse
            </select>
        </div>

        <div class="form-group col-md-4">

            <label class="control-label mb-10 text-left">{{__('Return Number')}}</label>
            <input type="text" name="return_number" class="form-control"  placeholder="Enter your Return Number Here!">
            <br>

            <label class="control-label mb-10 text-left">{{__('Return Date')}}</label>
            <input type="datetime-local" name="return_date" class="form-control"  placeholder="Enter your Return Date Here!">
            <br>

            <label class="control-label mb-10 text-left">{{__('Departure_date')}}</label>
            <input type="datetime-local" name="departure_date" class="form-control"  placeholder="Enter your Departure_date Here!">
            <br>

            <label class="control-label mb-10 text-left">{{__('Arrival_date')}}</label>
            <input type="datetime-local" name="arrival_date" class="form-control"  placeholder="Enter your Arrival_date Here!">
            <br>


            <label class="control-label mb-10 text-left">{{__('Departure_km')}}</label>
            <input type="text" name="departure_km" class="form-control"  placeholder="Enter your Departure_km Here!">
            <br>

            <label class="control-label mb-10 text-left">{{__('Arrival_km')}}</label>
            <input type="text" name="arrival_km" class="form-control"  placeholder="Enter your Arrival_km Here!">

        </div>


        <div class="form-group col-md-4">

            <label class="control-label mb-10 text-left">{{__('Weight_no_load')}}</label>
            <input type="text" name="weight_no_load" class="form-control"  placeholder="Enter your Weight_no_load Here!">
            <br>

            <label class="control-label mb-10 text-left">{{__('Weight_on_load')}}</label>
            <input type="text" name="weight_on_load" class="form-control"  placeholder="Enter your Weight_on_load Here!">
            <br>

            <label class="control-label mb-10 text-left">{{__('Return Reason')}}</label>
            <input type="text" name="return_reason" class="form-control"  placeholder="Enter your Return Reason Here!">
            <br>

            <label class="control-label mb-10 text-left">{{__('Vehicle Name اسم المركبه المغتربه')}}</label>
            <input type="text" name="vehicle_name" class="form-control"  placeholder="Enter your Vehicle Name Here!">
            <br>

            <label class="control-label mb-10 text-left">{{__('Driver Name اسم السائق المغترب')}}</label>
            <input type="text" name="driver_name" class="form-control"  placeholder="Enter your Driver Name Here!">
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-6">
            <label for="retrieve_file_name" class="control-label mb-10">Retrieve File :</label>
            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                <div class="form-control" data-trigger="fileinput">
                    <i class="glyphicon glyphicon-file fileinput-exists"></i>
                    <span class="fileinput-filename"></span>
                </div>
                <span class="input-group-addon fileupload btn btn-default btn-anim btn-file">
                                                        <i class="fa fa-upload"></i>
                                                        <span class="fileinput-new btn-text">Select File</span>
                                                        <span class="fileinput-exists btn-text">Change File</span>
                                                        <input type="file" name="retrieve_file_name" id="retrieve_file_name" class="upload">
                                                    </span>
                <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                    <i class="fa fa-trash"></i>
                    <span class="btn-text">Remove File</span>
                </a>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            <label class="control-label mb-10 text-left">Notes</label>

            <textarea name="notes" id="notes" class="form-control" rows="3" style="resize: none;"></textarea>
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-2">
            <div class="form-actions">
                <div class="form-group mt-30 mr-30">
                    <button type="submit" class="btn btn-primary btn-icon btn-icon-anim">
                        <span>{{__('Upload File')}}</span>&nbsp;<i class="fa fa-upload"></i>
                    </button>
                </div>
            </div>
        </div>
       <!-- <div class="form-group">
            <button type="submit" class="btn btn-primary mt-30">Add Retrieve</button>
        </div>
        -->
    </div>
</form>

