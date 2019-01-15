@extends('layouts.main')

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
                        <h6 class="panel-title txt-dark">إضافة مركبة</h6>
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
                                        {{--
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تصنيف المركبة</label>
                                            <select name="vehicle_classification_id" id="vehicle_classification_id" class="select2" required>
                                                @forelse($vehicleClassifications as $vClass)
                                                    <option value="{{$vClass->id}}" @if($vClass->id == old('vehicle_classification_id')) selected @endif>{{$vClass->vehicle_classification_ar.' - '.$vClass->vehicle_classification_en }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        --}}
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">نوع المركبة</label>
                                            <select name="vehicle_type_id" id="vehicle_type_id" class="select2" required>
                                                @forelse($vehicleTypes as $vType)
                                                    <option value="{{$vType->id}}" @if($vType->id == old('vehicle_type_id')) selected @endif>{{$vType->vehicle_type_ar.' - '.$vType->vehicle_type_en }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">العلامة التجارية</label>
                                            <select name="vehicle_trademark_id" id="vehicle_trademark_id" class="select2" required>
                                                @forelse($vehicleTrademarks as $vehicleTrademark)
                                                    <option value="{{$vehicleTrademark->id}}" @if($vehicleTrademark->id == old('vehicle_trademark_id')) selected @endif>{{$vehicleTrademark->vehicle_trademark_ar.' - '.$vehicleTrademark->vehicle_trademark_en }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">طراز المركبة</label>
                                            <select name="vehicle_model_id" id="vehicle_model_id" class="select2" required>
                                                @forelse($vehicleModels as $vehicleModel)
                                                    <option value="{{$vehicleModel->id}}" @if($vehicleModel->id == old('vehicle_model_id')) selected @endif>{{$vehicleModel->vehicle_model_ar.' - '.$vehicleModel->vehicle_model_en }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">لون المركبة</label>
                                            <select name="vehicle_color_id" id="vehicle_color_id" class="select2" required>
                                                @forelse($vehicleColors as $vehicleColor)
                                                    <option value="{{$vehicleColor->id}}" @if($vehicleColor->id == old('vehicle_color_id')) selected @endif>{{$vehicleColor->vehicle_color_ar.' - '.$vehicleColor->vehicle_color_en }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">لون المركبة</label>
                                            <select name="vehicle_manufacturing_year" id="vehicle_manufacturing_year" class="select2" required>
                                                @for($year = intval(date('Y'));$year>=1950;$year--)
                                                    <option value="{{$year}}" @if($year == old('vehicle_manufacturing_year')) selected @endif>{{$year }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">وصف المركبة</label>
                                            <input name="vehicle_description" id="vehicle_description" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم اللوحة - إنجليزى</label>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input name="vehicle_plate_char_en" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_char_en') }}" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <input name="vehicle_plate_no_en" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_no_en') }}" required>
                                                </div>
                                                <div class="col-md-4">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم اللوحة - عربى</label>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <input name="vehicle_status_en" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <input name="vehicle_status_en" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">حالة المركبة - إنجليزى</label>
                                            <input name="vehicle_status_en" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">حالة المركبة - إنجليزى</label>
                                            <input name="vehicle_status_en" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">حالة المركبة - إنجليزى</label>
                                            <input name="vehicle_status_en" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">حالة المركبة - إنجليزى</label>
                                            <input name="vehicle_status_en" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left"></label>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input name="vehicle_plate_char_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_char_en') }}" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <input name="vehicle_plate_no_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_no_en') }}" required>
                                                </div>
                                                <div class="col-md-4">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم اللوحة - عربى</label>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <input name="vehicle_status_en" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <input name="vehicle_status_en" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">حالة المركبة - إنجليزى</label>
                                            <input name="vehicle_status_en" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">حالة المركبة - إنجليزى</label>
                                            <input name="vehicle_status_en" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">حالة المركبة - إنجليزى</label>
                                            <input name="vehicle_status_en" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">حالة المركبة - إنجليزى</label>
                                            <input name="vehicle_status_en" type="text" class="form-control input-sm" value="{{ old('vehicle_status_en') }}" required>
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
                        <h6 class="panel-title txt-dark">حالات المركبات</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>حالة المركبة - عربى</th>
                                            <th>حالة المركبة - إنجليزى</th>
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{--@forelse($vStatuses as $vStatus)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$vStatus->vehicle_status_ar}}</td>
                                            <td>{{$vStatus->vehicle_status_en}}</td>
                                            <td>{{$vStatus->user->name}}</td>
                                            <td>{{$vStatus->created_at}}</td>
                                            <td>
                                                <a href="/vms/VehicleStatuses/{{$vStatus->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vtype" method="post" action="/vms/VehicleStatuses/{{$vStatus->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                    @endforelse--}}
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

@section('addScripts')
    <script>
        $(document).ready(function(){
            $('button.frm_del_vtype_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "هل تريد حقا حذف العنصر ؟",
                    text: "سيتم حذف العنصر نهائيا من النظام",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "حذف العنصر",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });
        });
    </script>
@endsection
