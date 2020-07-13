@extends('layouts.main')

@section('addStyles')
    {{--<link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>--}}
<style>
    button#btn_create_new_request span i{
        color: #ffffff;
    }
    button#btn_create_new_request:hover > span i{
        color: #d2252b;
    }
</style>
@endsection

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">طلبات المطبخ</h6>
                    </div>
                    <div class="pull-right">

                        <form class="form-inline" method="post" action="{{url('/kitcheninventory')}}/kitchen_requests">
                            @csrf
                            <button id="btn_create_new_request" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                                <span class="btn-text">طلب جديد للمطبخ</span>
                                <span class="btn-label">
                                    <i class="fa fa-plus"></i>
                                </span>
                            </button>
                        </form>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed responsive table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>رقم طلب المطبخ</th>
                                            <th>تاريخ طلب المطبخ</th>
                                            <th>حالة طلب المطبخ</th>
                                            <th>الملاحظات</th>
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($kitchenRequests as $kitchenRequest)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td class="font-weight-bold">{{$kitchenRequest->request_number}}</td>
                                            <td>{{$kitchenRequest->request_date}}</td>
                                            <td>
                                                @if(!$kitchenRequest->is_saved)
                                                    <span class="label label-default font-15 bold">تحت الإنشاء</span>

                                                @elseif($kitchenRequest->is_approved === null)
                                                    <span class="label label-primary font-15 bold">بإنتظار موافقة المالية</span>

                                                @elseif(!$kitchenRequest->is_approved)
                                                    <span class="label label-danger font-15 bold">مرفوض من قبل المالية</span>

                                                @elseif($kitchenRequest->is_approved)
                                                    <span class="label label-success font-15 bold">موافق عليه</span>
                                                @else
                                                    <span class="label label-warning font-15 bold">غير معرف</span>
                                                @endif
                                            </td>
                                            <td>{{$kitchenRequest->request_notes}}</td>
                                            <td>{{$kitchenRequest->user->name}}</td>
                                            <td>{{$kitchenRequest->created_at}}</td>
                                            <td>
                                                <a href="{{url('/kitcheninventory')}}/kitchen_requests/{{$kitchenRequest->id}}" target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-folder-open"></i>
                                                    </button>
                                                </a>
                                                @if($kitchenRequest->request_attachment)

                                                    <a href="{{url('/kitcheninventory')}}/kitchen_requests/{{$kitchenRequest->id}}/download" target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-download"></i>
                                                        </button>
                                                    </a>
                                                @endif
                                                @if(!$kitchenRequest->is_saved)
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/kitcheninventory')}}/kitchen_requests/{{$kitchenRequest->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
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


@section('addScripts')
    <script>
        $(document).ready(function(){

            $('input.txt_date_input').datetimepicker({
                format: 'YYYY-MM-DD'
            });

            $('a.btn_canthel_auth').click(function(e){
                e.preventDefault();
                var href = $(this).attr('href');
                swal({
                    title: "هل تريد حقا إلغاء التفويض ؟",
                    text: "سيتم تحويل حالة التفويض إلى لاغى",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "موافقة",
                    confirmButtonColor: "red",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        window.location.href=href;
                    }else{
                        return false;
                    }
                });
            });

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
