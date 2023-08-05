@extends('layouts.main')

@section('pageContent')
    <!-- Form Row  -->
    {{-- <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">

                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.add_item_type')}}</h6>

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
                            @include('vms::storeItems.addForm')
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

                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.item_unit')}}</h6>

                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#storeItemModal" >
                       <span>{{__('vms::vehicle.addItemType')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="storeItemTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.item_classification')}}</th>
                                            <th>{{__('vms::vehicle.item_code')}}</th>
                                            <th>{{__('vms::vehicle.item_type')}}</th>
                                            <th>{{__('vms::vehicle.part_number')}}</th>
                                            <th>{{__('vms::vehicle.trade_mark')}}</th>
                                            {{--<th>{{__('vms::vehicle.item_classification')}}</th>--}}
                                            <th>{{__('vms::vehicle.item_unit')}}</th>
                                            <th>{{__('vms::vehicle.maxQuant')}}</th>
                                            <th>{{__('vms::vehicle.allQuantity')}}</th>
                                            <th>{{__('vms::vehicle.freeQuantity')}}</th>
                                            <th>{{__('vms::vehicle.allocatedQuantity')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>

                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($storeItems as $storeItem)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$storeItem->itemType->itemClassification->item_class_name}}</td>
                                            <td>{{$storeItem->item_code}}</td>
                                            <td>{{$storeItem->itemType->item_type_name}}</td>
                                            <td>{{$storeItem->item_specifications}}</td>
                                            <td>@if($storeItem->itemTrademark){{$storeItem->itemTrademark->trademark_name}}@endif</td>
                                            <td>{{$storeItem->item_description }}</td>
                                            <td>{{$storeItem->itemUnit->item_unit_name }}</td>
                                            <td>@if(!is_null($storeItem->maximum_quantity)){{$storeItem->maximum_quantity}}@else{{'--'}}@endif</td>
                                            <td>{{$storeItem->itemTotalQuantity()}}</td>
                                            <td>{{$storeItem->itemFreeQuantity()}}</td>
                                            <td>{{$storeItem->itemReservedQuantity()}}</td>
                                            <td>{{$storeItem->user->name}}</td>
                                            <td>{{$storeItem->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/StoreItemQuantities/{{$storeItem->id}}/newEntry" target="_blank" title="{{__('vms::vehicle.add_quantity')}}">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </a>
                                                @if(!(empty($storeItem->item_code) || empty($storeItem->item_description)))
                                                <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm" title="Print Item Barcode" onclick="print_vms_item_barcode('{{$storeItem->item_code}}','{{$storeItem->item_description}}')">
                                                    <i class="fa fa-barcode"></i>
                                                </button>
                                                @endif
                                                <a href="{{url('/vms')}}/StoreItems/{{$storeItem->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/StoreItems/{{$storeItem->id}}">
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


    <!-- Add Item Type Modal -->
    <div id="modal_add_item_type" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.item_classification')}}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">
                        @include('vms::itemTypes.addForm')
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>

    @include('vms::storeItems.barcodeModal')


    <div class="modal fade" id="storeItemModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                <form id="storeItemForm" action="" method="post">
                    @csrf
                    <input type="hidden" name="storeItemId" id="storeItemId" class="form-control" value="0">
                    <div class="row">
                        <div class="form-group col-md-6">
                
                            <label class="control-label mb-10 text-left">
                                {{__('vms::vehicle.item_type')}}
                                <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Item Type" id="add_item_type_modal_btn"></i>
                            </label>
                
                            <select name="item_type_id" id="item_type_id" class="optional form-control" >
                                <option></option>
                                @forelse($itemTypes as $itemType)
                                    <option value="{{$itemType->id}}" @if($itemType->id == old('item_type_id')) selected @endif>{{$itemType->item_type_name }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        {{--<div class="form-group col-md-2">
                
                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.trade_mark')}}</label>
                
                            <select name="item_trademark_id" id="item_trademark_id" class="select2 form-control" >
                                @forelse($itemTrademarks as $itemTrademark)
                                    <option value="{{$itemTrademark->id}}" @if($itemTrademark->id == old('item_trademark_id')) selected @endif>{{$itemTrademark->trademark_name }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group col-md-2">
                
                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_descriptions')}}</label>
                
                            <input name="item_specifications" id="item_specifications" type="text" class="form-control input-sm" value="{{ old('item_specifications') }}">
                        </div>--}}
                        <div class="form-group col-md-6">
                
                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_code')}}</label>
                
                            <input name="item_code" id="item_code" type="text" class="form-control input-sm" value="{{ old('item_code') }}" required >
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                
                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_description')}}</label>
                            <input name="item_desc" id="item_desc" type="text" class="form-control input-sm" value="{{ old('item_desc') }}" readonly required >
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.item_unit')}}</label>
                
                            <select name="item_unit_id" id="item_unit_id" class="optional form-control" >
                                <option></option>
                                @forelse($units as $itemUnit)
                                    <option value="{{$itemUnit->id}}" @if($itemUnit->id == old('item_unit_id')) selected @endif>{{$itemUnit->item_unit_name }}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                
                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.maxQuantity')}}</label>
                
                            <input name="maximum_quantity" id="maximum_quantity" type="number" step="1" class="form-control input-sm" value="{{ old('maximum_quantity') }}" >
                        </div>
                        {{-- <div class="form-group pt-30 col-md-2">
                            <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
                        </div> --}}
                    </div>
                </form>
                
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="storeItemSave" type="submit" form="storeItemForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>

@endsection

@section('addCustomScripts')
    <script src="{{asset('vendors/bower_components/barCode/JsBarcode.all.min.js')}}"></script>
    <script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>
    <script>
        function resetForm(){
            $('input[type=hidden]').val('');
            $("#storeItemForm")[0].reset();
            $('#item_type_id').trigger('change');
            $('#item_unit_id').trigger('change');

        }
        $(document).ready(function(){
        //Yajra Table
       let storeItemTbl = $('table#storeItemTable').DataTable({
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
               {data: 'item_type.item_classification.item_class_name', name: 'itemType.itemClassification.item_class_name'},
               {data: 'item_code', name: 'item_code'},
               {data: 'item_type.item_type_name', name: 'itemType.item_type_name'},
               {data: 'item_specifications', name: 'item_specifications'},
               {data: 'item_trademark.trademark_name', name: 'itemTrademark.trademark_name'},
               {data: 'item_unit.item_unit_name', name: 'itemUnit.item_unit_name'},
               {data: 'maximum_quantity', name: 'maximum_quantity'},
               {data: 'itemTotalQuantity', name: 'itemTotalQuantity'},
               {data: 'itemFreeQuantity', name: 'itemFreeQuantity'},
               {data: 'itemReservedQuantity', name: 'itemReservedQuantity'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 

        // Get Data For One Record To Update It
        $('table#storeItemTable').on('click', ".edit_storeItem_btn", function () {
                var currentID = storeItemTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '{{ url('vms/StoreItems')}}/'+currentID+'/edit',
                    dataType: 'json',
                    type: 'GET',
                    beforeSend: function () {
                        blockElement($('storeItemForm'));
                    },
                    success: function (data) {
                        $('input#storeItemId').val(data.id);
                        $('select#item_type_id').val(data.item_type_id).trigger('change',{item_type_id:data.item_type_id});
                        $('input#item_code').val(data.item_code);
                        $('input#item_desc').val(data.item_desc);
                        // $('input#item_desc').val(desc);
                        $('select#item_unit_id').val(data.item_unit_id).trigger('change',{item_unit_id:data.item_unit_id});
                        $('input#maximum_quantity').val(data.maximum_quantity);
                        $('div#storeItemModal').modal();
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('storeItemForm').unblock();
                    }
                });

        });


        // Save
        $('#storeItemForm').submit(function(e){
            e.preventDefault();
            let storeItemId = parseInt($('input#storeItemId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(storeItemId)) && storeItemId > 0 ? '{{ url('vms/StoreItems')}}/'+storeItemId : "{{ route('StoreItems.store') }}" ,
            data: {
                '_token'                  : "{{csrf_token()}}" ,
                'id'                      : $("input[name = 'storeItemId']").val(),
                'item_type_id'            : $("select[name = 'item_type_id']").val(),
                'item_code'               : $("input[name = 'item_code']").val(),
                'item_desc'               : $("input[name = 'item_desc']").val(),
                'item_unit_id'            : $("select[name = 'item_unit_id']").val(),
                'maximum_quantity'        : $("input[name = 'maximum_quantity']").val(),
                '_method'                 : (!isNaN(storeItemId) && storeItemId > 0)?"PUT":"POST"
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(storeItemId)) && storeItemId > 0) {
                        $('div#storeItemModal').modal('hide');
                    }
                    resetForm();
                    storeItemTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
        });

         /////////Clear Form///////////////

         $("#storeItemModal").on("hidden.bs.modal", function(){
            resetForm();
        });

        $('select#item_type_id,select#item_trademark_id,input#item_specifications').change(function(){
            var type        = $('select#item_type_id option:selected').text();
            var trademark   = $('select#item_trademark_id option:selected').text();
            var specs       = $.trim($('input#item_specifications').val());

            var desc = [type,trademark,specs].join(' ');
            $('input#item_desc').val(desc);
        });

        //Delete Record
        $('body').on('click', '.deleteStoreItem', function (e) {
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
                        storeItemTbl.draw();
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
            //         cancelButtonText: '{{__('vms::vehicle.cancel')}}',
            //         closeOnConfirm: false
            //     }, function(isConfirmed){
            //         if(isConfirmed){
            //             clickedButton.closest('form').submit();
            //         }else{
            //             return false;
            //         }
            //     });
            // });
            $('select').trigger('change');

            $('i#add_item_type_modal_btn').click(function () {
                $('div#modal_add_item_type').modal();
            });
        });
    </script>
@endsection
