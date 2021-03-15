@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">تعديل بيانات المركبة ({{ $vehicle->vehicle_plate_char_ar }} {{ $vehicle->vehicle_plate_no_ar }} - {{ $vehicle->vehicle_plate_char_en }} {{ $vehicle->vehicle_plate_no_en }})</h6>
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
                        <div class="form-wrap">
                            <form action="{{url('/vms')}}/Vehicles/{{$vehicle->id}}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-body">
                                    <div class="row">
                                    @if(Auth::user()->hasPermission('Vehicles Data','Update'))
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">نوع المركبة</label>
                                            <select name="vehicle_type_id" id="vehicle_type_id" class="select2" required>
                                                @forelse($vehicleTypes as $vehicleType)
                                                    <option value="{{$vehicleType->id}}" @if($vehicleType->id == $vehicle->vehicle_type_id) selected @endif>{{ $vehicleType->vehicle_type_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">العلامة التجارية</label>
                                            <select name="vehicle_trademark_id" id="vehicle_trademark_id" class="select2" required>
                                                @forelse($vehicleTrademarks as $vehicleTrademark)
                                                    <option value="{{$vehicleTrademark->id}}" @if($vehicleTrademark->id == $vehicle->vehicle_trademark_id) selected @endif>{{$vehicleTrademark->vehicle_trademark_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">طراز المركبة</label>
                                            <select name="vehicle_model_id" id="vehicle_model_id" class="select2" required>
                                                @forelse($vehicleModels as $vehicleModel)
                                                    <option value="{{$vehicleModel->id}}" @if($vehicleModel->id == $vehicle->vehicle_model_id) selected @endif>{{$vehicleModel->vehicle_model_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">لون المركبة</label>
                                            <div class="row">
                                                <div class="col-md-10">
                                                    <select name="vehicle_color_id" id="vehicle_color_id" class="select2" required>
                                                        @forelse($vehicleColors as $vehicleColor)
                                                            <option title="{{$vehicleColor->vehicle_color_hex}}" value="{{$vehicleColor->id}}" @if($vehicleColor->id == $vehicle->vehicle_color_id) selected @endif>{{$vehicleColor->vehicle_color_ar }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                <div class="col-md-2 pl-0"><div id="icolor_preview" style="background-color: {{$vehicle->vehicleColor->vehicle_color_hex}};"></div></div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">سنة الصنع</label>
                                            <select name="vehicle_manufacturing_year" id="vehicle_manufacturing_year" class="select2optional" >
                                                <option></option>
                                                @for($year = intval(date('Y'));$year>=1970;$year--)
                                                    <option value="{{$year}}" @if($year == $vehicle->vehicle_manufacturing_year) selected @endif>{{$year }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        {{--<div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">وصف المركبة</label>
                                            <input name="vehicle_description" id="vehicle_description" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" readonly required>
                                        </div>--}}
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">حالة المركبة</label>
                                            <select name="vehicle_status_id" id="vehicle_status_id" class="select2" required>
                                                @forelse($vehicleStatuses as $vehicleStatus)
                                                    <option value="{{$vehicleStatus->id}}" @if($vehicleStatus->id == $vehicle->vehicle_status_id) selected @endif>{{ $vehicleStatus->vehicle_status_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم اللوحة - إنجليزى</label>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input name="vehicle_plate_char_en" id="vehicle_plate_char_en" type="text" class="form-control input-sm" value="{{ $vehicle->vehicle_plate_char_en }}" required maxlength="3" placeholder="ABC">
                                                </div>
                                                <div class="col-md-4">
                                                    <input name="vehicle_plate_no_en" id="vehicle_plate_no_en" type="text" class="form-control input-sm" value="{{ $vehicle->vehicle_plate_no_en }}" required maxlength="4" placeholder="1234">
                                                </div>
                                                <div class="col-md-4">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">سيريال جهاز التعقب</label>
                                            <input name="vehicle_GPS_serial" type="text" class="form-control input-sm" value="{{ $vehicle->vehicle_GPS_serial }}" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">السائق الحالى</label>
                                            <select name="vehicle_driver_id" id="vehicle_driver_id">
                                                <option></option>
                                                @forelse($vehicleDrivers as $vehicleDriver)
                                                    <option value="{{$vehicleDriver->id}}" @if($vehicleDriver->id == $vehicle->vehicle_driver_id) selected @endif>{{$vehicleDriver->employee_id.' - '.$vehicleDriver->employee_name_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">مكان الخدمة</label>
                                            <select name="vehicle_service_location_id" id="vehicle_service_location_id" class="select2" required>
                                                @forelse($vehicleServiceLocations as $serviceLocation)
                                                    <option value="{{$serviceLocation->id}}" @if($serviceLocation->id == $vehicle->vehicle_service_location_id) selected @endif>{{ $serviceLocation->vehicle_service_location_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">بوليصة التأمين</label>
                                            <select name="vehicle_insurance_policy_id" id="vehicle_insurance_policy_id">
                                                <option></option>
                                                @forelse($vehicleInsurancePolicies as $insurancePolicy)
                                                    <option value="{{$insurancePolicy->id}}" @if($insurancePolicy->id == $vehicle->vehicle_insurance_policy_id) selected @endif>{{ $insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$insurancePolicy->expiry_date }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_insurance_type_id')}}</label>
                                            <select name="vehicle_insurance_type_id" id="vehicle_insurance_type_id" class="select2" required>
                                                @forelse($vehicleInsuranceTypes as $insuranceType)
                                                    <option value="{{$insuranceType->id}}" @if($insuranceType->id == $vehicle->vehicle_insurance_type_id) selected @endif>{{ $insuranceType->vehicle_insurance_type_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم اللوحة - عربى</label>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input name="vehicle_plate_char_ar" id="vehicle_plate_char_ar" type="text" class="form-control input-sm" value="{{ $vehicle->vehicle_plate_char_ar }}" readonly maxlength="8" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <input name="vehicle_plate_no_ar" id="vehicle_plate_no_ar" type="text" class="form-control input-sm" value="{{ $vehicle->vehicle_plate_no_ar }}" readonly maxlength="3" required>
                                                </div>
                                                <div class="col-md-4">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">مالك المركبة</label>
                                            <select name="vehicle_owner_id" id="vehicle_owner_id" class="select2" required>
                                                @forelse($vehicleOwners as $vehicleOwner)
                                                    <option value="{{$vehicleOwner->id}}" @if($vehicleOwner->id == $vehicle->vehicle_owner_id) selected @endif>{{ $vehicleOwner->vehicle_owner_name_ar }} -- {{$vehicleOwner->vehicle_owner_identity}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">حالة الملكية</label>
                                            <select name="vehicle_ownership_status_id" id="vehicle_ownership_status_id" class="select2" required>
                                                @forelse($vehicleOwnershipStatuses as $ownershipStatus)
                                                    <option value="{{$ownershipStatus->id}}" @if($ownershipStatus->id == $vehicle->vehicle_ownership_status_id) selected @endif>{{ $ownershipStatus->vehicle_ownership_status_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم الشاص</label>
                                            <input name="vehicle_chassis_number" type="text" class="form-control input-sm" value="{{ $vehicle->vehicle_chassis_number }}" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم المحرك</label>
                                            <input name="vehicle_engine_number" type="text" class="form-control input-sm" value="{{ $vehicle->vehicle_engine_number }}" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم الجير</label>
                                            <input name="vehicle_gear_number" type="text" class="form-control input-sm" value="{{ $vehicle->vehicle_gear_number }}" >
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">وزن المركبة(كجم)</label>
                                            <input name="vehicle_weight" type="number" min="1" step="1" class="form-control input-sm" value="{{ $vehicle->vehicle_weight }}" >
                                        </div>
                                    @endif
                                        {{--<div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم الإستمارة</label>
                                            <input name="vehicle_license_number" type="text" class="form-control input-sm" value="{{ $vehicle->vehicle_license_number }}" >
                                        </div>--}}

                                    @if(Auth::user()->hasPermission('Vehicles Data','Update') || Auth::user()->hasPermission('Edit Vehicles Dates','Update'))
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ إنتهاء الإستمارة</label>
                                            <input name="vehicle_license_end_date" id="vehicle_license_end_date" type="text" class="form-control txt_date_input" value="{{ $vehicle->vehicle_license_end_date }}" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ إنتهاء الفحص الدورى</label>
                                            <input name="vehicle_periodic_inspection_end_date" id="vehicle_periodic_inspection_end_date" type="text" class="form-control txt_date_input" value="{{ $vehicle->vehicle_periodic_inspection_end_date }}" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ بداية كارت الميزان</label>
                                            <input name="vehicle_balance_card_start_date" id="vehicle_balance_card_start_date" type="text" class="form-control txt_date_input" value="{{ $vehicle->vehicle_balance_card_start_date }}" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ إنتهاء كارت الميزان</label>
                                            <input name="vehicle_balance_card_end_date" id="vehicle_balance_card_end_date" type="text" class="form-control txt_date_input" value="{{ $vehicle->vehicle_balance_card_end_date }}" >
                                        </div>
                                    @endif
                                    @if(Auth::user()->hasPermission('Vehicles Data','Update'))
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">حالة عمل المركبة</label>
                                            <div>
                                                <input name="vehicle_working_status" type="checkbox" value="1"@if($vehicle->vehicle_working_status) checked="checked" @endif class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56" />
                                            </div>
                                        </div>
                                    @endif
                                    @if((Auth::user()->hasPermission('Edit Vehicles Dates','Update') && !Auth::user()->hasPermission('Vehicles Data','Update')) || Auth::user()->hasPermission('Vehicles Data','Update'))
                                    </div>
                                    <div class="row">
                                    @endif
                                    @if(Auth::user()->hasPermission('Vehicles Data','Update'))
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_current_price')}}</label>
                                            <div>
                                                <input name="vehicle_current_price" id="vehicle_current_price" type="number" value="{{ $vehicle->vehicle_current_price }}" min="1" step="0.01" class="form-control"  />
                                            </div>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_serial_number')}}</label>
                                            <div>
                                                <input name="vehicle_serial_number" id="vehicle_serial_number" type="text" value="{{ $vehicle->vehicle_serial_number }}"  class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label class="control-label mb-10 text-left">الملاحظات</label>

                                            <textarea name="vehicle_notes" class="form-control" rows="3" style="resize: none;">{{ $vehicle->vehicle_notes }}</textarea>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <div class="form-actions">
                                    <div class="form-group mb-0">
                                        <button type="submit" class="btn btn-primary btn-icon-anim">حفظ</button>
                                        <a href="{{url('/vms')}}/Vehicles" class="btn btn-default ml-10 btn-icon-anim">
                                            إلغاء
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
@endsection

@section('addCustomScripts')
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>
@endsection
