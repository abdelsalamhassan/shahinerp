@extends('layouts.main')

@section('pageContent')
    <!-- Form Row -->
    {{-- <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Insert New Job</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div> 


                <div  id="collapse_1" class="panel-wrapper collapse in">

                    <div  class="panel-body">

                        <div class="form-wrap">

                            @include('production::jobs.addForm')

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div> --}}
    <!-- /Form Row -->

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('production::production.All Jobs')}}</h6>
                    </div>
                    <div style="text-align:center;">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#jobModal" >
                            {{__('production::production.Add Job')}}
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
                                        <th>{{__('production::production.Job Name')}}</th>
                                        <th>{{__('production::production.Customer Name')}}</th>
                                        <th>{{__('production::production.Created by')}}</th>
                                        <th>{{__('production::production.Created at')}}</th>
                                        <th>{{__('production::production.OPTIONS')}}</th>
                                    </tr>
                                    </thead>

                                    {{-- <tbody>
                                    @forelse($jobs as $job)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>

                                            <td style="direction: ltr;">{{$job->contract->Name}}</td>

                                            <td>{{$job->contract->customer->Name}}</td>
                                            <td>{{$job->user->name}}</td>
                                            <td>{{$job->created_at}}</td>
                                            <td>
                                                <a href="{{route('jobs.edit',$job->id)}}">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vtype" method="post" action="{{route('jobs.delete',$job->id)}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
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

    <div class="modal fade" id="jobModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
                <table style="width:100%">
                    <tr>
                        <td>
                            <h5 class="modal-title" id="exampleModalLabel"> {{__('production::production.Add Job')}}</h5>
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
              <form id="jobForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="jobId" id="jobId" class="form-control"
                  value="0">
                  <div style="width: 500px !important;" class="form-group col-md-4">

                    <label class="control-label mb-10 text-left">{{__('production::production.Select Project')}}</label>
        
                    <select name="project_id" id="project_id" class="select2 optional" required style="width: 100% !important;">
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
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('production::production.Close')}}</button>
              <button id="saveJob" type="submit" form="jobForm" class="btn btn-primary btn-icon-anim ">{{__('production::production.Save')}}</button>
            </div>
          </div>
        </div>
      </div>
      
@endsection

@section('addCustomScripts')
    <script>
    
    function resetForm(){
            $("#jobForm")[0].reset();
            $('#project_id').trigger('change');
        }
               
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
                        $('select#project_id').val(data.project_id).trigger('change',{jobID:data.project_id});;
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
                '_token'       : "{{csrf_token()}}" ,
                'id'           : $("input[name = 'jobId']").val(),
                'project_id'   : $("select[name = 'project_id']").val(),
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
        // $('#project_id').change(function(){
        //     alert("A7A")
        // });

         /////////Clear Form///////////////

         $("#jobModal").on("hidden.bs.modal", function(){
            resetForm();
        });



         //Delete Record
         $('body').on('click', '.deleteJob', function (e) {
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
                                showSuccess('Success', data.message);
                                jobTbl.draw();
                            },
                            error: function () {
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
