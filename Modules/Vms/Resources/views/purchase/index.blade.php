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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.purchace_requests')}}</h6>
                    </div>
                    <div class="pull-right">
                        <button id="btn_create_new_request" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                            <span class="btn-text">{{__('vms::vehicle.new_purchace_request')}}</span>
                            <span class="btn-label">
                                <i class="fa fa-plus"></i>
                            </span>
                        </button>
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
                                            <th>{{__('vms::vehicle.purchace_request_no')}}</th>
                                            <th>{{__('vms::vehicle.purchace_requset_date')}}</th>
                                            <th>{{__('vms::vehicle.purchace_request_statue')}}</th>
                                            <th>{{__('vms::vehicle.notes')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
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
                                                    <span class="label label-default font-15 bold">{{__('vms::vehicle.under_construction')}}</span>
                                                @elseif($purchaseRequest->is_stores_approved === null)
                                                    <span class="label label-primary font-15 bold">{{__('vms::vehicle.pending_store_approval')}}</span>
                                                @elseif(!$purchaseRequest->is_stores_approved)
                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.canceled_from_store')}}</span>
                                                @elseif($purchaseRequest->is_purchases_approved === null)
                                                    <span class="label label-primary font-15 bold">{{__('vms::vehicle.pending_sales_approval')}}</span>
                                                @elseif(!$purchaseRequest->is_purchases_approved)
                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.canceled_from_sales')}}</span>
                                                @elseif($purchaseRequest->is_finance_approved === null)
                                                    <span class="label label-primary font-15 bold">{{__('vms::vehicle.pending_finance_approval')}}</span>
                                                @elseif(!$purchaseRequest->is_finance_approved)
                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.canceled_from_finance')}}</span>
                                                @elseif($purchaseRequest->is_cfo_approved === null)
                                                    <span class="label label-primary font-15 bold">{{__('vms::vehicle.pending_cfo_finance_approval')}}</span>
                                                @elseif(!$purchaseRequest->is_cfo_approved)
                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.canceled_from_cfo_finance')}}</span>
                                                @elseif($purchaseRequest->is_approved===null)
                                                    <span class="label label-default font-15 bold">{{__('vms::vehicle.pending_ceo_approval')}}</span>
                                                @elseif($purchaseRequest->is_approved)
                                                    <span class="label label-success font-15 bold">{{__('vms::vehicle.ceo_approved')}}</span>
                                                @elseif(!$purchaseRequest->is_approved)
                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.canceled_from_ceo')}}</span>
                                                @else
                                                    <span class="label label-warning font-15 bold">{{__('vms::vehicle.not_defined')}}</span>
                                                @endif
                                            </td>
                                            <td>{{$purchaseRequest->request_notes}}</td>
                                            <td>{{$purchaseRequest->user->name}}</td>
                                            <td>{{$purchaseRequest->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/PurchaseRequests/{{$purchaseRequest->id}}" target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-folder-open"></i>
                                                    </button>
                                                </a>
                                                @if($purchaseRequest->request_attachment)

                                                    <a href="{{url('/vms')}}/PurchaseRequests/{{$purchaseRequest->id}}/download" target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-download"></i>
                                                        </button>
                                                    </a>
                                                @endif
                                                @if(!$purchaseRequest->is_saved)
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/PurchaseRequests/{{$purchaseRequest->id}}">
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

    <!-- Issue Free Material Modal -->
    <div id="modal_purchase" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.purchace_requset_date')}}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">

                        <form class="form-inline" method="post" action="{{url('/vms')}}/PurchaseRequests">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchace_requset_date')}}</label>
                                    <div class="input-group date">
                                        <input name="request_date" id="request_date" type="text" class="form-control txt_date_input" required>
                                        <span class="input-group-addon">
                                            <span class="fa fa-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>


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
                    title: '{{__('vms::vehicle.delete_permission_query')}}',
                    text: '{{__('vms::vehicle.delete_permission')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.save')}}',
                    confirmButtonColor: "red",
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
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
                    title: '{{__('vms::vehicle.delete_query')}}',
                    text: '{{__('vms::vehicle.delete_body')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });

            $('button#btn_create_new_request').click(function(){
                $('div#modal_purchase').modal();
            });
        });
    </script>
@endsection
