
@extends('layouts.main')

@section('pageContent')

   <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">

                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('production::production.All Grades')}}</h6>
                    </div>
                    @if ($lang == 'ar')
                        <div style="text-align:left;">
                          <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#gradeModal" >
                            <span>{{__('production::production.Add Grade')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                          </button>
                        </div>
                    @endif
                    @if ($lang == 'en')
                        <div style="text-align:right;">
                            <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#gradeModal" >
                              <span>{{__('production::production.Add Grade')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                            </button>
                        </div>
                    @endif
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="gradeTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>id</th>
                                        <th>{{__('production::production.Name')}}</th>
                                        <th>{{__('production::production.Created by')}}</th>
                                        <th>{{__('production::production.Created at')}}</th>
                                        <th>{{__('production::production.OPTIONS')}}</th>
                                    </tr>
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



<div class="modal fade" id="gradeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <table style="width:100%">
            <tr>
                <td>
                    <h5 class="modal-title" id="exampleModalLabel"> {{__('production::production.Add Grade')}}</h5>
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
        <form id="policyForm" method="POST" role="form">
            @csrf
            <input type="hidden" name="gradeId" id="gradeId" class="form-control"
            value="0">
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">{{__('production::production.Name')}}</label>
            <input type="text"  name="name" class="form-control" id="name" value=""/>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('production::production.Close')}}</button>
        <button id="saveGrade" type="submit" form="policyForm" class="btn btn-primary btn-icon-anim ">{{__('production::production.Save')}}</button>
      </div>
    </div>
  </div>
</div>




@endsection


@section('addCustomScripts')
    <script>
    function resetForm(){
            $("#policyForm")[0].reset();
        }
               
      $(document).ready(function(){
       //Yajra Table
       let gradeTbl = $('table#gradeTable').DataTable({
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
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 

        // Get Data For One Record To Update It
        $('table#gradeTable').on('click', ".edit_grade_btn", function () {
                var currentID = gradeTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('grade.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('body'));
                    },
                    success: function (data) {
                        $('input#gradeId').val(data.id);
                        $('input#name').val(data.name);
                        $('div#gradeModal').modal();
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });

        });



        // Save Insurance Grade
        $('#policyForm').submit(function(e){
            e.preventDefault();
            let gradeId = parseInt($('input#gradeId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(gradeId)) && gradeId > 0 ? '{{ route('grade.update')}}' : "{{ route('grade.store') }}" ,
            data: {
                '_token' : "{{csrf_token()}}" ,
                'id'     : $("input[name = 'gradeId']").val(),
                'name'   : $("input[name = 'name']").val(),
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(gradeId)) && gradeId > 0) {
                        $('div#gradeModal').modal('hide');
                    }
                    resetForm();
                    gradeTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
        });

        /////////Clear Form///////////////

        $("#gradeModal").on("hidden.bs.modal", function(){
            resetForm();
        });



         //Delete Record
         $('body').on('click', '.deleteGrade', function (e) {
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
                                gradeTbl.draw();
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
