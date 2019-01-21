@extends('layouts.main')

@section('addStyles')
    <!-- Jasny-bootstrap CSS -->
    <link href="{{asset('vendors/bower_components/jasny-bootstrap/dist/css/jasny-bootstrap.min.css')}}" rel="stylesheet" type="text/css"/>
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
                        <h6 class="panel-title txt-dark">إضافة نوع مركبة</h6>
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
                            <form action="/vms/VehicleTypes" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">تصنيف المركبة</label>
                                    <select name="vehicle_classification_id" id="vehicle_classification_id" class="select2" required>
                                        @forelse($vClasses as $vClass)
                                            <option value="{{$vClass->id}}" @if($vClass->id == old('vehicle_classification_id')) selected @endif>{{$vClass->vehicle_classification_ar.' - '.$vClass->vehicle_classification_en }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">نوع المركبة - عربى</label>
                                    <input name="vehicle_type_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_type_ar') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">نوع المركبة - إنجليزى</label>
                                    <input name="vehicle_type_en" type="text" class="form-control input-sm" value="{{ old('vehicle_type_en') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">صورة البروفايل</label>
                                    <div class="fileinput fileinput-new input-group col-sm-6" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                        <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">Select file</span> <span class="fileinput-exists btn-text">Change</span>
                                            <input type="file" name="vehicle_profile_pic" id="vehicle_profile_pic" class="upload">
                                        </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> Remove</span></a>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">عرض صورة البروفايل</label>
                                    <img src="{{asset('img/user.png')}}" class="img-thumbnail preview-md block" id="img_vehicle_profile_preview" />
                                </div>

                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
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
                        <h6 class="panel-title txt-dark">أنواع المركبات</h6>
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
                                            <th>تصنيف المركبة</th>
                                            <th>نوع المركبة - عربى</th>
                                            <th>نوع المركبة - إنجليزى</th>
                                            <th>البروفايل</th>
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($vTypes as $vType)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$vType->vehicleClassification->vehicle_classification_ar.' - '.$vType->vehicleClassification->vehicle_classification_en}}</td>
                                            <td>{{$vType->vehicle_type_ar}}</td>
                                            <td>{{$vType->vehicle_type_en}}</td>
                                            <td>@if(!is_null($vType->vehicle_profile_pic))<img src="{{Storage::url($vType->vehicle_profile_pic)}}" class="preview-sm" alt="Vehicle Profile" />@else{{'--'}}@endif </td>
                                            <td>{{$vType->user->name}}</td>
                                            <td>{{$vType->created_at}}</td>
                                            <td>
                                                <a href="/vms/VehicleTypes/{{$vType->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vtype" method="post" action="/vms/VehicleTypes/{{$vType->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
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

@section('addScripts')
    <script src="{{asset('vendors/bower_components/jasny-bootstrap/dist/js/jasny-bootstrap.min.js')}}"></script>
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

            $('input#vehicle_profile_pic').change(function(e){
                previewImage(e.target,'img_vehicle_profile_preview');
            });
            $('a.fileinput-exists').on('click',function () {
                $('img#img_vehicle_profile_preview').attr('src','{{asset('img/user.png')}}');
            })
        });
    </script>
@endsection

