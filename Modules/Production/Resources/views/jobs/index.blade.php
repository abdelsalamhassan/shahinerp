@extends('layouts.main')

@section('pageContent')
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('production::production.All Jobs')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar'? 'left' : 'right')}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#jobModal">
                            <span> {{__('production::production.Add ScsJob')}}&nbsp;&nbsp;<i class="fa fa-plus"></i></span>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>


                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="jobTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>id</th>
                                        <th>{{__('production::production.ScsJob Name')}}</th>
                                        <th>{{__('production::production.Customer Name')}}</th>
                                        <th>{{__('Notes')}}</th>
                                        <th>{{__('production::production.Created by')}}</th>
                                        <th>{{__('production::production.Created Time')}}</th>
                                        <th>{{__('production::production.OPTIONS')}}</th>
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

    <div class="modal fade" id="jobModal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
                <table style="width:100%">
                    <tr>
                        <td>
                            <h5 class="modal-title" id="exampleModalLabel"> {{__('production::production.Add ScsJob')}}</h5>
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
                  <form id="jobForm" method="POST" role="form">
                      @csrf
                      <input type="hidden" name="jobId" id="jobId" class="form-control"
                             value="0">
                      <div style="width: 500px !important;" class="form-group col-md-12">

                          <label
                              class="control-label mb-10 text-left">{{__('production::production.Select Project')}}</label>

                          <select name="project_id" id="project_id" class="optional" required
                                  style="width: 100% !important;">
                              <option value=""></option>
                              @forelse($contracts as $contract)

                                  <option value="{{$contract->ContractID}}"

                                          @if($contract->ContractID == old('contract_id'))

                                              selected
                                      @endif>

                                      {{ $contract->Name }}

                                      @if($contract->customer)

                                          - {{$contract->customer->Name}}
                                      @endif
                                  </option>
                              @empty
                              @endforelse
                          </select>
                      </div>
                      <div>
                          <div class="form-group col-md-12">
                              <label class="control-label mb-10 text-left" for="project_notes">Project Note</label>
                              <textarea name="project_notes" id="project_notes" class="form-control"
                                        placeholder="Notes"></textarea>
                          </div>
                      </div>
                  </form>
              </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc;width: 90px;height: 50px;" class="btn btn-secondary" data-dismiss="modal">{{__('production::production.Close')}}</button>
              <button id="saveJob" type="submit" form="jobForm" style="width: 90px;height: 50px;" class="btn btn-primary btn-icon-anim ">{{__('production::production.Save')}}</button>
            </div>
          </div>
        </div>
      </div>

@endsection

@section('addCustomScripts')
    <script>


      $(document).ready(function(){
       //Yajra Table
       let jobTbl = $('table#jobTable').DataTable({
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
               {data: 'contract.Name', name: 'contract.Name'},
               {data: 'contract.customer.Name', name: 'contract.customer.Name'},
               {data: 'project_notes', name: 'project_notes'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       });

        // Get Data For One Record To Update It
        $('table#jobTable').on('click', ".edit_job_btn", function () {
                var currentID = jobTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('jobs.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('body'));
                    },
                    success: function (data) {
                        $('input#jobId').val(data.id);
                        $('select#project_id').val(data.project_id).trigger('change',{jobID:data.project_id});
                        $('textarea#project_notes').val(data.project_notes);
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });

                $('div#jobModal').modal();
            });



               // Save Insurance Grade
        $('#jobForm').submit( function(e){
            e.preventDefault();
            let jobId = parseInt($('input#jobId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(jobId)) && jobId > 0 ? '{{ route('jobs.update')}}' : "{{ route('jobs.store') }}" ,
            data: {
                '_token'        : "{{csrf_token()}}" ,
                'id'            : $("input[name = 'jobId']").val(),
                'project_id'    : $("select[name = 'project_id']").val(),
                'project_notes' : $("textarea[name = 'project_notes']").val(),
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(jobId)) && jobId > 0) {
                        $('div#jobModal').modal('hide');
                    }
                    resetForm();
                    jobTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }

           })
        });
        $('#project_id').on('select2:close', function (e){
            $('button#saveJob').focus();
        });

         /////////Clear Form///////////////

         $("#jobModal").on("hidden.bs.modal", function(){
            resetForm();
        });



         //Delete Record
         $('body').on('click', '.deleteJob', function (e) {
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
                                jobTbl.draw();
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


          $('body').on('click', 'button.btn_restore_item', function () {
              var clickedButton = $(this);
              swal({
                  title: "{{__('production::production.Restore_deleted_record')}}",
                  text: "{{__('production::production.restore_record?')}}",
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
                              jobTbl.draw(); //Make automatic refresh for yajra table in index page after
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


      })

      function resetForm() {
          $("#jobForm")[0].reset();
          $('input#jobId').val('');
          $('select#project_id').val('').trigger('change');
          $('textarea#project_notes').val('');
      }
   </script>
@endsection
