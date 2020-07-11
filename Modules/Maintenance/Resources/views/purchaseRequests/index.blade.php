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
                        <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.warehouse_requests')}}</h6>
                    </div>
                    <div class="pull-right">

                        <form class="form-inline" method="post" action="{{url('/maintenance')}}/purchase_requests">
                            @csrf
                            <button id="btn_create_new_request" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                                <span class="btn-text">{{__('maintenance::maintenance.new_request')}} </span>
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
                                            <th>{{__('maintenance::maintenance.request_number')}}</th>
                                            <th>{{__('maintenance::maintenance.request_date')}}</th>
                                            <th> {{__('maintenance::maintenance.request_status')}}</th>
                                            <th> {{__('maintenance::maintenance.notes')}}</th>
                                            <th> {{__('maintenance::maintenance.added_by')}}</th>
                                            <th> {{__('maintenance::maintenance.added_at')}} </th>
                                            <th>{{__('maintenance::maintenance.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($maintenanceRequests as $request)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td class="font-weight-bold">{{$request->request_number}}</td>
                                            <td>{{$request->request_date}}</td>
                                            <td>
                                                @if(!$request->is_saved)
                                                    <span class="label label-default font-15 bold">تحت الإنشاء {{__('maintenance::maintenance.under_creation')}}</span>

                                                @elseif($request->is_approved === null)
                                                    <span class="label label-primary font-15 bold">بإنتظار موافقة المالية  {{__('maintenance::maintenance.finance_agree')}}</span>

                                                @elseif(!$request->is_approved)
                                                    <span class="label label-danger font-15 bold"> {{__('maintenance::maintenance.finance_reject')}}</span>

                                                @elseif($request->is_approved)
                                                    <span class="label label-success font-15 bold"> {{__('maintenance::maintenance.accepted')}}</span>
                                                @else
                                                    <span class="label label-warning font-15 bold">{{__('maintenance::maintenance.unknown')}}</span>
                                                @endif
                                            </td>
                                            <td>{{$request->request_notes}}</td>
                                            <td>{{$request->user->name}}</td>
                                            <td>{{$request->created_at}}</td>
                                            <td>
                                                <a href="{{url('/maintenance')}}/purchase_requests/{{$request->id}}" target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-folder-open"></i>
                                                    </button>
                                                </a>
                                                @if($request->request_attachment)

                                                    <a href="{{url('/maintenance')}}/purchase_requests/{{$request->id}}/download" target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-download"></i>
                                                        </button>
                                                    </a>
                                                @endif
                                                @if(!$request->is_saved)
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/purchase_requests/{{$request->id}}">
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
