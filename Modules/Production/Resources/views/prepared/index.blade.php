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
                                    <form action="{{route('preparation.store')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Job Number')}}</label>
                                                    <select name="job_id" id="job_id" class="optional" required>
                                                        <option value=""></option>
                                                        @forelse($jobs as $job)
                                                            <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Profile')}}</label>
                                                    <select name="profile_size_id" id="profile_size_id" class="optional" required>
                                                        <option value=""></option>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Length')}}</label>
                                                    <select name="length_id" id="length_id" class="optional" required>
                                                        <option value=""></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Grade')}}</label>
                                                    <select name="grade_id" id="grade_id" class="optional" required>
                                                        <option value=""></option>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label for="part_list_file" class="control-label mb-10">Quantity</label>
                                                    <input  class="form-control" type="number" name="quantity" id="quantity" min="1">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-2">
                                                    <div class="form-actions">
                                                        <div class="form-group mt-30 mr-30">
                                                            <button type="submit" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Add Material')}}</span>&nbsp;<i class="fa fa-plus"></i> </button>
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
                        <h6 class="panel-title txt-dark">Prepared Materials</h6>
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
                                            <th>{{__('Job No.')}}</th>
                                            <th>{{__('Profile')}}</th>
                                            <th>{{__('Length')}}</th>
                                            <th>{{__('Grade')}}</th>
                                            <th>{{__('Quantity')}}</th>
                                            <th>{{__('Remaining')}}</th>
                                            <th>{{__('Created By')}}</th>
                                            <th>{{__('Create Time')}}</th>
                                            <th>{{__('Options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($prepared as $item)
                                        <tr>
                                            <td>{{$loop->index+1}}</td>
                                            <td style="direction: ltr !important;">{{$item->job->contract->Name}}</td>
                                            <td>{{$item->profileSize->name}}</td>
                                            <td>{{$item->length->value}}</td>
                                            <td>{{$item->grade->name}}</td>
                                            <td>{{$item->quantity}}</td>
                                            <td>{{$item->remaining}}</td>
                                            <td>{{$item->user->name}}</td>
                                            <td>{{$item->created_at}}</td>
                                            <td>--</td>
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
            $("#profile_size_id").empty().append("<option><option/>");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('getProjProf')}}",
                dataType: 'json',
                type: 'get',
                data: {
                    id: job_id,
                },
                beforeSend: function() {
                    blockElement($('body'));
                },
                success: function(res) {
                    $.each(res.profiles, function(key, value) {
                        $('#profile_size_id').append($("<option/>", {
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
        $('#profile_size_id').change(function() {
            var prof = $(this).val();
            var job = $('#job_id').val();
            $("#length_id").empty().append("<option><option/>");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('getProjProfLength')}}",
                dataType: 'json',
                type: 'get',
                data: {
                    job,
                    prof
                },
                beforeSend: function() {
                    blockElement($('body'));
                },
                success: function(res) {
                    $.each(res.lengths, function(key, value) {
                        $('#length_id').append($("<option/>", {
                            value: value.id,
                            text: value.value,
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
        $('#length_id').change(function() {
            var length  = $(this).val();
            var prof    = $('#profile_size_id').val();
            var job     = $('#job_id').val();
            $("#grade_id").empty().append("<option><option/>");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('getProjProfLengthGrade')}}",
                dataType: 'json',
                type: 'get',
                data: {
                    job,
                    prof,
                    length
                },
                beforeSend: function() {
                    blockElement($('body'));
                },
                success: function(res) {
                    $.each(res.grades, function(key, value) {
                        $('#grade_id').append($("<option/>", {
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
