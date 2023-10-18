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
                        <h6 class="panel-title txt-dark">إضافة سائق مركبة</h6>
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
                            <form action="{{url('/vms')}}/VehicleDrivers" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">الرقم الوظيفى</label>
                                    <input name="employee_id" type="text" class="form-control input-sm" value="{{ old('employee_id') }}" required maxlength="10">
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">إسم السائق - عربى</label>
                                    <input name="employee_name_ar" type="text" class="form-control input-sm" value="{{ old('employee_name_ar') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">إسم السائق - إنجليزي</label>
                                    <input name="employee_name_en" type="text" class="form-control input-sm" value="{{ old('employee_name_en') }}" >
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">رقم الهوية - الإقامة</label>
                                    <input name="employee_identity" type="text" class="form-control input-sm" value="{{ old('employee_identity') }}">
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">رقم الجوال</label>
                                    <input name="employee_mobile_number" type="text" class="form-control input-sm" value="{{ old('employee_mobile_number') }}" maxlength="10">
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.Vehicles Drivers')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#vehicleDriversModal" >
                       <span>{{__('vms::vehicle.Add Vehicle Driver')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="vehicleDriversTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.Job Number')}}</th>
                                            <th>{{__('vms::vehicle.Driver Name - Arabic')}}</th>
                                            <th>{{__('vms::vehicle.Driver Name - English')}}</th>
                                            <th>{{__('vms::vehicle.Identity Number')}}</th>
                                            <th>{{__('vms::vehicle.Phone Number')}}</th>
                                            <th>{{__('vms::vehicle.Created By')}}</th>
                                            <th>{{__('vms::vehicle.Created Time')}}</th>
                                            <th>{{__('vms::vehicle.Options')}}</th>
                                        </tr>
                                    </thead>

                                    {{-- <tbody>
                                    @forelse($vDrivers as $vDriver)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$vDriver->employee_id}}</td>
                                            <td>{{$vDriver->employee_name_ar}}</td>
                                            <td>{{$vDriver->employee_name_en}}</td>
                                            <td>{{$vDriver->employee_identity}}</td>
                                            <td>{{$vDriver->employee_mobile_number}}</td>
                                            <td>{{$vDriver->user->name}}</td>
                                            <td>{{$vDriver->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/VehicleDrivers/{{$vDriver->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vDriver" method="post" action="{{url('/vms')}}/VehicleDrivers/{{$vDriver->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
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

    <div class="modal fade" id="vehicleDriversModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.Add Vehicle Driver')}}</h5>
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
              <form id="vehicleDriversForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="vehicleDriversId" id="vehicleDriversId" class="form-control" value="0">
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Job Number')}}</label>
                    <input type="text"  name="employee_id" id="employee_id" class="form-control"  value=""/>
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Driver Name - Arabic')}}</label>
                    <input type="text"  name="employee_name_ar" id="employee_name_ar" class="form-control"  value=""/>
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Driver Name - English')}}</label>
                    <input type="text"  name="employee_name_en" id="employee_name_en" class="form-control"  value=""/>
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Identity Number')}}</label>
                    <input type="text"  name="employee_identity" id="employee_identity" class="form-control"  value=""/>
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Phone Number')}}</label>
                    <input type="text"  name="employee_mobile_number" id="employee_mobile_number" class="form-control"  value=""/>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="vehicleModelsSave" type="submit" form="vehicleDriversForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
@endsection




@section('addCustomScripts')
    <script>
        function resetForm(){
            $('input[type=hidden]').val('');
            $("#vehicleDriversForm")[0].reset();
        }
               
      $(document).ready(function(){
       //Yajra Table
       let vehicleDriversTbl = $('table#vehicleDriversTable').DataTable({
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
               {data: 'employee_id', name: 'employee_id'},
               {data: 'employee_name_ar', name: 'employee_name_ar'},
               {data: 'employee_name_en', name: 'employee_name_en'},
               {data: 'employee_identity', name: 'employee_identity'},
               {data: 'employee_mobile_number', name: 'employee_mobile_number'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 

        // Get Data For One Record To Update It
        $('table#vehicleDriversTable').on('click', ".edit_vehicleDrivers_btn", function () {
                var currentID = vehicleDriversTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('VehicleDrivers.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('vehicleDriversForm'));
                    },
                    success: function (data) {
                        $('input#vehicleDriversId').val(data.id);
                        $('input#employee_id').val(data.employee_id);
                        $('input#employee_name_ar').val(data.employee_name_ar);
                        $('input#employee_name_en').val(data.employee_name_en);
                        $('input#employee_identity').val(data.employee_identity);
                        $('input#employee_mobile_number').val(data.employee_mobile_number);
                        $('div#vehicleDriversModal').modal();
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('vehicleDriversForm').unblock();
                    }
                });

        });



        // Save Trade Mark
        $('#vehicleDriversForm').submit(function(e){
            e.preventDefault();
            let vehicleDriversId = parseInt($('input#vehicleDriversId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(vehicleDriversId)) && vehicleDriversId > 0 ? '{{ route('VehicleDrivers.update')}}' : "{{ route('VehicleDrivers.store') }}" ,
            data: {
                '_token'                : "{{csrf_token()}}" ,
                'id'                    : $("input[name = 'vehicleDriversId']").val(),
                'employee_id'           : $("input[name = 'employee_id']").val(),
                'employee_name_ar'      : $("input[name = 'employee_name_ar']").val(),
                'employee_name_en'      : $("input[name = 'employee_name_en']").val(),
                'employee_identity'     : $("input[name = 'employee_identity']").val(),
                'employee_mobile_number': $("input[name = 'employee_mobile_number']").val(),
                '_method'               : (!isNaN(vehicleDriversId) && vehicleDriversId > 0)?"PUT":"POST"
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(vehicleDriversId)) && vehicleDriversId > 0) {
                        $('div#vehicleDriversModal').modal('hide');
                    }
                    resetForm();
                    vehicleDriversTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
        });

        /////////Clear Form///////////////

        $("#vehicleDriversModal").on("hidden.bs.modal", function(){
            resetForm();
        });



         //Delete Record
         $('body').on('click', '.deleteVehicleDrivers', function (e) {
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
                                vehicleDriversTbl.draw();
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
