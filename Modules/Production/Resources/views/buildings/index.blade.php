@extends('layouts.main')

@section('pageContent')

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark"> {{__('production::production.All Buildings')}}</h6>
                    </div>
                    <div style="text-align:{{($lang == 'ar')?'left':'right'}};">
                       <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#buildingModal" >
                            <span>{{__('production::production.Add Building')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="buildingTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>ID</th>
                                        <th>{{__('production::production.Building')}}</th>
                                        <th>{{__('production::production.Zone')}}</th>
                                        <th>{{__('production::production.Job')}}</th>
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
        </div>
    </div>
    <!-- /DataTable Row -->
    <div class="modal fade" id="buildingModal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
                <table style="width:100%">
                    <tr>
                        <td>
                            <h5 class="modal-title" id="exampleModalLabel"> {{__('production::production.Insert New Building')}}</h5>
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
              <form id="buildingForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="buildingId" id="buildingId" class="form-control"
                  value="0">
                  <div class="row">
                    <div style="width: 500px !important;"  class="form-group col-sm-4">
                        <label class="control-label mb-10 text-left">{{__('production::production.Select Job')}}</label>
                        <select  class="optional" required name="job_id" id="job_id" required style="width: 100% !important;">
                            <option value=""></option>
                        @foreach ($jobs as $item)
                            <option value="{{$item->id}}">{{$item->contract->Name}}</option>
                        @endforeach
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div style="width: 500px !important;"  class="form-group col-md-4">
                        <label class="control-label mb-10 text-left">{{__('production::production.Select Zone')}}</label>
                        <select  class="select2" required name="zone_id" id="zone_id" required style="width: 100% !important;">
                        @foreach ($zones as $item)
                            <option value="{{$item->id}}">{{$item->name}}</option>
                        @endforeach
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div style="width: 500px !important;"  class="form-group col-md-4">
                        <label class="control-label mb-10 text-left">{{__('production::production.Building Name')}}</label>
                        <input type="text" name="name" id="name" class="form-control" style="width: 100% !important;"/>
                    </div>
                </div>

              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('production::production.Close')}}</button>
              <button id="saveBuilding" type="submit" form="buildingForm" class="btn btn-primary btn-icon-anim ">{{__('production::production.Save')}}</button>
            </div>
          </div>
        </div>
      </div>
@endsection

@section('addCustomScripts')
    <script>
        function resetForm(){
            $("#buildingForm")[0].reset();
            $('#job_id') .val('') .trigger('change');
            $('#zone_id').val('').trigger('change');
        }

        $(document).ready(function(){
        //Yajra Table
        let buildingTbl = $('table#buildingTable').DataTable({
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
               {data: 'name', name: 'name'},
               {data: 'zone.name', name: 'zone.name'},
               {data: 'zone.job.contract.Name' , name: 'zone.job.contract.Name'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
        });

        // Get Data For One Record To Update It
        $('table#buildingTable').on('click', ".edit_building_btn", function () {
                var currentID = buildingTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('building.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('#buildingForm'));
                    },
                    success: function (data) {
                        $('input#buildingId').val(data.id);
                        $('select#job_id').val(data.zone.job_id).trigger('change',{zoneID:data.zone.id});
                        // $('select#zone_id').val(data.zone_id);
                        $('input#name').val(data.name);

                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('#buildingForm').unblock();
                    }
                });

                $('div#buildingModal').modal();
            });

        // Save Building
        $('#buildingForm').submit(function(e){
            e.preventDefault();
            let buildingId = parseInt($('input#buildingId').val());
            $.ajax({
                type: 'post',
                url : (!isNaN(buildingId)) && buildingId > 0 ? '{{ route('building.update')}}' : "{{ route('building.store') }}" ,
                data: {
                    '_token'        : "{{csrf_token()}}" ,
                    'id'            : $("input[name  = 'buildingId']").val(),
                    'job_id'        : $("select[name = 'job_id']").val(),
                    'zone_id'       : $("select[name = 'zone_id']").val(),
                    'name'          : $("input[name  = 'name']").val(),
                },
                beforeSend: function () {
                blockElement($('#buildingForm'));
                },
                success: function(data){
                      if (data.success) {
                          showSuccess("Success", data.message);
                      }
                      if ((!isNaN(buildingId)) && buildingId > 0) {
                          $('div#buildingModal').modal('hide');
                      }
                      resetForm();
                      buildingTbl.draw();
                }, error:function(reject){
                    showError('Error',reject.responseJSON.message)
                },
                complete: function () {
                    $('#buildingForm').unblock();
                }
            });
        });

        /////////Clear Form///////////////
        $("#buildingModal").on("hidden.bs.modal", function(){
            resetForm();
        });

        //Delete Record
        $('body').on('click', '.deleteBuilding', function (e) {
            e.preventDefault();
            var clickedButton = $(this);
            swal({
                title: "{{__('production::production.delete_query')}}",
                text: "{{__('production::production.delete_body')}}",
                type: "warning",
                showCancelButton: true,
                dangerMode: true,
                confirmButtonText: "{{__('production::production.delete_element')}}",
                cancelButtonText: "{{__('production::production.cancel')}}",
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
                            buildingTbl.draw();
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

        $('#job_id').change(function(e,extData) {
                var job_id = parseInt($(this).val());
                if(isNaN(job_id) || job_id<=0){
                    return false;
                }
                //resetForm();
                $("#zone_id").empty();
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
                       //blockElement($('body'));
                        blockElement($('#job_id').closest('form'));
                    },
                    success: function(res) {
                        $.each(res, function(key, value) {
                            $('#zone_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        if(typeof(extData)!=="undefined" && typeof(extData.zoneID)!=="undefined"){

                            $('select#zone_id').val(extData.zoneID).trigger('change');
                        }
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('#job_id').closest('form').unblock();
                    }
                });
            });

        $('body').on('click', 'button.btn_restore_item', function () {
              var clickedButton = $(this);
              swal({
                  title: "{{__('production::production.Restore_deleted_record')}}",
                  text:  "{{__('production::production.restore_record?')}}",
                  type: "warning",
                  showCancelButton: true,
                  dangerMode: true,
                  confirmButtonText: "{{__('production::production.Yes')}}",
                  cancelButtonText: "{{__('production::production.No')}}",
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
                          type: 'POST',
                          data: {
                              _method:'PUT'
                          },
                          success: function (data) {
                              showSuccess('Success',data.message);
                              buildingTbl.draw(); //Make automatic refresh for yajra table in index page after
                              // deleting record to show remaining values.
                          },
                          error: function (error) {
                              if(typeof error.responseJSON.message !== "undefined"){
                                  showError('error', error.responseJSON.message);
                              }else{
                                  showError('error', "{{__('production::production.unexpected_error')}}");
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

            $('.modal-dialog').draggable({
                handle: ".modal-header"
            });
      });
   </script>
@endsection

