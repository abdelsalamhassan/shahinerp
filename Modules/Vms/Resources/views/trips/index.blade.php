@extends('layouts.main')

@section('pageContent')
    <div class="modal fade" id="tripModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title" id="tripModalHeading"></h5>
                </div>
                      <!-- Form Row -->
                <div class="row" style="margin: auto;">
                    <div class="col-md-12">
                        <div class="panel panel-default card-view border-panel">
                            <div class="refresh-container">
                                <div class="la-anim-1"></div>
                            </div>

                            <div >
                                <div  class="panel-body">
                                    <div class="form-wrap">
                                        <div class="form-body">
                                            <form  id="tripForm"  method="post" role="form" enctype="multipart/form-data">
                                                <input type="hidden" name="trip_id" id="trip_id" class="form-control">

                                                <div class="row">
                                                 <div class="form-group col-md-6">
                                                    <label class="control-label mb-10 text-left" for="trip_date"> تاريخ الرحلة </label>
                                                    <input name="trip_date" id="trip_date" type="date" class="form-control input-sm" value=" " required>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label class="control-label mb-10 text-left" for="end_location"> رقم السيارة   </label>
                                                    <select name="vehicle_id" id="vehicle_id" class="select2 form-control optional" required>
                                                        <option value=""></option>
                                                        @forelse($vehicles as $vehicle)
                                                            <option value="{{$vehicle->id}}" @if($vehicle->id == old('vehicle_id')) selected @endif>
                                                                ( {{$vehicle->vehicle_plate_no_ar }}  {{$vehicle->vehicle_plate_no_en }}    --
                                                                {{$vehicle->vehicle_plate_char_ar }}  {{$vehicle->vehicle_plate_char_en }} )
                                                                {{$vehicle->vehicleType->vehicle_type_ar }}
                                                            </option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                </div>
                                                <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label class="control-label mb-10 text-left" for="end_location">  السائق   </label>
                                                    <select name="vehicle_driver_id" id="vehicle_driver_id" class="select2 form-control optional" required>
                                                        <option value=""></option>
                                                        @forelse($vehicleDrivers as $vehicleDriver)
                                                            <option value="{{$vehicleDriver->id}}" @if($vehicleDriver->id == old('vehicle_driver_id')) selected @endif>
                                                                {{$vehicleDriver->employee_name_ar }}--{{$vehicleDriver->employee_id }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label class="control-label mb-10 text-left" for="total_weight">  الوزن الكلى بالطن</label>
                                                    <input name="total_weight" id="total_weight" type="number" min="0.01" step="0.01" class="form-control input-sm" value=" " required>
                                                </div>
                                                </div>
                                                <div class="row">
                                                <div class="form-group col-md-8">
                                                    <label class="control-label mb-10 text-left" for="route_id"> مسار الرحلة</label>
                                                    <select name="route_id" id="route_id" class="select2 form-control optional" required>
                                                        <option value=""></option>
                                                        @forelse($tripRoutes as $tripRoute)
                                                            <option value="{{$tripRoute->id}}" @if($tripRoute->id == old('route_id')) selected @endif>
                                                                {{$tripRoute->startLocation->location_name_ar }} -- {{$tripRoute->endLocation->location_name_ar }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                </div>
                                                <div class="row">
                                                <div class="form-group col-md-8">
                                                    <label class="control-label mb-10 text-left" for="notes"> الملاحظات </label>
                                                    <input name="notes" id="notice" type="text" style="height: 100px;" class="form-control input-sm" value=" ">
                                                </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Form Row -->
                <div class="modal-footer">
                    <button type="submit" id="saveBtn1" form="tripForm" style="height: 40px;width: 120px;" class="btn btn-primary fa fa-plus"></button>
                    <button type="button" style="height: 40px;width: 90px;" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-right">
                        <a href="#collapse_1" class="btn btn-primary fa fa-plus" id="addTrip" data-toggle="collapse"  aria-expanded="true">
                            {{__('vms::vehicle.adding_trip')}}
                        </a>
                    </div>
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.trips')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tbl_trip" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>id</th>
                                            <th>{{__('vms::vehicle.trip_date')}}</th>
                                            <th>{{__('vms::vehicle.driver_name')}}</th>
                                            <th>{{__('vms::vehicle.vehicle_number')}}</th>
                                            <th>{{__('vms::vehicle.total_weight')}}</th>
                                            <th>{{__('vms::vehicle.total_cost')}}</th>
                                            <th>{{__('vms::vehicle.trip_route')}}</th>
                                            <th>{{__('vms::vehicle.created_by')}}</th>
                                            <th>{{__('vms::vehicle.notes')}}</th>
                                            <th>{{__('vms::vehicle.created_at')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>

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
    @stop
    <div id="trip_attachment_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog bd-example-modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title" id="modalHeading"> </h5>
                </div>
                <div class="modal-body">
                    <form id="trip_attachment_frm" method="post" action="" enctype="multipart/form-data">
                        {{--@csrf--}}
                        <div class="form-group">
                            <label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>
                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                <div class="form-control" data-trigger="fileinput">
                                    <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                    <span class="fileinput-filename"></span>
                                </div>
                                <span class="input-group-addon fileupload btn btn-default btn-anim btn-file">
                                    <i class="fa fa-upload"></i>
                                    <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span>
                                    <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                    <input type="file" name="attachment" id="add_trip_attachment" />
                                </span>
                                <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput">
                                    <i class="fa fa-trash"></i>
                                    <span class="btn-text">{{__('vms::vehicle.delete')}}</span>
                                </a>
                            </div>
                        </div>

                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="saveBtn2" form="trip_attachment_frm" class="btn btn-primary fa fa-plus"></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>

    @section('addCustomScripts')
        <script>
            $(document).ready(function(){

                $('#addTrip').click(function (e) {
                    e.preventDefault();

                    $("#tripForm")[0].reset();
                    //$('input#location_id').val('');
                    $('input[type=hidden]').val('');
                    $('select#vehicle_id').trigger('change');
                    $('select#vehicle_driver_id').trigger('change');
                    $('select#route_id').trigger('change');
                    $('input#trip_date').val('');
                    $('input#total_weight').val('');

                    $("#tripModalHeading").html("{{__('vms::vehicle.adding_trip')}}");
                    $("#saveBtn1").html(" {{__('vms::vehicle.add_data')}}");
                    $('#tripModel').modal('show');
                });

                $('#tripForm').submit(function (e) {
                    e.preventDefault();

                    var formData = new FormData($('#tripForm')[0]);
                    let trip_id = parseInt($('input#trip_id').val());
                    // check if had value assign to method PUT ( update route )
                    if (!isNaN(trip_id) && trip_id > 0) {
                        formData.append('_method', 'PUT');
                    }
                    console.log(trip_id);

                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data:formData, //get all values from Form and then pass this Form to URL.
                        url: (!isNaN(trip_id)) && trip_id > 0 ? '{{ url('vms/trips')}}/'+trip_id : "{{ route('trip.store') }}",
                        type:"POST",
                        dataType:'json',
                        processData: false,
                        contentType: false,
                        cache: false,
                        success: function (data) {
                            if (data.success) {
                                $('#tripForm')[0].reset();
                                //this.reset();
                                $('input#trip_id').val('');
                                $('select#vehicle_id').trigger('change');
                                $('select#vehicle_driver_id').trigger('change');
                                $('select#route_id').trigger('change');
                                $('input#trip_date').val('');
                                $('input#total_weight').val('');

                                //this condition for hidding vacationForm after Updating data.
                                if(!isNaN(trip_id) && trip_id >0)
                                {
                                    $('#tripModel').modal('hide');
                                }
                                tripTbl.draw();

                                showSuccess("Success", data.message);
                            }
                        },
                        error: function (error) {
                            var err = JSON.parse(error.responseText);
                            if (typeof err.errors[0] !== "undefined")
                                showError('error', err.errors[0]);
                            else
                                showError('error', err.message);
                        },
                    });
                });

                let tripTbl =  $('table#tbl_trip').DataTable({
                    dom: 'Blfrtip',
                    buttons: [
                        //Copy Table
                        {
                            extend:    'copyHtml5',
                            text:      '<i class="fa fa-copy"></i>',
                            titleAttr: 'Copy'
                        },
                        //EXCEl Sheet
                        {
                            extend:    'excelHtml5',
                            text:      '<i class="fa fa-file-excel-o"></i>',
                            titleAttr: 'Excel'
                        },
                        {
                            extend: 'print',
                            text: '<i class="fa fa-print"></i>',
                            exportOptions: {
                                columns: ':visible'
                            },
                            customize: function ( win ) {
                                $(win.document.body)
                                    .css( 'font-size', '10pt' )
                            }
                        },
                        //JSON Collection
                        {
                            text: '<i class="fa fa-file-code-o"></i>',
                            titleAttr: 'JSON Collection',
                            action: function ( e, dt, button, config ) {
                                var data = dt.buttons.exportData();

                                $.fn.dataTable.fileSave(
                                    new Blob( [ JSON.stringify( data ) ] ),
                                    'Export.json'
                                );
                            }
                        },
                        //HIDE Colmuns
                        {
                            extend:    'colvis',
                            colvis: 'Change columns',
                            columnText: function ( dt, idx, title ) {
                                return (idx+1)+': '+title;
                            },
                            text:      '<i class="fa fa-spin fa-eye-slash"></i>',
                            titleAttr: 'Column visibility'
                        },

                    ],
                    stateSave: true,
                    lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
                    serverSide:true,
                    processing:true,

                    ajax:window.location.href,
                    columns:[
                        {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                        {data:'id',name:'id',visible:false},
                        {data:'trip_date',name:'trip_date'},
                        {
                            render:function(data,type,row) {
                                return `${row.vehicle_driver.employee_id} - ${row.vehicle_driver.employee_name_ar}`;
                            }
                        },
                        //{data: 'vehicle.plate_number', name: 'vehicle.plate_number'},
                        {
                            render: function ( data, type, row ) {
                                return `${row.vehicle.vehicle_plate_char_ar} - ${row.vehicle.vehicle_plate_no_ar}`;
                            }
                        },
                        {data: 'total_weight', name: 'total_weight'},
                        {data: 'total_cost', name: 'total_cost'},

                         //{data:'route.start_location.location_name_ar', name:'route.startLocation.location_name_ar'},
                         {
                             render: function ( data, type, row ) {
                                 return `${row.route.startLocation.location_name_ar} - ${row.route.endLocation.location_name_ar}`;
                             }
                         },
                        {data:'user.name',name:'user.name'},
                        {data: 'notes', name: 'notes'},
                        {data:'created_at',name:'created_at'},
                        {data:'options',name:'options'},
                    ],
                    order: [[ 1, "desc" ]]
                });

                // Get Data For One Record To Update It
                $('table#tbl_trip').on('click', ".edit_trip_btn", function (e) {
                    var currentID = tripTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: '{{url('vms/trips')}}/'+currentID+'/edit',
                        dataType: 'json',
                        type: 'GET',
                        data: {
                            id: currentID,
                        },
                        beforeSend: function () {
                            $("#tripModalHeading").html("{{__('vms::vehicle.edit_trip')}}");
                            blockElement($('body'));
                            $("#saveBtn1").html(" {{__('vms::vehicle.update')}}");
                        },
                        success: function (data) {
                            $('input#trip_id').val(data.id);
                            $('input#trip_date').val(data.trip_date);
                            // $('select#vehicle_driver_id').val(data.vehicle_driver_id).trigger('change',{vehicle_driver_id:data.vehicle_driver_id});
                            $('select#vehicle_driver_id').val(data.vehicle_driver_id).trigger('change');
                            // $('select#vehicle_id').val(data.vehicle_id).trigger('change',{vehicle_id:data.vehicle_id});
                            $('select#vehicle_id').val(data.vehicle_id).trigger('change');
                            $('input#total_weight').val(data.total_weight);
                            // $('select#route_id').val(data.route_id).trigger('change',{route_id:data.route_id});
                            $('select#route_id').val(data.route_id).trigger('change');
                        },
                        error: function () {
                            showError('error', 'Unexpected error occurred');
                        },
                        complete: function () {
                            $('body').unblock();
                        }
                    });

                    $('div#tripModel').modal();
                });

                $('body').on('click', 'button.frm_del_vClassification_submit', function () {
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
                    }, function(isConfirmed){
                        if(isConfirmed){
                            let actionUrl = clickedButton.closest('form').attr('action');
                            $.ajax({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                url: actionUrl,
                                dataType: 'json',
                                type: 'delete',
                                success: function (data) {
                                    showSuccess('Success',data.message);
                                    tripTbl.draw(); //Make automatic refresh for yajra table in index page after
                                    // deleting record to show remaining values.
                                },
                                error: function (error) {
                                    if(typeof error.responseJSON.message !== "undefined"){
                                        showError('error', error.responseJSON.message);
                                    }else{
                                        showError('error', 'Unexpected error occurred');
                                    }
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


        function uploadTripAttachment(trip_id) {
            action_url = sys_base_url+'/vms/trips/'+trip_id+'/upload';
            $('form#trip_attachment_frm').attr('action',action_url);
            $('div#trip_attachment_modal').modal();
            $("#trip_attachment_frm")[0].reset();

            $("#modalHeading").html("{{__('vms::vehicle.attachment_trip')}}");
            $("#saveBtn2").html(" {{__('vms::vehicle.add_attachment')}}");
        }

            $('#trip_attachment_frm').submit(function (e) {
                e.preventDefault();
                let url = $(this).attr('action');
                var formData = new FormData($('#trip_attachment_frm')[0]);
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: url,
                    type:"POST",
                    encType:'multipart/form-data',
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            $('#trip_attachment_modal').modal('hide');
                            showSuccess("Success", data.message);
                            tripTbl.draw();
                        }
                    },
                    error: function (error) {
                        var err = JSON.parse(error.responseText);
                        if (typeof err.errors[0] !== "undefined")
                            showError('error', err.errors[0]);
                        else
                            showError('error', err.message);
                    },
                });
            });

        </script>
    @endsection
