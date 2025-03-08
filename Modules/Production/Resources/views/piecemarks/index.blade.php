@extends('layouts.main')
@section('addStyles')
    <!-- Bootstrap Dropzone CSS-->
    <link href="{{ asset('vendors/bower_components/dropzone/dist/dropzone.css') }}" rel="stylesheet" type="text/css">
@endsection

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">

                <div class="panel-heading">
                    <div class="pull-right">
                        <a href="javascript:void(0)" class="btn btn-primary fa fa-plus" id="addPieceMark" data-toggle="collapse"   aria-expanded="true">
                            {{__('production::production.add_new_pieceMark')}}</a>
                        <a href="javascript:void(0)" class="btn btn-primary fa fa-plus" id="addPieceMarkDrawing" data-toggle="collapse"   aria-expanded="true">
                            {{__('Piece Mark Drawing')}}</a>
                    </div>
                    <div class="pull-left"  >
                        <label class="panel-title txt-dark">{{__('production::production.all_pieceMarks')}}</label>
                    </div>

                    <div class="clearfix"></div>

                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="form-wrap">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('ScsJob Number')}}</label>
                                            <select name="filter_job_id" id="filter_job_id" class="optional" required>
                                                <option value=""></option>
                                                @forelse($jobs as $job)
                                                    <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('Zone Name')}}</label>
                                            <select name="filter_zone_id" id="filter_zone_id" class="optional" required>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
                                            <select name="filter_building_id" id="filter_building_id" class="optional" required>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('Mark Name')}}</label>
                                            <select name="filter_mark_id" id="filter_mark_id" class="optional" required>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <div class="form-actions">
                                                <div class="form-group mt-30 mr-30">
                                                    <button id="filter_marks_btn" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Find Data')}}</span>&nbsp;<i class="fa fa-search"></i> </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tbl_pieceMark" class="table table-condensed table-hover table-bordered data-table display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>id</th>
                                        <th>{{__('production::production.mark_name')}}</th>
                                        <th>{{__('revision')}}</th>
                                        <th>{{__('production::production.job')}}</th>
                                        <th>{{__('production::production.zone')}}</th>
                                        <th>{{__('production::production.building')}}</th>
                                        <th>{{__('production::production.profile_name')}}</th>
                                        <th>{{__('production::production.profile_size')}}</th>
                                        <th>{{__('production::production.length')}}</th>
                                        <th>{{__('production::production.count')}}</th>
                                        <th>{{__('production::production.area')}}</th>
                                        <th>{{__('production::production.weight')}}</th>
                                        <th>{{__('production::production.painting')}}</th>
                                        <th>{{__('production::production.galvanization')}}</th>
                                        <th>{{__('production::production.fit-Up')}}</th>
                                        <th>{{__('production::production.created_by')}}</th>
                                        <th>{{__('production::production.created_at')}}</th>
                                        <th>{{__('production::production.options')}}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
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
         {{--        Add New Piece Mark   --}}
    <div class="modal fade" id="pieceMarkModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog">
            <div class="modal-content modal-lg">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title" id="modalHeading"></h5>
                </div>
                      <!-- Form Row -->
                <div class="row" style="margin: auto;">
                    <div class="col-md-12">
                        <div class="panel panel-default card-view border-panel">
                            <div class="refresh-container">
                                <div class="la-anim-1"></div>
                            </div>
                            <div>
                                <div class="panel-body">

                                    <div class="form-wrap">
                                        <div class="form-body">
                                            <form id="pieceMarkForm"  method="post" role="form">
                                                @csrf
                                                <div class="row">
                                                    <input type="hidden" name="pieceMark_id" id="pieceMark_id" class="form-control">

                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('ScsJob Number')}}</label>
                                                        <select name="job_id" id="job_id" class="optional" required>
                                                            <option value=""></option>
                                                            @forelse($jobs as $job)
                                                                <option value="{{$job->id}}" @if($job->id == old('job_id')) selected @endif>{{ $job->contract->Name }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('Zone Name')}}
                                                            <!--                                                <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Zone" id="add_zone_btn"></i>-->
                                                        </label>
                                                        <select name="zone_id" id="zone_id" class="optional" required>
                                                            <option value=""></option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group  col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.building_name')}}</label>
                                                        <select name="building_id" id="building_id" class="optional" required>
                                                            <option value=""></option>
                                                        </select>
                                                    </div>

                                                    <div class="form-group  col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.profile_name')}}</label>
                                                        <select name="profile_name_id" id="profile_name_id" class="optional" required>
                                                            <option value=""></option>
                                                            @forelse($profileNames as $profile)
                                                                <option value="{{$profile->id}}" >
                                                                    {{ $profile->name }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>

                                                    <div class="form-group  col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.profile_size')}}</label>
                                                        <select name="profile_size_id" id="profile_size_id" class="optional" required>
                                                            <option value=""></option>
                                                            @forelse($profileSizes as $size)
                                                                <option value="{{$size->id}}">
                                                                    {{ $size->name }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>

                                                    <div class="form-group  col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.length (mm/Piece)')}}</label>
                                                        <select name="length_id" id="length_id" class="optional" required>
                                                            <option value=""></option>
                                                            @forelse($lengths as $length)
                                                                <option value="{{$length->id}}">
                                                                    {{ $length->value }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.mark_name')}}</label>
                                                        <input  name="name" type="text" id="name" class="form-control input-sm" value="{{ old('name') }}" required>
                                                    </div>

                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.area (M2/Piece)')}}</label>
                                                        <input id="area" name="area" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ old('area')}}" required>
                                                    </div>

                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.weight (KG/Piece)')}}</label>
                                                        <input id="weight" name="weight" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ old('weight') }}" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('Revision Number')}}</label>
                                                        <input name="revision_num" id="revision_num" type="number" min="0"  step="1" class="form-control input-sm" value="{{ old('revision')?:0}}" required>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('Piece Quantity')}}</label>
                                                        <input name="piece_quantity" id="piece_quantity" type="number" min="0"  step="1" class="form-control input-sm" value="{{ old('piece_quantity')?:'0'}}" >
                                                    </div>
                                                </div>

                                                <div class="row" style="margin-left: 2px;">
                                                    <div class="form-group  mt-30 mr-30">
                                                        <label class="control-label text-right block pull-left" style="margin-right: 35px;">
                                                            <ul>
                                                                <li class="list-group-item node-permissions_treeview">
                                                                    <input name="is_painted" type="checkbox" id="is_painted" value="1">
                                                                    {{ __('production::production.need_painting') }}
                                                                </li>
                                                            </ul>
                                                        </label>
                                                    </div>

                                                    <div class="form-group  mt-30 mr-30 ">
                                                        <label class="control-label text-right block pull-left" style="margin-right: 35px;">
                                                            <ul>
                                                                <li class="list-group-item node-permissions_treeview">
                                                                    <input name="is_galvanized" type="checkbox" id="is_galvanized" value="1">
                                                                    {{ __('production::production.need_galvanization') }}
                                                                </li>
                                                            </ul>
                                                        </label>
                                                    </div>
                                                    <div class="form-group  mt-25 mr-30" >
                                                        <label class="control-label text-right block pull-left" style="margin-right: 20px;">
                                                            <ul>
                                                                <li class="list-group-item node-permissions_treeview">
                                                                    <input name="is_fitup" type="checkbox" id="is_fitup" value="1">
                                                                    {{ __('production::production.need_fit-Up') }}
                                                                </li>
                                                            </ul>
                                                        </label>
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
                <div class="modal-footer">
                    <button type="submit" form="pieceMarkForm" id="saveBtn" style="height: 40px; width: 120px;" class="btn btn-primary fa fa-plus"></button>
                    <button type="button" class="btn btn-default" style="height: 40px; width: 90px;" data-dismiss="modal">{{__('production::production.close')}}</button>
                </div>
            </div>
        </div>
    </div>

         {{--        Add New Piece Mark Drawing   --}}
    <div class="modal fade" id="pieceMarkDrawingModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog">
            <div class="modal-content modal-lg">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title" id="DrawingModalHeading"></h5>
                </div>
                      <!-- Form Row -->
                <div class="row" style="margin: auto;">
                    <div class="col-md-12">
                        <div class="panel panel-default card-view border-panel">
                            <div class="refresh-container">
                                <div class="la-anim-1"></div>
                            </div>
                            <div>
                                <div class="panel-body">
                                    <div class="form-wrap">
                                        <div class="form-body">
                                            <form action="{{ route('pieceMark.storeDrawing') }}" id="pieceMarkDrawingForm"   role="form" class="dropzone" >
                                                @csrf
                                                <div class="row">
                                                    <input type="hidden" name="pieceMarkDrawing_id" id="pieceMarkDrawing_id" class="form-control">
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('ScsJob Number')}}</label>
                                                        <select name="drawing_job_id" id="drawing_job_id" class="optional" required>
                                                            <option value=""></option>
                                                            @forelse($jobs as $job)
                                                                <option value="{{$job->id}}" @if($job->id == old('job_id')) selected @endif>{{ $job->contract->Name }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('Zone Name')}}
                                                        </label>
                                                        <select name="drawing_zone_id" id="drawing_zone_id" class="optional" required>
                                                            <option value=""></option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group  col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.building_name')}}</label>
                                                        <select name="drawing_building_id" id="drawing_building_id" class="optional" required>
                                                            <option value=""></option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <label class="control-label mb-10 text-left">{{__('Upload')}}</label>
                                                <div class="row">

                                                    <div class="fallback form-group col-md-8">

                                                        <input name="file" type="file" multiple/>
                                                    </div>
                                                </div>

                                            </form>
                                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" form="pieceMarkDrawingForm" id="saveBtn" style="height: 40px; width: 120px;" class="btn btn-primary fa fa-plus">Upload</button>
                    <button type="button" class="btn btn-default" style="height: 40px; width: 90px;" data-dismiss="modal">{{__('production::production.close')}}</button>
                </div>
            </div>
        </div>
    </div>
    </div>

