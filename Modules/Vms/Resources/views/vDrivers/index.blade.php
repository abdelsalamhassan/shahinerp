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
                        <h6 class="panel-title txt-dark">إضافة سائق مركبة</h6>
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
                            <form action="{{url('/vms')}}/VehicleDrivers" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">الرقم الوظيفى</label>
                                    <input name="employee_id" type="text" class="form-control input-sm" value="{{ old('employee_id') }}" required maxlength="10">
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">إسم السائق - عربى</label>
                                    <input name="employee_name_ar" type="text" class="form-control input-sm" value="{{ old('employee_name_ar') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">إسم السائق - إنجليزي</label>
                                    <input name="employee_name_en" type="text" class="form-control input-sm" value="{{ old('employee_name_en') }}" >
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">رقم الهوية - الإقامة</label>
                                    <input name="employee_identity" type="text" class="form-control input-sm" value="{{ old('employee_identity') }}">
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">رقم الجوال</label>
                                    <input name="employee_mobile_number" type="text" class="form-control input-sm" value="{{ old('employee_mobile_number') }}" maxlength="10">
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
                        <h6 class="panel-title txt-dark">تصنيفات المركبات</h6>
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
                                            <th>الرقم الوظيفى</th>
                                            <th>إسم السائق - عربى</th>
                                            <th>إسم السائق - إنجليزي</th>
                                            <th>رقم الهوية - الإقامة</th>
                                            <th>رقم الجوال</th>
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($vDrivers as $vDriver)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$vDriver->employee_id}}</td>
                                            <td>{{$vDriver->employee_name_ar}}</td>
                                            <td>{{$vDriver->employee_name_en}}</td>
                                            <td>{{$vDriver->employee_identity}}</td>
                                            <td>{{$vDriver->employee_mobile_number}}</td>
                                            <td>{{$vDriver->user->name}}</td>
                                            <td>{{$vDriver->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/VehicleDrivers/{{$vDriver->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vDriver" method="post" action="{{url('/vms')}}/VehicleDrivers/{{$vDriver->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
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
    <script>
        $(document).ready(function(){
            $('button.frm_del_vClassification_submit').click(function(){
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
