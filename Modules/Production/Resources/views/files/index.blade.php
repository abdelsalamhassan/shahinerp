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
                                            <th>{{__('production::production.File Name')}}</th>
                                            <th>{{__('production::production.Job No.')}}</th>
                                            <th>{{__('production::production.Zone')}}</th>
                                            <th>{{__('production::production.Building')}}</th>
                                            <th>{{__('production::production.Import Status')}}</th>
                                            <th>{{__('production::production.Notes')}}</th>
                                            <th>{{__('production::production.Created By')}}</th>
                                            <th>{{__('Create Time')}}</th>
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
    <!-- /DataTable Row -->
    <div class="modal fade" id="teklaFileModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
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
              <form id="teklaForm" method="POST" role="form" enctype="multipart/form-data">
                  @csrf
                  <div class="form-body">
                    <div class="row">
                        <div class="form-group col-md-2" style="width: 500px !important;">
                            <label class="control-label mb-10 text-left">{{__('production::production.Job Number')}}</label>
                            <select name="contract_id" id="contract_id" class="optional" required style="width: 40% !important;" >
                                <option value=""></option>
                                @forelse($strumisContracts as $contract)
                                    <option value="{{$contract->ContractID}}" @if($contract->ContractID == old('contract_id')) selected @endif>{{ $contract->Name }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group col-md-2" style="width: 500px !important;">
                            <label class="control-label mb-10 text-left">{{__('production::production.Zone Name')}}</label>
                            <input id="zone_name" name="zone_name" type="text" class="form-control input-sm" value="{{ old('zone_name') }}" required style="width: 100% !important;">
                        </div>
                        <div class="form-group  col-md-2" style="width: 500px !important;">
                            <label class="control-label mb-10 text-left">{{__('production::production.Building Name')}}</label>
                            <input id="building_name" name="building_name" type="text" class="form-control input-sm" value="{{ old('zone_name') }}" required style="width: 100% !important;">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6" style="width: 500px !important;">
                            <label for="tekla_file" class="control-label mb-10">Tekla File :</label>
                            <div class="fileinput fileinput-new input-group" data-provides="fileinput" style="display: inline-block !important; max-width: 100%;">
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
              <button id="saveFile" type="submit" form="teklaForm" class="btn btn-primary btn-icon-anim "><span>{{__('production::production.Save')}}</span>&nbsp;<i class="fa fa-plus"></i></button>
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

        
    // Save File
    $('#teklaForm').submit(function(e){
        e.preventDefault();
        var formData = new FormData($('#teklaForm')[0]);
        $.ajax({
        type: 'post',
        url : "{{ route('teklaFile.store') }}" ,
        data: formData,
        processData: false,
        cache:false,
        contentType: false,
        beforeSend: function () {
            blockElement($('#teklaForm'));
         },
        success: function(data){
            console.log(data);
              if (data.success) {
                    showSuccess("Success", data.message);
                }
                resetForm();
                fileTbl.draw();
        }, error:function(reject){
          showError('Error',reject.responseJSON.message)
        },
        complete: function () {
            $('#teklaForm').unblock();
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
                        showError('error', data.responseJSON.message);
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
