@extends('layouts.main')

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.Vehicles Classifications')}} </h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#vehicleClassificationsModal" >
                       <span>{{__('vms::vehicle.Add Vehicle Classification')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="vehicleClassificationsTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.Vehicle Classification - Arabic')}}</th>
                                            <th>{{__('vms::vehicle.Vehicle Classification - English')}}</th>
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

    <div class="modal fade" id="vehicleClassificationsModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel"> {{__('vms::vehicle.Add Vehicle Classification')}} </h5>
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
              <form id="vehicleClassificationsForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="vehicleClassificationsId" id="vehicleClassificationsId" class="form-control">
                <div class="form-group">
                  <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Vehicle Classification - Arabic')}}</label>
                  <input type="text"  name="vehicle_classification_ar" class="form-control" id="vehicle_classification_ar" value=""/>
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Vehicle Classification - English')}}</label>
                    <input type="text"  name="vehicle_classification_en" class="form-control" id="vehicle_classification_en" value=""/>
                  </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc; width: 80px;height: 40px;" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="savevehicleClassifications" type="submit" form="vehicleClassificationsForm" style="width: 80px;height: 40px;" class="btn btn-primary btn-icon-anim ">
                  <span>{{__('vms::vehicle.Save')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
              </button>
            </div>
          </div>
        </div>
      </div>

@endsection





@section('addCustomScripts')
    <script>
         function resetForm(){
            $('input[type=hidden]').val('');
            $("#vehicleClassificationsForm")[0].reset();
        }

      $(document).ready(function(){
       //Yajra Table
       let vehicleClassificationsTbl = $('table#vehicleClassificationsTable').DataTable({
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
           ajax: window.location.href,
           columns: [
               {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
               {data: 'id', name: 'id', visible: false},
               {data: 'vehicle_classification_ar', name: 'vehicle_classification_ar'},
               {data: 'vehicle_classification_en', name: 'vehicle_classification_en'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       });

        // Get Data For One Record To Update It
        $('table#vehicleClassificationsTable').on('click', ".edit_vehicleClassifications_btn", function (e) {
            e.preventDefault();
                var currentID = vehicleClassificationsTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('VehicleClassifications.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('vehicleClassificationsForm'));
                    },
                    success: function (data) {
                        $('input#vehicleClassificationsId').val(data.id);
                        $('input#vehicle_classification_ar').val(data.vehicle_classification_ar);
                        $('input#vehicle_classification_en').val(data.vehicle_classification_en);
                        $('div#vehicleClassificationsModal').modal();
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('vehicleClassificationsForm').unblock();
                    }
                });

        });



        // Save Insurance Grade
        $('#vehicleClassificationsForm').submit(function(e){
            e.preventDefault();
            let vehicleClassificationsId = parseInt($('input#vehicleClassificationsId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(vehicleClassificationsId)) && vehicleClassificationsId > 0 ? '{{ route('VehicleClassifications.update')}}' : "{{ route('VehicleClassifications.store') }}" ,
            data: {
                '_token'                     : "{{csrf_token()}}" ,
                'id'                         : $("input[name = 'vehicleClassificationsId']").val(),
                'vehicle_classification_ar'  : $("input[name = 'vehicle_classification_ar']").val(),
                'vehicle_classification_en'  : $("input[name = 'vehicle_classification_en']").val(),
                '_method'                    : (!isNaN(vehicleClassificationsId) && vehicleClassificationsId > 0)?"PUT":"POST"
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(vehicleClassificationsId)) && vehicleClassificationsId > 0) {
                        $('div#vehicleClassificationsModal').modal('hide');
                    }
                    resetForm();
                    vehicleClassificationsTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }

           })
        });

        /////////Clear Form///////////////

        $("#vehicleClassificationsModal").on("hidden.bs.modal", function(){
            resetForm();
        });



         //Delete Record
         $('body').on('click', 'button.deleteVehicleClassifications', function () {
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
                    if(isConfirmed) {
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
                                vehicleClassificationsTbl.draw();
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
