@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')

    @if(Auth::user()->hasPermission('Vehicles Data','Create'))
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div id="add_vehicle_panel" class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title">{{__('vms::vehicle.add_new_vehicle')}}</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">

                        <div  class="pills-struct">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="vehicles_forms_tabs_menu">
                                <li class="active" role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="add_vehicle_form_tab_lnk" href="#add_vehicle_form_tab">{{__('vms::vehicle.add_new_vehicle')}}</a></li>
                                <li role="presentation" class=""><a  data-toggle="tab" id="add_externalvehicle_form_tab_lnk" role="tab" href="#add_externalvehicle_form_tab" aria-expanded="false">{{__('vms::vehicle.add_external_vehicle')}}</a></li>
                            </ul>
                            <div class="tab-content" id="vehicles_forms_tabs">
                                <div id="add_vehicle_form_tab" class="tab-pane fade active in" role="tabpanel">
                                    <div class="form-wrap">
                                        <form action="{{url('/vms')}}/Vehicles" method="post">
                                            @csrf
                                            <div class="form-body">
                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_type_id')}}</label>
                                                        <select name="vehicle_type_id" id="vehicle_type_id" class="select2" required>
                                                            @forelse($vehicleTypes as $vehicleType)
                                                                <option value="{{$vehicleType->id}}" @if($vehicleType->id == old('vehicle_type_id')) selected @endif>{{ $vehicleType->vehicle_type_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_trademark_id')}}</label>
                                                        <select name="vehicle_trademark_id" id="vehicle_trademark_id" class="select2" required>
                                                            @forelse($vehicleTrademarks as $vehicleTrademark)
                                                                <option value="{{$vehicleTrademark->id}}" @if($vehicleTrademark->id == old('vehicle_trademark_id')) selected @endif>{{$vehicleTrademark->vehicle_trademark_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_model_id')}}</label>
                                                        <select name="vehicle_model_id" id="vehicle_model_id" class="select2" required>
                                                            @forelse($vehicleModels as $vehicleModel)
                                                                <option value="{{$vehicleModel->id}}" @if($vehicleModel->id == old('vehicle_model_id')) selected @endif>{{$vehicleModel->vehicle_model_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_color_id')}}</label>
                                                        <div class="row">
                                                            <div class="col-md-10">
                                                                <select name="vehicle_color_id" id="vehicle_color_id" class="select2" required>
                                                                    @forelse($vehicleColors as $vehicleColor)
                                                                        <option title="{{$vehicleColor->vehicle_color_hex}}" value="{{$vehicleColor->id}}" @if($vehicleColor->id == old('vehicle_color_id')) selected @endif>{{$vehicleColor->vehicle_color_ar }}</option>
                                                                    @empty
                                                                    @endforelse
                                                                </select>
                                                            </div>
                                                            <div class="col-md-2 pl-0"><div id="icolor_preview" style="background-color: {{$vehicleColors[0]->vehicle_color_hex}};"></div></div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_manufacturing_year')}}</label>
                                                        <select name="vehicle_manufacturing_year" id="vehicle_manufacturing_year" class="select2optional" >
                                                            <option></option>
                                                            @for($year = (intval(date('Y'))+20);$year>=1970;$year--)
                                                                <option value="{{$year}}" @if($year == old('vehicle_manufacturing_year')) selected @endif>{{$year }}</option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                    {{--<div class="form-group col-md-2">
														<label class="control-label mb-10 text-left">وصف المركبة</label>
														<input name="vehicle_description" id="vehicle_description" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" readonly required>
													</div>--}}
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_status_id')}}</label>
                                                        <select name="vehicle_status_id" id="vehicle_status_id" class="select2" required>
                                                            @forelse($vehicleStatuses as $vehicleStatus)
                                                                <option value="{{$vehicleStatus->id}}" @if($vehicleStatus->id == old('vehicle_status_id')) selected @endif>{{ $vehicleStatus->vehicle_status_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_plate_en')}}</label>
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <input name="vehicle_plate_char_en" id="vehicle_plate_char_en" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_char_en') }}" required maxlength="3" placeholder="ABC">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input name="vehicle_plate_no_en" id="vehicle_plate_no_en" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_no_en') }}" required maxlength="4" placeholder="1234">
                                                            </div>
                                                            <div class="col-md-4">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_GPS_serial')}}</label>
                                                        <input name="vehicle_GPS_serial" type="text" class="form-control input-sm" value="{{ old('vehicle_GPS_serial') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}</label>
                                                        <select name="vehicle_driver_id" id="vehicle_driver_id">
                                                            <option></option>
                                                            @forelse($vehicleDrivers as $vehicleDriver)
                                                                <option value="{{$vehicleDriver->id}}" @if($vehicleDriver->id == old('vehicle_driver_id')) selected @endif>{{$vehicleDriver->employee_id.' - '.$vehicleDriver->employee_name_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_service_location_id')}}</label>
                                                        <select name="vehicle_service_location_id" id="vehicle_service_location_id" class="select2" required>
                                                            @forelse($vehicleServiceLocations as $serviceLocation)
                                                                <option value="{{$serviceLocation->id}}" @if($serviceLocation->id == old('vehicle_service_location_id')) selected @endif>{{ $serviceLocation->vehicle_service_location_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_insurance_policy_id')}}</label>
                                                        <select name="vehicle_insurance_policy_id" id="vehicle_insurance_policy_id">
                                                            <option></option>
                                                            @forelse($vehicleInsurancePolicies as $insurancePolicy)
                                                                <option value="{{$insurancePolicy->id}}" @if($insurancePolicy->id == old('vehicle_insurance_policy_id')) selected @endif>{{ $insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$insurancePolicy->expiry_date }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_insurance_type_id')}}</label>
                                                        <select name="vehicle_insurance_type_id" id="vehicle_insurance_type_id" class="select2" required>
                                                            @forelse($vehicleInsuranceTypes as $insuranceType)
                                                                <option value="{{$insuranceType->id}}" @if($insuranceType->id == old('vehicle_insurance_type_id')) selected @endif>{{ $insuranceType->vehicle_insurance_type_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_plate_ar')}}</label>
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <input name="vehicle_plate_char_ar" id="vehicle_plate_char_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_char_ar') }}" readonly maxlength="8" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input name="vehicle_plate_no_ar" id="vehicle_plate_no_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_no_ar') }}" readonly maxlength="3" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_owner_id')}}</label>
                                                        <select name="vehicle_owner_id" id="vehicle_owner_id" class="select2" required>
                                                            @forelse($vehicleOwners as $vehicleOwner)
                                                                {{-- <option value="{{$vehicleOwner->id}}" @if($vehicleOwner->id == old('vehicle_owner_id')) selected @endif>{{ $vehicleOwner->vehicle_owner_name_ar }}</option> --}}
                                                                <option value="{{$vehicleOwner->id}}" @if($vehicleOwner->id == old('vehicle_owner_id')) selected @endif>{{ $vehicleOwner->vehicle_owner_name_ar }} -- {{$vehicleOwner->vehicle_owner_identity}}</option>

                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_ownership_status_id')}}</label>
                                                        <select name="vehicle_ownership_status_id" id="vehicle_ownership_status_id" class="select2" required>
                                                            @forelse($vehicleOwnershipStatuses as $ownershipStatus)
                                                                <option value="{{$ownershipStatus->id}}" @if($ownershipStatus->id == old('vehicle_ownership_status_id')) selected @endif>{{ $ownershipStatus->vehicle_ownership_status_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_chassis_number')}}</label>
                                                        <input name="vehicle_chassis_number" type="text" class="form-control input-sm" value="{{ old('vehicle_chassis_number') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_engine_number')}}</label>
                                                        <input name="vehicle_engine_number" type="text" class="form-control input-sm" value="{{ old('vehicle_engine_number') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_gear_number')}}</label>
                                                        <input name="vehicle_gear_number" type="text" class="form-control input-sm" value="{{ old('vehicle_gear_number') }}" >
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_weight')}}</label>
                                                        <input name="vehicle_weight" type="number" min="1" step="1"  class="form-control input-sm" value="{{ old('vehicle_weight') }}" >
                                                    </div>
                                                    {{--<div class="form-group col-md-2">
														<label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_license_number')}}</label>
														<input name="vehicle_license_number" type="text" class="form-control input-sm" value="{{ old('vehicle_license_number') }}" >
													</div>--}}
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_license_end_date')}}</label>
                                                        <input name="vehicle_license_end_date" id="vehicle_license_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_license_end_date') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_periodic_inspection_end_date')}}</label>
                                                        <input name="vehicle_periodic_inspection_end_date" id="vehicle_periodic_inspection_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_periodic_inspection_end_date') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_balance_card_start_date')}}</label>
                                                        <input name="vehicle_balance_card_start_date" id="vehicle_balance_card_start_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_balance_card_start_date') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_balance_card_end_date')}}</label>
                                                        <input name="vehicle_balance_card_end_date" id="vehicle_balance_card_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_balance_card_end_date') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_working_status')}}</label>
                                                        <div>
                                                            <input name="vehicle_working_status" type="checkbox" value="1" checked="checked" class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_current_price')}}</label>
                                                        <div>
                                                            <input name="vehicle_current_price" id="vehicle_current_price" type="number" value="{{old('vehicle_current_price')}}" min="1" step="0.01" class="form-control"  />
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_serial_number')}}</label>
                                                        <div>
                                                            <input name="vehicle_serial_number" id="vehicle_serial_number" type="text" value="{{old('vehicle_serial_number')}}" class="form-control" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-12">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_notes')}}</label>

                                                        <textarea name="vehicle_notes" class="form-control" rows="3" style="resize: none;">{{ old('vehicle_notes') }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-actions">
                                                <div class="form-group mb-0">
                                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add_new_vehicle_details')}}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div  id="add_externalvehicle_form_tab" class="tab-pane fade" role="tabpanel">
                                    <div class="form-wrap">
                                        <form action="{{url('/vms')}}/ExternalVehicles" method="post">
                                            @csrf
                                            <div class="form-body">
                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_type_id')}}</label>
                                                        <select name="ex_vehicle_type_id" id="ex_vehicle_type_id" class="select2" required>
                                                            @forelse($vehicleTypes as $vehicleType)
                                                                <option value="{{$vehicleType->id}}" @if($vehicleType->id == old('vehicle_type_id')) selected @endif>{{ $vehicleType->vehicle_type_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_trademark_id')}}</label>
                                                        <select name="ex_vehicle_trademark_id" id="ex_vehicle_trademark_id" class="select2" required>
                                                            @forelse($vehicleTrademarks as $vehicleTrademark)
                                                                <option value="{{$vehicleTrademark->id}}" @if($vehicleTrademark->id == old('vehicle_trademark_id')) selected @endif>{{$vehicleTrademark->vehicle_trademark_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_model_id')}}</label>
                                                        <select name="ex_vehicle_model_id" id="ex_vehicle_model_id" class="select2" required>
                                                            @forelse($vehicleModels as $vehicleModel)
                                                                <option value="{{$vehicleModel->id}}" @if($vehicleModel->id == old('vehicle_model_id')) selected @endif>{{$vehicleModel->vehicle_model_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_color_id')}}</label>
                                                        <div class="row">
                                                            <div class="col-md-10">
                                                                <select name="ex_vehicle_color_id" id="ex_vehicle_color_id" class="select2" required>
                                                                    @forelse($vehicleColors as $vehicleColor)
                                                                        <option title="{{$vehicleColor->vehicle_color_hex}}" value="{{$vehicleColor->id}}" @if($vehicleColor->id == old('vehicle_color_id')) selected @endif>{{$vehicleColor->vehicle_color_ar }}</option>
                                                                    @empty
                                                                    @endforelse
                                                                </select>
                                                            </div>
                                                            <div class="col-md-2 pl-0"><div id="icolor_preview" style="background-color: {{$vehicleColors[0]->vehicle_color_hex}};"></div></div>
                                                        </div>
                                                    </div>
                                                    {{--<div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_manufacturing_year')}}</label>
                                                        <select name="ex_vehicle_manufacturing_year" id="ex_vehicle_manufacturing_year" class="select2optional" >
                                                            <option></option>
                                                            @for($year = (intval(date('Y'))+1);$year>=1970;$year--)
                                                                <option value="{{$year}}" @if($year == old('vehicle_manufacturing_year')) selected @endif>{{$year }}</option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_status_id')}}</label>
                                                        <select name="ex_vehicle_status_id" id="ex_vehicle_status_id" class="select2optional" >
                                                            <option></option>
                                                            @forelse($vehicleStatuses as $vehicleStatus)
                                                                <option value="{{$vehicleStatus->id}}" @if($vehicleStatus->id == old('vehicle_status_id')) selected @endif>{{ $vehicleStatus->vehicle_status_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>--}}
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_plate_en')}}</label>
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <input name="ex_vehicle_plate_char_en" id="ex_vehicle_plate_char_en" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_char_en') }}" required maxlength="3" placeholder="ABC">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input name="ex_vehicle_plate_no_en" id="ex_vehicle_plate_no_en" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_no_en') }}" required maxlength="4" placeholder="1234">
                                                            </div>
                                                            <div class="col-md-4">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_plate_ar')}}</label>
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <input name="ex_vehicle_plate_char_ar" id="ex_vehicle_plate_char_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_char_ar') }}" readonly maxlength="8" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input name="ex_vehicle_plate_no_ar" id="ex_vehicle_plate_no_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_no_ar') }}" readonly maxlength="3" required>
                                                            </div>
                                                            <div class="col-md-4">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    {{--<div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_GPS_serial')}}</label>
                                                        <input name="ex_vehicle_GPS_serial" type="text" class="form-control input-sm" value="{{ old('vehicle_GPS_serial') }}" >
                                                    </div>--}}
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}</label>
                                                        <select name="ex_vehicle_driver_id" id="ex_vehicle_driver_id" class="select2optional" >
                                                            <option></option>
                                                            @forelse($vehicleDrivers as $vehicleDriver)
                                                                <option value="{{$vehicleDriver->id}}" @if($vehicleDriver->id == old('vehicle_driver_id')) selected @endif>{{$vehicleDriver->employee_id.' - '.$vehicleDriver->employee_name_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    {{--<div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_service_location_id')}}</label>
                                                        <select name="ex_vehicle_service_location_id" id="ex_vehicle_service_location_id" class="select2optional" >
                                                            <option></option>
                                                            @forelse($vehicleServiceLocations as $serviceLocation)
                                                                <option value="{{$serviceLocation->id}}" @if($serviceLocation->id == old('vehicle_service_location_id')) selected @endif>{{ $serviceLocation->vehicle_service_location_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_insurance_policy_id')}}</label>
                                                        <select name="ex_vehicle_insurance_policy_id" id="ex_vehicle_insurance_policy_id" class="select2optional" >
                                                            <option></option>
                                                            @forelse($vehicleInsurancePolicies as $insurancePolicy)
                                                                <option value="{{$insurancePolicy->id}}" @if($insurancePolicy->id == old('vehicle_insurance_policy_id')) selected @endif>{{ $insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$insurancePolicy->expiry_date }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_insurance_type_id')}}</label>
                                                        <select name="ex_vehicle_insurance_type_id" id="ex_vehicle_insurance_type_id" class="select2optional" >
                                                            <option></option>
                                                            @forelse($vehicleInsuranceTypes as $insuranceType)
                                                                <option value="{{$insuranceType->id}}" @if($insuranceType->id == old('vehicle_insurance_type_id')) selected @endif>{{ $insuranceType->vehicle_insurance_type_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>--}}
                                                </div>
                                                <div class="row">
                                                    {{--<div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_owner_id')}}</label>
                                                        <select name="ex_vehicle_owner_id" id="ex_vehicle_owner_id" class="select2optional" >
                                                            <option></option>
                                                            @forelse($vehicleOwners as $vehicleOwner)
                                                                <option value="{{$vehicleOwner->id}}" @if($vehicleOwner->id == old('vehicle_owner_id')) selected @endif>{{ $vehicleOwner->vehicle_owner_name_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_ownership_status_id')}}</label>
                                                        <select name="ex_vehicle_ownership_status_id" id="ex_vehicle_ownership_status_id" class="select2optional" >
                                                            <option></option>
                                                            @forelse($vehicleOwnershipStatuses as $ownershipStatus)
                                                                <option value="{{$ownershipStatus->id}}" @if($ownershipStatus->id == old('vehicle_ownership_status_id')) selected @endif>{{ $ownershipStatus->vehicle_ownership_status_ar }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_chassis_number')}}</label>
                                                        <input name="ex_vehicle_chassis_number" type="text" class="form-control input-sm" value="{{ old('vehicle_chassis_number') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_engine_number')}}</label>
                                                        <input name="ex_vehicle_engine_number" type="text" class="form-control input-sm" value="{{ old('vehicle_engine_number') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_gear_number')}}</label>
                                                        <input name="ex_vehicle_gear_number" type="text" class="form-control input-sm" value="{{ old('vehicle_gear_number') }}" >
                                                    </div>--}}
                                                </div>
                                                {{--<div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_weight')}}</label>
                                                        <input name="ex_vehicle_weight" type="number" min="1" step="1"  class="form-control input-sm" value="{{ old('vehicle_weight') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_license_end_date')}}</label>
                                                        <input name="ex_vehicle_license_end_date" id="ex_vehicle_license_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_license_end_date') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_periodic_inspection_end_date')}}</label>
                                                        <input name="ex_vehicle_periodic_inspection_end_date" id="ex_vehicle_periodic_inspection_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_periodic_inspection_end_date') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_balance_card_start_date')}}</label>
                                                        <input name="ex_vehicle_balance_card_start_date" id="ex_vehicle_balance_card_start_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_balance_card_start_date') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_balance_card_end_date')}}</label>
                                                        <input name="ex_vehicle_balance_card_end_date" id="ex_vehicle_balance_card_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_balance_card_end_date') }}" >
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_working_status')}}</label>
                                                        <div>
                                                            <input name="ex_vehicle_working_status" type="checkbox" value="1" checked="checked" class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_current_price')}}</label>
                                                        <div>
                                                            <input name="ex_vehicle_current_price" id="ex_vehicle_current_price" type="number" value="{{old('vehicle_current_price')}}" min="1" step="0.01" class="form-control"  />
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-md-2">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_serial_number')}}</label>
                                                        <div>
                                                            <input name="ex_vehicle_serial_number" id="ex_vehicle_serial_number" type="text" value="{{old('vehicle_serial_number')}}" class="form-control" />
                                                        </div>
                                                    </div>
                                                </div>--}}
                                                <div class="row">
                                                    <div class="form-group col-md-12">
                                                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_notes')}}</label>

                                                        <textarea name="ex_vehicle_notes" class="form-control" rows="3" style="resize: none;">{{ old('vehicle_notes') }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-actions">
                                                <div class="form-group mb-0">
                                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add_new_vehicle_details')}}</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
    @endif

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                {{--<div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title">بيانات المركبات</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>--}}
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                            <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#externalVehicleModal" >
                               <span>اضافه مركبة خارجية</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                            </button>
                            <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#vehicleModal" >
                                <span>اضافه مركبة</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                            </button>
                        </div>
                        <div  class="pills-struct">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="vehicles_tables_tab_menu">
                                <li class="active" role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="vehicles_table_tab_lnk" href="#vehicles_table_tab">بيانات المركبات</a></li>
                                <li role="presentation"><a  data-toggle="tab" id="sold_vehicles_table_lnk" role="tab" href="#sold_vehicles_table_tab" aria-expanded="false">بيانات المركبات المباعة</a></li>
                                <li role="presentation"><a  data-toggle="tab" id="stolen_vehicles_table_lnk" role="tab" href="#stolen_vehicles_table_tab" aria-expanded="false">بيانات المركبات المسروقة</a></li>
                                <li role="presentation"><a  data-toggle="tab" id="external_vehicles_table_lnk" role="tab" href="#external_vehicles_table_tab" aria-expanded="false">بيانات المركبات خارجية</a></li>
                            </ul>
                            <div class="tab-content" id="vehicles_tables_tab">
                                <div id="vehicles_table_tab" class="tab-pane fade active in" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="vehicles_table" class="table striped table-hover table-bordered display txt-center vehicles_data_table" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th></th>
                                                    <th>م</th>
                                                    <th>التصنيف</th>
                                                    <th>النوع</th>
                                                    <th>بروفايل</th>
                                                    <th>العلامة التجارية</th>
                                                    <th>الطراز</th>
                                                    <th>اللون</th>
                                                    <th>رقم اللوحة</th>
                                                    <th>سنة الصنع</th>
                                                    {{--<th>رقم الإستمارة</th>--}}
                                                    <th>وزن المركبة(كجم)</th>
                                                    <th>إنتهاء الإستمارة</th>
                                                    <th>إنتهاء الفحص</th>
                                                    <th>السائق الحالى</th>
                                                    <th>المالك</th>
                                                    <th>مكان الخدمة</th>
                                                    <th>الحالة</th>
                                                    <th>سيريال جهاز التعقب</th>
                                                    <th>بوليصة التأمين</th>
                                                    <th>حالة المركبة</th>
                                                    <th>حالة الملكية</th>
                                                    <th>رقم الشاص</th>
                                                    <th>رقم المحرك</th>
                                                    <th>رقم الجير</th>
                                                    <th>تاريخ بداية كارت الميزان</th>
                                                    <th>تاريخ إنتهاء كارت الميزان</th>
                                                    <th>نوع التأمين</th>
                                                    <th>قيمة السيارة</th>
                                                    <th>الرقم التسلسلي</th>
                                                    <th>الملاحظات</th>
                                                    <th>أضيف بواسطة</th>
                                                    <th>أضيف بتاريخ</th>
                                                    <th>الخيارات</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                @forelse($vehicles as $vehicle)
                                                    <tr>
                                                        <td></td>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>{{$vehicle->vehicleType->vehicleClassification->vehicle_classification_ar}}</td>
                                                        <td>{{$vehicle->vehicleType->vehicle_type_ar}}</td>
                                                        <td>@if(!is_null($vehicle->vehicleType->vehicle_profile_pic))<img src="{{url(Storage::url($vehicle->vehicleType->vehicle_profile_pic))}}" class="preview-xs vehicle_profile_img" alt="Vehicle Profile" />@endif </td>
                                                        <td>{{$vehicle->vehicleTrademark->vehicle_trademark_ar}}</td>
                                                        <td>{{$vehicle->vehicleModel->vehicle_model_ar}}</td>
                                                        <td><div class="div_vehicle_color_preview" style="background-color: {{$vehicle->vehicleColor->vehicle_color_hex}};"></div> {{$vehicle->vehicleColor->vehicle_color_ar}}</td>
                                                        <td style="padding: 0 !important;">
                                                            <table class="table_vehicle_plate">
                                                                <tr>
                                                                    <td rowspan="2"></td>
                                                                    <td>{{$vehicle->vehicle_plate_char_ar}}</td>
                                                                    <td>{{$vehicle->vehicle_plate_no_ar}}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>{{$vehicle->vehicle_plate_char_en}}</td>
                                                                    <td>{{$vehicle->vehicle_plate_no_en}}</td>
                                                                </tr>
                                                            </table>
                                                        </td>
                                                        <td>{{$vehicle->vehicle_manufacturing_year}}</td>
                                                        {{--<td>{{$vehicle->vehicle_license_number}}</td><!--vehicle_GPS_serial-->--}}
                                                        <td>{{$vehicle->vehicle_weight}}</td>
                                                        <td>{{$vehicle->vehicle_license_end_date}}</td>
                                                        <td>{{$vehicle->vehicle_periodic_inspection_end_date}}</td>
                                                        <td>@if($vehicle->vehicleDriver){{$vehicle->vehicleDriver->employee_name_ar}}@endif</td>
                                                        {{-- <td>{{$vehicle->vehicleOwner->vehicle_owner_name_ar}}</td> --}}
                                                        <td>{{$vehicle->vehicleOwner->vehicle_owner_name_ar}} <br> <strong>{{$vehicle->vehicleOwner->vehicle_owner_identity}}</strong></td>
                                                        <td>{{$vehicle->serviceLocation->vehicle_service_location_ar}}</td>
                                                        <td><i class="fa fa-power-off fa-lg" style="color:@if($vehicle->vehicle_working_status) green @else red @endif;"></i></td>
                                                        <td>{{$vehicle->vehicle_GPS_serial}}</td>
                                                        <td>@if($vehicle->insurancePolicy){{ $vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$vehicle->insurancePolicy->expiry_date }}@endif</td>
                                                        <td>{{$vehicle->vehicleStatus->vehicle_status_ar}}</td>
                                                        <td>{{$vehicle->vehicleOwnershipStatus->vehicle_ownership_status_ar}}</td>
                                                        <td>{{$vehicle->vehicle_chassis_number}}</td>
                                                        <td>{{$vehicle->vehicle_engine_number}}</td>
                                                        <td>{{$vehicle->vehicle_gear_number}}</td>
                                                        <td>{{$vehicle->vehicle_balance_card_start_date}}</td>
                                                        <td>{{$vehicle->vehicle_balance_card_end_date}}</td>
                                                        <td>{{$vehicle->insuranceType->vehicle_insurance_type_ar}}</td>
                                                        <td>{{$vehicle->vehicle_current_price}}</td>
                                                        <td>{{$vehicle->vehicle_serial_number}}</td>
                                                        <td>{{$vehicle->vehicle_notes}}</td>
                                                        <td>{{$vehicle->user->name}}</td>
                                                        <td>{{$vehicle->created_at}}</td>
                                                        <td>
                                                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">
                                                                <i class="ti-more"></i>
                                                            </button>
                                                            <div class="tbl_options_div hidden">
                                                                <input type="hidden" class="hid_vehicle_id_inpt" value="{{$vehicle->id}}" />
                                                                <a href="{{url('/vms')}}/Vehicles/{{$vehicle->id}}/edit">
                                                                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="تعديل بيانات المركبة">
                                                                        <i class="fa fa-pencil"></i>
                                                                    </button>
                                                                </a>

                                                                @if(Auth::user()->id != 5)
                                                                    <button class="btn_vehicle_attachments btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مرفقات المركبة" >
                                                                        <i class="fa fa-folder-open"></i>
                                                                    </button>
                                                                    <button class="btn_vehicle_accessories btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="ملحقات المركبة">
                                                                        <i class="fa fa-wrench"></i>
                                                                    </button>
                                                                    <button class="btn_vehicle_keys btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مفاتيح المركبة">
                                                                        <i class="fa fa-key"></i>
                                                                    </button>
<!--                                                                    <button class="btn_vehicle_authorizations btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="التفاويض على المركبة">
                                                                        <i class="fa fa-file-text"></i>
                                                                    </button>-->
                                                                    {{--<button class="btn_vehicle_history btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="سجل التعديلات">
																		<i class="fa fa-history"></i>
																	</button>--}}
                                                                    <form class="inline-block frm_del_vtype" method="post" action="{{url('/vms')}}/Vehicles/{{$vehicle->id}}">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm frm_del_vtype_submit" data-toggle="tooltip" title="حذف بيانات المركبة">
                                                                            <i class="fa fa-trash"></i>
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="sold_vehicles_table_tab" class="tab-pane fade" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="sold_vehicles_table" class="table striped table-hover table-bordered display txt-center vehicles_data_table" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th></th>
                                                    <th>م</th>
                                                    <th>التصنيف</th>
                                                    <th>النوع</th>
                                                    <th>بروفايل</th>
                                                    <th>العلامة التجارية</th>
                                                    <th>الطراز</th>
                                                    <th>اللون</th>
                                                    <th>رقم اللوحة</th>
                                                    <th>سنة الصنع</th>
                                                    {{--<th>رقم الإستمارة</th>--}}
                                                    <th>وزن المركبة(كجم)</th>
                                                    <th>إنتهاء الإستمارة</th>
                                                    <th>إنتهاء الفحص</th>
                                                    <th>السائق الحالى</th>
                                                    <th>المالك</th>
                                                    <th>مكان الخدمة</th>
                                                    <th>الحالة</th>
                                                    <th>سيريال جهاز التعقب</th>
                                                    <th>بوليصة التأمين</th>
                                                    <th>حالة المركبة</th>
                                                    <th>حالة الملكية</th>
                                                    <th>رقم الشاص</th>
                                                    <th>رقم المحرك</th>
                                                    <th>رقم الجير</th>
                                                    <th>تاريخ بداية كارت الميزان</th>
                                                    <th>تاريخ إنتهاء كارت الميزان</th>
                                                    <th>نوع التأمين</th>
                                                    <th>قيمة السيارة</th>
                                                    <th>الرقم التسلسلي</th>
                                                    <th>الملاحظات</th>
                                                    <th>أضيف بواسطة</th>
                                                    <th>أضيف بتاريخ</th>
                                                    <th>الخيارات</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                @forelse($soldVehicles as $vehicle)
                                                    <tr>
                                                        <td></td>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>{{$vehicle->vehicleType->vehicleClassification->vehicle_classification_ar}}</td>
                                                        <td>{{$vehicle->vehicleType->vehicle_type_ar}}</td>
                                                        <td>@if(!is_null($vehicle->vehicleType->vehicle_profile_pic))<img src="{{url(Storage::url($vehicle->vehicleType->vehicle_profile_pic))}}" class="preview-xs vehicle_profile_img" alt="Vehicle Profile" />@endif </td>
                                                        <td>{{$vehicle->vehicleTrademark->vehicle_trademark_ar}}</td>
                                                        <td>{{$vehicle->vehicleModel->vehicle_model_ar}}</td>
                                                        <td><div class="div_vehicle_color_preview" style="background-color: {{$vehicle->vehicleColor->vehicle_color_hex}};"></div> {{$vehicle->vehicleColor->vehicle_color_ar}}</td>
                                                        <td style="padding: 0 !important;">
                                                            <table class="table_vehicle_plate">
                                                                <tr>
                                                                    <td rowspan="2"></td>
                                                                    <td>{{$vehicle->vehicle_plate_char_ar}}</td>
                                                                    <td>{{$vehicle->vehicle_plate_no_ar}}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>{{$vehicle->vehicle_plate_char_en}}</td>
                                                                    <td>{{$vehicle->vehicle_plate_no_en}}</td>
                                                                </tr>
                                                            </table>
                                                        </td>
                                                        <td>{{$vehicle->vehicle_manufacturing_year}}</td>
                                                        {{--<td>{{$vehicle->vehicle_license_number}}</td><!--vehicle_GPS_serial-->--}}
                                                        <td>{{$vehicle->vehicle_weight}}</td>
                                                        <td>{{$vehicle->vehicle_license_end_date}}</td>
                                                        <td>{{$vehicle->vehicle_periodic_inspection_end_date}}</td>
                                                        <td>@if($vehicle->vehicleDriver){{$vehicle->vehicleDriver->employee_name_ar}}@endif</td>
                                                        {{-- <td>{{$vehicle->vehicleOwner->vehicle_owner_name_ar}}</td> --}}
                                                        <td>{{$vehicle->vehicleOwner->vehicle_owner_name_ar}} <br> <strong>{{$vehicle->vehicleOwner->vehicle_owner_identity}}</strong></td>
                                                        <td>{{$vehicle->serviceLocation->vehicle_service_location_ar}}</td>
                                                        <td><i class="fa fa-power-off fa-lg" style="color:@if($vehicle->vehicle_working_status) green @else red @endif;"></i></td>
                                                        <td>{{$vehicle->vehicle_GPS_serial}}</td>
                                                        <td>@if($vehicle->insurancePolicy){{ $vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$vehicle->insurancePolicy->expiry_date }}@endif</td>
                                                        <td>{{$vehicle->vehicleStatus->vehicle_status_ar}}</td>
                                                        <td>{{$vehicle->vehicleOwnershipStatus->vehicle_ownership_status_ar}}</td>
                                                        <td>{{$vehicle->vehicle_chassis_number}}</td>
                                                        <td>{{$vehicle->vehicle_engine_number}}</td>
                                                        <td>{{$vehicle->vehicle_gear_number}}</td>
                                                        <td>{{$vehicle->vehicle_balance_card_start_date}}</td>
                                                        <td>{{$vehicle->vehicle_balance_card_end_date}}</td>
                                                        <td>{{$vehicle->insuranceType->vehicle_insurance_type_ar}}</td>
                                                        <td>{{$vehicle->vehicle_current_price}}</td>
                                                        <td>{{$vehicle->vehicle_serial_number}}</td>
                                                        <td>{{$vehicle->vehicle_notes}}</td>
                                                        <td>{{$vehicle->user->name}}</td>
                                                        <td>{{$vehicle->created_at}}</td>
                                                        <td>
                                                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">
                                                                <i class="ti-more"></i>
                                                            </button>
                                                            <div class="tbl_options_div hidden">
                                                                <input type="hidden" class="hid_vehicle_id_inpt" value="{{$vehicle->id}}" />
                                                                <a href="{{url('/vms')}}/Vehicles/{{$vehicle->id}}/edit">
                                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="تعديل بيانات المركبة">
                                                                        <i class="fa fa-pencil"></i>
                                                                    </button>
                                                                </a>

                                                                @if(Auth::user()->id != 5)
                                                                    <button class="btn_vehicle_attachments btn btn-default btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مرفقات المركبة" >
                                                                        <i class="fa fa-folder"></i>
                                                                    </button>
                                                                    <button class="btn_vehicle_accessories btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="ملحقات المركبة">
                                                                        <i class="fa fa-wrench"></i>
                                                                    </button>
                                                                    <button class="btn_vehicle_keys btn btn-default btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مفاتيح المركبة">
                                                                        <i class="fa fa-key"></i>
                                                                    </button>
                                                                    {{--<button class="btn_vehicle_history btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="سجل التعديلات">
																		<i class="fa fa-history"></i>
																	</button>--}}
                                                                    <form class="inline-block frm_del_vtype" method="post" action="{{url('/vms')}}/Vehicles/{{$vehicle->id}}">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit" data-toggle="tooltip" title="حذف بيانات المركبة">
                                                                            <i class="fa fa-trash"></i>
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="stolen_vehicles_table_tab" class="tab-pane fade" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="stolen_vehicles_table" class="table striped table-hover table-bordered display txt-center vehicles_data_table" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th></th>
                                                    <th>م</th>
                                                    <th>التصنيف</th>
                                                    <th>النوع</th>
                                                    <th>بروفايل</th>
                                                    <th>العلامة التجارية</th>
                                                    <th>الطراز</th>
                                                    <th>اللون</th>
                                                    <th>رقم اللوحة</th>
                                                    <th>سنة الصنع</th>
                                                    {{--<th>رقم الإستمارة</th>--}}
                                                    <th>وزن المركبة(كجم)</th>
                                                    <th>إنتهاء الإستمارة</th>
                                                    <th>إنتهاء الفحص</th>
                                                    <th>السائق الحالى</th>
                                                    <th>المالك</th>
                                                    <th>مكان الخدمة</th>
                                                    <th>الحالة</th>
                                                    <th>سيريال جهاز التعقب</th>
                                                    <th>بوليصة التأمين</th>
                                                    <th>حالة المركبة</th>
                                                    <th>حالة الملكية</th>
                                                    <th>رقم الشاص</th>
                                                    <th>رقم المحرك</th>
                                                    <th>رقم الجير</th>
                                                    <th>تاريخ بداية كارت الميزان</th>
                                                    <th>تاريخ إنتهاء كارت الميزان</th>
                                                    <th>نوع التأمين</th>
                                                    <th>قيمة السيارة</th>
                                                    <th>الرقم التسلسلي</th>
                                                    <th>الملاحظات</th>
                                                    <th>أضيف بواسطة</th>
                                                    <th>أضيف بتاريخ</th>
                                                    <th>الخيارات</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                @forelse($stolenVehicles as $vehicle)
                                                    <tr>
                                                        <td></td>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>{{$vehicle->vehicleType->vehicleClassification->vehicle_classification_ar}}</td>
                                                        <td>{{$vehicle->vehicleType->vehicle_type_ar}}</td>
                                                        <td>@if(!is_null($vehicle->vehicleType->vehicle_profile_pic))<img src="{{url(Storage::url($vehicle->vehicleType->vehicle_profile_pic))}}" class="preview-xs vehicle_profile_img" alt="Vehicle Profile" />@endif </td>
                                                        <td>{{$vehicle->vehicleTrademark->vehicle_trademark_ar}}</td>
                                                        <td>{{$vehicle->vehicleModel->vehicle_model_ar}}</td>
                                                        <td><div class="div_vehicle_color_preview" style="background-color: {{$vehicle->vehicleColor->vehicle_color_hex}};"></div> {{$vehicle->vehicleColor->vehicle_color_ar}}</td>
                                                        <td style="padding: 0 !important;">
                                                            <table class="table_vehicle_plate">
                                                                <tr>
                                                                    <td rowspan="2"></td>
                                                                    <td>{{$vehicle->vehicle_plate_char_ar}}</td>
                                                                    <td>{{$vehicle->vehicle_plate_no_ar}}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>{{$vehicle->vehicle_plate_char_en}}</td>
                                                                    <td>{{$vehicle->vehicle_plate_no_en}}</td>
                                                                </tr>
                                                            </table>
                                                        </td>
                                                        <td>{{$vehicle->vehicle_manufacturing_year}}</td>
                                                        {{--<td>{{$vehicle->vehicle_license_number}}</td><!--vehicle_GPS_serial-->--}}
                                                        <td>{{$vehicle->vehicle_weight}}</td>
                                                        <td>{{$vehicle->vehicle_license_end_date}}</td>
                                                        <td>{{$vehicle->vehicle_periodic_inspection_end_date}}</td>
                                                        <td>@if($vehicle->vehicleDriver){{$vehicle->vehicleDriver->employee_name_ar}}@endif</td>
                                                        {{-- <td>{{$vehicle->vehicleOwner->vehicle_owner_name_ar}}</td> --}}
                                                        <td>{{$vehicle->vehicleOwner->vehicle_owner_name_ar}} <br> <strong>{{$vehicle->vehicleOwner->vehicle_owner_identity}}</strong></td>
                                                        <td>{{$vehicle->serviceLocation->vehicle_service_location_ar}}</td>
                                                        <td><i class="fa fa-power-off fa-lg" style="color:@if($vehicle->vehicle_working_status) green @else red @endif;"></i></td>
                                                        <td>{{$vehicle->vehicle_GPS_serial}}</td>
                                                        <td>@if($vehicle->insurancePolicy){{ $vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$vehicle->insurancePolicy->expiry_date }}@endif</td>
                                                        <td>{{$vehicle->vehicleStatus->vehicle_status_ar}}</td>
                                                        <td>{{$vehicle->vehicleOwnershipStatus->vehicle_ownership_status_ar}}</td>
                                                        <td>{{$vehicle->vehicle_chassis_number}}</td>
                                                        <td>{{$vehicle->vehicle_engine_number}}</td>
                                                        <td>{{$vehicle->vehicle_gear_number}}</td>
                                                        <td>{{$vehicle->vehicle_balance_card_start_date}}</td>
                                                        <td>{{$vehicle->vehicle_balance_card_end_date}}</td>
                                                        <td>{{$vehicle->insuranceType->vehicle_insurance_type_ar}}</td>
                                                        <td>{{$vehicle->vehicle_current_price}}</td>
                                                        <td>{{$vehicle->vehicle_serial_number}}</td>
                                                        <td>{{$vehicle->vehicle_notes}}</td>
                                                        <td>{{$vehicle->user->name}}</td>
                                                        <td>{{$vehicle->created_at}}</td>
                                                        <td>
                                                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">
                                                                <i class="ti-more"></i>
                                                            </button>
                                                            <div class="tbl_options_div hidden">
                                                                <input type="hidden" class="hid_vehicle_id_inpt" value="{{$vehicle->id}}" />
                                                                <a href="{{url('/vms')}}/Vehicles/{{$vehicle->id}}/edit">
                                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="تعديل بيانات المركبة">
                                                                        <i class="fa fa-pencil"></i>
                                                                    </button>
                                                                </a>

                                                                @if(Auth::user()->id != 5)
                                                                    <button class="btn_vehicle_attachments btn btn-default btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مرفقات المركبة" >
                                                                        <i class="fa fa-folder"></i>
                                                                    </button>
                                                                    <button class="btn_vehicle_accessories btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="ملحقات المركبة">
                                                                        <i class="fa fa-wrench"></i>
                                                                    </button>
                                                                    <button class="btn_vehicle_keys btn btn-default btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مفاتيح المركبة">
                                                                        <i class="fa fa-key"></i>
                                                                    </button>
                                                                    {{--<button class="btn_vehicle_history btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="سجل التعديلات">
																		<i class="fa fa-history"></i>
																	</button>--}}
                                                                    <form class="inline-block frm_del_vtype" method="post" action="{{url('/vms')}}/Vehicles/{{$vehicle->id}}">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit" data-toggle="tooltip" title="حذف بيانات المركبة">
                                                                            <i class="fa fa-trash"></i>
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="external_vehicles_table_tab" class="tab-pane fade" role="tabpanel">

                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="external_vehicles_table" class="table striped table-hover table-bordered display txt-center vehicles_data_table" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th></th>
                                                    <th>م</th>
                                                    <th>التصنيف</th>
                                                    <th>النوع</th>
                                                    <th>بروفايل</th>
                                                    <th>العلامة التجارية</th>
                                                    <th>الطراز</th>
                                                    <th>اللون</th>
                                                    <th>رقم اللوحة</th>
                                                    <th>سنة الصنع</th>
                                                    {{--<th>رقم الإستمارة</th>--}}
                                                    <th>وزن المركبة(كجم)</th>
                                                    <th>إنتهاء الإستمارة</th>
                                                    <th>إنتهاء الفحص</th>
                                                    <th>السائق الحالى</th>
                                                    <th>المالك</th>
                                                    <th>مكان الخدمة</th>
                                                    <th>الحالة</th>
                                                    <th>سيريال جهاز التعقب</th>
                                                    <th>بوليصة التأمين</th>
                                                    <th>حالة المركبة</th>
                                                    <th>حالة الملكية</th>
                                                    <th>رقم الشاص</th>
                                                    <th>رقم المحرك</th>
                                                    <th>رقم الجير</th>
                                                    <th>تاريخ بداية كارت الميزان</th>
                                                    <th>تاريخ إنتهاء كارت الميزان</th>
                                                    <th>نوع التأمين</th>
                                                    <th>قيمة السيارة</th>
                                                    <th>الرقم التسلسلي</th>
                                                    <th>الملاحظات</th>
                                                    <th>أضيف بواسطة</th>
                                                    <th>أضيف بتاريخ</th>
                                                    <th>الخيارات</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                @forelse($externalVehicles as $vehicle)
                                                    <tr>
                                                        <td></td>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>{{$vehicle->vehicleType->vehicleClassification->vehicle_classification_ar}}</td>
                                                        <td>{{$vehicle->vehicleType->vehicle_type_ar}}</td>
                                                        <td>@if(!is_null($vehicle->vehicleType->vehicle_profile_pic))<img src="{{url(Storage::url($vehicle->vehicleType->vehicle_profile_pic))}}" class="preview-xs vehicle_profile_img" alt="Vehicle Profile" />@endif </td>
                                                        <td>{{$vehicle->vehicleTrademark->vehicle_trademark_ar}}</td>
                                                        <td>{{$vehicle->vehicleModel->vehicle_model_ar}}</td>
                                                        <td><div class="div_vehicle_color_preview" style="background-color: {{$vehicle->vehicleColor->vehicle_color_hex}};"></div> {{$vehicle->vehicleColor->vehicle_color_ar}}</td>
                                                        <td style="padding: 0 !important;">
                                                            <table class="table_vehicle_plate">
                                                                <tr>
                                                                    <td rowspan="2"></td>
                                                                    <td>{{$vehicle->vehicle_plate_char_ar}}</td>
                                                                    <td>{{$vehicle->vehicle_plate_no_ar}}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>{{$vehicle->vehicle_plate_char_en}}</td>
                                                                    <td>{{$vehicle->vehicle_plate_no_en}}</td>
                                                                </tr>
                                                            </table>
                                                        </td>
                                                        <td>{{$vehicle->vehicle_manufacturing_year}}</td>
                                                        {{--<td>{{$vehicle->vehicle_license_number}}</td><!--vehicle_GPS_serial-->--}}
                                                        <td>{{$vehicle->vehicle_weight}}</td>
                                                        <td>{{$vehicle->vehicle_license_end_date}}</td>
                                                        <td>{{$vehicle->vehicle_periodic_inspection_end_date}}</td>
                                                        <td>@if($vehicle->vehicleDriver){{$vehicle->vehicleDriver->employee_name_ar}}@endif</td>
                                                        <td>@if($vehicle->vehicleOwner){{$vehicle->vehicleOwner->vehicle_owner_name_ar}}@endif</td>
                                                        <td>@if($vehicle->serviceLocation){{$vehicle->serviceLocation->vehicle_service_location_ar}}@endif</td>
                                                        <td><i class="fa fa-power-off fa-lg" style="color:@if($vehicle->vehicle_working_status) green @else red @endif;"></i></td>
                                                        <td>{{$vehicle->vehicle_GPS_serial}}</td>
                                                        <td>@if($vehicle->insurancePolicy){{ $vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$vehicle->insurancePolicy->expiry_date }}@endif</td>
                                                        <td>@if($vehicle->vehicleStatus){{$vehicle->vehicleStatus->vehicle_status_ar}}@endif</td>
                                                        <td>@if($vehicle->vehicleOwnershipStatus){{$vehicle->vehicleOwnershipStatus->vehicle_ownership_status_ar}}@endif</td>
                                                        <td>{{$vehicle->vehicle_chassis_number}}</td>
                                                        <td>{{$vehicle->vehicle_engine_number}}</td>
                                                        <td>{{$vehicle->vehicle_gear_number}}</td>
                                                        <td>{{$vehicle->vehicle_balance_card_start_date}}</td>
                                                        <td>{{$vehicle->vehicle_balance_card_end_date}}</td>
                                                        <td>@if($vehicle->insuranceType){{$vehicle->insuranceType->vehicle_insurance_type_ar}}@endif</td>
                                                        <td>{{$vehicle->vehicle_current_price}}</td>
                                                        <td>{{$vehicle->vehicle_serial_number}}</td>
                                                        <td>{{$vehicle->vehicle_notes}}</td>
                                                        <td>{{$vehicle->user->name}}</td>
                                                        <td>{{$vehicle->created_at}}</td>
                                                        <td>
                                                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">
                                                                <i class="ti-more"></i>
                                                            </button>
                                                            <div class="tbl_options_div hidden">
                                                                <input type="hidden" class="hid_vehicle_id_inpt" value="{{$vehicle->id}}" />
                                                                <a href="{{url('/vms')}}/Vehicles/{{$vehicle->id}}/editExternal">
                                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="تعديل بيانات المركبة">
                                                                        <i class="fa fa-pencil"></i>
                                                                    </button>
                                                                </a>

                                                                @if(Auth::user()->id != 5)
                                                                    <button class="btn_vehicle_attachments btn btn-default btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مرفقات المركبة" >
                                                                        <i class="fa fa-folder"></i>
                                                                    </button>
                                                                    <button class="btn_vehicle_accessories btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="ملحقات المركبة">
                                                                        <i class="fa fa-wrench"></i>
                                                                    </button>
                                                                    <button class="btn_vehicle_keys btn btn-default btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="مفاتيح المركبة">
                                                                        <i class="fa fa-key"></i>
                                                                    </button>
                                                                    {{--<button class="btn_vehicle_history btn btn-primary btn-icon-anim btn-square btn-xsm" data-toggle="tooltip" title="سجل التعديلات">
																		<i class="fa fa-history"></i>
																	</button>--}}
                                                                    <form class="inline-block frm_del_vtype" method="post" action="{{url('/vms')}}/Vehicles/{{$vehicle->id}}">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit" data-toggle="tooltip" title="حذف بيانات المركبة">
                                                                            <i class="fa fa-trash"></i>
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- /DataTable Row -->

    <!-- Vehicle Attachments Modal -->
    <div id="vehicle_attachment_modal" class="modal fade"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">مرفقات المركبة</h5>
                </div>
                <div class="modal-body">
                    <form id="frm_add_vehicle_attachment">
                        <input type="hidden" name="attachment_vehicle_id" id="attachment_vehicle_id" />
                        <div class="form-body">
                            <div class="row">
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_type_id')}}</label>
                                    <select name="vehicle_type_id" id="vehicle_type_id" class="select2" required>
                                        @forelse($vehicleTypes as $vehicleType)
                                            <option value="{{$vehicleType->id}}" @if($vehicleType->id == old('vehicle_type_id')) selected @endif>{{ $vehicleType->vehicle_type_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_trademark_id')}}</label>
                                    <select name="vehicle_trademark_id" id="vehicle_trademark_id" class="select2" required>
                                        @forelse($vehicleTrademarks as $vehicleTrademark)
                                            <option value="{{$vehicleTrademark->id}}" @if($vehicleTrademark->id == old('vehicle_trademark_id')) selected @endif>{{$vehicleTrademark->vehicle_trademark_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_model_id')}}</label>
                                    <select name="vehicle_model_id" id="vehicle_model_id" class="select2" required>
                                        @forelse($vehicleModels as $vehicleModel)
                                            <option value="{{$vehicleModel->id}}" @if($vehicleModel->id == old('vehicle_model_id')) selected @endif>{{$vehicleModel->vehicle_model_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_color_id')}}</label>
                                    <div class="row">
                                        <div class="col-md-10">
                                            <select name="vehicle_color_id" id="vehicle_color_id" class="select2" required>
                                                @forelse($vehicleColors as $vehicleColor)
                                                    <option title="{{$vehicleColor->vehicle_color_hex}}" value="{{$vehicleColor->id}}" @if($vehicleColor->id == old('vehicle_color_id')) selected @endif>{{$vehicleColor->vehicle_color_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="col-md-2 pl-0"><div id="icolor_preview" style="background-color: {{$vehicleColors[0]->vehicle_color_hex}};"></div></div>
                                    </div>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_manufacturing_year')}}</label>
                                    <select name="vehicle_manufacturing_year" id="vehicle_manufacturing_year" class="select2optional" >
                                        <option></option>
                                        @for($year = (intval(date('Y'))+20);$year>=1970;$year--)
                                            <option value="{{$year}}" @if($year == old('vehicle_manufacturing_year')) selected @endif>{{$year }}</option>
                                        @endfor
                                    </select>
                                </div>
                                {{--<div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">وصف المركبة</label>
                                    <input name="vehicle_description" id="vehicle_description" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" readonly required>
                                </div>--}}
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_status_id')}}</label>
                                    <select name="vehicle_status_id" id="vehicle_status_id" class="select2" required>
                                        @forelse($vehicleStatuses as $vehicleStatus)
                                            <option value="{{$vehicleStatus->id}}" @if($vehicleStatus->id == old('vehicle_status_id')) selected @endif>{{ $vehicleStatus->vehicle_status_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_plate_en')}}</label>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <input name="vehicle_plate_char_en" id="vehicle_plate_char_en" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_char_en') }}" required maxlength="3" placeholder="ABC">
                                        </div>
                                        <div class="col-md-4">
                                            <input name="vehicle_plate_no_en" id="vehicle_plate_no_en" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_no_en') }}" required maxlength="4" placeholder="1234">
                                        </div>
                                        <div class="col-md-4">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_GPS_serial')}}</label>
                                    <input name="vehicle_GPS_serial" type="text" class="form-control input-sm" value="{{ old('vehicle_GPS_serial') }}" >
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}</label>
                                    <select name="vehicle_driver_id" id="vehicle_driver_id">
                                        <option></option>
                                        @forelse($vehicleDrivers as $vehicleDriver)
                                            <option value="{{$vehicleDriver->id}}" @if($vehicleDriver->id == old('vehicle_driver_id')) selected @endif>{{$vehicleDriver->employee_id.' - '.$vehicleDriver->employee_name_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_service_location_id')}}</label>
                                    <select name="vehicle_service_location_id" id="vehicle_service_location_id" class="select2" required>
                                        @forelse($vehicleServiceLocations as $serviceLocation)
                                            <option value="{{$serviceLocation->id}}" @if($serviceLocation->id == old('vehicle_service_location_id')) selected @endif>{{ $serviceLocation->vehicle_service_location_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_insurance_policy_id')}}</label>
                                    <select name="vehicle_insurance_policy_id" id="vehicle_insurance_policy_id">
                                        <option></option>
                                        @forelse($vehicleInsurancePolicies as $insurancePolicy)
                                            <option value="{{$insurancePolicy->id}}" @if($insurancePolicy->id == old('vehicle_insurance_policy_id')) selected @endif>{{ $insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$insurancePolicy->expiry_date }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_insurance_type_id')}}</label>
                                    <select name="vehicle_insurance_type_id" id="vehicle_insurance_type_id" class="select2" required>
                                        @forelse($vehicleInsuranceTypes as $insuranceType)
                                            <option value="{{$insuranceType->id}}" @if($insuranceType->id == old('vehicle_insurance_type_id')) selected @endif>{{ $insuranceType->vehicle_insurance_type_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_plate_ar')}}</label>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <input name="vehicle_plate_char_ar" id="vehicle_plate_char_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_char_ar') }}" readonly maxlength="8" required>
                                        </div>
                                        <div class="col-md-4">
                                            <input name="vehicle_plate_no_ar" id="vehicle_plate_no_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_no_ar') }}" readonly maxlength="3" required>
                                        </div>
                                        <div class="col-md-4">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_owner_id')}}</label>
                                    <select name="vehicle_owner_id" id="vehicle_owner_id" class="select2" required>
                                        @forelse($vehicleOwners as $vehicleOwner)
                                            {{-- <option value="{{$vehicleOwner->id}}" @if($vehicleOwner->id == old('vehicle_owner_id')) selected @endif>{{ $vehicleOwner->vehicle_owner_name_ar }}</option> --}}
                                            <option value="{{$vehicleOwner->id}}" @if($vehicleOwner->id == old('vehicle_owner_id')) selected @endif>{{ $vehicleOwner->vehicle_owner_name_ar }} -- {{$vehicleOwner->vehicle_owner_identity}}</option>

                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_ownership_status_id')}}</label>
                                    <select name="vehicle_ownership_status_id" id="vehicle_ownership_status_id" class="select2" required>
                                        @forelse($vehicleOwnershipStatuses as $ownershipStatus)
                                            <option value="{{$ownershipStatus->id}}" @if($ownershipStatus->id == old('vehicle_ownership_status_id')) selected @endif>{{ $ownershipStatus->vehicle_ownership_status_ar }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_chassis_number')}}</label>
                                    <input name="vehicle_chassis_number" type="text" class="form-control input-sm" value="{{ old('vehicle_chassis_number') }}" >
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_engine_number')}}</label>
                                    <input name="vehicle_engine_number" type="text" class="form-control input-sm" value="{{ old('vehicle_engine_number') }}" >
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_gear_number')}}</label>
                                    <input name="vehicle_gear_number" type="text" class="form-control input-sm" value="{{ old('vehicle_gear_number') }}" >
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_weight')}}</label>
                                    <input name="vehicle_weight" type="number" min="1" step="1"  class="form-control input-sm" value="{{ old('vehicle_weight') }}" >
                                </div>
                                {{--<div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_license_number')}}</label>
                                    <input name="vehicle_license_number" type="text" class="form-control input-sm" value="{{ old('vehicle_license_number') }}" >
                                </div>--}}
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_license_end_date')}}</label>
                                    <input name="vehicle_license_end_date" id="vehicle_license_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_license_end_date') }}" >
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_periodic_inspection_end_date')}}</label>
                                    <input name="vehicle_periodic_inspection_end_date" id="vehicle_periodic_inspection_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_periodic_inspection_end_date') }}" >
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_balance_card_start_date')}}</label>
                                    <input name="vehicle_balance_card_start_date" id="vehicle_balance_card_start_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_balance_card_start_date') }}" >
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_balance_card_end_date')}}</label>
                                    <input name="vehicle_balance_card_end_date" id="vehicle_balance_card_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_balance_card_end_date') }}" >
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_working_status')}}</label>
                                    <div>
                                        <input name="vehicle_working_status" type="checkbox" value="1" checked="checked" class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56" />
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_current_price')}}</label>
                                    <div>
                                        <input name="vehicle_current_price" id="vehicle_current_price" type="number" value="{{old('vehicle_current_price')}}" min="1" step="0.01" class="form-control"  />
                                    </div>
                                </div>
                                <div class="form-group col-md-2">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_serial_number')}}</label>
                                    <div>
                                        <input name="vehicle_serial_number" id="vehicle_serial_number" type="text" value="{{old('vehicle_serial_number')}}" class="form-control" />
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_notes')}}</label>

                                    <textarea name="vehicle_notes" class="form-control" rows="3" style="resize: none;">{{ old('vehicle_notes') }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="form-group mb-0">
                                <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add_new_vehicle_details')}}</button>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-icon-anim">إضافة المرفق</button>
                        </div>
                    </form>
                    <hr class="light-grey-hr" />
                    <table id="vehicles_attachments_table" class="table striped table-hover table-bordered display txt-center" >
                        <thead class="bg-primary txt-light">
                        <tr>
                            <th>م</th>
                            <th>نوع المرفق</th>
                            <th>الملاحظات</th>
                            <th>أضيف بواسطة</th>
                            <th>أضيف بتاريخ</th>
                            <th>تنزيل</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Vehicle Accessories Modal -->
    <div id="vehicle_accessories_modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">ملحقات المركبة</h5>
                </div>
                <div class="modal-body">
                    <form id="frm_add_vehicle_accessory">
                        <input type="hidden" name="accessory_vehicle_id" id="accessory_vehicle_id" />
                        <div class="form-group">
                            <label  for ="accessory_type_id" class="control-label mb-10">نوع الملحق :</label>
                            <select name="accessory_type_id" id="accessory_type_id" class="select2" required>
                                @forelse($vehicleAccessoryTypes as $accessoryType)
                                    <option value="{{$accessoryType->id}}">{{ $accessoryType->accessory_type_ar }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="accessory_qty" class="control-label mb-10">الكمية:</label>
                            <input type="number" class="form-control" min="1" value="1" name="accessory_quantity" id="accessory_quantity" />
                        </div>
                        <div class="form-group">
                            <label for="accessory_notes" class="control-label mb-10">الملاحظات:</label>
                            <textarea class="form-control" name="accessory_notes" id="accessory_notes" style="resize: vertical; "></textarea>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-icon-anim">إضافة الملحق</button>
                        </div>
                    </form>
                    <hr class="light-grey-hr" />
                    <table id="vehicles_accessories_table" class="table striped table-hover table-bordered display txt-center" >
                        <thead class="bg-primary txt-light">
                        <tr>
                            <th>م</th>
                            <th>نوع الملحق</th>
                            <th>الكمية</th>
                            <th>الملاحظات</th>
                            <th>أضيف بواسطة</th>
                            <th>أضيف بتاريخ</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Vehicle Keys Modal -->
    <div id="vehicle_keys_modal" class="modal fade bd-example-modal-lg"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">مفاتيح المركبة</h5>
                </div>
                <div class="modal-body">
                    <form id="frm_add_vehicle_key">
                        <input type="hidden" name="key_vehicle_id" id="key_vehicle_id" />
                        <div class="form-group">
                            <label  for ="key_type_id" class="control-label mb-10">نوع المفاتيح :</label>
                            <select name="key_type_id" id="key_type_id" class="select2" required>
                                @forelse($vehicleKeyTypes as $keyType)
                                    <option value="{{$keyType->id}}">{{ $keyType->key_type_ar }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="key_count" class="control-label mb-10">عدد المفاتيح :</label>
                            <input type="number" class="form-control" min="1" value="1" name="key_count" id="key_count" />
                        </div>
                        <div class="form-group">
                            <label  for ="key_received_by" class="control-label mb-10">المستلم :</label>
                            <select name="key_received_by" id="key_received_by">
                                <option></option>
                                @forelse($vehicleDrivers as $vehicleDriver)
                                    <option value="{{$vehicleDriver->id}}" @if($vehicleDriver->id == old('vehicle_driver_id')) selected @endif>{{$vehicleDriver->employee_id.' - '.$vehicleDriver->employee_name_ar }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="key_notes" class="control-label mb-10">الملاحظات:</label>
                            <textarea class="form-control" name="key_notes" id="key_notes" style="resize: vertical; "></textarea>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-icon-anim">إضافة المفتاح</button>
                        </div>
                    </form>
                    <hr class="light-grey-hr" />
                    <table id="vehicles_keys_table" class="table striped table-hover table-bordered display txt-center" >
                        <thead class="bg-primary txt-light">
                        <tr>
                            <th>م</th>
                            <th>نوع المفاتيح</th>
                            <th>عدد المفاتيح</th>
                            <th>المستلم</th>
                            <th>الملاحظات</th>
                            <th>أضيف بواسطة</th>
                            <th>أضيف بتاريخ</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Vehicle value Modal -->
    <div id="edit_vehicle_value_modal" class="modal fade bd-example-modal-lg"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">التفاويض على المركبة</h5>
                </div>
                <div class="modal-body">
                    <form id="frm_add_vehicle_authorization" class="form-inline">
                        <input type="hidden" name="auth_vehicle_id" id="auth_vehicle_id" />
                        <div class="form-group">
                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_current_price')}}</label>
                            <select name="sel_auth_driver_id" id="sel_auth_driver_id" class="select2">
                                @forelse($vehicleDrivers as $vehicleDriver)
                                    <option value="{{$vehicleDriver->id}}" @if($vehicleDriver->id == old('vehicle_driver_id')) selected @endif>{{$vehicleDriver->employee_id.' - '.$vehicleDriver->employee_name_ar }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-icon-anim">تعديل قيمة المركبة</button>
                        </div>
                    </form>
                </div>
                <hr class="light-grey-hr" />
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="vehicleModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
        <div class="modal-dialog" role="document" style="width: 60%;">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.Add Vehicle')}}</h5>
                      </td>
                      <td>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                            <span aria-hidden="true">&times;</span>
                          </button>
                      </td>
                  </tr>
              </table>
            </div>
            <div class="modal-body">
                <form action="{{url('/vms')}}/Vehicles" method="post">
                    @csrf
                    <div class="form-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_type_id')}}</label>
                                <select name="vehicle_type_id" id="vehicle_type_id" class="select2" required>
                                    @forelse($vehicleTypes as $vehicleType)
                                        <option value="{{$vehicleType->id}}" @if($vehicleType->id == old('vehicle_type_id')) selected @endif>{{ $vehicleType->vehicle_type_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_trademark_id')}}</label>
                                <select name="vehicle_trademark_id" id="vehicle_trademark_id" class="select2" required>
                                    @forelse($vehicleTrademarks as $vehicleTrademark)
                                        <option value="{{$vehicleTrademark->id}}" @if($vehicleTrademark->id == old('vehicle_trademark_id')) selected @endif>{{$vehicleTrademark->vehicle_trademark_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_model_id')}}</label>
                                <select name="vehicle_model_id" id="vehicle_model_id" class="select2" required>
                                    @forelse($vehicleModels as $vehicleModel)
                                        <option value="{{$vehicleModel->id}}" @if($vehicleModel->id == old('vehicle_model_id')) selected @endif>{{$vehicleModel->vehicle_model_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_color_id')}}</label>
                                <div class="row">
                                    <div class="col-md-10">
                                        <select name="vehicle_color_id" id="vehicle_color_id" class="select2" required>
                                            @forelse($vehicleColors as $vehicleColor)
                                                <option title="{{$vehicleColor->vehicle_color_hex}}" value="{{$vehicleColor->id}}" @if($vehicleColor->id == old('vehicle_color_id')) selected @endif>{{$vehicleColor->vehicle_color_ar }}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                    <div class="col-md-2 pl-0"><div id="icolor_preview" style="background-color: {{$vehicleColors[0]->vehicle_color_hex}};"></div></div>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_manufacturing_year')}}</label>
                                <select name="vehicle_manufacturing_year" id="vehicle_manufacturing_year" class="select2optional" >
                                    <option></option>
                                    @for($year = (intval(date('Y'))+20);$year>=1970;$year--)
                                        <option value="{{$year}}" @if($year == old('vehicle_manufacturing_year')) selected @endif>{{$year }}</option>
                                    @endfor
                                </select>
                            </div>
                            {{--<div class="form-group col-md-2">
                                <label class="control-label mb-10 text-left">وصف المركبة</label>
                                <input name="vehicle_description" id="vehicle_description" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" readonly required>
                            </div>--}}
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_status_id')}}</label>
                                <select name="vehicle_status_id" id="vehicle_status_id" class="select2" required>
                                    @forelse($vehicleStatuses as $vehicleStatus)
                                        <option value="{{$vehicleStatus->id}}" @if($vehicleStatus->id == old('vehicle_status_id')) selected @endif>{{ $vehicleStatus->vehicle_status_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_plate_en')}}</label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input name="vehicle_plate_char_en" id="vehicle_plate_char_en" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_char_en') }}" required maxlength="3" placeholder="ABC">
                                    </div>
                                    <div class="col-md-6">
                                        <input name="vehicle_plate_no_en" id="vehicle_plate_no_en" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_no_en') }}" required maxlength="4" placeholder="1234">
                                    </div>
                                    <div class="col-md-4">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_GPS_serial')}}</label>
                                <input name="vehicle_GPS_serial" type="text" class="form-control input-sm" value="{{ old('vehicle_GPS_serial') }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}</label>
                                <select name="vehicle_driver_id" id="vehicle_driver_id">
                                    <option></option>
                                    @forelse($vehicleDrivers as $vehicleDriver)
                                        <option value="{{$vehicleDriver->id}}" @if($vehicleDriver->id == old('vehicle_driver_id')) selected @endif>{{$vehicleDriver->employee_id.' - '.$vehicleDriver->employee_name_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_service_location_id')}}</label>
                                <select name="vehicle_service_location_id" id="vehicle_service_location_id" class="select2" required>
                                    @forelse($vehicleServiceLocations as $serviceLocation)
                                        <option value="{{$serviceLocation->id}}" @if($serviceLocation->id == old('vehicle_service_location_id')) selected @endif>{{ $serviceLocation->vehicle_service_location_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_insurance_policy_id')}}</label>
                                <select name="vehicle_insurance_policy_id" id="vehicle_insurance_policy_id">
                                    <option></option>
                                    @forelse($vehicleInsurancePolicies as $insurancePolicy)
                                        <option value="{{$insurancePolicy->id}}" @if($insurancePolicy->id == old('vehicle_insurance_policy_id')) selected @endif>{{ $insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$insurancePolicy->expiry_date }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4" style="margin-top: -88px">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_insurance_type_id')}}</label>
                                <select name="vehicle_insurance_type_id" id="vehicle_insurance_type_id" class="select2" required>
                                    @forelse($vehicleInsuranceTypes as $insuranceType)
                                        <option value="{{$insuranceType->id}}" @if($insuranceType->id == old('vehicle_insurance_type_id')) selected @endif>{{ $insuranceType->vehicle_insurance_type_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_plate_ar')}}</label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <input name="vehicle_plate_char_ar" id="vehicle_plate_char_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_char_ar') }}" readonly maxlength="8" required>
                                    </div>
                                    <div class="col-md-4">
                                        <input name="vehicle_plate_no_ar" id="vehicle_plate_no_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_no_ar') }}" readonly maxlength="3" required>
                                    </div>
                                    <div class="col-md-4">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_owner_id')}}</label>
                                <select name="vehicle_owner_id" id="vehicle_owner_id" class="select2" required>
                                    @forelse($vehicleOwners as $vehicleOwner)
                                        {{-- <option value="{{$vehicleOwner->id}}" @if($vehicleOwner->id == old('vehicle_owner_id')) selected @endif>{{ $vehicleOwner->vehicle_owner_name_ar }}</option> --}}
                                        <option value="{{$vehicleOwner->id}}" @if($vehicleOwner->id == old('vehicle_owner_id')) selected @endif>{{ $vehicleOwner->vehicle_owner_name_ar }} -- {{$vehicleOwner->vehicle_owner_identity}}</option>

                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_ownership_status_id')}}</label>
                                <select name="vehicle_ownership_status_id" id="vehicle_ownership_status_id" class="select2" required>
                                    @forelse($vehicleOwnershipStatuses as $ownershipStatus)
                                        <option value="{{$ownershipStatus->id}}" @if($ownershipStatus->id == old('vehicle_ownership_status_id')) selected @endif>{{ $ownershipStatus->vehicle_ownership_status_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_chassis_number')}}</label>
                                <input name="vehicle_chassis_number" type="text" class="form-control input-sm" value="{{ old('vehicle_chassis_number') }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_engine_number')}}</label>
                                <input name="vehicle_engine_number" type="text" class="form-control input-sm" value="{{ old('vehicle_engine_number') }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_gear_number')}}</label>
                                <input name="vehicle_gear_number" type="text" class="form-control input-sm" value="{{ old('vehicle_gear_number') }}" >
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_weight')}}</label>
                                <input name="vehicle_weight" type="number" min="1" step="1"  class="form-control input-sm" value="{{ old('vehicle_weight') }}" >
                            </div>
                            {{--<div class="form-group col-md-2">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_license_number')}}</label>
                                <input name="vehicle_license_number" type="text" class="form-control input-sm" value="{{ old('vehicle_license_number') }}" >
                            </div>--}}
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_license_end_date')}}</label>
                                <input name="vehicle_license_end_date" id="vehicle_license_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_license_end_date') }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_periodic_inspection_end_date')}}</label>
                                <input name="vehicle_periodic_inspection_end_date" id="vehicle_periodic_inspection_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_periodic_inspection_end_date') }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_balance_card_start_date')}}</label>
                                <input name="vehicle_balance_card_start_date" id="vehicle_balance_card_start_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_balance_card_start_date') }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_balance_card_end_date')}}</label>
                                <input name="vehicle_balance_card_end_date" id="vehicle_balance_card_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_balance_card_end_date') }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_working_status')}}</label>
                                <div>
                                    <input name="vehicle_working_status" type="checkbox" value="1" checked="checked" class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_current_price')}}</label>
                                <div>
                                    <input name="vehicle_current_price" id="vehicle_current_price" type="number" value="{{old('vehicle_current_price')}}" min="1" step="0.01" class="form-control"  />
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_serial_number')}}</label>
                                <div>
                                    <input name="vehicle_serial_number" id="vehicle_serial_number" type="text" value="{{old('vehicle_serial_number')}}" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_notes')}}</label>

                                <textarea name="vehicle_notes" class="form-control" rows="3" style="resize: none;">{{ old('vehicle_notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="form-actions">
                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add_new_vehicle_details')}}</button>
                        </div>
                    </div> --}}
                </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="vehicleModelsSave" type="submit" form="vehicleDriversForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>


      <div class="modal fade" id="externalVehicleModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.Add Vehicle Driver')}}</h5>
                      </td>
                      <td>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                            <span aria-hidden="true">&times;</span>
                          </button>
                      </td>
                  </tr>
              </table>
            </div>
            <div class="modal-body">
              <form id="vehicleDriversForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="vehicleDriversId" id="vehicleDriversId" class="form-control" value="0">
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Job Number')}}</label>
                    <input type="text"  name="employee_id" id="employee_id" class="form-control"  value=""/>
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Driver Name - Arabic')}}</label>
                    <input type="text"  name="employee_name_ar" id="employee_name_ar" class="form-control"  value=""/>
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Driver Name - English')}}</label>
                    <input type="text"  name="employee_name_en" id="employee_name_en" class="form-control"  value=""/>
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Identity Number')}}</label>
                    <input type="text"  name="employee_identity" id="employee_identity" class="form-control"  value=""/>
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Phone Number')}}</label>
                    <input type="text"  name="employee_mobile_number" id="employee_mobile_number" class="form-control"  value=""/>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="vehicleModelsSave" type="submit" form="vehicleDriversForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>

@endsection

@section('addCustomScripts')
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>
@endsection
