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
                        <h6 class="panel-title txt-dark">Adding New ProfileNames</h6>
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

                            @include('production::profileSizes.add')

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
                        <h6 class="panel-title txt-dark"> {{__('production::production.All Profile Size')}}</h6>
                    </div>
                    <div style="text-align:center;">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#profileSizeModal" >
                            {{__('production::production.Add Profile Size')}}
                        </button>
                      </div>
                    <div class="clearfix"></div>
                </div>

                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="profileSizeTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>id</th>
                                        <th>{{__('production::production.Profile Size')}}</th>
                                        <th>{{__('production::production.Created By')}}</th>
                                        <th>{{__('production::production.Created At')}}</th>
                                        <th>{{__('production::production.Options')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($profileSizes as $profileSize)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$profileSize->name}}</td>
                                            <td>{{$profileSize->user->name}}</td>
                                            <td>{{$profileSize->created_at}}</td>
                                            <td>
                                                <a href="{{route('profileSizes.edit',$profileSize->id)}}">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>

                                                <form class="inline-block frm_del_vtype" method="post" action="{{route('profileSizes.delete',$profileSize->id)}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>

                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse --}}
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
    <div class="modal fade" id="profileSizeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
                <table style="width:100%">
                    <tr>
                        <td>
                            <h5 class="modal-title" id="exampleModalLabel"> {{__('production::production.All Profile Size')}}</h5>
                        </td>
                        <td>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                              <span aria-hidden="true">&times;</span>
                            </button>
                        </td>
                    </tr>
                </table>
              {{-- <h5 class="modal-title" id="exampleModalLabel"> {{__('production::production.All Profile Size')}}</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button> --}}
            </div>
            <div  class="modal-body">
              <form id="profileSizeForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="profileSizeId" id="profileSizeId" class="form-control"
                  value="0">
                  <div class="form-group col-md-4" style="width: 500px !important;">
                    <label class="control-label mb-10 text-left">{{__('production::production.Profile Size')}}</label>
                    <input type="text" name="name" id="name" class="form-control"  placeholder='{{__('production::production.Enter your ProfileSize Here!')}}' required style="width: 100% !important;">
                </div>
        
              </form>
            </div>
            <div class="modal-footer">
                <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('production::production.Close')}}</button>
                <button id="saveProfileSize" type="submit" form="profileSizeForm" class="btn btn-primary btn-icon-anim ">{{__('production::production.Save')}}</button>
            </div>
          </div>
        </div>
      </div>
@endsection

@section('addCustomScripts')
    <script>
     
     function resetForm(){
            $("#profileSizeForm")[0].reset();
        }
               
      $(document).ready(function(){
       //Yajra Table
       let profileSizeTbl = $('#profileSizeTable').DataTable({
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
        $('table#profileSizeTable').on('click', ".edit_profileSize_btn", function () {
                var currentID = profileSizeTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('profileSizes.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('body'));
                    },
                    success: function (data) {
                        $('input#profileSizeId').val(data.id);
                        $('input#name').val(data.name);
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });

                $('div#profileSizeModal').modal();
            });



               // Save Insurance Grade
        $('#profileSizeForm').submit(function(e){
            e.preventDefault();
            let profileSizeId = parseInt($('input#profileSizeId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(profileSizeId)) && profileSizeId > 0 ? '{{ route('profileSizes.update')}}' : "{{ route('profileSizes.store') }}" ,
            data: {
                '_token'       : "{{csrf_token()}}" ,
                'id'           : $("input[name = 'profileSizeId']").val(),
                'name'         : $("input[name = 'name']").val(),
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(profileSizeId)) && profileSizeId > 0) {
                        $('div#profileSizeModal').modal('hide');
                    }
                    resetForm();
                    profileSizeTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
        });

        /////////Clear Form///////////////

        $("#profileSizeModal").on("hidden.bs.modal", function(){
            resetForm();
        });


         //Delete Record
         $('body').on('click', '.deleteProfileSize', function (e) {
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
                                profileSizeTbl.draw();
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

