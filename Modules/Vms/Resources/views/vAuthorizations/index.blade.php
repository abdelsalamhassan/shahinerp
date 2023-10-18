@extends('layouts.main')

@section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection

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
                        <h6 class="panel-title txt-dark">إضافة تفويض جديد</h6>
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
                            <form action="{{url('/vms')}}/Authorizations" method="post">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_driver_id')رقم المركبة</label>
                                            <select name="vehicle_id" id="vehicle_id" required class="select2" style="direction: ltr">
                                                @forelse($vehicles as $vehicle)
                                                    <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif>{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}</label>
                                            <select name="driver_id" id="driver_id" class="select2" required>
                                                @forelse($drivers as $driver)
                                                    <option value="{{$driver->id}}" @if($driver->id == old('driver_id')) selected @endif>{{$driver->employee_id.' - '.$driver->employee_name_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ البدء</label>
                                            <input name="start_date"  id="start_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('start_date') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ الإنتهاء</label>
                                            <input name="end_date" id="end_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('end_date') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_owner_id')نوع التفويض</label>
                                            <div class="radio-list">
                                                <div class="radio-inline pl-0">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_international" id="auth_type_int" value="0" checked>
                                                            <label for="auth_type_int">محلى</label>
                                                        </span>
                                                </div>
                                                <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_international" id="auth_type_loc" value="1">
                                                            <label for="auth_type_loc">دولى</label>
                                                        </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_notes')ملاحظات</label>

                                            <textarea name="notes" class="form-control" rows="3" style="resize: none;">{{ old('notes') }}</textarea>
                                        </div>
                                    </div>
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.Vehicle Authorizations')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" id="addVehicleAuthorizations" class="btn btn-primary btn-icon-anim" data-toggle="modal" data-target="#" >
                            <span>{{__('vms::vehicle.Add New Authorizations')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="vehicleAuthorizationsTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.Vehicle Number')}}</th>
                                            <th>{{__('vms::vehicle.Driver Name')}}</th>
                                            <th>{{__('vms::vehicle.Start Date')}}</th>
                                            <th>{{__('vms::vehicle.End Date')}}</th>
                                            <th>{{__('vms::vehicle.Authorization Type')}}</th>
                                            <th>{{__('vms::vehicle.Authorization Status')}}</th>
                                            <th>{{__('vms::vehicle.Notes')}}</th>
                                            <th>{{__('vms::vehicle.Created By')}}</th>
                                            <th>{{__('vms::vehicle.Created Time')}}</th>
                                            <th>{{__('vms::vehicle.Options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($authorizations as $authorization)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td style="padding: 0 !important;">
                                                @if($authorization->vehicle)
                                                {{$authorization->vehicle->vehicle_plate_char_ar}}
                                                 -
                                                {{$authorization->vehicle->vehicle_plate_no_ar}}
                                                <br />
                                                {{$authorization->vehicle->vehicle_plate_char_en}}
                                                 -
                                                {{$authorization->vehicle->vehicle_plate_no_en}}
                                                @endif
                                            </td>
                                            <td>{{$authorization->driver->employee_id.' - '.$authorization->driver->employee_name_ar}}</td>
                                            <td>{{$authorization->start_date}}</td>
                                            <td>{{$authorization->end_date}}</td>
                                            <td>
                                                @if($authorization->is_international)
                                                    <span class="label label-success font-15 bold">دولى</span>
                                                @else
                                                    <span class="label label-success font-15 bold">محلى</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($authorization->is_cancelled)
                                                    <span class="label label-danger font-15 bold">لاغى</span>
                                                @elseif(date('Y-m-d') >= $authorization->start_date && date('Y-m-d') <= $authorization->end_date)
                                                    <span class="label label-success font-15 bold">فعال</span>
                                                @elseif(date('Y-m-d') > $authorization->end_date)
                                                    <span class="label label-default font-15 bold">منتهى</span>
                                                @else
                                                    <span class="label label-warning font-15 bold">غير معرف</span>
                                                @endif
                                            </td>
                                            <td>{{$authorization->notes}}</td>
                                            <td>{{$authorization->user->name}}</td>
                                            <td>{{$authorization->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/Authorizations/{{$authorization->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>

                                                @if(date('Y-m-d') <= $authorization->end_date && !$authorization->is_cancelled)
                                                    <a href="{{url('/vms')}}/Authorizations/{{$authorization->id}}/cancel" class="btn_canthel_auth">
                                                        <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-ban"></i>
                                                        </button>
                                                    </a>
                                                @endif
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/Authorizations/{{$authorization->id}}">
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

    <div class="modal fade" id="vehicleAuthorizationsModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel"> </h5>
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
              <form id="vehicleAuthorizationsForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="vehicleAuthorizationsId" id="vehicleAuthorizationsId" class="form-control" value="0">
                  <div class="form-group col-md-6">
                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.Vehicle Number')}}</label>
                    <select name="vehicle_id" id="vehicle_id" required class="optional" style="direction: ltr">
                        <option></option>
                        @forelse($vehicles as $vehicle)
                            <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif>{{$vehicle->vehicle_plate_no_en.' '.$vehicle->vehicle_plate_char_en }} - {{$vehicle->vehicle_plate_no_ar.' '.$vehicle->vehicle_plate_char_ar }}</option>
                        @empty
                        @endforelse
                    </select>
                  </div>
                  <div class="form-group col-md-6">
                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.vehicle_driver_id')}}</label>
                    <select name="driver_id" id="driver_id" class="optional" required>
                        <option></option>
                        @forelse($drivers as $driver)
                            <option value="{{$driver->id}}" @if($driver->id == old('driver_id')) selected @endif>{{$driver->employee_id.' - '.$driver->employee_name_ar }}</option>
                        @empty
                        @endforelse
                    </select>
                 </div>
                 <div class="form-group col-md-6">
                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.Start Date')}}</label>
                    <input name="start_date"  id="start_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('start_date') }}" required>
                </div>
                <div class="form-group col-md-6">
                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.End Date')}}</label>
                    <input name="end_date" id="end_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('end_date') }}" required>
                </div>
                <div class="form-group">
                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.Authorization Type')}}</label>
                    <div class="radio-list">
                        <div class="radio-inline pl-0">
                                <span class="radio radio-primary">
                                    <input type="radio" name="is_international" id="auth_type_int" value="0" checked>
                                    <label for="auth_type_int">{{__('vms::vehicle.Local')}}</label>
                                </span>
                        </div>
                        <div class="radio-inline">
                                <span class="radio radio-primary">
                                    <input type="radio" name="is_international" id="auth_type_loc" value="1">
                                    <label for="auth_type_loc">{{__('vms::vehicle.International')}}</label>
                                </span>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.Notes')}}</label>
                    <textarea name="notes" id="notes" class="form-control" rows="3" style="resize: none;">{{ old('notes') }}</textarea>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc;width: 90px;height: 40px;" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="vehicleAuthorizationsSave" type="submit" style="width: 90px;height: 40px;" form="vehicleAuthorizationsForm" class="btn btn-primary btn-icon-anim "><span> </span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
@endsection


@section('addCustomScripts')
    <script>
         function resetForm(){
            $('input[type=hidden]').val('');
            $("#vehicleAuthorizationsForm")[0].reset();
            $('#vehicle_id').trigger('change');
            $('#driver_id').trigger('change');
        }
        $(document).ready(function(){
            $('#addVehicleAuthorizations').click(function (e) {
                e.preventDefault();
                resetForm();
                $("#exampleModalLabel").html("{{__('vms::vehicle.adding_vehicle')}}");
                $("#vehicleAuthorizationsSave").html(" {{__('vms::vehicle.add_data')}}");
                $('#vehicleAuthorizationsModal').modal();
            });

            $('input.txt_date_input').datetimepicker({
                format: 'YYYY-MM-DD'
            });

           let vehicleAuthorizationsTbl = $('table#vehicleAuthorizationsTable').DataTable({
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
            //    {data: 'vehicle.plate_number', name: 'vehicle.plate_number'},
               {
                    name:'vehicle_plate',
                    render: function ( data, type, row ) {
                        return `${row.vehicle.vehicle_plate_char_ar} - ${row.vehicle.vehicle_plate_no_ar}`;
                    } 
               },
            //    {
            //         name : 'employee',
            //         render: function ( data, type, row ) {
            //             return `${row.driver.employee_id} - ${row.driver.employee_name_ar}`;
            //         } 
            //    },
              // {data: 'driver.employee_name_ar', name: 'driver.employee_name_ar'},
               {data: 'driver.employee_name', name: 'driver.employee_name'},
               {data: 'start_date', name: 'start_date'},
               {data: 'end_date', name: 'end_date'},
               {data: 'is_international', name: 'is_international'},
               {data: 'is_cancelled', name: 'is_cancelled'},
               {data: 'notes', name: 'notes'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
        //    columnDefs: [
        //     {
        //         "targets": [ 2 ],
        //         "render": function ( data, type, row ) {
        //                 return data +'vehicle.vehicle_plate_char_ar' + row.vehicle->vehicle_plate_no_ar;
        //             }  
        //     }
        //    ],
           order: [[1, "desc"]]
       }); 

        // Get Data For One Record To Update It
        $('table#vehicleAuthorizationsTable').on('click', ".edit_auth_btn", function () {
                var currentID = vehicleAuthorizationsTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '{{ url('vms/Authorizations')}}/'+currentID+'/edit',
                    dataType: 'json',
                    type: 'GET',
                    beforeSend: function () {
                        $("#exampleModalLabel").html("{{__('vms::vehicle.editing_auth_data')}}");
                        $("#vehicleAuthorizationsSave").html(" {{__('vms::vehicle.update')}}");
                        blockElement($('vehicleAuthorizationsForm'));
                    },
                    success: function (data) {
                        $('input#vehicleAuthorizationsId').val(data.id);
                        $('select#vehicle_id').val(data.vehicle_id).trigger('change',{vehicle_id:data.vehicle_id});
                        $('select#driver_id').val(data.driver_id).trigger('change',{driver_id:data.driver_id});
                        $('input#start_date').val(data.start_date);
                        $('input#end_date').val(data.end_date);
                        $('input[name = is_international]').prop('checked',false);
                        $('input[name = is_international][value='+data.is_international+']').prop('checked',true);
                        //$('input#auth_type_loc').val(data.auth_type_loc);
                        $('textarea#notes').val(data.notes);
                        $('div#vehicleAuthorizationsModal').modal();
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('vehicleAuthorizationsForm').unblock();
                    }
                });

        });



        // Save Trade Mark
        $('#vehicleAuthorizationsForm').submit(function(e){
            e.preventDefault();
            let vehicleAuthorizationsId = parseInt($('input#vehicleAuthorizationsId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(vehicleAuthorizationsId)) && vehicleAuthorizationsId > 0 ? '{{ url('vms/Authorizations')}}/'+vehicleAuthorizationsId : "{{ route('Authorizations.store') }}" ,
            data: {
                '_token'                : "{{csrf_token()}}" ,
                'id'                    : $("input[name = 'vehicleAuthorizationsId']").val(),
                'vehicle_id'            : $("select[name = 'vehicle_id']").val(),
                'driver_id'             : $("select[name = 'driver_id']").val(),
                'start_date'            : $("input[name  = 'start_date']").val(),
                'end_date'              : $("input[name  = 'end_date']").val(),
                'is_international'      : $("input[name  = 'is_international']:checked").val(),
                'notes'                 : $("textarea[name  = 'notes']").val(),
                '_method'               : (!isNaN(vehicleAuthorizationsId) && vehicleAuthorizationsId > 0)?"PUT":"POST"
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(vehicleAuthorizationsId)) && vehicleAuthorizationsId > 0) {
                        $('div#vehicleAuthorizationsModal').modal('hide');
                    }
                    resetForm();
                    vehicleAuthorizationsTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
        });

        /////////Clear Form///////////////

        $("#vehicleAuthorizationsModal").on("hidden.bs.modal", function(){
            resetForm();
        });



         //Delete Record
         $('body').on('click', '.deleteAuthorization', function (e) {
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
                                vehicleAuthorizationsTbl.draw();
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


        $('body').on('click','a.btn_cancel_auth',function(e){
                e.preventDefault();
                var href = $(this).attr('href');
                swal({
                    title: "هل تريد حقا إلغاء التفويض ؟",
                    text: "سيتم تحويل حالة التفويض إلى لاغى",
                    title: "{{__('vms::vehicle.are_you_sure_you_want_to_cancel_this_authorize')}}",
                    text: "{{__('vms::vehicle.authorize_case_will_be_cancel')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "موافقة",
                    confirmButtonColor: "red",
                    cancelButtonText: "إلغاء",
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                       $.ajax({
                          headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: href,
                            dataType: 'json',
                            success: function (data) {
                                showSuccess('Success', data.message);
                                vehicleAuthorizationsTbl.draw();
                            },
                            error: function (data) {
                                showError('error', data.responseJSON.message);
                            },
                            complete: function () {
                                $('body').unblock();
                            }
                        });
                    }else{
                        return false;
                    }
                });
            });

        });
    </script>
@endsection
