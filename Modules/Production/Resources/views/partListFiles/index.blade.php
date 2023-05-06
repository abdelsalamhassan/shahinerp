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
                                    <form action="{{url('/production')}}/partList" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left">{{__('Job Number')}}</label>
                                                    <select name="job_id" id="job_id" class="optional" required>
                                                        <option value=""></option>
                                                        @forelse($jobs as $job)
                                                            <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left">{{__('Zone Name')}}</label>
                                                    <select name="zone_id" id="zone_id" class="optional" required>
                                                        <option value=""></option>
                                                    </select>
                                                </div>
                                                <div class="form-group  col-md-2">
                                                    <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
                                                    <select name="building_id" id="building_id" class="optional" required>
                                                        <option value=""></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label for="part_list_file" class="control-label mb-10">Part List File :</label>
                                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                        <div class="form-control" data-trigger="fileinput">
                                                            <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                            <span class="fileinput-filename"></span>
                                                        </div>
                                                        <span class="input-group-addon fileupload btn btn-default btn-anim btn-file">
                                                        <i class="fa fa-upload"></i>
                                                        <span class="fileinput-new btn-text">Select File</span>
                                                        <span class="fileinput-exists btn-text">Change File</span>
                                                        <input type="file" name="part_list_file" id="part_list_file" class="upload">
                                                    </span>
                                                        <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                                                            <i class="fa fa-trash"></i>
                                                            <span class="btn-text">Remove File</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label class="control-label mb-10 text-left">Notes</label>

                                                    <textarea name="part_list_file_notes" id="part_list_file_notes" class="form-control" rows="3" style="resize: none;"></textarea>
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
                                            <th>{{__('Job No.')}}</th>
                                            <th>{{__('Zone')}}</th>
                                            <th>{{__('Building')}}</th>
                                            <th>{{__('Import Status')}}</th>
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
                                            <td style="direction: ltr;">{{ $file->building->zone->job->contract->Name }}</td>
                                            <td>{{ $file->building->zone->name }}</td>
                                            <td>{{ $file->building->name }}</td>
                                            <td>
                                                @if($file->is_imported)
                                                    <i class="fa fa-lg  fa-check-circle text-success"></i>
                                                @else
                                                    <i class="fa fa-lg fa-times-circle text-danger"></i>
                                                @endif
                                            </td>
                                            <td>{{$file->notes}}</td>
                                            <td>{{$file->user->name}}</td>
                                            <td style="direction: ltr;">{{$file->created_at}}</td>
                                            <td>
                                                @if(!$file->is_imported)
                                                <form action="{{route('teklaFile.delete',$file->id)}}" class="inline-block frm_del_vClassification" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                                @endif

                                                <a href="{{route('teklaFiles.download',$file->id)}}" class="btn btn-primary btn-icon-anim btn-square btn-xsm" >
                                                    <i class="fa fa-download"></i>
                                                </a>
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
    <script>
        $('#job_id').change(function() {
            var job_id = $(this).val();
            $("#zone_id").empty().append("<option><option/>");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('zones.byJob')}}",
                dataType: 'json',
                type: 'POST',
                data: {
                    id: job_id,
                },
                beforeSend: function() {
                    blockElement($('body'));
                },
                success: function(res) {
                    $.each(res, function(key, value) {
                        $('#zone_id').append($("<option/>", {
                            value: value.id,
                            text: value.name,
                        }));
                    });
                },
                error: function() {
                    showError('error','Unexpected error occurred');
                },
                complete:function(){
                    $('body').unblock();
                }
            });
        });
        $('#zone_id').change(function() {
            var zone_id = $(this).val();
            $("#building_id").empty().append("<option><option/>");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('buildings.byZone')}}",
                dataType: 'json',
                type: 'POST',
                data: {
                    id: zone_id,
                },
                beforeSend: function() {
                    blockElement($('body'));
                },
                success: function(res) {
                    $.each(res, function(key, value) {
                        $('#building_id').append($("<option/>", {
                            value: value.id,
                            text: value.name,
                        }));
                    });
                },
                error: function() {
                    showError('error','Unexpected error occurred');
                },
                complete:function(){
                    $('body').unblock();
                }
            });
        });
    </script>
@endsection
