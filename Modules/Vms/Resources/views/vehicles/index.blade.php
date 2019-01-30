@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div id="add_vehicle_panel" class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title">إضافة مركبة</h6>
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
                            <form action="/vms/Vehicles" method="post">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">نوع المركبة</label>
                                            <select name="vehicle_type_id" id="vehicle_type_id" class="select2" required>
                                                @forelse($vehicleTypes as $vehicleType)
                                                    <option value="{{$vehicleType->id}}" @if($vehicleType->id == old('vehicle_type_id')) selected @endif>{{ $vehicleType->vehicle_type_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">العلامة التجارية</label>
                                            <select name="vehicle_trademark_id" id="vehicle_trademark_id" class="select2" required>
                                                @forelse($vehicleTrademarks as $vehicleTrademark)
                                                    <option value="{{$vehicleTrademark->id}}" @if($vehicleTrademark->id == old('vehicle_trademark_id')) selected @endif>{{$vehicleTrademark->vehicle_trademark_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">طراز المركبة</label>
                                            <select name="vehicle_model_id" id="vehicle_model_id" class="select2" required>
                                                @forelse($vehicleModels as $vehicleModel)
                                                    <option value="{{$vehicleModel->id}}" @if($vehicleModel->id == old('vehicle_model_id')) selected @endif>{{$vehicleModel->vehicle_model_ar }}</option>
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
                                                            <option title="{{$vehicleColor->vehicle_color_hex}}" value="{{$vehicleColor->id}}" @if($vehicleColor->id == old('vehicle_color_id')) selected @endif>{{$vehicleColor->vehicle_color_ar }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                <div class="col-md-2 pl-0"><div id="icolor_preview" style="background-color: {{$vehicleColors[0]->vehicle_color_hex}};"></div></div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">سنة الصنع</label>
                                            <select name="vehicle_manufacturing_year" id="vehicle_manufacturing_year" class="select2" required>
                                                @for($year = intval(date('Y'));$year>=1970;$year--)
                                                    <option value="{{$year}}" @if($year == old('vehicle_manufacturing_year')) selected @endif>{{$year }}</option>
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
                                                    <option value="{{$vehicleStatus->id}}" @if($vehicleStatus->id == old('vehicle_status_id')) selected @endif>{{ $vehicleStatus->vehicle_status_ar }}</option>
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
                                            <label class="control-label mb-10 text-left">سيريال جهاز التعقب</label>
                                            <input name="vehicle_GPS_serial" type="text" class="form-control input-sm" value="{{ old('vehicle_GPS_serial') }}" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">السائق الحالى</label>
                                            <select name="vehicle_driver_id" id="vehicle_driver_id">
                                                <option></option>
                                                @forelse($vehicleDrivers as $vehicleDriver)
                                                    <option value="{{$vehicleDriver->id}}" @if($vehicleDriver->id == old('vehicle_driver_id')) selected @endif>{{$vehicleDriver->employee_id.' - '.$vehicleDriver->employee_name_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">مكان الخدمة</label>
                                            <select name="vehicle_service_location_id" id="vehicle_service_location_id" class="select2" required>
                                                @forelse($vehicleServiceLocations as $serviceLocation)
                                                    <option value="{{$serviceLocation->id}}" @if($serviceLocation->id == old('vehicle_service_location_id')) selected @endif>{{ $serviceLocation->vehicle_service_location_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">بوليصة التأمين</label>
                                            <select name="vehicle_insurance_policy_id" id="vehicle_insurance_policy_id" class="select2" required>
                                                @forelse($vehicleInsurancePolicies as $insurancePolicy)
                                                    <option value="{{$insurancePolicy->id}}" @if($insurancePolicy->id == old('vehicle_insurance_policy_id')) selected @endif>{{ $insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$insurancePolicy->expiry_date }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">حالة عمل المركبة</label>
                                            <div>
                                                <input name="vehicle_working_status" type="checkbox" value="1" checked="checked" class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم اللوحة - عربى</label>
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
                                            <label class="control-label mb-10 text-left">مالك المركبة</label>
                                            <select name="vehicle_owner_id" id="vehicle_owner_id" class="select2" required>
                                                @forelse($vehicleOwners as $vehicleOwner)
                                                    <option value="{{$vehicleOwner->id}}" @if($vehicleOwner->id == old('vehicle_owner_id')) selected @endif>{{ $vehicleOwner->vehicle_owner_name_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">حالة الملكية</label>
                                            <select name="vehicle_ownership_status_id" id="vehicle_ownership_status_id" class="select2" required>
                                                @forelse($vehicleOwnershipStatuses as $ownershipStatus)
                                                    <option value="{{$ownershipStatus->id}}" @if($ownershipStatus->id == old('vehicle_ownership_status_id')) selected @endif>{{ $ownershipStatus->vehicle_ownership_status_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم الشاص</label>
                                            <input name="vehicle_chassis_number" type="text" class="form-control input-sm" value="{{ old('vehicle_chassis_number') }}" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم المحرك</label>
                                            <input name="vehicle_engine_number" type="text" class="form-control input-sm" value="{{ old('vehicle_engine_number') }}" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم الجير</label>
                                            <input name="vehicle_gear_number" type="text" class="form-control input-sm" value="{{ old('vehicle_gear_number') }}" >
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم الإستمارة</label>
                                            <input name="vehicle_license_number" type="text" class="form-control input-sm" value="{{ old('vehicle_license_number') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ إنتهاء الإستمارة</label>
                                            <input name="vehicle_license_end_date" id="vehicle_license_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_license_end_date') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ إنتهاء الفحص الدورى</label>
                                            <input name="vehicle_periodic_inspection_end_date" id="vehicle_periodic_inspection_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_periodic_inspection_end_date') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ بداية كارت الميزان</label>
                                            <input name="vehicle_balance_card_start_date" id="vehicle_balance_card_start_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_balance_card_start_date') }}" >
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ إنتهاء كارت الميزان</label>
                                            <input name="vehicle_balance_card_end_date" id="vehicle_balance_card_end_date" type="text" class="form-control txt_date_input" value="{{ old('vehicle_balance_card_end_date') }}" >
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label class="control-label mb-10 text-left">الملاحظات</label>

                                            <textarea name="vehicle_notes" class="form-control" rows="3" style="resize: none;">{{ old('vehicle_notes') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <div class="form-group mb-0">
                                        <button type="submit" class="btn btn-primary btn-icon-anim">إضافة بيانات المركبة</button>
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

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title">بيانات المركبات</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="vehicles_table" class="table striped table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th></th>
                                            <th>م</th>
                                            <th>التصنيف</th>
                                            <th>النوع</th>
                                           {{-- <th>بروفايل</th> --}}
                                            <th>العلامة التجارية</th>
                                            <th>الطراز</th>
                                            <th>اللون</th>
                                            <th>رقم اللوحة</th>
                                            <th>سنة الصنع</th>
                                            <th>رقم الإستمارة</th>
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
                                           {{-- <td>@if(!is_null($vehicle->vehicleType->vehicle_profile_pic))<img src="{{Storage::url($vehicle->vehicleType->vehicle_profile_pic)}}" class="preview-sm" alt="Vehicle Profile" />@else{{'--'}}@endif </td>--}}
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
                                            <td>{{$vehicle->vehicle_license_number}}</td><!--vehicle_GPS_serial-->
                                            <td>{{$vehicle->vehicle_license_end_date}}</td>
                                            <td>{{$vehicle->vehicle_periodic_inspection_end_date}}</td>
                                            <td>{{$vehicle->employee_name_ar}}</td>
                                            <td>{{$vehicle->vehicleOwner->vehicle_owner_name_ar}}</td>
                                            <td>{{$vehicle->serviceLocation->vehicle_service_location_ar}}</td>
                                            <td><i class="fa fa-power-off fa-lg" style="color:@if($vehicle->vehicle_working_status) green @else red @endif;"></i></td>
                                            <td>{{$vehicle->vehicle_GPS_serial}}</td>
                                            <td>{{ $vehicle->insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$vehicle->insurancePolicy->expiry_date }}</td>
                                            <td>{{$vehicle->vehicleStatus->vehicle_status_ar}}</td>
                                            <td>{{$vehicle->vehicleOwnershipStatus->vehicle_ownership_status_ar}}</td>
                                            <td>{{$vehicle->vehicle_chassis_number}}</td>
                                            <td>{{$vehicle->vehicle_engine_number}}</td>
                                            <td>{{$vehicle->vehicle_gear_number}}</td>
                                            <td>{{$vehicle->vehicle_balance_card_start_date}}</td>
                                            <td>{{$vehicle->vehicle_balance_card_end_date}}</td>
                                            <td>{{$vehicle->vehicle_notes}}</td>
                                            <td>{{$vehicle->user->name}}</td>
                                            <td>{{$vehicle->created_at}}</td>
                                            <td>--
                                                {{--<a href="/vms/Vehicles/{{$vehicle->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vtype" method="post" action="/vms/Vehicles/{{$vehicle->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>--}}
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
    <!-- /DataTable Row -->
@endsection

@section('addCustomScripts')
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>
@endsection
