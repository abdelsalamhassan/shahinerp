@extends('layouts.main')

@section('addStyles')
<style>
    button#createPR span i{
        color: #ffffff;
    }
    button#createPR:hover > span i{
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

                            <button id="btn_create_new_request" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                                <span class="btn-text">{{__('maintenance::maintenance.new_request')}} </span>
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
                                <table id="datable_1" class="table table-condensed responsive table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>{{__('maintenance::maintenance.request_number')}}</th>
                                            <th>{{__('maintenance::maintenance.request_date')}}</th>
                                            <th> {{__('maintenance::maintenance.request_status')}}</th>
                                            <th> {{__('maintenance::maintenance.urgent')}}</th>
                                            <th> {{__('maintenance::maintenance.added_by')}}</th>
                                            <th> {{__('maintenance::maintenance.notes')}}</th>

                                            
                                            <th>{{__('maintenance::maintenance.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($purhacseRequests as $request)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td class="font-weight-bold">{{$request->request_number}}</td>
                                            <td>{{$request->request_date}}</td>
                                            <td>
                                                @if(!$request->is_saved)
                                                    <span class="label label-default font-15 bold">{{__('vms::vehicle.under_construction')}}</span>
                                                @elseif($request->is_closed)
                                                    <span class="label label-danger font-15 bold">{{__('maintenance::maintenance.closedPR')}}</span>
                                                @elseif($request->is_stores_approved === null)
                                                    <span class="label label-primary font-15 bold">{{__('vms::vehicle.pending_store_approval')}}</span>
                                                @elseif(!$request->is_stores_approved)
                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.canceled_from_store')}}</span>
                                                @elseif($request->is_purchases_approved === null)
                                                    <span class="label label-primary font-15 bold">{{__('vms::vehicle.pending_sales_approval')}}</span>
                                                @elseif(!$request->is_purchases_approved)
                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.canceled_from_sales')}}</span>
                                                @elseif($request->is_purchases_approved)
                                                    <span class="label label-success font-15 bold">{{__('maintenance::maintenance.approved')}}</span>
                                                {{-- @elseif($request->is_finance_approved === null)
                                                    <span class="label label-primary font-15 bold">{{__('vms::vehicle.pending_finance_approval')}}</span>
                                                @elseif(!$request->is_finance_approved)
                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.canceled_from_finance')}}</span>
                                                @elseif($request->is_cfo_approved === null)
                                                    <span class="label label-primary font-15 bold">{{__('vms::vehicle.pending_cfo_finance_approval')}}</span>
                                                @elseif(!$request->is_cfo_approved)
                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.canceled_from_cfo_finance')}}</span>
                                                @elseif($request->is_approved===null)
                                                    <span class="label label-default font-15 bold">{{__('vms::vehicle.pending_ceo_approval')}}</span>
                                                @elseif($request->is_approved)
                                                    <span class="label label-success font-15 bold">{{__('vms::vehicle.ceo_approved')}}</span>
                                                @elseif(!$request->is_approved)
                                                    <span class="label label-danger font-15 bold">{{__('vms::vehicle.canceled_from_ceo')}}</span> --}}
                                                @else
                                                    <span class="label label-info font-15 bold">{{__('vms::vehicle.not_defined')}}</span>
                                                @endif
                                            </td>
                                            <td>@if($request->urgent)<span class="label label-danger font-15 bold">{{__('maintenance::maintenance.urgent')}}</span>@else<span class="label label-info font-15 bold">{{__('maintenance::maintenance.normal')}}</span>@endif</td>
                                            <td>{{$request->user->name}}</td>
                                            <td>{{$request->request_notes}}</td>

                                            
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


     <!-- PR Type Modal -->
    <div id="PRCreate" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('maintenance::maintenance.PR_condition')}}</h5>
                </div>
                <div class="modal-body">
                    <form id="prType" method="post" action="{{url('/maintenance')}}/purchase_requests">
                        @csrf
                        <div class="col-md-3"></div>   
                        <div class="form-group col-md-6 pull-left" style="direction:rtl !important; ">
                            <label for="urgent">{{__('maintenance::maintenance.urgent')}} </label>
                            <input name="urgent" id="urgent" value="1" type="checkbox"  class="js-switch js-switch-1" data-size="large" data-color="#d2252b"/>
                            <label for="urgent"> {{__('maintenance::maintenance.normal')}}  </label>
                        </div>
                         
                       
                        <div class="col-md-3"></div>
                        
                    </form>
                    <div class="clearfix"></div>
                </div>
                <div class="modal-footer">
                     <button type="submit" form="prType" class="btn btn-primary btn-lable-wrap left-label btn-icon-anim">
                                <span class="btn-text">{{__('maintenance::maintenance.save')}} </span>
                                <span class="btn-label">
                                    <i class="fa fa-plus"></i>
                                </span>
                    </button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /PR Type Modal -->


    


@endsection


@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $('.js-switch-1').each(function() {
                new Switchery($(this)[0], $(this).data());
            });

            $('#btn_create_new_request').click(function () {
                $('div#PRCreate').modal();
            });

            $('button.frm_del_vClassification_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: "{{__('maintenance::maintenance.delete_element')}} ",
                    text: " {{__('maintenance::maintenance.remove_element')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: " {{__('maintenance::maintenance.remove')}} ",
                    confirmButtonColor: "red",
                    cancelButtonText: "{{__('maintenance::maintenance.close')}}",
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
