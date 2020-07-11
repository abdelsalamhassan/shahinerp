@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
    <style>
        select.select2optionalAll option{
            direction: ltr !important;
        }
    </style>
@endsection

@section('pageContent')

    @if(Auth::user()->id != 5)
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div id="add_vehicle_panel" class="panel panel-default card-view border-panel">
                {{--<div class="refresh-container">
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
                </div>--}}
                <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">
                        <div id="add_vehicle_form_tab" class="tab-pane fade active in" role="tabpanel">
                            <div class="form-wrap">
                                <form action="{{url('/vms')}}/VehiclesReport" method="post" target="_blank">
                                    @csrf
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_type_id')}}</label>
                                                <select name="vehicle_type_id[]" id="vehicle_type_id" class="select2optionalAll" multiple >
                                                    <option></option>
                                                    @forelse($vehicleTypes as $vehicleType)
                                                        <option value="{{$vehicleType->id}}" @if($vehicleType->id == old('vehicle_type_id')) selected @endif>{{ $vehicleType->vehicle_type_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_trademark_id')}}</label>
                                                <select name="vehicle_trademark_id[]" id="vehicle_trademark_id" class="select2optionalAll" multiple>
                                                    <option></option>
                                                    @forelse($vehicleTrademarks as $vehicleTrademark)
                                                        <option value="{{$vehicleTrademark->id}}" @if($vehicleTrademark->id == old('vehicle_trademark_id')) selected @endif>{{$vehicleTrademark->vehicle_trademark_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_model_id')}}</label>
                                                <select name="vehicle_model_id[]" id="vehicle_model_id" class="select2optionalAll" multiple >
                                                    <option></option>
                                                    @forelse($vehicleModels as $vehicleModel)
                                                        <option value="{{$vehicleModel->id}}" @if($vehicleModel->id == old('vehicle_model_id')) selected @endif>{{$vehicleModel->vehicle_model_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_color_id')}}</label>
                                                <select name="vehicle_color_id[]" id="vehicle_color_id" class="select2optionalAll" multiple >
                                                    <option></option>
                                                    @forelse($vehicleColors as $vehicleColor)
                                                        <option title="{{$vehicleColor->vehicle_color_hex}}" value="{{$vehicleColor->id}}" @if($vehicleColor->id == old('vehicle_color_id')) selected @endif>{{$vehicleColor->vehicle_color_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_status_id')}}</label>
                                                <select name="vehicle_status_id[]" id="vehicle_status_id" class="select2optionalAll" multiple >
                                                    <option></option>
                                                    @forelse($vehicleStatuses as $vehicleStatus)
                                                        <option value="{{$vehicleStatus->id}}" @if($vehicleStatus->id == old('vehicle_status_id')) selected @endif>{{ $vehicleStatus->vehicle_status_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}</label>
                                                <select name="vehicle_driver_id[]" id="vehicle_driver_id" class="select2optionalAll" multiple >
                                                    <option></option>
                                                    @forelse($vehicleDrivers as $vehicleDriver)
                                                        <option value="{{$vehicleDriver->id}}" @if($vehicleDriver->id == old('vehicle_driver_id')) selected @endif>{{$vehicleDriver->employee_id.' - '.$vehicleDriver->employee_name_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_service_location_id')}}</label>
                                                <select name="vehicle_service_location_id[]" id="vehicle_service_location_id" class="select2optionalAll" multiple >
                                                    <option></option>
                                                    @forelse($vehicleServiceLocations as $serviceLocation)
                                                        <option value="{{$serviceLocation->id}}" @if($serviceLocation->id == old('vehicle_service_location_id')) selected @endif>{{ $serviceLocation->vehicle_service_location_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_insurance_policy_id')}}</label>
                                                <select name="vehicle_insurance_policy_id[]" id="vehicle_insurance_policy_id" class="select2optionalAll" multiple >
                                                    <option></option>
                                                    @forelse($vehicleInsurancePolicies as $insurancePolicy)
                                                        <option value="{{$insurancePolicy->id}}" @if($insurancePolicy->id == old('vehicle_insurance_policy_id')) selected @endif>{{ $insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$insurancePolicy->expiry_date }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_insurance_type_id')}}</label>
                                                <select name="vehicle_insurance_type_id[]" id="vehicle_insurance_type_id" class="select2optionalAll" multiple >
                                                    <option></option>
                                                    @forelse($vehicleInsuranceTypes as $insuranceType)
                                                        <option value="{{$insuranceType->id}}" @if($insuranceType->id == old('vehicle_insurance_type_id')) selected @endif>{{ $insuranceType->vehicle_insurance_type_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_ownership_status_id')}}</label>
                                                <select name="vehicle_ownership_status_id[]" id="vehicle_ownership_status_id" class="select2optionalAll" multiple >
                                                    <option></option>
                                                    @forelse($vehicleOwnershipStatuses as $ownershipStatus)
                                                        @if($ownershipStatus->id != 3){{-- To Exclude Sold Cars --}}
                                                        <option value="{{$ownershipStatus->id}}" @if($ownershipStatus->id == old('vehicle_ownership_status_id')) selected @endif>{{ $ownershipStatus->vehicle_ownership_status_ar }}</option>
                                                        @endif
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_owner_id')}}</label>
                                                <select name="vehicle_owner_id[]" id="vehicle_owner_id" class="select2optionalAll" multiple >
                                                    <option></option>
                                                    @forelse($vehicleOwners as $vehicleOwner)
                                                        <option value="{{$vehicleOwner->id}}" @if($vehicleOwner->id == old('vehicle_owner_id')) selected @endif>{{ $vehicleOwner->vehicle_owner_name_ar }}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_owner_id')--}}نوع التقرير</label>
                                                <div class="radio-list">
                                                    <div class="radio-inline pl-0">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="excel_vehicle_report_type" id="rprt_type_all" value="all" checked>
                                                            <label for="rprt_type_all">جميع البيانات</label>
                                                        </span>
                                                    </div>
                                                    <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="excel_vehicle_report_type" id="rprt_type_value" value="values">
                                                            <label for="rprt_type_value">قيمة المركبات</label>
                                                        </span>
                                                    </div>
                                                    <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="excel_vehicle_report_type" id="rprt_type_dates" value="dates">
                                                            <label for="rprt_type_dates">تواريخ المستندات</label>
                                                        </span>
                                                    </div>
                                                    <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="excel_vehicle_report_type" id="rprt_type_weights" value="weights">
                                                            <label for="rprt_type_weights">أوزان المركبات</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-2">
                                                <div class="checkbox checkbox-primary pt-50">
                                                    <input name="export_pdf" id="check_pdf_rprt" type="checkbox">
                                                    <label for="check_pdf_rprt">
                                                        <span>PDF</span>
                                                        <i class="fa fa-file-pdf-o"></i>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <div class="form-actions">
                                                    <div class="form-group mt-30 mr-30">
                                                        <button type="submit" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('تصدير')}}</span>&nbsp;<i class="fa fa-file-excel-o"></i> </button>
                                                    </div>
                                                </div>
                                            </div>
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
    <!-- /Form Row -->
    @endif


@endsection

@section('addCustomScripts')
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>
@endsection
