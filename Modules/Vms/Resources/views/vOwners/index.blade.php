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
                        <h6 class="panel-title txt-dark">إضافة مالك مركبة</h6>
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
                    <div class="panel-body">
                        <div class="form-wrap">
                            <form action="{{url('/vms')}}/VehicleOwners" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">إسم المالك - عربي</label>
                                    <input name="vehicle_owner_name_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_owner_name_ar') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">إسم المالك - إنجليزي</label>
                                    <input name="vehicle_owner_name_en" type="text" class="form-control input-sm" value="{{ old('vehicle_owner_name_en') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">رقم هوية المالك</label>
                                    <input name="vehicle_owner_identity" type="text" class="form-control input-sm" value="{{ old('vehicle_owner_identity ') }}" required>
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
                        <h6 class="panel-title txt-dark">إضافة مالكي المركبات</h6>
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
                                            <th>إسم المالك - عربي</th>
                                            <th>إسم المالك - إنجليزي</th>
                                            <th>رقم هوية المالك</th>
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($vOwners as $vOwner)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$vOwner->vehicle_owner_name_ar}}</td>
                                            <td>{{$vOwner->vehicle_owner_name_en}}</td>
                                            <td>{{$vOwner->vehicle_owner_identity}}</td>
                                            <td>{{$vOwner->user->name}}</td>
                                            <td>{{$vOwner->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/VehicleOwners/{{$vOwner->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vOwner" method="post" action="{{url('/vms')}}/VehicleOwners/{{$vOwner->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vOwner_submit">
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
            $('button.frm_del_vOwner_submit').click(function(){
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
