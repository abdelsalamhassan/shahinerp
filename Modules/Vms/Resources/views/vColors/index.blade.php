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
                        <h6 class="panel-title txt-dark">إضافة لون مركبة</h6>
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
                            <form action="{{url('/vms')}}/VehicleColors" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">لون المركبة - عربى</label>
                                    <input name="vehicle_color_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_color_ar') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">لون المركبة - إنجليزى</label>
                                    <input name="vehicle_color_en" type="text" class="form-control input-sm" value="{{ old('vehicle_color_en') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">كود اللون</label>
                                    <div class="input-group">
                                        <input type="text" name="vehicle_color_hex" value="{{ (old('vehicle_color_hex'))?old('vehicle_color_hex'):'#0000FF' }}" class="form-control colorpicker"  maxlength="7" />
                                        <span id="span_color_preview" class="input-group-addon"><i></i></span>
                                    </div>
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
                        <h6 class="panel-title txt-dark">الوان المركبات</h6>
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
                                            <th>لون المركبة - عربى</th>
                                            <th>لون المركبة - إنجليزى</th>
                                            <th>كود اللون</th>
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($vColors as $vColor)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$vColor->vehicle_color_ar}}</td>
                                            <td>{{$vColor->vehicle_color_en}}</td>
                                            <td><i class="fa fa-circle fa-2x" title="{{$vColor->vehicle_color_hex}}" style="color: {{$vColor->vehicle_color_hex}}"></i></td>
                                            <td>{{$vColor->user->name}}</td>
                                            <td>{{$vColor->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/VehicleColors/{{$vColor->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vcolor" method="post" action="{{url('/vms')}}/VehicleColors/{{$vColor->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vcolor_submit">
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
    <!-- Bootstrap Colorpicker JavaScript -->
    <script src="{{asset('vendors/bower_components/mjolnic-bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js')}}"></script>

    <script>
        $(document).ready(function(){
            $('button.frm_del_vcolor_submit').click(function(){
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
            $('input.colorpicker').colorpicker().on('create changeColor',function(e){
                $('span#span_color_preview').css('background-color',e.target.value);
            });
        });
    </script>
@endsection
