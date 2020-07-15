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
                        <h6 class="panel-title txt-dark">تعديل نوع مركبة</h6>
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
                            <form action="{{url('/vms')}}/VehicleTypes/{{$vehicleType->id}}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <select name="vehicle_classification_id" id="vehicle_classification_id" class="select2" required>
                                    @forelse($vClasses as $vClass)
                                        <option value="{{$vClass->id}}" @if($vClass->id == $vehicleType->vehicle_classification_id) selected @endif>{{$vClass->vehicle_classification_ar.' - '.$vClass->vehicle_classification_en }}</option>
                                    @empty
                                    @endforelse
                                </select>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">نوع المركبة - عربى</label>
                                    <input name="vehicle_type_ar" type="text" class="form-control input-sm" value="{{ $vehicleType->vehicle_type_ar }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">نوع المركبة - إنجليزى</label>
                                    <input name="vehicle_type_en" type="text" class="form-control input-sm" value="{{ $vehicleType->vehicle_type_en }}" required>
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
                                    <img src="@if(!is_null($vehicleType->vehicle_profile_pic)){{config('app.url').Storage::url($vehicleType->vehicle_profile_pic)}}@else {{asset('img/user.png')}} @endif" class="img-thumbnail preview-md block" id="img_vehicle_profile_preview" />
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">حفظ</button>
                                    <a href="{{url('/vms')}}/VehicleTypes" class="btn btn-default ml-10 btn-icon-anim">
                                        إلغاء
                                    </a>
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
                $('img#img_vehicle_profile_preview').attr('src','{{config('app.url').Storage::url($vehicleType->vehicle_profile_pic)}}');
            })
        });
    </script>
@endsection
