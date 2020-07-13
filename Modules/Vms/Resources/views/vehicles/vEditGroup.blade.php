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
                                <form action="{{url('/vms')}}/UploadVehiclesDataFile" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group col-md-4">
                                                <label for="attachment_notes" class="control-label mb-10">المرفق:</label>
                                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                    <div class="form-control" data-trigger="fileinput">
                                                        <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                        <span class="fileinput-filename"></span>
                                                    </div>
                                                    <span class="input-group-addon fileupload btn btn-default btn-anim btn-file">
                                                        <i class="fa fa-upload"></i>
                                                        <span class="fileinput-new btn-text">إختر المرفق</span>
                                                        <span class="fileinput-exists btn-text">تغيير</span>
                                                        <input type="file" name="vehicles_data_file" id="vehicles_data_file" class="upload">
                                                    </span>
                                                    <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                                                        <i class="fa fa-trash"></i>
                                                        <span class="btn-text"> حذف</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-4">
                                                <label class="control-label mb-10 text-left">{{--__('vms::vehicle.vehicle_owner_id')--}}نوع ملف البيانات</label>
                                                <div class="radio-list">
                                                    <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="vehicles_data_file_type" id="rprt_type_value" value="values" checked>
                                                            <label for="rprt_type_value">قيمة المركبات</label>
                                                        </span>
                                                    </div>
                                                    <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="vehicles_data_file_type" id="rprt_type_dates" value="dates">
                                                            <label for="rprt_type_dates">تواريخ المستندات</label>
                                                        </span>
                                                    </div>
                                                    <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="vehicles_data_file_type" id="rprt_type_weights" value="weights">
                                                            <label for="rprt_type_weights">أوزان المركبات</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-4">
                                                <label class="control-label mb-10 text-left">الملاحظات</label>

                                                <textarea name="vehicles_data_notes" id="vehicles_data_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-2">
                                                <div class="form-actions">
                                                    <div class="form-group mt-30 mr-30">
                                                        <button type="submit" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('إستيراد')}}</span>&nbsp;<i class="fa fa-file-excel-o"></i> </button>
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

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">الملفات الموردة</h6>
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
                                        <th>إسم الملف</th>
                                        <th>نوع الملف</th>
                                        <th>الملاحظات</th>
                                        <th>أضيف بواسطة</th>
                                        <th>أضيف بتاريخ</th>
                                        <th>الخيارات</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($dataFiles as $file)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $file->original_file_name }}</td>
                                            <td>
                                            @if($file->vehicles_data_file_type == 'values')
                                                {{'قيم المركبات'}}
                                            @elseif($file->vehicles_data_file_type == 'dates')
                                                {{'تواريخ المستندات'}}
                                            @elseif($file->vehicles_data_file_type == 'weights')
                                                {{'أوزان المركبات'}}
                                            @endif
                                            </td>
                                            <td>{{$file->vehicles_data_notes}}</td>
                                            <td>{{$file->user->name}}</td>
                                            <td>{{$file->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/DownloadVehiclesDataFile/{{$file->id}}" target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-download"></i>
                                                    </button>
                                                </a>
                                                @if(!$file->is_processed)
                                                    <a href="{{url('/vms')}}/ProcessVehiclesDataFile/{{$file->id}}">
                                                        <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-save"></i>
                                                        </button>
                                                    </a>
                                                    <form action="{{url('/vms')}}/DeleteVehiclesDataFile/{{$file->id}}" class="inline-block frm_del_vClassification" method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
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
