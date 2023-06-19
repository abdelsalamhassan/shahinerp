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
                        <h6 class="panel-title txt-dark">إضافة مخالفة جديدة</h6>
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
                            <form action="{{url('/vms')}}/TrafficViolations" method="post">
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
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_driver_id')إسم السائق</label>
                                            <select name="driver_id" id="driver_id" class="select2" required>
                                                @forelse($drivers as $driver)
                                                    <option value="{{$driver->id}}" @if($driver->id == old('driver_id')) selected @endif>{{$driver->employee_id.' - '.$driver->employee_name_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_driver_id')نوع المخالفة</label>
                                            <select name="violation_type_id" id="violation_type_id" required class="select2" style="direction: ltr">
                                                @forelse($violationTypes as $violationType)
                                                    <option value="{{$violationType->id}}" @if($violationType->id == old('violation_type_id')) selected @endif>{{ $violationType->violation_type_name_ar }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">رقم المخالفة</label>
                                            <input name="violation_number" id="violation_number" type="text" class="form-control input-sm" value="{{ old('violation_number') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">تاريخ المخالفة</label>
                                            <input name="violation_date" id="violation_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('violation_date') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">قيمة المخالفة</label>
                                            <input name="violation_value" id="violation_value" type="number" class="form-control input-sm" value="{{ old('violation_value') }}" required>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_owner_id')حالة السداد</label>
                                            <div class="radio-list">
                                                <div class="radio-inline pl-0">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_paid" id="is_paid_no" value="0" checked>
                                                            <label for="is_paid_no">غير مسددة</label>
                                                        </span>
                                                </div>
                                                <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_paid" id="is_paid_yes" value="1">
                                                            <label for="is_paid_yes">مسددة</label>
                                                        </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">__('vms::vehicle.vehicle_notes')ملاحظات</label>

                                            <textarea name="violation_notes" id="violation_notes" class="form-control" rows="3" style="resize: none;">{{ old('violation_notes') }}</textarea>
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.Violations Traffic')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#violationsModal" >
                       <span>{{__('vms::vehicle.Add New Violation')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="violationTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.Violation Number')}}</th>
                                            <th>{{__('vms::vehicle.Violation Type')}}</th>
                                            <th>{{__('vms::vehicle.Vehicle Number')}}</th>
                                            <th>{{__('vms::vehicle.driver_name')}}</th>
                                            <th>{{__('vms::vehicle.Violation Date')}}</th>
                                            <th>{{__('vms::vehicle.Violation Value')}}</th>
                                            <th>{{__('vms::vehicle.Paied Status')}}</th>
                                            <th>{{__('vms::vehicle.Notes')}}</th>
                                            <th>{{__('vms::vehicle.Created By')}}</th>
                                            <th>{{__('vms::vehicle.Created Time')}}</th>
                                            <th>{{__('vms::vehicle.Options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($violations as $violation)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$violation->violation_number}}</td>
                                            <td>{{$violation->violationType->violation_type_name_ar}}</td>
                                            <td style="padding: 0 !important;">
                                                {{$violation->vehicle->vehicle_plate_char_ar}}
                                                -
                                                {{$violation->vehicle->vehicle_plate_no_ar}}
                                                <br />
                                                {{$violation->vehicle->vehicle_plate_char_en}}
                                                -
                                                {{$violation->vehicle->vehicle_plate_no_en}}
                                            </td>
                                            <td>{{$violation->driver->employee_id.' - '.$violation->driver->employee_name_ar}}</td>
                                            <td>{{$violation->violation_date}}</td>
                                            <td>{{$violation->violation_value}}</td>
                                            <td>
                                                @if($violation->is_paid)
                                                    <span class="label label-success font-15 bold">مسددة</span>
                                                @else
                                                    <span class="label label-danger font-15 bold">غير مسددة</span>
                                                @endif
                                            </td>
                                            <td>{{$violation->violation_notes}}</td>
                                            <td>{{$violation->user->name}}</td>
                                            <td>{{$violation->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/TrafficViolations/{{$violation->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>

                                                @if(date('Y-m-d') <= $violation->end_date && !$violation->is_cancelled)
                                                    <a href="{{url('/vms')}}/Authorizations/{{$authorization->id}}/cancel" class="btn_canthel_auth">
                                                        <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-ban"></i>
                                                        </button>
                                                    </a>
                                                @endif
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/TrafficViolations/{{$violation->id}}">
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

    <div class="modal fade" id="violationsModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.Add New Violation')}}</h5>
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
              <form id="violationsForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="violationsId" id="violationsId" class="form-control" value="0">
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
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.driver_name')}}</label>
                        <select name="driver_id" id="driver_id" class="optional" required>
                            <option></option>
                            @forelse($drivers as $driver)
                                <option value="{{$driver->id}}" @if($driver->id == old('driver_id')) selected @endif>{{$driver->employee_id.' - '.$driver->employee_name_ar }}</option>
                            @empty
                            @endforelse
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.Violation Type')}}</label>
                        <select name="violation_type_id" id="violation_type_id" required class="optional" style="direction: ltr">
                            <option></option>
                            @forelse($violationTypes as $violationType)
                                <option value="{{$violationType->id}}" @if($violationType->id == old('violation_type_id')) selected @endif>@if($lang == 'ar'){{ $violationType->violation_type_name_ar }}@elseif($lang=='en'){{ $violationType->violation_type_name_en }}@endif</option>
                            @empty
                            @endforelse
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.Violation Number')}}</label>
                        <input name="violation_number" id="violation_number" type="text" class="form-control input-sm" value="{{ old('violation_number') }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.Violation Date')}}</label>
                        <input name="violation_date" id="violation_date" type="text" class="form-control input-sm txt_date_input" value="{{ old('violation_date') }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.Violation Value')}}</label>
                        <input name="violation_value" id="violation_value" type="number" class="form-control input-sm" value="{{ old('violation_value') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.Paied Status')}}</label>
                        <div class="radio-list">
                            <div class="radio-inline pl-0">
                                    <span class="radio radio-primary">
                                        <input type="radio" name="is_paid" id="is_paid_no" value="0" checked>
                                        <label for="is_paid_no">{{__('vms::vehicle.Not Paied')}}</label>
                                    </span>
                            </div>
                            <div class="radio-inline">
                                    <span class="radio radio-primary">
                                        <input type="radio" name="is_paid" id="is_paid_yes" value="1">
                                        <label for="is_paid_yes">{{__('vms::vehicle.Paied')}}</label>
                                    </span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.Notes')}}</label>

                        <textarea name="violation_notes" id="violation_notes" class="form-control" rows="3" style="resize: none;">{{ old('violation_notes') }}</textarea>
                    </div>       
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="violationSave" type="submit" form="violationsForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
@endsection



@section('addCustomScripts')
    <script>
         function resetForm(){
            $('input[type=hidden]').val('');
            $("#violationsForm")[0].reset();
            $('#vehicle_id').trigger('change');
            $('#driver_id').trigger('change');
            $('#violation_type_id').trigger('change');


        }

        $(document).ready(function(){

            $('input.txt_date_input').datetimepicker({
                format: 'YYYY-MM-DD'
            });

            let violationTbl = $('table#violationTable').DataTable({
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
               {data: 'violation_number', name: 'violation_number'},
               {data: 'violation_type.violation_type_name_ar', name: 'violationType.violation_type_name_ar'},

            //    {data: 'vehicle.plate_number', name: 'vehicle.plate_number'},
               {
                    render: function ( data, type, row ) {
                        return `${row.vehicle.vehicle_plate_char_ar} - ${row.vehicle.vehicle_plate_no_ar}`;
                    } 
               },
               {
                    render: function ( data, type, row ) {
                        return `${row.driver.employee_id} - ${row.driver.employee_name_ar}`;
                    } 
               },
              // {data: 'driver.employee_name_ar', name: 'driver.employee_name_ar'},
              {data: 'violation_date', name: 'violation_date'},
              {data: 'violation_value', name: 'violation_value'},
              {data: 'is_paid', name: 'is_paid'},
              {data: 'violation_notes', name: 'violation_notes'},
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
        $('table#violationTable').on('click', ".edit_violations_btn", function () {
                var currentID = violationTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '{{ url('vms/TrafficViolations')}}/'+currentID+'/edit',
                    dataType: 'json',
                    type: 'GET',
                    beforeSend: function () {
                        blockElement($('violationsForm'));
                    },
                    success: function (data) {
                        $('input#violationsId').val(data.id);
                        $('select#vehicle_id').val(data.vehicle_id).trigger('change',{vehicle_id:data.vehicle_id});
                        $('select#driver_id').val(data.driver_id).trigger('change',{driver_id:data.driver_id});
                        $('select#violation_type_id').val(data.violation_type_id).trigger('change',{violation_type_id:data.violation_type_id});
                        $('input#violation_number').val(data.violation_number);
                        $('input#violation_date').val(data.violation_date);
                        $('input#violation_value').val(data.violation_value);
                        $('input[name = is_paid]').prop('checked',false);
                        $('input[name = is_paid][value='+data.is_paid+']').prop('checked',true);
                        $('textarea#violation_notes').val(data.violation_notes);
                        $('div#violationsModal').modal();
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('violationsForm').unblock();
                    }
                });

        });



        // Save Trade Mark
        $('#violationsForm').submit(function(e){
            e.preventDefault();
            let violationsId = parseInt($('input#violationsId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(violationsId)) && violationsId > 0 ? '{{ url('vms/TrafficViolations')}}/'+violationsId : "{{ route('TrafficViolations.store') }}" ,
            data: {
                '_token'                : "{{csrf_token()}}" ,
                'id'                    : $("input[name     = 'violationsId']").val(),
                'vehicle_id'            : $("select[name    = 'vehicle_id']").val(),
                'driver_id'             : $("select[name    = 'driver_id']").val(),
                'violation_type_id'     : $("select[name    = 'violation_type_id']").val(),
                'violation_number'      : $("input[name     = 'violation_number']").val(),
                'violation_date'        : $("input[name     = 'violation_date']").val(),
                'violation_value'       : $("input[name     = 'violation_value']").val(),  
                'is_paid'               : $("input[name     = 'is_paid']:checked").val(),
                'violation_notes'       : $("textarea[name  = 'violation_notes']").val(),
                '_method'               : (!isNaN(violationsId) && violationsId > 0)?"PUT":"POST"
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(violationsId)) && violationsId > 0) {
                        $('div#violationsModal').modal('hide');
                    }
                    resetForm();
                    violationTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
        });

        /////////Clear Form///////////////

        $("#violationsModal").on("hidden.bs.modal", function(){
            resetForm();
        });



         //Delete Record
         $('body').on('click', '.deleteViolation', function (e) {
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
                                violationTbl.draw();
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

           
        });
    </script>
@endsection
