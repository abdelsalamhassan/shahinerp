@extends('layouts.main')

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.Vehicles Attachments')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#vehicleAttachmentTypesModal" >
                       <span>{{__('vms::vehicle.Add Vehicle Attachment Type')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="vehicleAttachmentTypesTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.Attachment Type - Arabic')}}</th>
                                            <th>{{__('vms::vehicle.Attachment Type - English')}}</th>
                                            <th>{{__('vms::vehicle.Created By')}}</th>
                                            <th>{{__('vms::vehicle.Created Time')}}</th>
                                            <th>{{__('vms::vehicle.Options')}}</th>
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

    <div class="modal fade" id="vehicleAttachmentTypesModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.Add Vehicle Attachment Type')}}</h5>
                      </td>
                      <td>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                            <span aria-hidden="true">&times;</span>
                          </button>
                      </td>
                  </tr>
              </table>
            </div>
            <div class="modal-body">
              <form id="vehicleAttachmentTypesForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="vehicleAttachmentTypesId" id="vehicleAttachmentTypesId" class="form-control" value="0">
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Attachment Type - Arabic')}}</label>
                    <input type="text"  name="attachment_type_ar" id="attachment_type_ar" class="form-control"  value=""/>
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Attachment Type - English')}}</label>
                    <input type="text"  name="attachment_type_en" id="attachment_type_en" class="form-control"  value=""/>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="vehicleAttachmentTypesSave" type="submit" form="vehicleAttachmentTypesForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
@endsection




@section('addCustomScripts')
    <script>
        function resetForm(){
            $('input[type=hidden]').val('');
            $("#vehicleAttachmentTypesForm")[0].reset();
        }

      $(document).ready(function(){
       //Yajra Table
       let vehicleAttachmentTypesTbl = $('table#vehicleAttachmentTypesTable').DataTable({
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
               {data: 'attachment_type_ar', name: 'attachment_type_ar'},
               {data: 'attachment_type_en', name: 'attachment_type_en'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       });

        // Get Data For One Record To Update It
        $('table#vehicleAttachmentTypesTable').on('click', ".edit_vehicleAttachmentTypes_btn", function () {
                var currentID = vehicleAttachmentTypesTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('VehicleAttachmentTypes.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('vehicleAttachmentTypesForm'));
                    },
                    success: function (data) {
                        $('input#vehicleAttachmentTypesId').val(data.id);
                        $('input#attachment_type_ar').val(data.attachment_type_ar);
                        $('input#attachment_type_en').val(data.attachment_type_en);
                        $('div#vehicleAttachmentTypesModal').modal();
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('vehicleAttachmentTypesForm').unblock();
                    }
                });

        });



        // Save Trade Mark
        $('#vehicleAttachmentTypesForm').submit(function(e){
            e.preventDefault();
            let vehicleAttachmentTypesId = parseInt($('input#vehicleAttachmentTypesId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(vehicleAttachmentTypesId)) && vehicleAttachmentTypesId > 0 ? '{{ route('VehicleAttachmentTypes.update')}}' : "{{ route('VehicleAttachmentTypes.store') }}" ,
            data: {
                '_token'                : "{{csrf_token()}}" ,
                'id'                    : $("input[name = 'vehicleAttachmentTypesId']").val(),
                'attachment_type_ar'    : $("input[name = 'attachment_type_ar']").val(),
                'attachment_type_en'    : $("input[name = 'attachment_type_en']").val(),
                '_method'               : (!isNaN(vehicleAttachmentTypesId) && vehicleAttachmentTypesId > 0)?"PUT":"POST"
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(vehicleAttachmentTypesId)) && vehicleAttachmentTypesId > 0) {
                        $('div#vehicleAttachmentTypesModal').modal('hide');
                    }
                    resetForm();
                    vehicleAttachmentTypesTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }

           })
        });

        /////////Clear Form///////////////

        $("#vehicleAttachmentTypesModal").on("hidden.bs.modal", function(){
            resetForm();
        });



         //Delete Record
         $('body').on('click', '.deleteVehicleAttachmentTypes', function (e) {
                e.preventDefault();
                var clickedButton = $(this);
                swal({
                    title: "{{__('vms::vehicle.delete_query')}}",
                    text: "{{__('vms::vehicle.delete_body')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('vms::vehicle.delete_element')}}",
                    cancelButtonText: "{{__('vms::vehicle.cancel')}}",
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
                                showSuccess('Success', data.message);
                                vehicleAttachmentTypesTbl.draw();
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
