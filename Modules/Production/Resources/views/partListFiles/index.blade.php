@extends('layouts.main')

@section('addStyles')

@endsection

@section('pageContent')

    @if(true)
        <!-- Form Row -->
        <div class="modal fade" id="partListModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-lg">
                <div class="modal-content ">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalHeading"></h5>
                    </div>
                    <!-- Form Row -->
                    <div class="row" style="margin: auto;">
                        <div class="col-md-12">
                        <div id="add_tekla_file_panel" class="panel panel-default card-view border-panel">
                            <div  id="collapse_1" class="panel-wrapper collapse in">
                                <div  class="panel-body">
                                    <div id="add_vehicle_form_tab" class="tab-pane fade active in" role="tabpanel">
                                        <div class="form-wrap">
                                            <form id="partListForm" method="post" role="form" enctype="multipart/form-data">
                                                @csrf
                                                <div class="form-body ">
                                                    <div class="row ">
                                                        <input type="hidden" name="partList_id" id="partList_id" class="form-control">
                                                        <div class="form-group col-md-4">
                                                            <label class="control-label mb-10 text-left">{{__('production::production.job_number')}}</label>
                                                            <select name="job_id" id="job_id" class="optional" required>
                                                                <option value=""></option>
                                                                @forelse($jobs as $job)
                                                                    <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                                                @empty
                                                                @endforelse
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label class="control-label mb-10 text-left">{{__('production::production.zone_name')}}</label>
                                                            <select name="zone_id" id="zone_id" class="optional" required>
                                                                <option value=""></option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-4">
                                                            <label class="control-label mb-10 text-left">{{__('production::production.building_name')}}</label>
                                                            <select name="building_id" id="building_id" class="optional" required>
                                                                <option value=""></option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-12">
                                                            <label for="part_list_file" class="control-label mb-10">{{__('production::production.part_list_file')}}:</label>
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
                                                        <div class="form-group col-md-12">
                                                            <label class="control-label mb-10 text-left">Notes</label>

                                                            <textarea name="part_list_file_notes" id="part_list_file_notes" class="form-control" rows="3" style="resize: none;"></textarea>
                                                        </div>
                                                        <div class="form-group col-md-12">
                                                            <label class="control-label mb-10 text-left"></label>
                                                            <div class="checkbox checkbox-primary">
                                                                <input id="check_no_revision" name="check_no_revision" value="1" type="checkbox" >
                                                                <label for="check_no_revision">
                                                                    Don't change revision number
                                                                </label>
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
                    <div class="modal-footer">
                        <button type="submit" id="save_part_file" form="partListForm" class="btn btn-primary btn-icon btn-icon-anim">
                            <span>{{__('Upload Data File')}}</span><i class="fa fa-upload"></i>
                        </button>
                        <button type="button" id="close_part_file_modal" class="btn btn-default" data-dismiss="modal">{{__('production::production.close')}}</button>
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
                    <div class="pull-right">
                        <a href="javascript:void(0)" class="btn btn-primary fa fa-plus" id="addPartList" data-toggle="collapse" aria-expanded="true">
                            {{__('production::production.add_new_partListFile')}}</a>
                    </div>
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">الملفات الموردة</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tbl_partList" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>id</th>
                                            <th>{{__('production::production.file_name')}}</th>
                                            <th>{{__('production::production.job_no.')}}</th>
                                            <th>{{__('production::production.zone_name')}}</th>
                                            <th>{{__('production::production.building_name')}}</th>
                                            <th>{{__('production::production.import_status')}}</th>
                                            <th>{{__('production::production.notes')}}</th>
                                            <th>{{__('production::production.created_by')}}</th>
                                            <th>{{__('production::production.create_time')}}</th>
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


@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name= "csrf-token"]').attr('content')
                }
            });

            $('#addPartList').click(function () {
                $('#partListForm').trigger("reset");
                $('select#job_id').trigger('change');
                $('select#zone_id').trigger('change');
                $('select#building_id').trigger('change');
                $("#modalHeading").html("{{__('production::production.add_new_partListFile')}}");
                $("#saveBtn").html("{{__('production::production.add_data')}}");
                $('#partListModel').modal('show');
            });

            $('#job_id').change(function() {
                var job_id = parseInt($(this).val());
                 //$('select#job_id').val('');
                $("#zone_id").empty().append("<option/>");
                if(isNaN(job_id)){
                    return false;
                }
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
                        blockElement($('#partListForm'));
                    },
                    success: function(res) {
                        $.each(res.zones, function(key, value) {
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
                        $('#partListForm').unblock();
                    }
                });
            });

            $('#zone_id').change(function() {
               // $('select#zone_id').val('');
                var zone_id = parseInt($(this).val());
                $("#building_id").empty().append("<option/>");
                if(isNaN(zone_id)){
                    return false;
                }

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
                        blockElement($('#partListForm'));
                    },
                    success: function(res) {
                        $.each(res.buildings, function(key, value) {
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
                        $('#partListForm').unblock();
                    }
                });
            });

            $('#partListForm').submit(function (e) {
                e.preventDefault();
                // let partListForm = $(this);
                var formData = new FormData($('#partListForm')[0]);
                $.ajax({
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url:   "{{ route('partList.store') }}",
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    beforeSend: function () {
                        $('button#save_part_file').attr('disabled', true);
                        $('button#close_part_file_modal').attr('disabled', true);
                        blockElement($('#partListForm'));
                    },
                    success: function (data) {
                        if (data.success) {
                            $('#partListForm')[0].reset();

                            $('select#job_id').trigger('change');
                            $('select#zone_id').trigger('change');
                            $('select#building_id').trigger('change');
                            partListTbl.draw();
                            showSuccess("Success", data.message);
                        }
                    },
                    error: function (error) {
                        var err = JSON.parse(error.responseText);
                        if (typeof err.message !== "undefined")
                            showError('error', err.message);
                        else
                            showError('error', err.errors[0]);
                    },
                    complete:function(){
                        $('button#save_part_file').removeAttr('disabled');
                        $('button#close_part_file_modal').removeAttr('disabled');
                        $('#partListForm').unblock();
                    }
                });
            });

            let partListTbl =  $('table#tbl_partList').DataTable({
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

                ajax:window.location.href,
                columns:[
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                    {data:'id',name:'id',visible:false},
                    {data:'original_file_name',name:'original_file_name'},
                    {data:'building.zone.job.contract.Name',name:'building.zone.job.contract.Name'},
                    {data:'building.zone.name',name:'building.zone.name'},
                    {data:'building.name',name:'building.name'},
                    {data:'is_imported',name:'is_imported'},
                    {data:'notes',name:'notes'},
                    {data:'user.name',name:'user.name'},
                    {data:'created_at',name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]]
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
                                partListTbl.draw(); //Make automatic refresh for yajra table in index page after
                                                    // deleting record to show remaining values.
                            },
                            error: function () {
                                showError('error', 'Unexpected error occurred');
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
        });
    </script>
@endsection
