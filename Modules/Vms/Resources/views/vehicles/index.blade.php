@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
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
                <div id="collapse_1" class="panel-wrapper collapse in">
                    <div class="panel-body">
                        @if(Auth::user()->hasPermission('Vehicles Data','Create'))
                            <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                                <button type="button" id="addVehicle" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#" >
                                    <span>اضافه مركبة</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                                </button>
                                <button type="button" id="addExternalVehicle" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#" >
                                    <span>اضافه مركبة خارجية</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                                </button>
                            </div>
                        @endif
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
                                            <table id="vehicles_table" class="table striped table-hover table-bordered display txt-center" >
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
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="sold_vehicles_table_tab" class="tab-pane fade" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="sold_vehicles_table" class="table striped table-hover table-bordered display txt-center" >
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

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="stolen_vehicles_table_tab" class="tab-pane fade" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="stolen_vehicles_table" class="table striped table-hover table-bordered display txt-center" >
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
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="external_vehicles_table_tab" class="tab-pane fade" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="external_vehicles_table" class="table striped table-hover table-bordered display txt-center" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th></th>
                                                    <th>Id</th>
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
                        <div class="form-group">
                            <label  for ="attachment_type_id" class="control-label mb-10">نوع المرفق :</label>
                            <select name="attachment_type_id" id="attachment_type_id" class="select2" required>
                                @forelse($vehicleAttachmentTypes as $attachmentType)
                                    <option value="{{$attachmentType->id}}">{{ $attachmentType->attachment_type_ar }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="attachment_notes" class="control-label mb-10">المرفق:</label>
                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">Select file</span> <span class="fileinput-exists btn-text">Change</span>
                                <input type="file" name="vehicle_attachment" id="vehicle_attachment" class="upload">
                            </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> Remove</span></a>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="attachment_notes" class="control-label mb-10">الملاحظات:</label>
                            <textarea class="form-control" name="attachment_notes" id="attachment_notes" style="resize: vertical; "></textarea>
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
        <div class="modal-dialog modal-lg" role="document" style="width: 60%;">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel"> </h5>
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
                <form id ="vehicleForm" action="" method="post">
                {{--<form id ="vehicleForm" action="{{url('/vms')}}/Vehicles" method="post">--}}
                    @csrf
                    <input type="hidden" name="vehicle_id" id="vehicle_id" class="form-control">
                    <div class="form-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_type_id')}}</label>
                                <select name="vehicle_type_id" id="vehicle_type_id" class="select2 optional" required>
                                    <option value=""></option>
                                    @forelse($vehicleTypes as $vehicleType)
                                        <option value="{{$vehicleType->id}}" @if($vehicleType->id == old('vehicle_type_id')) selected @endif>{{ $vehicleType->vehicle_type_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_trademark_id')}}</label>
                                <select name="vehicle_trademark_id" id="vehicle_trademark_id" class="select2 optional" required>
                                    <option value=""></option>
                                    @forelse($vehicleTrademarks as $vehicleTrademark)
                                        <option value="{{$vehicleTrademark->id}}" @if($vehicleTrademark->id == old('vehicle_trademark_id')) selected @endif>{{$vehicleTrademark->vehicle_trademark_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_model_id')}}</label>
                                <select name="vehicle_model_id" id="vehicle_model_id" class="select2 optional" required>
                                    <option value=""></option>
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
                                        <select name="vehicle_color_id" id="vehicle_color_id" class="select2 optional" required>
                                            <option name=""></option>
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
                                <select name="vehicle_manufacturing_year" id="vehicle_manufacturing_year" class="select2 optional" >
                                    <option name=""></option>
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
                                <select name="vehicle_status_id" id="vehicle_status_id" class="select2 optional" required>
                                    <option name=""></option>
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
                                <input  id="vehicle_GPS_serial" name="vehicle_GPS_serial" type="text" class="form-control input-sm" value="{{ old('vehicle_GPS_serial') }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}</label>
                                <select name="vehicle_driver_id" id="vehicle_driver_id" class="select2 optional">
                                    <option name=""></option>
                                    @forelse($vehicleDrivers as $vehicleDriver)
                                        <option value="{{$vehicleDriver->id}}" @if($vehicleDriver->id == old('vehicle_driver_id')) selected @endif>{{$vehicleDriver->employee_id.' - '.$vehicleDriver->employee_name_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_service_location_id')}}</label>
                                <select name="vehicle_service_location_id" id="vehicle_service_location_id" class="select2 optional" required>
                                    <option name=""></option>
                                    @forelse($vehicleServiceLocations as $serviceLocation)
                                        <option value="{{$serviceLocation->id}}" @if($serviceLocation->id == old('vehicle_service_location_id')) selected @endif>{{ $serviceLocation->vehicle_service_location_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_insurance_policy_id')}}</label>
                                <select name="vehicle_insurance_policy_id" id="vehicle_insurance_policy_id" class="select2 optional">
                                    <option name=""></option>
                                    @forelse($vehicleInsurancePolicies as $insurancePolicy)
                                        <option value="{{$insurancePolicy->id}}" @if($insurancePolicy->id == old('vehicle_insurance_policy_id')) selected @endif>{{ $insurancePolicy->insuranceCompany->vehicle_insurance_company_ar.' - '.$insurancePolicy->expiry_date }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4" style="margin-top: -88px">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_insurance_type_id')}}</label>
                                <select name="vehicle_insurance_type_id" id="vehicle_insurance_type_id" class="select2 optional" required>
                                    <option name=""></option>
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
                                <select name="vehicle_owner_id" id="vehicle_owner_id" class=" optional select2" required>
                                    <option value=""></option>
                                    @forelse($vehicleOwners as $vehicleOwner)
                                        {{-- <option value="{{$vehicleOwner->id}}" @if($vehicleOwner->id == old('vehicle_owner_id')) selected @endif>{{ $vehicleOwner->vehicle_owner_name_ar }}</option> --}}
                                        <option value="{{$vehicleOwner->id}}" @if($vehicleOwner->id == old('vehicle_owner_id')) selected @endif>{{ $vehicleOwner->vehicle_owner_name_ar }} -- {{$vehicleOwner->vehicle_owner_identity}}</option>

                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_ownership_status_id')}}</label>
                                <select name="vehicle_ownership_status_id" id="vehicle_ownership_status_id" class="optional select2" required>
                                    <option value=""></option>
                                    @forelse($vehicleOwnershipStatuses as $ownershipStatus)
                                        <option value="{{$ownershipStatus->id}}" @if($ownershipStatus->id == old('vehicle_ownership_status_id')) selected @endif>{{ $ownershipStatus->vehicle_ownership_status_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_chassis_number')}}</label>
                                <input id="vehicle_chassis_number" name="vehicle_chassis_number" type="text" class="form-control input-sm" value="{{ old('vehicle_chassis_number') }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_engine_number')}}</label>
                                <input id="vehicle_engine_number" name="vehicle_engine_number" type="text" class="form-control input-sm" value="{{ old('vehicle_engine_number') }}" >
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_gear_number')}}</label>
                                <input id="vehicle_gear_number" name="vehicle_gear_number" type="text" class="form-control input-sm" value="{{ old('vehicle_gear_number') }}" >
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_weight')}}</label>
                                <input id="vehicle_weight" name="vehicle_weight" type="number" min="1" step="1"  class="form-control input-sm" value="{{ old('vehicle_weight') }}" >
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
                                    <input id="vehicle_working_status" name="vehicle_working_status" type="checkbox" value="1" checked="checked" class="js-switch js-switch-1"  data-color="#76c880" data-secondary-color="#ed6f56" />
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

                                <textarea id="vehicle_notes" name="vehicle_notes" class="form-control" rows="3" style="resize: none;">{{ old('vehicle_notes') }}</textarea>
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
              <button id="vehicleModelsSave" type="submit" form="vehicleForm" class="btn btn-primary btn-icon-anim "><span> </span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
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
                          <h5 class="modal-title" id="exExampleModalLabel">{{__('vms::vehicle.Add Vehicle External Driver')}}</h5>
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
                <form id="externalVehicleForm" action="" method="post">
                {{--<form id="externalVehicleForm" action="{{url('/vms')}}/ExternalVehicles" method="post">--}}
                    @csrf
                    <input type="hidden" name="externalVehicle_id" id="externalVehicle_id" class="form-control">
                    <div class="form-body">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_type_id')}}</label>
                                <select name="ex_vehicle_type_id" id="ex_vehicle_type_id" class="select2 optional" required>
                                    <option value=""></option>
                                    @forelse($vehicleTypes as $vehicleType)
                                        <option value="{{$vehicleType->id}}" @if($vehicleType->id == old('vehicle_type_id')) selected @endif>{{ $vehicleType->vehicle_type_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_trademark_id')}}</label>
                                <select name="ex_vehicle_trademark_id" id="ex_vehicle_trademark_id" class="select2 optional" required>
                                    <option value=""></option>
                                    @forelse($vehicleTrademarks as $vehicleTrademark)
                                        <option value="{{$vehicleTrademark->id}}" @if($vehicleTrademark->id == old('vehicle_trademark_id')) selected @endif>{{$vehicleTrademark->vehicle_trademark_ar }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_model_id')}}</label>
                                <select name="ex_vehicle_model_id" id="ex_vehicle_model_id" class="select2 optional" required>
                                    <option value=""></option>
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
                                        <select name="ex_vehicle_color_id" id="ex_vehicle_color_id" class="select2 optional" required>
                                            <option value=""></option>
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
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_plate_en')}}</label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input name="ex_vehicle_plate_char_en" id="ex_vehicle_plate_char_en" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_char_en') }}" required maxlength="3" placeholder="ABC">
                                    </div>
                                    <div class="col-md-6">
                                        <input name="ex_vehicle_plate_no_en" id="ex_vehicle_plate_no_en" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_no_en') }}" required maxlength="4" placeholder="1234">
                                    </div>
                                    <div class="col-md-6">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_plate_ar')}}</label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input name="ex_vehicle_plate_char_ar" id="ex_vehicle_plate_char_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_char_ar') }}" readonly maxlength="8" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input name="ex_vehicle_plate_no_ar" id="ex_vehicle_plate_no_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_plate_no_ar') }}" readonly maxlength="3" required>
                                    </div>
                                    <div class="col-md-6">
                                    </div>
                                </div>
                            </div>
                            {{--<div class="form-group col-md-2">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_GPS_serial')}}</label>
                                <input name="ex_vehicle_GPS_serial" type="text" class="form-control input-sm" value="{{ old('vehicle_GPS_serial') }}" >
                            </div>--}}
                            <div class="form-group col-md-4">
                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}</label>
                                <select name="ex_vehicle_driver_id" id="ex_vehicle_driver_id" class="select2 optional" >
                                    <option value=""></option>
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
                    {{-- <div class="form-actions">
                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add_new_vehicle_details')}}</button>
                        </div>
                    </div> --}}
                </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="exVehicleModelsSave" type="submit" form="externalVehicleForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>

@endsection

@section('addCustomScripts')
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>

    <script>
      $(document).ready(function(){
          $('#addVehicle').click(function (e) {
              e.preventDefault();
              $("#vehicleForm")[0].reset();
              //$('input#vehicle_id').val('');
              $('input[type=hidden]').val('');

              $('select#vehicle_type_id').trigger('change');
              $('select#vehicle_trademark_id').trigger('change');
              $('select#vehicle_model_id').trigger('change');
              $('select#vehicle_color_id').trigger('change');
              $('select#vehicle_manufacturing_year').trigger('change');
              $('select#vehicle_status_id').trigger('change');
              $('input#vehicle_plate_char_en').val('');
              $('input#vehicle_plate_no_en').val('');
              $('input#vehicle_GPS_serial').val('');
              $('select#vehicle_driver_id').trigger('change');
              $('select#vehicle_service_location_id').trigger('change');
              $('select#vehicle_insurance_policy_id').trigger('change');
              $('select#vehicle_insurance_type_id').trigger('change');
              $('input#vehicle_plate_char_ar').val('');
              $('input#vehicle_plate_no_ar').val('');
              $('select#vehicle_owner_id').trigger('change');
              $('select#vehicle_ownership_status_id').trigger('change');
              $('input#vehicle_chassis_number').val('');
              $('input#vehicle_engine_number').val('');
              $('input#vehicle_gear_number').val('');
              $('input#vehicle_weight').val('');
              $('input#vehicle_license_end_date').val('');
              $('input#vehicle_periodic_inspection_end_date').val('');
              $('input#vehicle_balance_card_start_date').val('');
              $('input#vehicle_balance_card_end_date').val('');
              $('input#vehicle_working_status').val('');
              $('input#vehicle_current_price').val('');
              $('input#vehicle_serial_number').val('');
              $('input#vehicle_notes').text('');

              $("#exampleModalLabel").html("{{__('vms::vehicle.adding_vehicle')}}");
              $("#vehicleModelsSave").html(" {{__('vms::vehicle.add_data')}}");
              $('#vehicleModal').modal('show');
          });

          $('#vehicleForm').submit(function (e) {
              e.preventDefault();
              var formData = new FormData($('#vehicleForm')[0]);
              let vehicle_id = parseInt($('input#vehicle_id').val());
              // check if had value assign to method PUT ( update route )
              if (!isNaN(vehicle_id) && vehicle_id > 0) {
                  formData.append('_method', 'PUT');
               }
              // console.log(vehicle_id);

              $.ajax({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  },
                  data:formData, //get all values from Form and then pass this Form to URL.
                  url: (!isNaN(vehicle_id)) && vehicle_id > 0 ? '{{ url('vms/Vehicles')}}/'+vehicle_id : "{{ route('Vehicle.store') }}",
                  {{--url: (!isNaN(vehicle_id)) && vehicle_id > 0 ? '{{ route('Vehicle.update')}}' : "{{ route('Vehicle.store') }}",--}}
                  type:"POST",
                  dataType:'json',
                  processData: false,
                  contentType: false,
                  cache: false,
                  success: function (data) {
                      if (data.success) {
                          $('#vehicleForm')[0].reset();
                          //this.reset();
                          $('input#vehicle_id').val('');

                          $('select#vehicle_type_id').trigger('change');
                          $('select#vehicle_trademark_id').trigger('change');
                          $('select#vehicle_model_id').trigger('change');
                          $('select#vehicle_color_id').trigger('change');
                          $('select#vehicle_manufacturing_year').trigger('change');
                          $('select#vehicle_status_id').trigger('change');
                          $('input#vehicle_plate_char_en').val('');
                          $('input#vehicle_plate_no_en').val('');
                          $('input#vehicle_GPS_serial').val('');
                          $('select#vehicle_driver_id').trigger('change');
                          $('select#vehicle_service_location_id').trigger('change');
                          $('select#vehicle_insurance_policy_id').trigger('change');
                          $('select#vehicle_insurance_type_id').trigger('change');
                          $('input#vehicle_plate_char_ar').val('');
                          $('input#vehicle_plate_no_ar').val('');
                          $('select#vehicle_owner_id').trigger('change');
                          $('select#vehicle_ownership_status_id').trigger('change');
                          $('input#vehicle_chassis_number').val('');
                          $('input#vehicle_engine_number').val('');
                          $('input#vehicle_gear_number').val('');
                          $('input#vehicle_weight').val('');
                          $('input#vehicle_license_end_date').val('');
                          $('input#vehicle_periodic_inspection_end_date').val('');
                          $('input#vehicle_balance_card_start_date').val('');
                          $('input#vehicle_balance_card_end_date').val('');
                          $('input#vehicle_working_status').val('');
                          $('input#vehicle_current_price').val('');
                          $('input#vehicle_serial_number').val('');
                          $('input#vehicle_notes').text('');

                          //this condition for hidding vacationForm after Updating data.
                          if(!isNaN(vehicle_id) && vehicle_id >0)
                          {
                              $('#vehicleModal').modal('hide');
                          }
                          vehicleTbl.draw();
                          showSuccess("Success", data.message);
                      }
                  },
                  error: function (error) {
                      var err = JSON.parse(error.responseText);
                      if (typeof err.errors[0] !== "undefined")
                          showError('error', err.errors[0]);
                      else
                          showError('error', err.message);
                  },
              });
          });

          //Yajra Table
          let vehicleTbl = $('table#vehicles_table').DataTable({
              dom: 'Blfrtip',
              buttons: [
                  //Copy Table
                  {
                      extend: 'copyHtml5',
                      text: '<i class="fa fa-copy"></i>',
                      titleAttr: 'Copy'
                  },
                  //EXCEl Sheet
                  {
                      extend: 'excelHtml5',
                      text: '<i class="fa fa-file-excel-o"></i>',
                      titleAttr: 'Excel'
                  },
                  {
                      extend: 'print',
                      text: '<i class="fa fa-print"></i>',
                      exportOptions: {
                          columns: ':visible'
                      },
                      customize: function (win) {
                          $(win.document.body)
                              .css('font-size', '10pt')
                      }
                  },
                  //JSON Collection
                  {
                      text: '<i class="fa fa-file-code-o"></i>',
                      titleAttr: 'JSON Collection',
                      action: function (e, dt, button, config) {
                          var data = dt.buttons.exportData();

                          $.fn.dataTable.fileSave(
                              new Blob([JSON.stringify(data)]),
                              'Export.json'
                          );
                      }
                  },
                  //HIDE Colmuns
                  {
                      extend: 'colvis',
                      colvis: 'Change columns',
                      columnText: function (dt, idx, title) {
                          return (idx + 1) + ': ' + title;
                      },
                      text: '<i class="fa fa-spin fa-eye-slash"></i>',
                      titleAttr: 'Column visibility'
                  },

              ],
              stateSave: true,
              lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
              processing: true,
              serverSide: true,
              ajax: {
                  url: '{{ route("vehicles.datatable")}}',
                  type: 'POST',
                  data:{
                      table:"vehiclesTable",
                      _token:"{{csrf_token()}}"
                  }
              },
              columns: [
                  {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                  {data: 'id', name: 'id', visible: false},
                  {data: 'vehicle_type.vehicle_classification.vehicle_classification_ar', name: 'vehicleType.vehicleClassification.vehicle_classification_ar'},
                  {data: 'vehicle_type.vehicle_type_ar', name: 'vehicleType.vehicle_type_ar'},
                  {data: 'vehicle_type.vehicle_profile_pic', name: 'vehicleType.vehicle_profile_pic'},
                  {data: 'vehicle_trademark.vehicle_trademark_ar', name: 'vehicleTrademark.vehicle_trademark_ar'},
                  {data: 'vehicle_model.vehicle_model_ar', name: 'vehicleModel.vehicle_model_ar'},
                  {data: 'vehicle_color.vehicle_color_hex', name: 'vehicleColor.vehicle_color_hex'},
                  {data: 'plate_number', name: 'plate_number'},
                  // {
                  //         render: function ( data, type, row ) {
                  //             return `${row.vehicle_plate_char_ar} - ${row.vehicle_plate_no_ar}`;
                  //         } ,

                  //         render: function ( data, type, row ) {
                  //             return `${row.vehicle_plate_char_en} - ${row.vehicle_plate_no_en}`;
                  //         }
                  // },
                  {data: 'vehicle_manufacturing_year', name: 'vehicle_manufacturing_year'},
                  {data: 'vehicle_weight', name: 'vehicle_weight'},
                  {data: 'vehicle_license_end_date', name: 'vehicle_license_end_date'},
                  {data: 'vehicle_periodic_inspection_end_date', name: 'vehicle_periodic_inspection_end_date'},
                  {data: 'vehicle_driver.employee_name_ar', name: 'vehicleDriver.employee_name_ar'},
                  {data: 'vehicle_owner.vehicle_owner', name: 'vehicleOwner.vehicle_owner'},

                  // {
                  //         render: function ( data, type, row ) {
                  //             return `${row.vehicleOwner.vehicle_owner_name_ar} - ${row.vehicleOwner.vehicle_owner_identity}`;
                  //         }
                  // },
                  {data: 'service_location.vehicle_service_location_ar', name: 'serviceLocation.vehicle_service_location_ar'},
                  {data: 'vehicle_working_status', name: 'vehicle_working_status'},
                  {data: 'vehicle_GPS_serial', name: 'vehicle_GPS_serial'},
                  {data: 'insurance_policy.insurance_company.vehicle_insurance_company_ar', name: 'insurancePolicy.insuranceCompany.vehicle_insurance_company_ar'},

                  // {
                  //         render: function ( data, type, row ) {
                  //             return `${row.insurancePolicy.insuranceCompany.vehicle_insurance_company_ar} - ${row.insurancePolicy.expiry_date}`;
                  //         }
                  // },
                  {data: 'vehicle_status.vehicle_status_ar', name: 'vehicleStatus.vehicle_status_ar'},
                  {data: 'vehicle_ownership_status.vehicle_ownership_status_ar', name: 'vehicleOwnershipStatus.vehicle_ownership_status_ar'},
                  {data: 'vehicle_chassis_number',     name: 'vehicle_chassis_number'},
                  {data: 'vehicle_engine_number', name: 'vehicle_engine_number'},
                  {data: 'vehicle_gear_number',   name: 'vehicle_gear_number'},
                  {data: 'vehicle_balance_card_start_date', name: 'vehicle_balance_card_start_date'},
                  {data: 'vehicle_balance_card_end_date', name: 'vehicle_balance_card_end_date'},
                  {data: 'insurance_type.vehicle_insurance_type_ar', name: 'insuranceType.vehicle_insurance_type_ar'},
                  {data: 'vehicle_current_price', name: 'vehicle_current_price'},
                  {data: 'vehicle_serial_number', name: 'vehicle_serial_number'},
                  {data: 'vehicle_notes', name: 'vehicle_notes'},
                  {data: 'user.name', name: 'user.name'},
                  {data: 'created_at', name: 'created_at'},
                  {data: 'tbl_options', name: 'tbl_options'}
              ],
              order: [[1, "desc"]]
          });


          // Get Data For One Record To Update It
          $('table#vehicles_table').on('click', ".edit_vehicle_btn", function (e) {
              e.preventDefault();
              var currentID = vehicleTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
              $.ajax({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  },
                  {{--url: "{{route('PurchaseInvoice.edit')}}",--}}
                  url: '{{url('vms/Vehicles')}}/'+currentID+'/edit',
                  dataType: 'json',
                  type: 'GET',
                  data: {
                      id: currentID,
                  },
                  beforeSend: function () {
                      $("#modalHeading").html("{{__('vms::vehicle.editing_vehicle_data')}}");
                      blockElement($('body'));
                      $("#vehicleModelsSave").html(" {{__('vms::vehicle.update')}}");
                  },
                  success: function (data) {
                      $('input#vehicle_id').val(data.id);

                      //$('select#vehicle_type_id').val(data.vehicle_type_id).trigger('change',{vehicle_type_id:data.vehicle_type_id});
                      $('select#vehicle_type_id').val(data.vehicle_type_id).trigger('change');
                      $('select#vehicle_trademark_id').val(data.vehicle_trademark_id).trigger('change');
                      $('select#vehicle_model_id').val(data.vehicle_model_id).trigger('change');
                      $('select#vehicle_color_id').val(data.vehicle_color_id).trigger('change');
                      $('select#vehicle_manufacturing_year').val(data.vehicle_manufacturing_year).trigger('change');
                      $('select#vehicle_status_id').val(data.vehicle_status_id).trigger('change');

                      $('input#vehicle_plate_char_en').val(data.vehicle_plate_char_en);
                      $('input#vehicle_plate_no_en').val(data.vehicle_plate_no_en);
                      $('input#vehicle_GPS_serial').val(data.vehicle_GPS_serial);

                      $('select#vehicle_driver_id').val(data.vehicle_driver_id).trigger('change');
                      $('select#vehicle_service_location_id').val(data.vehicle_service_location_id).trigger('change');
                      $('select#vehicle_insurance_policy_id').val(data.vehicle_insurance_policy_id).trigger('change');
                      $('select#vehicle_insurance_type_id').val(data.vehicle_insurance_type_id).trigger('change');

                      $('input#vehicle_plate_char_ar').val(data.vehicle_plate_char_ar);
                      $('input#vehicle_plate_no_ar').val(data.vehicle_plate_no_ar);

                      $('select#vehicle_owner_id').val(data.vehicle_owner_id).trigger('change');
                      $('select#vehicle_ownership_status_id').val(data.vehicle_ownership_status_id).trigger('change');

                      $('input#vehicle_chassis_number').val(data.vehicle_chassis_number);
                      $('input#vehicle_engine_number').val(data.vehicle_engine_number);
                      $('input#vehicle_gear_number').val(data.vehicle_gear_number);
                      $('input#vehicle_weight').val(data.vehicle_weight);
                      $('input#vehicle_license_end_date').val(data.vehicle_license_end_date);
                      $('input#vehicle_periodic_inspection_end_date').val(data.vehicle_periodic_inspection_end_date);
                      $('input#vehicle_balance_card_start_date').val(data.vehicle_balance_card_start_date);
                      $('input#vehicle_balance_card_end_date').val(data.vehicle_balance_card_end_date);
                      if (data.vehicle_working_status===1) {
                          if(!$('input#vehicle_working_status').is(':checked'))
                            $('input#vehicle_working_status').trigger('click');
                      } else {
                          if($('input#vehicle_working_status').is(':checked'))
                             $('input#vehicle_working_status').trigger('click');
                      }
                      $('input#vehicle_current_price').val(data.vehicle_current_price);
                      $('input#vehicle_serial_number').val(data.vehicle_serial_number);
                      $('input#vehicle_notes').text(data.vehicle_notes);
                  },
                  error: function () {
                      showError('error', 'Unexpected error occurred');
                  },
                  complete: function () {
                      $('body').unblock();
                  }
              });
              $('div#vehicleModal').modal();
          });

          /////////////////////////////////////////////////////////
          $('#addExternalVehicle').click(function (e) {
              e.preventDefault();
              $("#externalVehicleForm")[0].reset();
              //$('input#externalVehicle_id').val('');
              $('input[type=hidden]').val('');

              $('select#ex_vehicle_type_id').trigger('change');
              $('select#ex_vehicle_trademark_id').trigger('change');
              $('select#ex_vehicle_model_id').trigger('change');
              $('select#ex_vehicle_color_id').trigger('change');
              $('input#ex_vehicle_plate_char_en').val('');
              $('input#ex_vehicle_plate_no_en').val('');
              $('input#ex_vehicle_plate_char_ar').val('');
              $('input#ex_vehicle_plate_no_ar').val('');
              $('select#ex_vehicle_driver_id').trigger('change');
              $('input#vehicle_notes').text('');

              $("#exExampleModalLabel").html("{{__('vms::vehicle.adding_external_vehicle')}}");
              $("#exVehicleModelsSave").html(" {{__('vms::vehicle.add_data')}}");
              $('#externalVehicleModal').modal('show');
          });

          $('#externalVehicleForm').submit(function (e) {
              e.preventDefault();

              var formData = new FormData($('#externalVehicleForm')[0]);
              let externalVehicle_id = parseInt($('input#vehicle_id').val());
              // check if had value assign to method PUT ( update route )
              if (!isNaN(externalVehicle_id) && externalVehicle_id > 0) {
                  formData.append('_method', 'PUT');
              }
              // console.log(vehicle_id);

              $.ajax({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  },
                  data:formData, //get all values from Form and then pass this Form to URL.
                  url: (!isNaN(externalVehicle_id)) && externalVehicle_id > 0 ? '{{ url('vms/ExternalVehicles')}}/'+externalVehicle_id : "{{ route('ExternalVehicle.storeExternal') }}",
                  {{--url: (!isNaN(vehicle_id)) && vehicle_id > 0 ? '{{ route('Vehicle.update')}}' : "{{ route('Vehicle.store') }}",--}}
                  type:"POST",
                  dataType:'json',
                  processData: false,
                  contentType: false,
                  cache: false,
                  success: function (data) {
                      if (data.success) {
                          $('#externalVehicleForm')[0].reset();
                          //this.reset();
                          $('input#externalVehicle_id').val('');

                          $('select#ex_vehicle_type_id').trigger('change');
                          $('select#ex_vehicle_trademark_id').trigger('change');
                          $('select#ex_vehicle_model_id').trigger('change');
                          $('select#ex_vehicle_color_id').trigger('change');
                          $('input#ex_vehicle_plate_char_en').val('');
                          $('input#ex_vehicle_plate_no_en').val('');
                          $('input#ex_vehicle_plate_char_ar').val('');
                          $('input#ex_vehicle_plate_no_ar').val('');
                          $('select#ex_vehicle_driver_id').trigger('change');
                          $('input#vehicle_notes').text('');

                          //this condition for hidding vacationForm after Updating data.
                          if(!isNaN(externalVehicle_id) && externalVehicle_id >0)
                          {
                              $('#externalVehicleModal').modal('hide');
                          }
                           externalVehiclesTbl.draw();
                          showSuccess("Success", data.message);
                      }
                  },
                  error: function (error) {
                      var err = JSON.parse(error.responseText);
                      if (typeof err.errors[0] !== "undefined")
                          showError('error', err.errors[0]);
                      else
                          showError('error', err.message);
                  },
              });
          });

          let externalVehiclesTbl = $('table#external_vehicles_table').DataTable({
              dom: 'Blfrtip',
              buttons: [
                  //Copy Table
                  {
                      extend: 'copyHtml5',
                      text: '<i class="fa fa-copy"></i>',
                      titleAttr: 'Copy'
                  },
                  //EXCEl Sheet
                  {
                      extend: 'excelHtml5',
                      text: '<i class="fa fa-file-excel-o"></i>',
                      titleAttr: 'Excel'
                  },
                  {
                      extend: 'print',
                      text: '<i class="fa fa-print"></i>',
                      exportOptions: {
                          columns: ':visible'
                      },
                      customize: function (win) {
                          $(win.document.body)
                              .css('font-size', '10pt')
                      }
                  },
                  //JSON Collection
                  {
                      text: '<i class="fa fa-file-code-o"></i>',
                      titleAttr: 'JSON Collection',
                      action: function (e, dt, button, config) {
                          var data = dt.buttons.exportData();

                          $.fn.dataTable.fileSave(
                              new Blob([JSON.stringify(data)]),
                              'Export.json'
                          );
                      }
                  },
                  //HIDE Colmuns
                  {
                      extend: 'colvis',
                      colvis: 'Change columns',
                      columnText: function (dt, idx, title) {
                          return (idx + 1) + ': ' + title;
                      },
                      text: '<i class="fa fa-spin fa-eye-slash"></i>',
                      titleAttr: 'Column visibility'
                  },

              ],
              stateSave: true,
              lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
              processing: true,
              serverSide: true,
              ajax: {
                  url: '{{ route("vehicles.datatable")}}',
                  type: 'POST',
                  data:{
                      table:"externalVehiclesTable",
                      _token:"{{csrf_token()}}"
                  }
              },
              columns: [
                  {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                  {data: 'id', name: 'id', visible: false},
                  {data: 'vehicle_type.vehicle_classification.vehicle_classification_ar', name: 'vehicleType.vehicleClassification.vehicle_classification_ar'},
                  {data: 'vehicle_type.vehicle_type_ar', name: 'vehicleType.vehicle_type_ar'},
                  {data: 'vehicle_type.vehicle_profile_pic', name: 'vehicleType.vehicle_profile_pic'},
                  {data: 'vehicle_trademark.vehicle_trademark_ar', name: 'vehicleTrademark.vehicle_trademark_ar'},
                  {data: 'vehicle_model.vehicle_model_ar', name: 'vehicleModel.vehicle_model_ar'},
                  {data: 'vehicle_color.vehicle_color_hex', name: 'vehicleColor.vehicle_color_hex'},
                  {data: 'plate_number', name: 'plate_number'},
                  // {
                  //         render: function ( data, type, row ) {
                  //             return `${row.vehicle_plate_char_ar} - ${row.vehicle_plate_no_ar}`;
                  //         } ,

                  //         render: function ( data, type, row ) {
                  //             return `${row.vehicle_plate_char_en} - ${row.vehicle_plate_no_en}`;
                  //         }
                  // },
                  {data: 'vehicle_manufacturing_year', name: 'vehicle_manufacturing_year'},
                  {data: 'vehicle_weight', name: 'vehicle_weight'},
                  {data: 'vehicle_license_end_date', name: 'vehicle_license_end_date'},
                  {data: 'vehicle_periodic_inspection_end_date', name: 'vehicle_periodic_inspection_end_date'},
                  {data: 'vehicle_driver.employee_name_ar', name: 'vehicleDriver.employee_name_ar'},
                  {data: 'vehicle_owner.vehicle_owner', name: 'vehicleOwner.vehicle_owner'},

                  // {
                  //         render: function ( data, type, row ) {
                  //             return `${row.vehicleOwner.vehicle_owner_name_ar} - ${row.vehicleOwner.vehicle_owner_identity}`;
                  //         }
                  // },
                  {data: 'service_location.vehicle_service_location_ar', name: 'serviceLocation.vehicle_service_location_ar'},
                  {data: 'vehicle_working_status', name: 'vehicle_working_status'},
                  {data: 'vehicle_GPS_serial', name: 'vehicle_GPS_serial'},
                  {data: 'insurance_policy.insurance_company.vehicle_insurance_company_ar', name: 'insurancePolicy.insuranceCompany.vehicle_insurance_company_ar'},

                  // {
                  //         render: function ( data, type, row ) {
                  //             return `${row.insurancePolicy.insuranceCompany.vehicle_insurance_company_ar} - ${row.insurancePolicy.expiry_date}`;
                  //         }
                  // },
                  {data: 'vehicle_status.vehicle_status_ar', name: 'vehicleStatus.vehicle_status_ar'},
                  {data: 'vehicle_ownership_status.vehicle_ownership_status_ar', name: 'vehicleOwnershipStatus.vehicle_ownership_status_ar'},
                  {data: 'vehicle_chassis_number',     name: 'vehicle_chassis_number'},
                  {data: 'vehicle_engine_number', name: 'vehicle_engine_number'},
                  {data: 'vehicle_gear_number',   name: 'vehicle_gear_number'},
                  {data: 'vehicle_balance_card_start_date', name: 'vehicle_balance_card_start_date'},
                  {data: 'vehicle_balance_card_end_date', name: 'vehicle_balance_card_end_date'},
                  {data: 'insurance_type.vehicle_insurance_type_ar', name: 'insuranceType.vehicle_insurance_type_ar'},
                  {data: 'vehicle_current_price', name: 'vehicle_current_price'},
                  {data: 'vehicle_serial_number', name: 'vehicle_serial_number'},
                  {data: 'vehicle_notes', name: 'vehicle_notes'},
                  {data: 'user.name', name: 'user.name'},
                  {data: 'created_at', name: 'created_at'},
                  {data: 'tbl_options', name: 'tbl_options'}
              ],
              order: [[1, "desc"]]
          });



          // Get Data For One Record To Update It
          $('table#external_vehicles_table').on('click', ".edit_externalVehicle_btn", function (e) {
              e.preventDefault();
              var currentID = externalVehiclesTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
              $.ajax({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  },
                  {{--url: "{{route('PurchaseInvoice.edit')}}",--}}
                  url: '{{url('vms/ExternalVehicles')}}/'+currentID+'/edit',
                  dataType: 'json',
                  type: 'GET',
                  data: {
                      id: currentID,
                  },
                  beforeSend: function () {
                      $("#modalHeading").html("{{__('vms::vehicle.editing_external_vehicle_data')}}");
                      blockElement($('body'));
                      $("#exVehicleModelsSave").html(" {{__('vms::vehicle.update')}}");
                  },
                  success: function (data) {
                      $('input#externalVehicle_id').val(data.id);
                      //$('select#ex_vehicle_type_id').val(data.ex_vehicle_type_id).trigger('change',{ex_vehicle_type_id:data.ex_vehicle_type_id});
                      $('select#ex_vehicle_type_id').val(data.ex_vehicle_type_id).trigger('change');
                      $('select#ex_vehicle_trademark_id').val(data.ex_vehicle_trademark_id).trigger('change');
                      $('select#ex_vehicle_model_id').val(data.ex_vehicle_model_id).trigger('change');
                      $('select#ex_vehicle_color_id').val(data.ex_vehicle_color_id).trigger('change');

                      $('input#ex_vehicle_plate_char_en').val(data.ex_vehicle_plate_char_en);
                      $('input#ex_vehicle_plate_no_en').val(data.ex_vehicle_plate_no_en);
                      $('input#ex_vehicle_plate_char_ar').val(data.ex_vehicle_plate_char_ar);
                      $('input#ex_vehicle_plate_no_ar').val(data.ex_vehicle_plate_no_ar);
                      $('select#ex_vehicle_driver_id').val(data.ex_vehicle_driver_id).trigger('change');
                      $('input#vehicle_notes').text(data.vehicle_notes);
                  },
                  error: function () {
                      showError('error', 'Unexpected error occurred');
                  },
                  complete: function () {
                      $('body').unblock();
                  }
              });
              $('div#externalVehicleModal').modal();
          });

          let soldVehiclesTbl = $('table#sold_vehicles_table').DataTable({
              dom: 'Blfrtip',
              buttons: [
                  //Copy Table
                  {
                      extend: 'copyHtml5',
                      text: '<i class="fa fa-copy"></i>',
                      titleAttr: 'Copy'
                  },
                  //EXCEl Sheet
                  {
                      extend: 'excelHtml5',
                      text: '<i class="fa fa-file-excel-o"></i>',
                      titleAttr: 'Excel'
                  },
                  {
                      extend: 'print',
                      text: '<i class="fa fa-print"></i>',
                      exportOptions: {
                          columns: ':visible'
                      },
                      customize: function (win) {
                          $(win.document.body)
                              .css('font-size', '10pt')
                      }
                  },
                  //JSON Collection
                  {
                      text: '<i class="fa fa-file-code-o"></i>',
                      titleAttr: 'JSON Collection',
                      action: function (e, dt, button, config) {
                          var data = dt.buttons.exportData();

                          $.fn.dataTable.fileSave(
                              new Blob([JSON.stringify(data)]),
                              'Export.json'
                          );
                      }
                  },
                  //HIDE Colmuns
                  {
                      extend: 'colvis',
                      colvis: 'Change columns',
                      columnText: function (dt, idx, title) {
                          return (idx + 1) + ': ' + title;
                      },
                      text: '<i class="fa fa-spin fa-eye-slash"></i>',
                      titleAttr: 'Column visibility'
                  },

              ],
              stateSave: true,
              lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
              processing: true,
              serverSide: true,
              ajax: {
                  url: '{{ route("vehicles.datatable")}}',
                  type: 'POST',
                  data:{
                      table:"soldVehiclesTable",
                      _token:"{{csrf_token()}}"
                  }
              },
              columns: [
                  {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                  {data: 'id', name: 'id', visible: false},
                  {data: 'vehicle_type.vehicle_classification.vehicle_classification_ar', name: 'vehicleType.vehicleClassification.vehicle_classification_ar'},
                  {data: 'vehicle_type.vehicle_type_ar', name: 'vehicleType.vehicle_type_ar'},
                  {data: 'vehicle_type.vehicle_profile_pic', name: 'vehicleType.vehicle_profile_pic'},
                  {data: 'vehicle_trademark.vehicle_trademark_ar', name: 'vehicleTrademark.vehicle_trademark_ar'},
                  {data: 'vehicle_model.vehicle_model_ar', name: 'vehicleModel.vehicle_model_ar'},
                  {data: 'vehicle_color.vehicle_color_hex', name: 'vehicleColor.vehicle_color_hex'},
                  {data: 'plate_number', name: 'plate_number'},
                  // {
                  //         render: function ( data, type, row ) {
                  //             return `${row.vehicle_plate_char_ar} - ${row.vehicle_plate_no_ar}`;
                  //         } ,

                  //         render: function ( data, type, row ) {
                  //             return `${row.vehicle_plate_char_en} - ${row.vehicle_plate_no_en}`;
                  //         }
                  // },
                  {data: 'vehicle_manufacturing_year', name: 'vehicle_manufacturing_year'},
                  {data: 'vehicle_weight', name: 'vehicle_weight'},
                  {data: 'vehicle_license_end_date', name: 'vehicle_license_end_date'},
                  {data: 'vehicle_periodic_inspection_end_date', name: 'vehicle_periodic_inspection_end_date'},
                  {data: 'vehicle_driver.employee_name_ar', name: 'vehicleDriver.employee_name_ar'},
                  {data: 'vehicle_owner.vehicle_owner', name: 'vehicleOwner.vehicle_owner'},

                  // {
                  //         render: function ( data, type, row ) {
                  //             return `${row.vehicleOwner.vehicle_owner_name_ar} - ${row.vehicleOwner.vehicle_owner_identity}`;
                  //         }
                  // },
                  {data: 'service_location.vehicle_service_location_ar', name: 'serviceLocation.vehicle_service_location_ar'},
                  {data: 'vehicle_working_status', name: 'vehicle_working_status'},
                  {data: 'vehicle_GPS_serial', name: 'vehicle_GPS_serial'},
                  {data: 'insurance_policy.insurance_company.vehicle_insurance_company_ar', name: 'insurancePolicy.insuranceCompany.vehicle_insurance_company_ar'},

                  // {
                  //         render: function ( data, type, row ) {
                  //             return `${row.insurancePolicy.insuranceCompany.vehicle_insurance_company_ar} - ${row.insurancePolicy.expiry_date}`;
                  //         }
                  // },
                  {data: 'vehicle_status.vehicle_status_ar', name: 'vehicleStatus.vehicle_status_ar'},
                  {data: 'vehicle_ownership_status.vehicle_ownership_status_ar', name: 'vehicleOwnershipStatus.vehicle_ownership_status_ar'},
                  {data: 'vehicle_chassis_number',     name: 'vehicle_chassis_number'},
                  {data: 'vehicle_engine_number', name: 'vehicle_engine_number'},
                  {data: 'vehicle_gear_number',   name: 'vehicle_gear_number'},
                  {data: 'vehicle_balance_card_start_date', name: 'vehicle_balance_card_start_date'},
                  {data: 'vehicle_balance_card_end_date', name: 'vehicle_balance_card_end_date'},
                  {data: 'insurance_type.vehicle_insurance_type_ar', name: 'insuranceType.vehicle_insurance_type_ar'},
                  {data: 'vehicle_current_price', name: 'vehicle_current_price'},
                  {data: 'vehicle_serial_number', name: 'vehicle_serial_number'},
                  {data: 'vehicle_notes', name: 'vehicle_notes'},
                  {data: 'user.name', name: 'user.name'},
                  {data: 'created_at', name: 'created_at'},
                  {data: 'tbl_options', name: 'tbl_options'}
              ],
              order: [[1, "desc"]]
          });


          let stolenVehiclesTbl = $('table#stolen_vehicles_table').DataTable({
              dom: 'Blfrtip',
              buttons: [
                  //Copy Table
                  {
                      extend: 'copyHtml5',
                      text: '<i class="fa fa-copy"></i>',
                      titleAttr: 'Copy'
                  },
                  //EXCEl Sheet
                  {
                      extend: 'excelHtml5',
                      text: '<i class="fa fa-file-excel-o"></i>',
                      titleAttr: 'Excel'
                  },
                  {
                      extend: 'print',
                      text: '<i class="fa fa-print"></i>',
                      exportOptions: {
                          columns: ':visible'
                      },
                      customize: function (win) {
                          $(win.document.body)
                              .css('font-size', '10pt')
                      }
                  },
                  //JSON Collection
                  {
                      text: '<i class="fa fa-file-code-o"></i>',
                      titleAttr: 'JSON Collection',
                      action: function (e, dt, button, config) {
                          var data = dt.buttons.exportData();

                          $.fn.dataTable.fileSave(
                              new Blob([JSON.stringify(data)]),
                              'Export.json'
                          );
                      }
                  },
                  //HIDE Colmuns
                  {
                      extend: 'colvis',
                      colvis: 'Change columns',
                      columnText: function (dt, idx, title) {
                          return (idx + 1) + ': ' + title;
                      },
                      text: '<i class="fa fa-spin fa-eye-slash"></i>',
                      titleAttr: 'Column visibility'
                  },

              ],
              stateSave: true,
              lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
              processing: true,
              serverSide: true,
              ajax: {
                  url: '{{ route("vehicles.datatable")}}',
                  type: 'POST',
                  data:{
                      table:"stolenVehiclesTable",
                      _token:"{{csrf_token()}}"
                  }
              },
              columns: [
                  {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                  {data: 'id', name: 'id', visible: false},
                  {data: 'vehicle_type.vehicle_classification.vehicle_classification_ar', name: 'vehicleType.vehicleClassification.vehicle_classification_ar'},
                  {data: 'vehicle_type.vehicle_type_ar', name: 'vehicleType.vehicle_type_ar'},
                  {data: 'vehicle_type.vehicle_profile_pic', name: 'vehicleType.vehicle_profile_pic'},
                  {data: 'vehicle_trademark.vehicle_trademark_ar', name: 'vehicleTrademark.vehicle_trademark_ar'},
                  {data: 'vehicle_model.vehicle_model_ar', name: 'vehicleModel.vehicle_model_ar'},
                  {data: 'vehicle_color.vehicle_color_hex', name: 'vehicleColor.vehicle_color_hex'},
                  {data: 'plate_number', name: 'plate_number'},
                  // {
                  //         render: function ( data, type, row ) {
                  //             return `${row.vehicle_plate_char_ar} - ${row.vehicle_plate_no_ar}`;
                  //         } ,

                  //         render: function ( data, type, row ) {
                  //             return `${row.vehicle_plate_char_en} - ${row.vehicle_plate_no_en}`;
                  //         }
                  // },
                  {data: 'vehicle_manufacturing_year', name: 'vehicle_manufacturing_year'},
                  {data: 'vehicle_weight', name: 'vehicle_weight'},
                  {data: 'vehicle_license_end_date', name: 'vehicle_license_end_date'},
                  {data: 'vehicle_periodic_inspection_end_date', name: 'vehicle_periodic_inspection_end_date'},
                  {data: 'vehicle_driver.employee_name_ar', name: 'vehicleDriver.employee_name_ar'},
                  {data: 'vehicle_owner.vehicle_owner', name: 'vehicleOwner.vehicle_owner'},

                  // {
                  //         render: function ( data, type, row ) {
                  //             return `${row.vehicleOwner.vehicle_owner_name_ar} - ${row.vehicleOwner.vehicle_owner_identity}`;
                  //         }
                  // },
                  {data: 'service_location.vehicle_service_location_ar', name: 'serviceLocation.vehicle_service_location_ar'},
                  {data: 'vehicle_working_status', name: 'vehicle_working_status'},
                  {data: 'vehicle_GPS_serial', name: 'vehicle_GPS_serial'},
                  {data: 'insurance_policy.insurance_company.vehicle_insurance_company_ar', name: 'insurancePolicy.insuranceCompany.vehicle_insurance_company_ar'},

                  // {
                  //         render: function ( data, type, row ) {
                  //             return `${row.insurancePolicy.insuranceCompany.vehicle_insurance_company_ar} - ${row.insurancePolicy.expiry_date}`;
                  //         }
                  // },
                  {data: 'vehicle_status.vehicle_status_ar', name: 'vehicleStatus.vehicle_status_ar'},
                  {data: 'vehicle_ownership_status.vehicle_ownership_status_ar', name: 'vehicleOwnershipStatus.vehicle_ownership_status_ar'},
                  {data: 'vehicle_chassis_number',     name: 'vehicle_chassis_number'},
                  {data: 'vehicle_engine_number', name: 'vehicle_engine_number'},
                  {data: 'vehicle_gear_number',   name: 'vehicle_gear_number'},
                  {data: 'vehicle_balance_card_start_date', name: 'vehicle_balance_card_start_date'},
                  {data: 'vehicle_balance_card_end_date', name: 'vehicle_balance_card_end_date'},
                  {data: 'insurance_type.vehicle_insurance_type_ar', name: 'insuranceType.vehicle_insurance_type_ar'},
                  {data: 'vehicle_current_price', name: 'vehicle_current_price'},
                  {data: 'vehicle_serial_number', name: 'vehicle_serial_number'},
                  {data: 'vehicle_notes', name: 'vehicle_notes'},
                  {data: 'user.name', name: 'user.name'},
                  {data: 'created_at', name: 'created_at'},
                  {data: 'tbl_options', name: 'tbl_options'}
              ],
              order: [[1, "desc"]]
          });


      });
    </script>
@endsection
