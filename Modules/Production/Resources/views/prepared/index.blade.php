@extends('layouts.main')

@section('addStyles')

@endsection

@section('pageContent')

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                                <li class="active" role="presentation"><a
                                        aria-expanded="true" data-toggle="tab" role="tab"
                                        href="#tab_new_materials">Materials Added</a></li>
                                <li role="presentation"><a
                                        data-toggle="tab" role="tab"
                                        href="#tab_material_summary"
                                        aria-expanded="false">Materials Summary</a></li>
                            </ul>
                        </div>
                        <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                            <button type="button" class="btn btn-primary btn-icon-anim" data-toggle="modal" data-target="#preparedModal">
                                <span>{{__('production::production.Add Material')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                            </button>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="tab-content">
                    <div id="tab_new_materials" class="tab-pane fade @if(!old('service_description')) active in @endif" role="tabpanel">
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
                                                <label class="control-label mb-10 text-left">{{__('Part Name')}}</label>
                                                <select name="filter_part_id" id="filter_part_id" class="optional" required>
                                                    <option value=""></option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <div class="form-actions">
                                                    <div class="form-group mt-30 mr-30">
                                                        <button id="filter_parts_btn" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Find Data')}}</span>&nbsp;<i class="fa fa-search"></i> </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table id="preparedTable"
                                               class="table table-condensed table-hover table-bordered display txt-center"
                                               style="width: 100%;">
                                            <thead class="bg-primary txt-light">
                                            <tr>
                                                <th>#</th>
                                                <th>id</th>
                                                <th>{{__('production::production.ScsJob No.')}}</th>
                                                <th>{{__('Zone')}}</th>
                                                <th>{{__('Building')}}</th>
                                                <th>{{__('Part Name')}}</th>
                                                <th>{{__('production::production.Profile')}}</th>
                                                <th>{{__('production::production.Length')}}</th>
                                                <th>{{__('production::production.Grade')}}</th>
                                                <th>{{__('production::production.Quantity')}}</th>
                                                <th>{{__('production::production.Remaining')}}</th>
                                                <th>{{__('production::production.Created By')}}</th>
                                                <th>{{__('production::production.Created At')}}</th>
                                                <th>{{__('production::production.Options')}}</th>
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

                    <div id="tab_material_summary" class="tab-pane fade @if(!old('service_description')) @endif" role="tabpanel">
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body">
                                <div class="form-wrap">
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('ScsJob Number')}}</label>
                                                <select name="sfilter_job_id" id="sfilter_job_id" class="optional" required>
                                                    <option value=""></option>
                                                    @forelse($jobs as $job)
                                                        <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('Zone Name')}}</label>
                                                <select name="sfilter_zone_id" id="sfilter_zone_id" class="optional" required>
                                                    <option value=""></option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
                                                <select name="sfilter_building_id" id="sfilter_building_id" class="optional" required>
                                                    <option value=""></option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('Part Name')}}</label>
                                                <select name="sfilter_part_id" id="sfilter_part_id" class="optional" required>
                                                    <option value=""></option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <div class="form-actions">
                                                    <div class="form-group mt-30 mr-30">
                                                        <button id="sfilter_parts_btn" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Find Data')}}</span>&nbsp;<i class="fa fa-search"></i> </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table id="preparedSummaryTable"
                                               class="table table-condensed table-hover table-bordered display txt-center"
                                               style="width: 100%;">
                                            <thead class="bg-primary txt-light">
                                            <tr>
                                                <th>#</th>
                                                <th>{{__('production::production.ScsJob No.')}}</th>
                                                <th>{{__('Zone')}}</th>
                                                <th>{{__('Building')}}</th>
                                                <th>{{__('Part Name')}}</th>
                                                <th>{{__('production::production.Profile')}}</th>
                                                <th>{{__('production::production.Length')}}</th>
                                                <th>{{__('production::production.Grade')}}</th>
                                                <th>{{__('All Project Quantity')}}</th>
                                                <th>{{__('Finished Quantity')}}</th>
                                                <th>{{__('production::production.Remaining')}}</th>
                                                <th>{{__('production::production.Options')}}</th>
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
                </div>
            </div>

    <!-- /DataTable Row -->

    <div class="modal fade" id="preparedModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
                <table style="width:100%">
                    <tr>
                        <td>
                            <h5 class="modal-title" id="exampleModalLabel"> {{__('production::production.Material Preparation')}}</h5>
                        </td>
                        <td>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                              <span aria-hidden="true">&times;</span>
                            </button>
                        </td>
                    </tr>
                </table>
            </div>
            <div  class="modal-body">
              <form id="preparedForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="materialId" id="materialId" class="form-control"
                  value="0">
                  <div class="form-body" >
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label class="control-label mb-10 text-left">{{__('production::production.ScsJob Number')}}</label>
                            <select name="job_id" id="job_id" class="optional" required>
                                <option value=""></option>
                                @forelse($jobs as $job)
                                    <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label class="control-label mb-10 text-left">{{__('Zone Name')}}</label>
                            <select name="zone_id" id="zone_id" class="optional" required>
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
                            <select name="building_id" id="building_id" class="optional" required>
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label class="control-label mb-10 text-left">{{__('Part NAme')}}</label>
                            <select name="part_id" id="part_id" class="optional" required>
                                <option value=""></option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label for="part_list_file" class="control-label mb-10">{{__('production::production.Quantity')}}</label>
                            <input  class="form-control" type="number" name="quantity" id="quantity" required min="1">
                        </div>
                    </div>
                </div>

              </form>
            </div>
            <div class="modal-footer">
              <button id="close_material" type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('production::production.Close')}}</button>
              <button id="saveMaterial" type="submit" form="preparedForm" class="btn btn-primary btn-icon-anim "><span>{{__('production::production.Save Material')}}</span>&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>

    <div class="modal fade" id="preparedDetailedModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
                <div class="modal-body">
                    <div>
                        <table id="mark_parts_table" class="table table-condensed table-hover table-bordered display txt-center dataTable">
                            <thead>
                            <tr>
                                <th class="bg-primary txt-light">{{__('#')}}</th>
                                <th class="bg-primary txt-light">{{__('Mark Name')}}</th>
                                <th class="bg-primary txt-light">{{__('Quantity')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">

            </div>
          </div>
        </div>
      </div>


@endsection

@section('addCustomScripts')
    <script>

    function resetForm(){
        $("#preparedForm")[0].reset();
        $('#job_id').trigger('change');
        $('#zone_id').trigger('change');
        $('#building_id').trigger('change');
        $('#part_id').trigger('change');
    }
    $(document).ready(function(){
        //Yajra Table
        let preparedTbl = $('table#preparedTable').DataTable({
           dom: 'Blfrtip',
           buttons: [
               //Copy Table
               {
                   extend: 'copyHtml5',
                   text: '<i class="fa fa-copy"></i>',
                   titleAttr: 'Copy'
               },
               //EXCEl Sheet
               {
                   extend: 'excelHtml5',
                   text: '<i class="fa fa-file-excel-o"></i>',
                   titleAttr: 'Excel'
               },
               {
                   extend: 'print',
                   text: '<i class="fa fa-print"></i>',
                   exportOptions: {
                       columns: ':visible'
                   },
                   customize: function (win) {
                       $(win.document.body)
                           .css('font-size', '10pt')
                   }
               },
               //JSON Collection
               {
                   text: '<i class="fa fa-file-code-o"></i>',
                   titleAttr: 'JSON Collection',
                   action: function (e, dt, button, config) {
                       var data = dt.buttons.exportData();

                       $.fn.dataTable.fileSave(
                           new Blob([JSON.stringify(data)]),
                           'Export.json'
                       );
                   }
               },
               //HIDE Colmuns
               {
                   extend: 'colvis',
                   colvis: 'Change columns',
                   columnText: function (dt, idx, title) {
                       return (idx + 1) + ': ' + title;
                   },
                   text: '<i class="fa fa-spin fa-eye-slash"></i>',
                   titleAttr: 'Column visibility'
               },

           ],
           stateSave: true,
           lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
           processing: true,
           serverSide: true,
           ajax: {
               url : '{{route('preparation.index')}}',
               data: function(d){
                   d.job_id       = $('#filter_job_id').val();
                   d.zone_id      = $('#filter_zone_id').val();
                   d.building_id  = $('#filter_building_id').val();
                   d.part_id      = $('#filter_part_id').val();
               }
           },
           columns: [
               {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
               {data: 'id', name: 'id', visible: false},
               {data: 'job.contract.Name', name: 'job.contract.Name'},
               {data: 'building_part.building.zone.name', name: 'buildingPart.building.zone.name'},
               {data: 'building_part.building.name', name: 'buildingPart.building.name'},
               {data: 'building_part.name', name: 'buildingPart.name'},
               {data: 'building_part.profile_size.name', name: 'buildingPart.profileSize.name'},
               {data: 'building_part.length.value' , name: 'buildingPart.length.value'},
               {data: 'building_part.grade.name' , name: 'buildingPart.grade.name'},
               {data: 'quantity' , name: 'quantity'},
               {data: 'remaining' , name: 'remaining'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       });

        $('button#filter_parts_btn').click(function (){
            preparedTbl.draw();
        });

       //Materials Summary Yajra Table
       let preparedSummaryTbl = $('table#preparedSummaryTable').DataTable({
           dom: 'Blfrtip',
           buttons: [
               //Copy Table
               {
                   extend: 'copyHtml5',
                   text: '<i class="fa fa-copy"></i>',
                   titleAttr: 'Copy'
               },
               //EXCEl Sheet
               {
                   extend: 'excelHtml5',
                   text: '<i class="fa fa-file-excel-o"></i>',
                   titleAttr: 'Excel'
               },
               {
                   extend: 'print',
                   text: '<i class="fa fa-print"></i>',
                   exportOptions: {
                       columns: ':visible'
                   },
                   customize: function (win) {
                       $(win.document.body)
                           .css('font-size', '10pt')
                   }
               },
               //JSON Collection
               {
                   text: '<i class="fa fa-file-code-o"></i>',
                   titleAttr: 'JSON Collection',
                   action: function (e, dt, button, config) {
                       var data = dt.buttons.exportData();

                       $.fn.dataTable.fileSave(
                           new Blob([JSON.stringify(data)]),
                           'Export.json'
                       );
                   }
               },
               //HIDE Colmuns
               {
                   extend: 'colvis',
                   colvis: 'Change columns',
                   columnText: function (dt, idx, title) {
                       return (idx + 1) + ': ' + title;
                   },
                   text: '<i class="fa fa-spin fa-eye-slash"></i>',
                   titleAttr: 'Column visibility'
               },

           ],
           stateSave: true,
           lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
           processing: true,
           serverSide: true,
           ajax: {
               url : '{{route('preparedSummary')}}',
               data: function(d){
                   d.job_id       = $('#sfilter_job_id').val();
                   d.zone_id      = $('#sfilter_zone_id').val();
                   d.building_id  = $('#sfilter_building_id').val();
                   d.part_id      = $('#sfilter_part_id').val();
               }
           },
           columns: [
               {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
               {data: 'building.zone.job.contract.Name', name: 'building.zone.job.contract.Name'},
               {data: 'building.zone.name', name: 'building.zone.name'},
               {data: 'building.name', name: 'building.name'},
               {data: 'name', name: 'name'},
               {data: 'profile_size.name', name: 'profileSize.name'},
               {data: 'length.value' , name: 'length.value'},
               {data: 'grade.name' , name: 'grade.name'},
               { data: 'all_project_quantity', name: 'all_project_quantity',searchable:false, orderable:false },
               { data: 'prepared_finish_quantity', name: 'prepared_finish_quantity',searchable:false, orderable:false },
               { data: 'remaining', name: 'remaining',searchable:false, orderable:false },
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       });

        $('button#sfilter_parts_btn').click(function (){
            preparedSummaryTbl.draw();
        });

        // Get Data For One Record To Update It
        $('table#preparedTable').on('click', ".edit_material_btn", function () {
                var currentID = preparedTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('preparation.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('body'));
                    },
                    success: function (data) {
                        $('input#materialId').val(data.id);
                        $('select#job_id').val(data.job_id).trigger('change',data.building_part);
                        $('input#quantity').val(data.quantity);
                        $('div#preparedModal').modal();
                    },
                    error: function (data) {
                        if(typeof(data.responseJSON.message)!=="undefined")
                        showError('error', data.responseJSON.message);
                        else
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });
            });

        // Save Material
        $('#preparedForm').submit(function(e){
            e.preventDefault();
            let materialId = parseInt($('input#materialId').val());
            $.ajax({
            type: 'post',
            url : (!isNaN(materialId)) && materialId > 0 ? '{{ route('preparation.update')}}' : "{{ route('preparation.store') }}" ,
            data: {
                '_token'        : "{{csrf_token()}}" ,
                'id'            : $("input[name  = 'materialId']").val(),
                'building_id'   : $("select[name = 'building_id']").val(),
                'part_id'       : $("select[name = 'part_id']").val(),
                'quantity'      : $("input[name  = 'quantity']").val(),

            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(materialId)) && materialId > 0) {
                        $('div#preparedModal').modal('hide');
                    }
                    resetForm();
                    preparedTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }

           })
        });

        /////////Clear Form///////////////
        $("#preparedModal").on("hidden.bs.modal", function(){
            resetForm();
        });

         //Delete Record
        $('body').on('click', '.deleteMaterial', function (e) {
            e.preventDefault();
            var clickedButton = $(this);
            swal({
                title: "هل تريد حقا حذف العنصر ؟",
                text: "سيتم حذف العنصر نهائيا من النظام",
                type: "warning",
                showCancelButton: true,
                dangerMode: true,
                confirmButtonText: "حذف العنصر",
                cancelButtonText: "إلغاء",
                closeOnConfirm: false
            }, function (isConfirmed) {
                if (isConfirmed) {
                    let actionUrl = clickedButton.closest('form').attr('action');
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: actionUrl,
                        dataType: 'json',
                        type: 'delete',
                        success: function (data) {
                            console.log(data);
                            showSuccess('Success', data.message);
                            preparedTbl.draw();
                            preparedSummaryTbl.draw();
                        },
                        error: function (data) {
                            //showError('error', data.message);
                            if (typeof (data.responseJSON.message) !== "undefined")
                                showError('error', data.responseJSON.message);
                            else
                                showError('error', 'Unexpected error occurred');
                        },
                        complete: function () {
                            $('body').unblock();
                        }
                    });
                } else {
                    return false;
                }
            });
        });

        $('#job_id,#filter_job_id,#sfilter_job_id').change(function(e,building_part) {
            var job_id = parseInt($(this).val());
            let id = $(this).attr('id');
            if(isNaN(job_id) || job_id<1){
                return false;
            }
            let zone_id = '';
            let building_id = '';
            let part_id = '';

            if (id=='job_id') {
                zone_id     = '#zone_id';
                building_id = '#building_id';
                part_id     = '#part_id';
            }else if (id=='filter_job_id') {
                zone_id     = '#filter_zone_id';
                building_id = '#filter_building_id';
                part_id     = '#filter_part_id';
            }else if (id=='sfilter_job_id') {
                zone_id     = '#sfilter_zone_id';
                building_id = '#sfilter_building_id';
                part_id     = '#sfilter_part_id';
            }
            $(zone_id).empty().append("<option/>");
            $(building_id).empty().append("<option/>");
            $(part_id).empty().append("<option/>");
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
                    if(typeof(building_part)!=="undefined")
                        $(zone_id).val(building_part.building.zone.id).trigger('change',building_part);
                },
                error: function() {
                    showError('error','Unexpected error occurred');
                },
                complete:function(){
                    $('#job_id').closest('form').unblock();
                }
            });
        });
        $('#zone_id,#filter_zone_id,#sfilter_zone_id').change(function(e,building_part) {
            var zone_id = parseInt($(this).val());
            let id = $(this).attr('id');
            if(isNaN(zone_id) || zone_id<1){
                return false;
            }

            let building_id = '';
            let part_id = '';
            if (id=='zone_id') {
                building_id = '#building_id';
                part_id     = '#part_id';
            }else if (id=='filter_zone_id') {
                building_id = '#filter_building_id';
                part_id     = '#filter_part_id';
            }else if (id=='sfilter_zone_id') {
                building_id = '#sfilter_building_id';
                part_id     = '#sfilter_part_id';
            }
            $(building_id).empty().append("<option/>");
            $(part_id).empty().append("<option/>");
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
                    if(typeof(building_part)!=="undefined")
                        $(building_id).val(building_part.building.id).trigger('change',building_part);
                },
                error: function() {
                    showError('error','Unexpected error occurred');
                },
                complete:function(){
                    $('#job_id').closest('form').unblock();
                }
            });
        });
        $('#building_id,#filter_building_id,#sfilter_building_id').change(function(e,building_part) {
            var building_id = parseInt($(this).val());
            let id = $(this).attr('id');
            if(isNaN(building_id) || building_id<1){
                return false;
            }

            let part_id = '';
            if (id=='building_id') {
                part_id     = '#part_id';
            }else if (id=='filter_building_id') {
                part_id     = '#filter_part_id';
            }else if (id=='sfilter_building_id') {
                part_id     = '#sfilter_part_id';
            }
            $(part_id).empty().append("<option/>");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('getBuildingParts')}}",
                dataType: 'json',
                data: {
                    id: building_id,
                },
                beforeSend: function() {
                    blockElement($('#job_id').closest('form'));
                },
                success: function(res) {
                    $.each(res.parts, function(key, value) {
                        $(part_id).append($("<option/>", {
                            value: value.id,
                            text: value.name,
                        }));
                    });
                    if(typeof(building_part)!=="undefined")
                        $(part_id).val(building_part.id);
                },
                error: function() {
                    showError('error','Unexpected error occurred');
                },
                complete:function(){
                    $('#job_id').closest('form').unblock();
                }
            });
        });


        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            var targetTab = $(e.target).attr('href');
            localStorage.setItem('activeTab', targetTab);
        });

        var activeTab = localStorage.getItem('activeTab');
        if (activeTab) {
            $('a[href="' + activeTab + '"]').tab('show');
        }

        //Details materials
        $('table#preparedSummaryTable').on('click', ".details_material_btn", function () {
            var currentID = preparedSummaryTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('preparedSummary.details')}}",
                dataType: 'json',
                type: 'post',
                data: {
                    id: currentID,
                },
                beforeSend: function () {
                    blockElement($('body'));
                    $('table#mark_parts_table tbody').empty();
                    $('table#mark_parts_table').DataTable().clear();
                },
                success: function (data) {
                    data.forEach(function(part,idx){
                        $('table#mark_parts_table').DataTable().row.add([
                            idx+1,
                            part.mark.name,
                            part.quantity
                        ]);
                    });
                    $('table#mark_parts_table').DataTable().draw();
                    $('div#preparedDetailedModal').modal();
                },
                error: function (data) {
                    if(typeof(data.responseJSON.message)!=="undefined")
                        showError('error', data.responseJSON.message);
                    else
                        showError('error', 'Unexpected error occurred');
                },
                complete: function () {
                    $('body').unblock();
                }
            });
        });
    });
    </script>
@endsection
