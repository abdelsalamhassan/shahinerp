@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('pageContent')
    @if(!$maintenancePurchaseRequest->is_saved)
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark"> {{__('maintenance::maintenance.add_purchase_item')}}</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1"
                           aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div id="collapse_1" class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="pills-struct" id="Tab">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                                <li @if(!old('service_description')) class="active" @endif role="presentation"><a
                                            aria-expanded="true" data-toggle="tab" role="tab"
                                            id="tab_add_request_item_lnk"
                                            href="#tab_add_request_item">{{__('maintenance::maintenance.add_items')}} </a>
                                </li>
                                <li role="presentation" @if(old('service_description')) class="active" @endif><a
                                            data-toggle="tab" id="tab_add_request_service" role="tab"
                                            href="#tab_add_service"
                                            aria-expanded="false">{{__('vms::vehicle.add_services')}}</a></li>

                            </ul>
                            <div class="tab-content">

                                @include('maintenance::purchaseRequests.item')

                                @include('maintenance::purchaseRequests.service')

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
    @endif

   @include('maintenance::purchaseRequests.table')


    <!-- Vehicle Attachments Modal -->
    <div id="purchase_attachment_modal" class="modal fade"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title"> {{__('maintenance::maintenance.attachment')}}</h5>
                </div>
                <div class="modal-body">
                    <form id="frm_add_vehicle_attachment" method="post" action="{{url('/maintenance')}}/purchase_requests/{{$maintenancePurchaseRequest->id}}/upload" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="attachment_notes" class="control-label mb-10">المرفق:</label>
                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('maintenance::maintenance.choose')}}</span> <span class="fileinput-exists btn-text">تغيير</span>
                                <input type="file" name="request_attachment" id="request_attachment" class="upload" required>
                            </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> {{__('maintenance::maintenance.remove')}}</span></a>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-icon-anim">{{__('maintenance::maintenance.add')}}</button>
                        </div>
                    </form>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('maintenance::maintenance.close')}}</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('addCustomScripts')
    {{----------------------  delete department ------------------------------------}}

   @include('maintenance::purchaseRequests.script')

@endsection

