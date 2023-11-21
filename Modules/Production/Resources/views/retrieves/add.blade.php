<form method="post" action="{{route('retrieves.store')}}" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.select_job')}}</label>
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
            <label class="control-label mb-10 text-left">{{__('production::production.departure_km')}}</label>
            <input type="text" name="departure_km" value="{{old('departure_km')}}" class="form-control"
                   placeholder=" ">
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.arrival_km')}}</label>
            <input type="text" name="arrival_km" value="{{old('arrival_km')}}" class="form-control"
                   placeholder=" ">
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.weight_on_load')}}</label>
            <input type="text" name="weight_on_load" value="{{old('weight_on_load')}}"  id="weight_on_load" class="form-control diff_load"
                   placeholder=" ">
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.weight_no_load')}}</label>
            <input type="text" name="weight_no_load" value="{{old('weight_no_load')}}" id="weight_no_load" class="form-control diff_load"
                   placeholder=" ">
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Diff')}}</label>
            <input type="text" name="diff_load_noLoad" id="diff_load_NoLoad" value="{{old('diff_load_noLoad')}}" class="form-control"
                   disabled>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.return_date')}}</label>
            <input type="datetime-local" name="return_date" value="{{old('return_date')}}" class="form-control">
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.departure_date')}}</label>
            <input type="datetime-local" name="departure_date" value="{{old('departure_date')}}" class="form-control"
                   placeholder=" ">
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.arrival_date')}}</label>
            <input type="datetime-local" name="arrival_date" value="{{old('arrival_date')}}" class="form-control">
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
        <div class="form-group col-md-4">
            <div id="company_select1" style="display: none">
                <label for="company_select1" class="control-label mb-10 text-left">{{__('production::production.select_vehicle_plate')}}</label><br>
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
                       class="control-label mb-10 text-left">{{__('production::production.customer_vehicle_plate')}}</label>
                <input type="text" name="vehicle_name" value="{{old('vehicle_name')}}" class="form-control"
                       placeholder=" ">
            </div>
        </div>
        <div class="form-group col-md-4">
            <div id="company_select2" style="display: none">
                <label for="company_select2" class="control-label mb-10 text-left">{{__('production::production.select_driver')}}</label>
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
                       class="control-label mb-10 text-left">{{__('production::production.customer_driver')}}</label>
                <input type="text" name="driver_name" value="{{old('driver_name')}}" class="form-control"
                       placeholder=" ">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.return_number')}}</label>
            <input type="text" name="return_number" value="{{old('return_number')}}" class="form-control"
                   placeholder=" ">
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.return_reason')}}</label>
            <input type="text" name="return_reason" value="{{old('return_reason')}}" class="form-control">
        </div>
        <div class="form-group col-md-4">
            <label for="retrieve_file_name" class="control-label mb-10">{{__('production::production.retrieve_file')}}</label>
            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                <div class="form-control" data-trigger="fileinput">
                    <i class="glyphicon glyphicon-file fileinput-exists"></i>
                    <span class="fileinput-filename"></span>
                </div>
                <span class="input-group-addon fileupload btn btn-default btn-anim btn-file">
                                                        <i class="fa fa-upload"></i>
                                                        <span class="fileinput-new btn-text">{{__('production::production.select_file')}}</span>
                                                        <span class="fileinput-exists btn-text">{{__('production::production.change_file')}}</span>
                                                        <input type="file" name="retrieve_file_name"
                                                               value="{{old('retrieve_file_name')}}"
                                                               id="retrieve_file_name" class="upload">
                                                    </span>
                <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                    <i class="fa fa-trash"></i>
                    <span class="btn-text">{{__('production::production.remove_file')}}</span>
                </a>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-6">
            <label class="control-label mb-10 text-left">{{__('production::production.notes')}}</label>

            <textarea name="notes" id="notes" class="form-control" rows="3" style="resize: none;"></textarea>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-2">
            <div class="form-actions">
                <div class="form-group mt-30 mr-30">
                    <button type="submit" style="height: 40px; width: 120px;" class="btn btn-primary btn-icon btn-icon-anim">
                        <span>{{__('production::production.add_data')}}</span>&nbsp;<i class="fa fa-upload"></i>
                    </button>
                    {{--<button type="button" class="btn btn-default" style="height: 40px; width: 90px;" data-dismiss="modal">{{__('production::production.close')}}</button>--}}
                </div>
            </div>
        </div>
    </div>
</form>

