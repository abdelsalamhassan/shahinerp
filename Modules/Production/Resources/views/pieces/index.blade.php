@extends('layouts.main')

@section('addStyles')

@endsection

@section('pageContent')

    @if(true)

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

                            <div class="form-wrap">
                                <form action="{{url('/production')}}/teklaFiles" method="post" enctype="multipart/form-data">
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
                                            <div class="form-group  col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('Status')}}</label>
                                                <select name="status_id" id="status_id" class="select2" required>
                                                    <option value="">All</option>
                                                    @forelse($statuses as $status)
                                                        <option value="{{$status->id}}">{{$status->name}}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <div class="form-actions">
                                                    <div class="form-group mt-30 mr-30">
                                                        <button id="get_pieces_btn" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Find Data')}}</span>&nbsp;<i class="fa fa-search"></i> </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <hr />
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
                                            <th>{{__('Processing Status')}}</th>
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
                                                <td>{{ $file->building->zone->job->contract->Name }}</td>
                                                <td>{{ $file->building->zone->name }}</td>
                                                <td>{{ $file->building->name }}</td>
                                                <td>
                                                    @if($file->is_processed)
                                                        <i class="fa fa-lg  fa-check-circle text-success"></i>
                                                    @else
                                                        <i class="fa fa-lg fa-times-circle text-danger"></i>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($file->is_imported)
                                                        <i class="fa fa-lg  fa-check-circle text-success"></i>
                                                    @else
                                                        <i class="fa fa-lg fa-times-circle text-danger"></i>
                                                    @endif
                                                </td>
                                                <td>{{$file->notes}}</td>
                                                <td>{{$file->user->name}}</td>
                                                <td>{{$file->created_at}}</td>
                                                <td>
                                                    @if(!$file->is_processed)
                                                        <form action="{{route('teklaFile.process',$file->id)}}" class="inline-block" method="post">
                                                            @csrf
                                                            @method('POST')
                                                            <button type="submit" class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                                <i class="fa fa-refresh fa-spin"></i>
                                                            </button>
                                                        </form>
                                                        <form action="{{route('teklaFile.delete',$file->id)}}" class="inline-block frm_del_vClassification" method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-icon-anim btn-square btn-xsm">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @elseif(!$file->is_imported)
                                                        <a href="{{route('teklaFile.show',$file->id)}}" target="_blank">
                                                            <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                                <i class="fa fa-file-text"></i>
                                                            </button>
                                                        </a>
                                                    @else
                                                        --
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
    @endif
@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function (){
            // $(document).on('change', '#job_id', function() {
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
                    success: function(res) {
                        $.each(res, function(key, value) {
                            $('#zone_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                    },
                    error: function() {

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
                    success: function(res) {
                        $.each(res, function(key, value) {
                            $('#building_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                    },
                    error: function() {

                    }
                });
            });
            $('#get_pieces_btn').click(function() {
                var building_id = $("#building_id").val();
                var status_id = $("#status_id").val();
                // $("#building_id").empty().append("<option><option/>");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('pieces.get')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        building: building_id,
                        status: status_id,
                    },
                    success: function(res) {
                    },
                    error: function() {

                    }
                });
            });
        });
    </script>
@endsection
