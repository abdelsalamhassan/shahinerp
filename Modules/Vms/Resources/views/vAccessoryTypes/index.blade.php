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
                        <h6 class="panel-title txt-dark">إضافة نوع ملحق مركبة</h6>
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
                            <form action="{{url('/vms')}}/VehicleAccessoryTypes" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">نوع الملحق - عربي</label>
                                    <input name="accessory_type_ar" type="text" class="form-control input-sm" value="{{ old('accessory_type_ar') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">نوع الملحق - إنجليزي</label>
                                    <input name="accessory_type_en" type="text" class="form-control input-sm" value="{{ old('accessory_type_en') }}" required>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.Vehicles Accessories')}}</h6>
                    </div>
                        <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                            <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#vehicleAccessoryTypesModal" >
                           <span>{{__('vms::vehicle.Add Vehicle Accessory Type')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="vehicleAccessoryTypesTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.Accessories Types - Arabic')}}</th>
                                            <th>{{__('vms::vehicle.Accessories Types - English')}}</th>
                                            <th>{{__('vms::vehicle.Created By')}}</th>
                                            <th>{{__('vms::vehicle.Created Time')}}</th>
                                            <th>{{__('vms::vehicle.Options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($vehicleAccessoryTypes as $vehicleAccessoryType)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$vehicleAccessoryType->accessory_type_ar}}</td>
                                            <td>{{$vehicleAccessoryType->accessory_type_en}}</td>
                                            <td>{{$vehicleAccessoryType->user->name}}</td>
                                            <td>{{$vehicleAccessoryType->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/VehicleAccessoryTypes/{{$vehicleAccessoryType->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vehicleAccessoryType" method="post" action="{{url('/vms')}}/VehicleAccessoryTypes/{{$vehicleAccessoryType->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vehicleAccessoryType_submit">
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

    <div class="modal fade" id="vehicleAccessoryTypesModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.Add Vehicle Accessory Type')}}</h5>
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
              <form id="vehicleAccessoryTypesForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="vehicleAccessoryTypesId" id="vehicleAccessoryTypesId" class="form-control" value="0">
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label"> {{__('vms::vehicle.Accessories Types - Arabic')}}</label>
                    <input type="text"  name="accessory_type_ar" id="accessory_type_ar" class="form-control"  value=""/>
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Accessories Types - English')}}</label>
                    <input type="text"  name="accessory_type_en" id="accessory_type_en" class="form-control"  value=""/>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="vehicleAccessoryTypesSave" type="submit" form="vehicleAccessoryTypesForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
    
    
@endsection



@section('addCustomScripts')
    <script>
       function resetForm(){
            $('input[type=hidden]').val('');
            $("#vehicleAccessoryTypesForm")[0].reset();
        }
               
      $(document).ready(function(){
       //Yajra Table
       let vehicleAccessoryTypesTbl = $('table#vehicleAccessoryTypesTable').DataTable({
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
               {data: 'accessory_type_ar', name: 'accessory_type_ar'},
               {data: 'accessory_type_en', name: 'accessory_type_en'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 

        // Get Data For One Record To Update It
        $('table#vehicleAccessoryTypesTable').on('click', ".edit_vehicleAccessoriesTypes_btn", function () {
                var currentID = vehicleAccessoryTypesTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('VehicleAccessoryTypes.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('vehicleAccessoryTypesForm'));
                    },
                    success: function (data) {
                        $('input#vehicleAccessoryTypesId').val(data.id);
                        $('input#accessory_type_ar').val(data.accessory_type_ar);
                        $('input#accessory_type_en').val(data.accessory_type_en);
                        $('div#vehicleAccessoryTypesModal').modal();
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('vehicleAccessoryTypesForm').unblock();
                    }
                });

        });



        // Save Trade Mark
        $('#vehicleAccessoryTypesForm').submit(function(e){
            e.preventDefault();
            let vehicleAccessoryTypesId = parseInt($('input#vehicleAccessoryTypesId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(vehicleAccessoryTypesId)) && vehicleAccessoryTypesId > 0 ? '{{ route('VehicleAccessoryTypes.update')}}' : "{{ route('VehicleAccessoryTypes.store') }}" ,
            data: {
                '_token'               : "{{csrf_token()}}" ,
                'id'                   : $("input[name = 'vehicleAccessoryTypesId']").val(),
                'accessory_type_ar'    : $("input[name = 'accessory_type_ar']").val(),
                'accessory_type_en'    : $("input[name = 'accessory_type_en']").val(),
                '_method'              : (!isNaN(vehicleAccessoryTypesId) && vehicleAccessoryTypesId > 0)?"PUT":"POST"
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(vehicleAccessoryTypesId)) && vehicleAccessoryTypesId > 0) {
                        $('div#vehicleAccessoryTypesModal').modal('hide');
                    }
                    resetForm();
                    vehicleAccessoryTypesTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
        });

        /////////Clear Form///////////////

        $("#vehicleAccessoryTypesModal").on("hidden.bs.modal", function(){
            resetForm();
        });



         //Delete Record
         $('body').on('click', '.deleteVehicleAccessoriesTypes', function (e) {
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
                                vehicleAccessoryTypesTbl.draw();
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

       
      })
    </script>
@endsection
