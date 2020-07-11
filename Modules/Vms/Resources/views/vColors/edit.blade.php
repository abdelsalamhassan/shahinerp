@extends('layouts.main')

@section('addStyles')
    <!-- Bootstrap Colorpicker CSS -->
    <link href="{{asset('vendors/bower_components/mjolnic-bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css')}}" rel="stylesheet" type="text/css"/>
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
                        <h6 class="panel-title txt-dark">تعديل لون مركبة</h6>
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
                            <form action="{{url('/vms')}}/VehicleColors/{{$vehicleColor->id}}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">لون المركبة - عربى</label>
                                    <input name="vehicle_color_ar" type="text" class="form-control input-sm" value="{{ $vehicleColor->vehicle_color_ar }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">لون المركبة - إنجليزى</label>
                                    <input name="vehicle_color_en" type="text" class="form-control input-sm" value="{{ $vehicleColor->vehicle_color_en }}" required>
                                </div>
                                <div class="input-group">
                                    <input type="text" name="vehicle_color_hex" value="{{ $vehicleColor->vehicle_color_hex }}" class="form-control colorpicker" maxlength="7" />
                                    <span id="span_color_preview" class="input-group-addon"><i></i></span>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">حفظ</button>
                                    <a href="{{url('/vms')}}/VehicleColors" class="btn btn-default ml-10 btn-icon-anim">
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
    <!-- Bootstrap Colorpicker JavaScript -->
    <script src="{{asset('vendors/bower_components/mjolnic-bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js')}}"></script>

    <script>
        $(document).ready(function(){
            $('input.colorpicker').colorpicker().on('create changeColor',function(e){
                $('span#span_color_preview').css('background-color',e.target.value);
            });
        });
    </script>
@endsection