{{--         Add New Mark Part     --}}
    <div class="modal fade" id="markPartModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title" id="modalPartHeading"></h5>
                </div>
                <div class="row" style="margin: auto;">
                    <div class="col-md-12">
                        <div class="panel panel-default card-view border-panel">
                            <div class="refresh-container">
                                <div class="la-anim-1"></div>
                            </div>
                            <div>
                                <div class="panel-body">
                                    <div class="form-wrap">
                                        <div class="form-body">
                                            <form id="markPartForm"  method="post" role="form">
                                                @csrf
                                                <input type="hidden" name="part_mark_id" id="part_mark_id" value="" />
                                                <div class="row">
                                                    <div class="form-group  col-md-8">
                                                        <label class="control-label mb-10 text-left">{{__('Part Name')}}</label>
                                                        <select name="part_id" id="part_id" class="optional" required>
                                                            <option value=""></option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label class="control-label mb-10 text-left">{{__('Part Quantity')}}</label>
                                                        <input id="part_quantity" name="part_quantity" type="number" min="1" step="1" class="form-control input-sm" value="1" required>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <hr />

                                        <table id="mark_parts_table" class="table table-condensed table-hover table-bordered display txt-center dataTable" style="width: 100%;" >
                                            <thead>
                                            <tr>
                                                <th class="bg-primary txt-light">{{__('#')}}</th>
                                                <th class="bg-primary txt-light">{{__('Name')}}</th>
                                                <th class="bg-primary txt-light">{{__('Profile')}}</th>
                                                <th class="bg-primary txt-light">{{__('Grade')}}</th>
                                                <th class="bg-primary txt-light">{{__('Length(mm)')}}</th>
                                                <th class="bg-primary txt-light">{{__('Weight(Kg)')}}</th>
                                                <th class="bg-primary txt-light">{{__('Quantity')}}</th>
                                                <th class="bg-primary txt-light">{{__('Options')}}</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="savePartBtn" form="markPartForm"
                            class="btn btn-primary fa fa-plus">
                    </button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('production::production.close')}}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('addScripts')
    <script src="{{asset('vendors/bower_components/dropzone/dist/dropzone.js')}}"></script>
    <script src="{{asset('dist/js/dropzone-data.js')}}"></script>
