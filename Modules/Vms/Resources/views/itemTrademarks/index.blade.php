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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.add_material_brands')}}</h6>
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
                            <form action="{{url('/vms')}}/StoreItemTrademarks" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.trade_mark_arabic')}}</label>
                                    <input name="item_trademark_ar" type="text" class="form-control input-sm" value="{{ old('item_trademark_ar') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.trade_mark_english')}}</label>
                                    <input name="item_trademark_en" type="text" class="form-control input-sm" value="{{ old('item_trademark_en') }}" required>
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.material_units')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#itemTrademarksModal" >
                       <span>{{__('vms::vehicle.add_material_brands')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="itemTreadmarkTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.material_type_arabic')}}</th>
                                            <th>{{__('vms::vehicle.material_type_english')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($itemTrademarks as $itemTrademark)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$itemTrademark->item_trademark_ar}}</td>
                                            <td>{{$itemTrademark->item_trademark_en}}</td>
                                            <td>{{$itemTrademark->user->name}}</td>
                                            <td>{{$itemTrademark->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/StoreItemTrademarks/{{$itemTrademark->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/StoreItemTrademarks/{{$itemTrademark->id}}">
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

    <div class="modal fade" id="itemTrademarksModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.add_material_brands')}}</h5>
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
                <form action="" id="treadMarkForm" method="post">
                    @csrf
                    <input type="hidden" name="treadMarkId" id="treadMarkId" class="form-control" value="0">

                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.trade_mark_arabic')}}</label>
                        <input name="item_trademark_ar" id="item_trademark_ar" type="text" class="form-control input-sm" value="{{ old('item_trademark_ar') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.trade_mark_english')}}</label>
                        <input name="item_trademark_en" id="item_trademark_en" type="text" class="form-control input-sm" value="{{ old('item_trademark_en') }}" required>
                    </div>
                </form>
                
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="treadMarkSave" type="submit" form="treadMarkForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
@endsection

@section('addCustomScripts')
    <script>
        function resetForm(){
            $('input[type=hidden]').val('');
            $("#treadMarkForm")[0].reset();
        }

        $(document).ready(function(){
           let itemTreadmarkTbl = $('table#itemTreadmarkTable').DataTable({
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
               {data: 'item_trademark_ar', name: 'item_trademark_ar'},
               {data: 'item_trademark_en', name: 'item_trademark_en'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 


       // Get Data For One Record To Update It
       $('table#itemTreadmarkTable').on('click', ".edit_itemTreadMark_btn", function () {
            var currentID = itemTreadmarkTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{ url('vms/StoreItemTrademarks')}}/'+currentID+'/edit',
                dataType: 'json',
                type: 'GET',
                beforeSend: function () {
                    blockElement($('treadMarkForm'));
                },
                success: function (data) {
                    $('input#treadMarkId').val(data.id);
                    $('input#item_trademark_ar').val(data.item_trademark_ar);
                    $('input#item_trademark_en').val(data.item_trademark_en);
                    $('div#itemTrademarksModal').modal();
                },
                error: function () {
                    showError('error', 'Unexpected error occurred');
                },
                complete: function () {
                    $('treadMarkForm').unblock();
                }
            });

        });


    // Save 
        $('#treadMarkForm').submit(function(e){
        e.preventDefault();
        let treadMarkId = parseInt($('input#treadMarkId').val());
        console.log( $("input[name = 'name']").val());
        $.ajax({
        type: 'post',
        url : (!isNaN(treadMarkId)) && treadMarkId > 0 ? '{{ url('vms/StoreItemTrademarks')}}/'+ treadMarkId : "{{ route('StoreItemTrademarks.store')}}" ,
        data: {
            '_token'               : "{{csrf_token()}}" ,
            'id'                   : $("input[name  = 'treadMarkId']").val(),
            'item_trademark_ar'    : $("input[name  = 'item_trademark_ar']").val(),
            'item_trademark_en'    : $("input[name  = 'item_trademark_en']").val(),
            '_method'              : (!isNaN(treadMarkId) && treadMarkId > 0)?"PUT":"POST"
        },
        success: function(data){
            if (data.success) {
                    showSuccess("Success", data.message);
                }
                if ((!isNaN(treadMarkId)) && treadMarkId > 0) {
                    $('div#itemTrademarksModal').modal('hide');
                }
                resetForm();
                itemTreadmarkTbl.draw();
        }, error:function(reject){
        showError('Error',reject.responseJSON.message)
        }

        })
        });

        /////////Clear Form///////////////

        $("#itemTrademarksModal").on("hidden.bs.modal", function(){
            resetForm();
        });


          //Delete Record
        $('body').on('click', '.deleteItemTrademark', function (e) {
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
                            itemTreadmarkTbl.draw();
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
            //         title: "{{__('vms::vehicle.Do_you_really_want_to_delete_the_item?')}}",
            //         text: "{{__('vms::vehicle.The_item_will_be_permanently_deleted_from_the_system')}}",
            //         type: "warning",
            //         showCancelButton: true,
            //         dangerMode: true,
            //         confirmButtonText: "{{__('vms::vehicle.delete')}}",
            //         cancelButtonText: "{{__('vms::vehicle.cancel')}}",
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
