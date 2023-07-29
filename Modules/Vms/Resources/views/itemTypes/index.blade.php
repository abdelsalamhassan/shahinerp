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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.addItemType')}}</h6>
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
                            @include('vms::itemTypes.addForm')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row --> --}}

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.ItemTypes')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#itemTypeModal" >
                       <span>{{__('vms::vehicle.addItemType')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="itemTypeTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.item_classification')}}</th>
                                            <th>{{__('vms::vehicle.ItemTypeAR')}}</th>
                                            <th>{{__('vms::vehicle.ItemTypeEN')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($itemTypes as $itemType)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$itemType->itemClassification->item_class_name}}</td>
                                            <td>{{$itemType->item_type_ar}}</td>
                                            <td>{{$itemType->item_type_en}}</td>
                                            <td>{{$itemType->user->name}}</td>
                                            <td>{{$itemType->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/StoreItemTypes/{{$itemType->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/StoreItemTypes/{{$itemType->id}}">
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

    <div class="modal fade" id="itemTypeModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.addItemType')}}</h5>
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
                <form id="itemTypeForm" action="" method="post">
                    @csrf
                    <input type="hidden" name="itemTypeId" id="itemTypeId" class="form-control" value="0">
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_classification')}}</label>
                        <select id="item_classification_id" name="item_classification_id" class="optional form-control" >
                            <option></option>
                            @forelse($itemClassifications as $itemClassification)
                                <option value="{{$itemClassification->id}}" @if($itemClassification->id == old('item_classification_id')) selected @endif>{{$itemClassification->item_class_name }}</option>
                            @empty
                            @endforelse
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.ItemTypeAR')}}</label>
                        <input name="item_type_ar" id="item_type_ar" type="text" class="form-control input-sm" value="{{ old('item_type_ar') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.ItemTypeEN')}}</label>
                        <input name="item_type_en" id="item_type_en" type="text" class="form-control input-sm" value="{{ old('item_type_en') }}" required>
                    </div>
                    {{-- <div class="form-group mb-0">
                        <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.save')}}</button>
                    </div> --}}
                </form>
                
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="itemTypeSave" type="submit" form="itemTypeForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
@endsection

@section('addCustomScripts')
    <script>
         function resetForm(){
            $('input[type=hidden]').val('');
            $("#itemTypeForm")[0].reset();
            $('#item_classification_id').trigger('change');
        }
        $(document).ready(function(){
                   //Yajra Table
       let itemTypeTbl = $('table#itemTypeTable').DataTable({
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
               {data: 'item_classification.item_class_name', name: 'itemClassification.item_class_name'},
               {data: 'item_type_ar', name: 'item_type_ar'},
               {data: 'item_type_en', name: 'item_type_en'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 

        // Get Data For One Record To Update It
        $('table#itemTypeTable').on('click', ".edit_itemType_btn", function () {
                var currentID = itemTypeTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '{{ url('vms/StoreItemTypes')}}/'+currentID+'/edit',
                    dataType: 'json',
                    type: 'GET',
                    beforeSend: function () {
                        blockElement($('itemTypeForm'));
                    },
                    success: function (data) {
                        $('input#itemTypeId').val(data.id);
                        $('select#item_classification_id').val(data.item_classification_id).trigger('change',{item_classification_id:data.item_classification_id});
                        $('input#item_type_ar').val(data.item_type_ar);
                        $('input#item_type_en').val(data.item_type_en);
                        $('div#itemTypeModal').modal();
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('itemTypeForm').unblock();
                    }
                });

        });


       // Save
       $('#itemTypeForm').submit(function(e){
            e.preventDefault();
            let itemTypeId = parseInt($('input#itemTypeId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(itemTypeId)) && itemTypeId > 0 ? '{{ url('vms/StoreItemTypes')}}/'+itemTypeId : "{{ route('StoreItemTypes.store') }}" ,
            data: {
                '_token'                  : "{{csrf_token()}}" ,
                'id'                      : $("input[name = 'itemTypeId']").val(),
                'item_classification_id'  : $("select[name = 'item_classification_id']").val(),
                'item_type_ar'            : $("input[name = 'item_type_ar']").val(),
                'item_type_en'            : $("input[name = 'item_type_en']").val(),
                '_method'                 : (!isNaN(itemTypeId) && itemTypeId > 0)?"PUT":"POST"
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(itemTypeId)) && itemTypeId > 0) {
                        $('div#itemTypeModal').modal('hide');
                    }
                    resetForm();
                    itemTypeTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
        });

        
        /////////Clear Form///////////////

        $("#itemTypeModal").on("hidden.bs.modal", function(){
            resetForm();
        });

         //Delete Record
         $('body').on('click', '.deleteItemtype', function (e) {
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
                            itemTypeTbl.draw();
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
            //         title: "{{__('vms::vehicle.delete_query')}}",
            //         text: "{{__('vms::vehicle.delete_body')}}",
            //         type: "warning",
            //         showCancelButton: true,
            //         dangerMode: true,
            //         confirmButtonText: "{{__('vms::vehicle.delete_element')}}",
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
