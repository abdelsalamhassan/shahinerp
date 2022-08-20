<form method="post" action="{{route('retrieves.store')}}" enctype="multipart/form-data">
    @csrf
    <div class="row">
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
            <label class="control-label mb-10 text-left">{{__('Departure KM')}}</label>
            <input type="text" name="departure_km" value="{{old('departure_km')}}" class="form-control"
                   placeholder="Enter your Departure KM Here!">
        </div>
        <div class="form-group col-md-4">
            <h6>:Vehicle</h6>
            <p>
                <input type="radio" name="content_type" id='company1' value="{{old('content_type')}}"
                       style="vertical-align:middle; cursor: pointer;"/>&nbsp;
                <label for="internal_company">Company</label><br>


                <input type="radio" name="content_type" value="{{old('content_type')}}" id='customer1'
                       style="vertical-align:middle; cursor: pointer;" checked/>&nbsp;
                <label for="customer">Customer</label>
            </p>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Return Number')}}</label>
            <input type="text" name="return_number" value="{{old('return_number')}}" class="form-control"
                   placeholder="Enter your Return Number Here!">
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Arrival KM')}}</label>
            <input type="text" name="arrival_km" value="{{old('arrival_km')}}" class="form-control"
                   placeholder="Enter your Arrival KM Here!">
        </div>
        <div class="form-group col-md-4">
            <div id="company_select1" style="display: none">
                <label for="company_select1" class="control-label mb-10 text-left">{{__('Select Vehicle')}}</label><br>
                <select name="vehicle_id" id="vehicle_id" class="select2"   required>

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
            </div>

            <div id="customer_input_text1">
                <label for="customer_input_text1"
                       class="control-label mb-10 text-left">{{__('Customer Vehicle')}}</label>
                <input type="text" name="vehicle_name" value="{{old('vehicle_name')}}" class="form-control"
                       placeholder="Enter your Vehicle Name Here!">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Return Date')}}</label>
            <input type="datetime-local" name="return_date" value="{{old('return_date')}}" class="form-control"
                   placeholder="Enter your Return Date Here!">
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Weight NO Load')}}</label>
            <input type="text" name="weight_no_load" value="{{old('weight_no_load')}}" class="form-control"
                   placeholder="Enter your Weight NO Load Here!">
        </div>
        <div class="form-group col-md-4">
            <div id="company_select2" style="display: none">
                <label for="company_select2" class="control-label mb-10 text-left">{{__('Select Driver')}}</label>
                <select name="driver_id" id="driver_id" class="select2"   required>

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

            <div id="customer_input_text2">
                <label for="customer_input_text2"
                       class="control-label mb-10 text-left">{{__('Customer Driver')}}</label>
                <input type="text" name="driver_name" value="{{old('driver_name')}}" class="form-control"
                       placeholder="Enter your Driver Name Here!">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Departure Date')}}</label>
            <input type="datetime-local" name="departure_date" value="{{old('departure_date')}}" class="form-control"
                   placeholder="Enter your Departure Date Here!">
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Weight ON Load')}}</label>
            <input type="text" name="weight_on_load" value="{{old('weight_on_load')}}" class="form-control"
                   placeholder="Enter your Weight ON Load Here!">
        </div>
        <div class="form-group col-md-4">
            <label for="retrieve_file_name" class="control-label mb-10">Retrieve File </label>
            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                <div class="form-control" data-trigger="fileinput">
                    <i class="glyphicon glyphicon-file fileinput-exists"></i>
                    <span class="fileinput-filename"></span>
                </div>
                <span class="input-group-addon fileupload btn btn-default btn-anim btn-file">
                                                        <i class="fa fa-upload"></i>
                                                        <span class="fileinput-new btn-text">Select File</span>
                                                        <span class="fileinput-exists btn-text">Change File</span>
                                                        <input type="file" name="retrieve_file_name"
                                                               value="{{old('retrieve_file_name')}}"
                                                               id="retrieve_file_name" class="upload">
                                                    </span>
                <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                    <i class="fa fa-trash"></i>
                    <span class="btn-text">Remove File</span>
                </a>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Arrival Date')}}</label>
            <input type="datetime-local" name="arrival_date" value="{{old('arrival_date')}}" class="form-control"
                   placeholder="Enter your Arrival Date Here!">
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Return Reason')}}</label>
            <input type="text" name="return_reason" value="{{old('return_reason')}}" class="form-control"
                   placeholder="Enter your Return Reason Here!">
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
                        <span>{{__('Upload Data')}}</span>&nbsp;<i class="fa fa-upload"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

