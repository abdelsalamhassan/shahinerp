@extends('layouts.main')

@section('addStyles')

@endsection

@section('pageContent')
{{-- 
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
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left">{{__('Job Number')}}</label>
                                                    <select name="contract_id" id="contract_id" class="optional" required>
                                                        <option value=""></option>
                                                        @forelse($strumisContracts as $contract)
                                                            <option value="{{$contract->ContractID}}" @if($contract->ContractID == old('contract_id')) selected @endif>{{ $contract->Name }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left">{{__('Zone Name')}}</label>
                                                    <input id="zone_name" name="zone_name" type="text" class="form-control input-sm" value="{{ old('zone_name') }}" required>
                                                </div>
                                                <div class="form-group  col-md-2">
                                                    <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
                                                    <input id="building_name" name="building_name" type="text" class="form-control input-sm" value="{{ old('zone_name') }}" required>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-6">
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
                                                <div class="form-group col-md-6">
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
    @endif --}}

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">الملفات الموردة</h6>
                    </div>
                    <div style="text-align:center;">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#teklaFileModal" >
                            {{__('production::production.Upload File')}}
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="fileTable" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>id</th>
                                            <th>{{__('File Name')}}</th>
                                            <th>{{__('production::production.Job No.')}}</th>
                                            <th>{{__('production::production.Zone')}}</th>
                                            <th>{{__('production::production.Building')}}</th>
                                            <th>{{__('Import Status')}}</th>
                                            <th>{{__('Notes')}}</th>
                                            <th>{{__('production::production.Created By')}}</th>
                                            <th>{{__('Create Time')}}</th>
                                            <th>{{__('production::production.Options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($dataFiles as $file)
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
                                    </tbody> --}}
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->
    <div class="modal fade" id="teklaFileModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel"> {{__('production::production.Material Preparation')}}</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div  class="modal-body">
              <form id="teklaForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="fileId" id="fileId" class="form-control"
                  value="0">
                  <div class="form-body">
                    <div class="row">
                        <div class="form-group col-md-2" style="width: 500px !important;">
                            <label class="control-label mb-10 text-left">{{__('Job Number')}}</label>
                            <select name="contract_id" id="contract_id" class="optional" required style="width: 40% !important;" >
                                <option value=""></option>
                                @forelse($strumisContracts as $contract)
                                    <option value="{{$contract->ContractID}}" @if($contract->ContractID == old('contract_id')) selected @endif>{{ $contract->Name }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group col-md-2" style="width: 500px !important;">
                            <label class="control-label mb-10 text-left">{{__('Zone Name')}}</label>
                            <input id="zone_name" name="zone_name" type="text" class="form-control input-sm" value="{{ old('zone_name') }}" required style="width: 100% !important;">
                        </div>
                        <div class="form-group  col-md-2" style="width: 500px !important;">
                            <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
                            <input id="building_name" name="building_name" type="text" class="form-control input-sm" value="{{ old('zone_name') }}" required style="width: 100% !important;">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6" style="width: 500px !important;">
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
                        <div class="form-group col-md-6" style="width: 500px !important;">
                            <label class="control-label mb-10 text-left">Notes</label>

                            <textarea name="tekla_file_notes" id="tekla_file_notes" class="form-control" rows="3" style="resize: none;" style="width: 100% !important;"></textarea>
                        </div>
                    </div>
                    {{-- <div class="row">
                        <div class="form-group col-md-2">
                            <div class="form-actions">
                                <div class="form-group mt-30 mr-30">
                                    <button type="submit" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Upload Data File')}}</span>&nbsp;<i class="fa fa-upload"></i> </button>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
            
              </form>
            </div>
            <div class="modal-footer">
              <button id="close_material" type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('production::production.Close')}}</button>
              <button id="saveFile" class="btn btn-primary btn-icon-anim "><span>{{__('production::production.Save')}}</span>&nbsp;<i class="fa fa-plus"></i></button>
              {{-- <div class="form-group mt-30 mr-30">
                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Add Material')}}</span>&nbsp;<i class="fa fa-plus"></i> </button>
            </div> --}}
            </div>
          </div>
        </div>
      </div>


@endsection

@section('addCustomScripts')
    
<script>
       
    function resetForm(){
        $("#teklaForm")[0].reset();
        $('#contract_id').trigger('change');
        // $('#profile_size_id').trigger('change');
        // $('#length_id').trigger('change');
        // $('#grade_id').trigger('change');
    }
    $(document).ready(function(){
   //Yajra Table
   let fileTbl = $('table#fileTable').DataTable({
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
       ajax: window.location.href,//sys_base_url+'/strumis/customers',
       columns: [
           {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
           {data: 'id', name: 'id', visible: false},
           {data: 'original_file_name', name: 'original_file_name'},
           {data: 'building.zone.job.contract.Name', name: 'building.zone.job.contract.Name'},
           {data: 'building.zone.name' , name: 'building.zone.name'},
           {data: 'building.name' , name: 'building.name'},
           {data: 'import_status', name: 'import_status'},
           {data: 'notes' , name: 'notes'},
           {data: 'user.name', name: 'user.name'},
           {data: 'created_at', name: 'created_at'},
           {data: 'tbl_options', name: 'tbl_options'}
       ],
       order: [[1, "desc"]]
   }); 

    // Get Data For One Record To Update It
    $('table#fileTable').on('click', ".edit_file_btn", function () {
            var currentID = fileTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('teklaFile.edit')}}",
                dataType: 'json',
                type: 'GET',
                data: {
                    id: currentID,
                },
                beforeSend: function () {
                    blockElement($('body'));
                },
                success: function (data) {
                    console.log(data);
                    $('input#fileId').val(data.id);
                    $('select#contract_id').val(data.contract_id);
                    $('input#zone_name').val(data.zone_name);
                    $('input#building_name').val(data.building_name);
                    $('input#tekla_file').val(data.tekla_file);
                },
                error: function () {
                    showError('error', 'Unexpected error occurred');
                },
                complete: function () {
                    $('body').unblock();
                }
            });

            $('div#teklaFileModal').modal();
        });

        
           // Save File
    $(document).on('click' , '#saveFile' , function(e){
        e.preventDefault();
        let fileId = parseInt($('input#fileId').val());
        console.log( $("input[name = 'name']").val());
        $.ajax({
        type: 'post',
        url : (!isNaN(fileId)) && fileId > 0 ? '{{ route('preparation.update')}}' : "{{ route('teklaFile.store') }}" ,
        data: {
            '_token'                : "{{csrf_token()}}" ,
            'id'                    : $("input[name  = 'fileId']").val(),
            'contract_id'           : $("select[name = 'contract_id']").val(),
            'zone_name'             : $("input[name  = 'zone_name']").val(),
            'building_name'         : $("input[name  = 'building_name']").val(),
            'tekla_file'            : $("input[name  = 'tekla_file']").val(),

        },
        success: function(data){
              if (data.success) {
                    showSuccess("Success", data.message);
                }
                if ((!isNaN(fileId)) && fileId > 0) {
                    $('div#teklaFileModal').modal('hide');
                }
                resetForm();
                fileTbl.draw();
        }, error:function(reject){
          showError('Error',reject.responseJSON.message)
        }
    
       })
    });

  /////////Clear Form///////////////

    $("#teklaFileModal").on("hidden.bs.modal", function(){
        resetForm();
    });

     //Delete Record
     $('body').on('click', '.deleteFile', function (e) {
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
                        fileTbl.draw();
                    },
                    error: function (data) {
                        showError('error', data.message);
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
   
  })
</script>
@endsection
