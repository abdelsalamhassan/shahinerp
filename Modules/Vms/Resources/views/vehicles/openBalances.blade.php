@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
    <style>
        select.select2optionalAll option{
            direction: ltr !important;
        }
    </style>
@endsection

@section('pageContent')

    @if(Auth::user()->id != 5)
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div id="add_vehicle_panel" class="panel panel-default card-view border-panel">
                {{--<div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title">{{__('vms::vehicle.add_new_vehicle')}}</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>--}}
                <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">
                        <div id="add_vehicle_form_tab" class="tab-pane fade active in" role="tabpanel">
                            <div class="form-wrap">
                                <form action="{{url('/vms')}}/OpenBalances" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group col-md-4">
                                                <label for="attachment_notes" class="control-label mb-10">المرفق:</label>
                                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                    <div class="form-control" data-trigger="fileinput">
                                                        <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                        <span class="fileinput-filename"></span>
                                                    </div>
                                                    <span class="input-group-addon fileupload btn btn-default btn-anim btn-file">
                                                        <i class="fa fa-upload"></i>
                                                        <span class="fileinput-new btn-text">إختر المرفق</span>
                                                        <span class="fileinput-exists btn-text">تغيير</span>
                                                        <input type="file" name="workshop_audit_file" id="workshop_audit_file" class="upload">
                                                    </span>
                                                    <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                                                        <i class="fa fa-trash"></i>
                                                        <span class="btn-text"> حذف</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-2">
                                                <div class="form-actions">
                                                    <div class="form-group mt-30 mr-30">
                                                        <button type="submit" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('إستيراد')}}</span>&nbsp;<i class="fa fa-file-excel-o"></i> </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
    @endif

@endsection

@section('addCustomScripts')
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>
@endsection
