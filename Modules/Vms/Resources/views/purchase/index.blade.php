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
                        <h6 class="panel-title txt-dark">طلبات الشراء</h6>
                    </div>
                    <div class="pull-right">
                        <form class="form-inline" method="post" action="/vms/PurchaseRequests">
                            @csrf
                            <button id="btn_create_new_request" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                                <span class="btn-text">طلب شراء جديد</span>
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
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>رقم طلب الشراء</th>
                                            <th>تاريخ طلب الشراء</th>
                                            <th>حالة طلب الشراء</th>
                                            <th>الملاحظات</th>
                                            <th>أضيف بواسطة</th>
                                            <th>أضيف بتاريخ</th>
                                            <th>الخيارات</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($purchaseRequests as $purchaseRequest)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td class="font-weight-bold">{{$purchaseRequest->request_number}}</td>
                                            <td>{{$purchaseRequest->request_date}}</td>
                                            <td>
                                                @if(!$purchaseRequest->is_saved)
                                                    <span class="label label-default font-15 bold">تحت الإنشاء</span>
                                                @elseif($purchaseRequest->is_stores_approved === null)
                                                    <span class="label label-primary font-15 bold">بإنتظار موافقة المستودع</span>
                                                @elseif(!$purchaseRequest->is_stores_approved)
                                                    <span class="label label-danger font-15 bold">مرفوض من قبل المستودع</span>
                                                @elseif($purchaseRequest->is_purchases_approved === null)
                                                    <span class="label label-primary font-15 bold">بإنتظار موافقة المشتريات</span>
                                                @elseif(!$purchaseRequest->is_purchases_approved)
                                                    <span class="label label-danger font-15 bold">مرفوض من قبل المشتريات</span>
                                                @elseif($purchaseRequest->is_finance_approved === null)
                                                    <span class="label label-primary font-15 bold">بإنتظار موافقة المالية</span>
                                                @elseif(!$purchaseRequest->is_finance_approved)
                                                    <span class="label label-danger font-15 bold">مرفوض من قبل المالية</span>
                                                @elseif($purchaseRequest->is_cfo_approved === null)
                                                    <span class="label label-primary font-15 bold">بإنتظار موافقة المدير المالي</span>
                                                @elseif(!$purchaseRequest->is_cfo_approved)
                                                    <span class="label label-danger font-15 bold">مرفوض من قبل المدير المالي</span>
                                                @elseif($purchaseRequest->is_approved===null)
                                                    <span class="label label-default font-15 bold">بإنتظار موافقة الإدارة العليا</span>
                                                @elseif($purchaseRequest->is_approved)
                                                    <span class="label label-success font-15 bold">موافق عليه</span>
                                                @elseif(!$purchaseRequest->is_approved)
                                                    <span class="label label-danger font-15 bold">مرفوض</span>
                                                @else
                                                    <span class="label label-warning font-15 bold">غير معرف</span>
                                                @endif
                                            </td>
                                            <td>{{$purchaseRequest->request_notes}}</td>
                                            <td>{{$purchaseRequest->user->name}}</td>
                                            <td>{{$purchaseRequest->created_at}}</td>
                                            <td>
                                                <a href="/vms/PurchaseRequests/{{$purchaseRequest->id}}" target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-folder-open"></i>
                                                    </button>
                                                </a>
                                                @if($purchaseRequest->request_attachment)

                                                    <a href="/vms/PurchaseRequests/{{$purchaseRequest->id}}/download" target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-download"></i>
                                                        </button>
                                                    </a>
                                                @endif
                                                @if(!$purchaseRequest->is_saved)
                                                <form class="inline-block frm_del_vClassification" method="post" action="/vms/PurchaseRequests/{{$purchaseRequest->id}}">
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
