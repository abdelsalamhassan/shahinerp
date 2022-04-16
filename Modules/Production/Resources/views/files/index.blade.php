@extends('layouts.main')

@section('addStyles')

@endsection

@section('pageContent')

    @if(true)
        <!-- Form Row -->
        <div class="row">
            <div class="col-md-12">
                <div id="add_tekla_file_panel" class="panel panel-default card-view border-panel">
                    <div  id="collapse_1" class="panel-wrapper collapse in">
                        <div  class="panel-body">
                            <div id="add_vehicle_form_tab" class="tab-pane fade active in" role="tabpanel">
                                <div class="form-wrap">
                                    <form action="{{url('/production')}}/teklaFiles" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group col-md-4">
                                                    <label for="tekla_file" class="control-label mb-10">Tekla File :</label>
                                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                        <div class="form-control" data-trigger="fileinput">
                                                            <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                            <span class="fileinput-filename"></span>
                                                        </div>
                                                        <span class="input-group-addon fileupload btn btn-default btn-anim btn-file">
                                                        <i class="fa fa-upload"></i>
                                                        <span class="fileinput-new btn-text">Select File</span>
                                                        <span class="fileinput-exists btn-text">Change File</span>
                                                        <input type="file" name="tekla_file" id="tekla_file" class="upload">
                                                    </span>
                                                        <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                                                            <i class="fa fa-trash"></i>
                                                            <span class="btn-text">Remove File</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-4">
                                                    <label class="control-label mb-10 text-left">Notes</label>

                                                    <textarea name="tekla_file_notes" id="tekla_file_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-2">
                                                    <div class="form-actions">
                                                        <div class="form-group mt-30 mr-30">
                                                            <button type="submit" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Upload Data File')}}</span>&nbsp;<i class="fa fa-upload"></i> </button>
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

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">الملفات الموردة</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{__('File Name')}}</th>
                                        <th>{{__('File Status')}}</th>
                                        <th>{{__('Processing Status')}}</th>
                                        <th>{{__('Notes')}}</th>
                                        <th>{{__('Created By')}}</th>
                                        <th>{{__('Create Time')}}</th>
                                        <th>{{__('Options')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($dataFiles as $file)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{ $file->original_file_name }}</td>
                                            <td>
                                                @if($file->is_file_good)
                                                    <i class="fa fa-lg  fa-check-circle text-success"></i>
                                                @else
                                                    <i class="fa fa-lg  fa-times-circle text-danger"></i>
                                                @endif
                                            </td>
                                            <td>
                                                @if($file->is_processed)
                                                    <i class="fa fa-lg  fa-check-circle text-success"></i>
                                                @else
                                                    <i class="fa fa-lg fa-times-circle text-danger"></i>
                                                @endif
                                            </td>
                                            <td>{{$file->notes}}</td>
                                            <td>{{$file->user->name}}</td>
                                            <td>{{$file->created_at}}</td>
                                            <td>
<!--                                                <a href="{{url('/vms')}}/DownloadVehiclesDataFile/{{$file->id}}" target="_blank">
                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-download"></i>
                                                    </button>
                                                </a>-->
                                                @if(!$file->is_processed)
                                                    <a href="{{url('/vms')}}/ProcessVehiclesDataFile/{{$file->id}}">
                                                        <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-file-text"></i>
                                                        </button>
                                                    </a>
                                                    <form action="{{route('teklaFile.delete',$file->id)}}" class="inline-block frm_del_vClassification" method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-icon-anim btn-square btn-xsm">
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

@section('addCustomScripts')
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>
@endsection
