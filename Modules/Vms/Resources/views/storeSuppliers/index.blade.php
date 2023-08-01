@extends('layouts.main')

@section('pageContent')
    {{-- <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.add_resource_supplier')}}</h6>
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
                            @include('vms::storeSuppliers.addForm')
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.Resource Supplier')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#storeSupplierModal" >
                       <span>{{__('vms::vehicle.add_resource_supplier')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="storeSupplierTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.arabic_supplier_name')}}</th>
                                            <th>{{__('vms::vehicle.english_supplier_name')}}</th>
                                            <th>{{__('vms::vehicle.supplier_address')}}</th>
                                            <th>{{__('vms::vehicle.supplier_phone_number')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($storeSuppliers as $storeSupplier)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$storeSupplier->supplier_name_ar}}</td>
                                            <td>{{$storeSupplier->supplier_name_en}}</td>
                                            <td>{{$storeSupplier->supplier_address}}</td>
                                            <td>{{$storeSupplier->supplier_phone}}</td>
                                            <td>{{$storeSupplier->user->name}}</td>
                                            <td>{{$storeSupplier->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/StoreSuppliers/{{$storeSupplier->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/StoreSuppliers/{{$storeSupplier->id}}">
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

    <div class="modal fade" id="storeSupplierModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.add_resource_supplier')}}</h5>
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
                <form action="" id="storeSupplierForm" method="post">
                    @csrf
                    <input type="hidden" name="storeSupplierId" id="storeSupplierId" class="form-control" value="0">

                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.arabic_supplier_name')}}</label>
                        <input name="supplier_name_ar" id="supplier_name_ar" type="text" class="form-control input-sm" value="{{ old('supplier_name_ar') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.english_supplier_name')}} </label>
                        <input name="supplier_name_en" id="supplier_name_en" type="text" class="form-control input-sm" value="{{ old('supplier_name_en') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.supplier_address')}}</label>
                        <input name="supplier_address" id="supplier_address" type="text" class="form-control input-sm" value="{{ old('supplier_address') }}" >
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.supplier_phone_number')}}</label>
                        <input name="supplier_phone" id="supplier_phone" type="text" class="form-control input-sm" value="{{ old('supplier_phone') }}" >
                    </div>
                    {{-- <div class="form-group mb-0">
                        <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
                    </div> --}}
                </form>
                
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="storeSupplierSave" type="submit" form="storeSupplierForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
@endsection

@section('addCustomScripts')
    <script>
         function resetForm(){
            $('input[type=hidden]').val('');
            $("#storeSupplierForm")[0].reset();
        }
        $(document).ready(function(){

           let storeSupplierTbl = $('table#storeSupplierTable').DataTable({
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
               {data: 'supplier_name_ar', name: 'supplier_name_ar'},
               {data: 'supplier_name_en', name: 'supplier_name_en'},
               {data: 'supplier_address', name: 'supplier_address'},
               {data: 'supplier_phone',   name: 'supplier_phone'},
               {data: 'user.name',        name: 'user.name'},
               {data: 'created_at',       name: 'created_at'},
               {data: 'tbl_options',      name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 


       $('table#storeSupplierTable').on('click', ".edit_storeSupplier_btn", function () {
            var currentID = storeSupplierTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{ url('vms/StoreSuppliers')}}/'+currentID+'/edit',
                dataType: 'json',
                type: 'GET',
                beforeSend: function () {
                    blockElement($('storeSupplierForm'));
                },
                success: function (data) {
                    $('input#storeSupplierId').val(data.id);
                    $('input#supplier_name_ar').val(data.supplier_name_ar);
                    $('input#supplier_name_en').val(data.supplier_name_en);
                    $('input#supplier_address').val(data.supplier_address);
                    $('input#supplier_phone').val(data.supplier_phone);
                    $('div#storeSupplierModal').modal();
                },
                error: function () {
                    showError('error', 'Unexpected error occurred');
                },
                complete: function () {
                    $('storeSupplierForm').unblock();
                }
            });

        });

       // Save 
       $('#storeSupplierForm').submit(function(e){
            e.preventDefault();
            let storeSupplierId = parseInt($('input#storeSupplierId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(storeSupplierId)) && storeSupplierId > 0 ? '{{ url('vms/StoreSuppliers')}}/'+ storeSupplierId : "{{ route('StoreSuppliers.store')}}" ,
            data: {
                '_token'                   : "{{csrf_token()}}" ,
                'id'                       : $("input[name  = 'storeSupplierId']").val(),
                'supplier_name_ar'         : $("input[name  = 'supplier_name_ar']").val(),
                'supplier_name_en'         : $("input[name  = 'supplier_name_en']").val(),
                'supplier_address'         : $("input[name  = 'supplier_address']").val(),
                'supplier_phone'           : $("input[name  = 'supplier_phone']").val(),
                '_method'                  : (!isNaN(storeSupplierId) && storeSupplierId > 0)?"PUT":"POST"
            },
            success: function(data){
                if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(storeSupplierId)) && storeSupplierId > 0) {
                        $('div#storeSupplierModal').modal('hide');
                    }
                    resetForm();
                    storeSupplierTbl.draw();
            }, error:function(reject){
            showError('Error',reject.responseJSON.message)
            }

            })
        });

         /////////Clear Form///////////////

         $("#storeSupplierModal").on("hidden.bs.modal", function(){
            resetForm();
        });


        $('body').on('click', '.deleteStoreSupplier', function (e) {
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
                            storeSupplierTbl.draw();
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
        });
    </script>
@endsection
