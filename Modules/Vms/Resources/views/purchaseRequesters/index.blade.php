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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.add_purchase_requester')}}</h6>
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
                            <form action="{{url('/vms')}}/StorePurchaseRequesters" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchase_requester_ar')}}</label>
                                    <input name="purchase_requester_ar" type="text" class="form-control input-sm" value="{{ old('purchase_requester_ar') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchase_requester_en')}}</label>
                                    <input name="purchase_requester_en" type="text" class="form-control input-sm" value="{{ old('purchase_requester_en') }}" required>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
                                </div>
                            </form>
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.Purchace Requester')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#purchaseRequesterModal" >
                       <span>{{__('vms::vehicle.add_purchase_requester')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="purchaseRequesterTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.purchase_requester_ar')}}</th>
                                            <th>{{__('vms::vehicle.purchase_requester_en')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($storePurchaseRequesters as $storePurchaseRequester)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$storePurchaseRequester->purchase_requester_ar}}</td>
                                            <td>{{$storePurchaseRequester->purchase_requester_en}}</td>
                                            <td>{{$storePurchaseRequester->user->name}}</td>
                                            <td>{{$storePurchaseRequester->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/StorePurchaseRequesters/{{$storePurchaseRequester->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/StorePurchaseRequesters/{{$storePurchaseRequester->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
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

    <div class="modal fade" id="purchaseRequesterModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.add_purchase_requester')}}</h5>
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
                <form action="" id="purchaseRequesterForm" method="post">
                    @csrf
                    <input type="hidden" name="purchaseRequesterId" id="purchaseRequesterId" class="form-control" value="0">

                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchase_requester_ar')}}</label>
                        <input name="purchase_requester_ar" id="purchase_requester_ar" type="text" class="form-control input-sm" value="{{ old('purchase_requester_ar') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchase_requester_en')}}</label>
                        <input name="purchase_requester_en" id="purchase_requester_en" type="text" class="form-control input-sm" value="{{ old('purchase_requester_en') }}" required>
                    </div>
                </form>
                
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="purchaseRequesterSave" type="submit" form="purchaseRequesterForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
@endsection

@section('addCustomScripts')
    <script>
        function resetForm(){
            $('input[type=hidden]').val('');
            $("#purchaseRequesterForm")[0].reset();
        }
        
        $(document).ready(function(){

           let purchaseRequesterTbl = $('table#purchaseRequesterTable').DataTable({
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
               {data: 'purchase_requester_ar', name: 'purchase_requester_ar'},
               {data: 'purchase_requester_en', name: 'purchase_requester_en'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 

        // Get Data For One Record To Update It
        $('table#purchaseRequesterTable').on('click', ".edit_storePurchaseRequester_btn", function () {
            var currentID = purchaseRequesterTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{ url('vms/StorePurchaseRequesters')}}/'+currentID+'/edit',
                dataType: 'json',
                type: 'GET',
                beforeSend: function () {
                    blockElement($('purchaseRequesterForm'));
                },
                success: function (data) {
                    $('input#purchaseRequesterId').val(data.id);
                    $('input#purchase_requester_ar').val(data.purchase_requester_ar);
                    $('input#purchase_requester_en').val(data.purchase_requester_en);
                    $('div#purchaseRequesterModal').modal();
                },
                error: function () {
                    showError('error', 'Unexpected error occurred');
                },
                complete: function () {
                    $('purchaseRequesterForm').unblock();
                }
            });

        });

        // Save 
        $('#purchaseRequesterForm').submit(function(e){
            e.preventDefault();
            let purchaseRequesterId = parseInt($('input#purchaseRequesterId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(purchaseRequesterId)) && purchaseRequesterId > 0 ? '{{ url('vms/StorePurchaseRequesters')}}/'+ purchaseRequesterId : "{{ route('StorePurchaseRequesters.store')}}" ,
            data: {
                '_token'                   : "{{csrf_token()}}" ,
                'id'                       : $("input[name  = 'purchaseRequesterId']").val(),
                'purchase_requester_ar'    : $("input[name  = 'purchase_requester_ar']").val(),
                'purchase_requester_en'    : $("input[name  = 'purchase_requester_en']").val(),
                '_method'                  : (!isNaN(purchaseRequesterId) && purchaseRequesterId > 0)?"PUT":"POST"
            },
            success: function(data){
                if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(purchaseRequesterId)) && purchaseRequesterId > 0) {
                        $('div#purchaseRequesterModal').modal('hide');
                    }
                    resetForm();
                    purchaseRequesterTbl.draw();
            }, error:function(reject){
            showError('Error',reject.responseJSON.message)
            }

            })
        });

         /////////Clear Form///////////////

         $("#purchaseRequesterModal").on("hidden.bs.modal", function(){
            resetForm();
        });


        $('body').on('click', '.deletePurchaseRequester', function (e) {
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
                            purchaseRequesterTbl.draw();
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


            // $('button.frm_del_vClassification_submit').click(function(){
            //     var clickedButton = $(this);
            //     swal({
            //         title: '{{__('vms::vehicle.delete_query')}}',
            //         text: '{{__('vms::vehicle.delete_body')}}',
            //         type: "warning",
            //         showCancelButton: true,
            //         dangerMode: true,
            //         confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
            //         cancelButtonText:'{{__('vms::vehicle.cancel')}}',
            //         closeOnConfirm: false
            //     }, function(isConfirmed){
            //         if(isConfirmed){
            //             clickedButton.closest('form').submit();
            //         }else{
            //             return false;
            //         }
            //     });
            // });
        });
    </script>
@endsection