@endsection

@section('addCustomScripts')

    <script>
        Dropzone.options.pieceMarkDrawingForm = {
            success: function (file) {
                if (file.previewElement) {
                    file.previewElement.classList.add("dz-success");
                }
                // Remove the file from Dropzone
                this.removeFile(file);
            },
            sending: function (file, xhr, formData) {
                // Check if other inputs are filled
                var input1 = document.getElementById("drawing_job_id");
                var input2 = document.getElementById("drawing_zone_id");
                var input3 = document.getElementById("drawing_building_id");
                if (input1.value.trim() === "" || input2.value.trim() === ""|| input3.value.trim() === "") {
                    // Prevent the file from being uploaded
                    this.removeFile(file);
                    swal({
                        title: "Drawing File",
                        text: "Please Select Building Before Uploading",
                        type: "error",
                        showCancelButton: true,
                        cancelButtonText: "{{__('production::production.cancel')}}",
                        // timer: 3000, // The dialog will automatically close after 3 seconds
                        showConfirmButton: false
                    });
                } else {
                    // Include other form data in the upload request
                    formData.append("input1", input1.value);
                    formData.append("input2", input2.value);
                    formData.append("input3", input3.value);
                }
            },
            error(file, response) {
                console.log(response.message);

                swal({
                    title: "Drawing File",
                    text: response.message,
                    icon: "error",
                    showCancelButton: true,
                    cancelButtonText: "{{__('production::production.cancel')}}",
                    // timer: 3000,
                    showConfirmButton: false,
                });
            }
        };

        function drawPartsTable(markParts) {
            $('table#mark_parts_table tbody').empty();
            $('table#mark_parts_table').DataTable().clear().destroy();
            if (markParts.length > 0) {
                markParts.forEach(function (part, idx) {
                    $('table#mark_parts_table tbody').append(`
                        <tr>
                            <td >${idx + 1}</td>
                            <td >${part.building_part.name}</td>
                            <td >${part.building_part.profile_size.name}</td>
                            <td >${part.building_part.grade.name}</td>
                            <td >${part.building_part.length.value}</td>
                            <td >${part.building_part.weight}</td>
                            <td >${part.quantity}</td>
                            <td >
                         <form class="inline-block frm_del_vClassification" method="POST" action="{{route('partMarks.destroyPart','')}}/${part.id}">
                                     @csrf
                                    <button type="button"  class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit btn_submit_del_part">
                                     <i class="fa fa-trash"></i>
                                    </button>
                               </form>
                        </td>
                        </tr>
                    `);
                });
            }
            $('table#mark_parts_table').DataTable();
        }

        $(document).ready(function(){
            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name= "csrf-token"]').attr('content')
                }
            });

            $('#addPieceMark').click(function () {
                $('#pieceMarkForm')[0].reset();
                $('input#pieceMark_id').val('');
                $('select#building_id').trigger('change');
                $('select#profile_name_id').trigger('change');
                $('select#profile_size_id').trigger('change');
                $('select#length_id').trigger('change');
                $("#modalHeading").html("{{__('production::production.add_new_pieceMark')}}");
                $("#saveBtn").html(" {{__('production::production.add_data')}}");
                $('#pieceMarkModel').modal('show');
            });
            $('#addPieceMarkDrawing').click(function () {
                $('#pieceMarkDrawingForm')[0].reset();
                $('select#drawing_building_id').trigger('');
                $("#modalHeading").html("{{__('New Piece Mark Drawing')}}");
                $("#saveBtn").html(" {{__('production::production.add_data')}}");
                $('#pieceMarkDrawingModel').modal('show');
            });

            $('#pieceMarkForm').submit(function (e) {
                e.preventDefault();
                // let jobForm = $(this);
                var formData = new FormData($('#pieceMarkForm')[0]);
                let pieceMark_id = parseInt($('input#pieceMark_id').val());
                // check if had value assign to method PUT ( update route )
                if (!isNaN(pieceMark_id) && pieceMark_id > 0) {
                    formData.append('_method', 'PUT');
                }
                console.log(pieceMark_id);

                $.ajax({
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: (!isNaN(pieceMark_id)) && pieceMark_id > 0 ? '{{ route('pieceMark.update')}}' : "{{ route('pieceMark.store') }}",
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            showSuccess("Success", data.message);
                        }
                        $('#pieceMarkForm').each(function () {
                            $('input#pieceMark_id').val('');
                            this.reset();
                            //this condition for hidding Form after Updating data.
                            if(!isNaN(pieceMark_id) && pieceMark_id >0)
                            {
                                $('#pieceMarkModel').modal('hide');
                            }
                        });
                        pieceMarkTbl.draw();
                    },
                    error: function (error) {
                        var err = JSON.parse(error.responseText);
                        if (typeof err.errors[0] !== "undefined")
                            showError('error', err.errors[0]);
                        else
                            showError('error', err.message);
                    },
                });
            });

            {{--$('#pieceMarkDrawingForm').submit(function (e) {--}}
            {{--    e.preventDefault();--}}
            {{--    var formData = new FormData($('#pieceMarkDrawingForm')[0]);--}}
            {{--    let drawing_building_id = parseInt($('input#drawing_building_id').val());--}}
            {{--    // check if had value assign to method PUT ( update route )--}}
            {{--    if (!isNaN(drawing_building_id) && drawing_building_id > 0) {--}}
            {{--        formData.append('_method', 'PUT');--}}
            {{--    }--}}
            {{--    console.log(drawing_building_id);--}}

            {{--    $.ajax({--}}
            {{--        data:formData, //get all values from Form and then pass this Form to URL.--}}
            {{--        url: (!isNaN(drawing_building_id)) && drawing_building_id > 0 ? '{{ route('pieceMark.updateDrawing')}}' : "{{ route('pieceMark.storeDrawing') }}",--}}
            {{--        type:"POST",--}}
            {{--        dataType:'json',--}}
            {{--        processData: false,--}}
            {{--        contentType: false,--}}
            {{--        cache: false,--}}
            {{--        success: function (data) {--}}
            {{--            if (data.success) {--}}
            {{--                showSuccess("Success", data.message);--}}
            {{--            }--}}
            {{--            $('#pieceMarkDrawingForm').each(function () {--}}
            {{--                $('input#drawing_building_id').val('');--}}
            {{--                this.reset();--}}
            {{--                //this condition for hidding Form after Updating data.--}}
            {{--                if(!isNaN(drawing_building_id) && drawing_building_id >0)--}}
            {{--                {--}}
            {{--                    $('#pieceMarkDrawingModel').modal('hide');--}}
            {{--                }--}}
            {{--            });--}}
            {{--            // pieceMarkDrawingTbl.draw();--}}
            {{--        },--}}
            {{--        error: function (error) {--}}
            {{--            var err = JSON.parse(error.responseText);--}}
            {{--            if (typeof err.errors[0] !== "undefined")--}}
            {{--                showError('error', err.errors[0]);--}}
            {{--            else--}}
            {{--                showError('error', err.message);--}}
            {{--        },--}}
            {{--    });--}}
            {{--});--}}



            $('body').on('click','.btn_add_mark_part',function () {
                $('#markPartForm')[0].reset();
                $('#markPartForm').attr('action',$(this).data('url'));
                let mark_id = $(this).data('id');
                $('#part_mark_id').val(mark_id);
                $('#part_id').empty().append($('<option>'));
                $("#modalPartHeading").html("{{__('production::production.add_new_pieceMark')}}");
                $("#savePartBtn").html(" {{__('production::production.add_data')}}");
                $.ajax({
                    url: '{{url('production/pieceMarks/getBuildingParts')}}/'+mark_id,
                    dataType:'json',
                    success: function (data) {
                        $.each(data.buildingParts, function(key, value) {
                            $('#part_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });

                        drawPartsTable(data.markParts);
                    },
                    error: function (error) {
                        showError('error', "unexpected error occurred");
                    },
                });
                $('#markPartModel').modal('show');
            });

            $('#markPartForm').submit(function (e) {
                e.preventDefault();
                var partFormData = new FormData($('#markPartForm')[0]);

                $.ajax({
                    data:partFormData, //get all values from Form and then pass this Form to URL.
                    url: '{{route('partMarks.addNewPart')}}' ,
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            drawPartsTable(data.data.markParts);
                            showSuccess("Success", data.message);
                        }
                    },
                    error: function (error) {
                            showError('error', error.responseJSON.message);
                    },
                });
            });

            let pieceMarkTbl =  $('table#tbl_pieceMark').DataTable({
                dom: 'Blfrtip',
                buttons: [
                    //Copy Table
                    {
                        extend:    'copyHtml5',
                        text:      '<i class="fa fa-copy"></i>',
                        titleAttr: 'Copy'
                    },
                    //EXCEl Sheet
                    {
                        extend:    'excelHtml5',
                        text:      '<i class="fa fa-file-excel-o"></i>',
                        titleAttr: 'Excel'
                    },
                    {
                        extend: 'print',
                        text: '<i class="fa fa-print"></i>',
                        exportOptions: {
                            columns: ':visible'
                        },
                        customize: function ( win ) {
                            $(win.document.body)
                                .css( 'font-size', '10pt' )
                        }
                    },
                    //JSON Collection
                    {
                        text: '<i class="fa fa-file-code-o"></i>',
                        titleAttr: 'JSON Collection',
                        action: function ( e, dt, button, config ) {
                            var data = dt.buttons.exportData();

                            $.fn.dataTable.fileSave(
                                new Blob( [ JSON.stringify( data ) ] ),
                                'Export.json'
                            );
                        }
                    },
                    //HIDE Colmuns
                    {
                        extend:    'colvis',
                        colvis: 'Change columns',
                        columnText: function ( dt, idx, title ) {
                            return (idx+1)+': '+title;
                        },
                        text:      '<i class="fa fa-spin fa-eye-slash"></i>',
                        titleAttr: 'Column visibility'
                    },

                ],
                stateSave: true,
                lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
                serverSide:true,
                processing:true,

                ajax:{
                    url:window.location.href,
                    data: function(d){
                        d.job_id       = $('#filter_job_id').val();
                        d.zone_id      = $('#filter_zone_id').val();
                        d.building_id  = $('#filter_building_id').val();
                        d.mark_id      = $('#filter_mark_id').val();
                    }
                },
                columns:[
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                    {data:'id',name:'id',visible:false},
                    {data:'name',name:'name'},
                    {data:'revision',name:'revision'},
                    {data:'building.zone.job.contract.Name',name:'building.zone.job.contract.Name'},
                    {data:'building.zone.name',name:'building.zone.name'},
                    {data:'building.name',name:'building.name'},
                    {data:'profile_name.name',name:'profileName.name'},
                    {data:'profile_size.name',name:'profileSize.name'},
                    {data:'length.value',name:'length.value'},
                    {data:'count',name:'count',orderable:false,searchable:false},
                    {data:'area',name:'area'},
                    {data:'weight',name:'weight'},
                    {data:'is_painted',name:'is_painted'},
                    {data:'is_galvanized',name:'is_galvanized'},
                    {data:'is_fitup',name:'is_fitup'},
                    {data:'user.name',name:'user.name'},
                    {data:'created_at',name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]]
            });

            // Get Data For One Record To Update It
            $('table#tbl_pieceMark').on('click', ".edit_pieceMark_btn", function () {
                var currentID = pieceMarkTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $("#modalHeading").html("{{__('production::production.edit_pieceMark')}}");
                $("#saveBtn").html("{{__('production::production.update')}}");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('pieceMark.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('body'));
                    },
                    success: function (data) {
                        $('input#pieceMark_id').val(data.id);
                        $('select#job_id').val(data.building.zone.job_id).trigger('change',data.building);
                        // $('select#building_id').val(data.building_id).trigger('change',data.building.zone);
                        $('select#profile_name_id').val(data.profile_name_id).trigger('change');
                        $('select#profile_size_id').val(data.profile_size_id).trigger('change');
                        $('select#length_id').val(data.length_id).trigger('change');
                        $('input#name').val(data.name);
                        $('input#area').val(data.area);
                        $('input#weight').val(data.weight);
                        $('input#revision_num').val(data.pieces[0].revision);
                        $('input#is_painted').prop('checked',data.is_painted);
                        $('input#is_galvanized').prop('checked',data.is_galvanized);
                        $('input#is_fitup').prop('checked',data.is_fitup);
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });

                $('div#pieceMarkModel').modal();
            });

            $('body').on('click', 'button.frm_del_vClassification_submit', function () {
                var clickedButton = $(this);
                swal({
                    title: "{{__('production::production.delete_element')}}",
                    text: "{{__('production::production.remove_element_completely')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('production::production.remove_element')}}",
                    cancelButtonText: "{{__('production::production.cancel')}}",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        let actionUrl = clickedButton.closest('form').attr('action');
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: actionUrl,
                            dataType: 'json',
                            type: 'delete',
                            success: function (data) {
                                showSuccess('Success',data.message);
                                if($(clickedButton).hasClass('btn_submit_del_part')){
                                    drawPartsTable(data.data.markParts);
                                }else{
                                    pieceMarkTbl.draw(); //Make automatic refresh for yajra table in index page after
                                }
                            },
                            error: function (error) {
                                if(typeof error.responseJSON.message !== "undefined"){
                                    showError('error', error.responseJSON.message);
                                }else{
                                    showError('error', 'Unexpected error occurred');
                                }
                            },
                            complete: function () {
                                $('body').unblock();
                            }
                        });
                    }else{
                        return false;
                    }
                });
            });

            $('#job_id,#filter_job_id,#drawing_job_id').change(function(e,building) {
                var job_id = parseInt($(this).val());
                let id = $(this).attr('id');
                if(isNaN(job_id) || job_id<1){
                    return false;
                }
                let zone_id = '';
                let building_id = '';
                let mark_id = '';

                if (id=='job_id') {
                    zone_id     = '#zone_id';
                    building_id = '#building_id';
                }else if (id=='filter_job_id') {
                    zone_id     = '#filter_zone_id';
                    building_id = '#filter_building_id';
                    mark_id     = '#filter_mark_id';
                }else if (id =='drawing_job_id') {
                    zone_id     = '#drawing_zone_id';
                    building_id = '#drawing_building_id';
                    mark_id     = '#drawing_mark_id';
                }
                $(zone_id).empty().append("<option/>");
                $(building_id).empty().append("<option/>");
                $(mark_id).empty().append("<option/>");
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
                        blockElement($('#job_id').closest('form'));
                    },
                    success: function(res) {
                        $.each(res.zones, function(key, value) {
                            $(zone_id).append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        if(typeof(building)!=="undefined")
                            $(zone_id).val(building.zone.id).trigger('change',building);
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('#job_id').closest('form').unblock();
                    }
                });
            });
            $('#zone_id,#filter_zone_id,#drawing_zone_id').change(function(e,building) {
                var zone_id = parseInt($(this).val());
                let id = $(this).attr('id');
                if(isNaN(zone_id) || zone_id<1){
                    return false;
                }

                let building_id = '';
                let part_id = '';
                if (id=='zone_id') {
                    building_id = '#building_id';
                    mark_id     = '#mark_id';
                }else if (id=='filter_zone_id') {
                    building_id = '#filter_building_id';
                    mark_id     = '#filter_mark_id';
                }else if (id=='drawing_zone_id') {
                    building_id = '#drawing_building_id';
                    mark_id     = '#drawing_mark_id';
                }
                $(building_id).empty().append("<option/>");
                $(mark_id).empty().append("<option/>");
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
                        blockElement($('#job_id').closest('form'));
                    },
                    success: function(res) {
                        $.each(res.buildings, function(key, value) {
                            $(building_id).append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        if(typeof(building)!=="undefined")
                            $(building_id).val(building.id).trigger('change',building);
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('#job_id').closest('form').unblock();
                    }
                });
            });
            $('#building_id,#filter_building_id').change(function(e,building) {
                var building_id = parseInt($(this).val());
                let id = $(this).attr('id');
                if(isNaN(building_id) || building_id<1){
                    return false;
                }

                let part_id = '';
                if (id=='building_id') {
                    mark_id     = '#mark_id';
                }else if (id=='filter_building_id') {
                    mark_id     = '#filter_mark_id';
                }
                $(mark_id).empty().append("<option/>");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('getBuildingMarks')}}",
                    dataType: 'json',
                    data: {
                        id: building_id,
                    },
                    beforeSend: function() {
                        blockElement($('#job_id').closest('form'));
                    },
                    success: function(res) {
                        $.each(res.marks, function(key, value) {
                            $(mark_id).append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        if(typeof(piece_mark)!=="undefined")
                            $(mark_id).val(piece_mark.id);
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('#job_id').closest('form').unblock();
                    }
                });
            });
            $('button#filter_marks_btn').click(function (){
                pieceMarkTbl.draw();
            });


        });
    </script>
@endsection


