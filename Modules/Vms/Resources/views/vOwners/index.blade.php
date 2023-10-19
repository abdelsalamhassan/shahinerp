@extends('layouts.main')

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-right">
                        <a href="#collapse_1" class="btn btn-primary fa fa-plus" id="addVehicleOwner" data-toggle="collapse"  aria-expanded="true">
                            {{__('vms::vehicle.adding_vehicleOwner')}}
                        </a>
                    </div>
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.vehicles_owners')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tbl_vehicleOwner" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>id</th>
                                            <th>{{__('vms::vehicle.vehicle_owner_name_ar')}}</th>
                                            <th>{{__('vms::vehicle.vehicle_owner_name_en')}}</th>
                                            <th>{{__('vms::vehicle.vehicle_owner_identity')}}</th>
                                            <th>{{__('vms::vehicle.created_by')}}</th>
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

    <div class="modal fade" id="vehicleOwnerModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog  ">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title" id="modalHeading"></h5>
                </div>
                <!--  <div class="modal-body" > --!>
                      <!-- Form Row -->
                <div class="row" style="margin: auto;">
                    <div class="col-md-12">
                        <div class="panel panel-default card-view border-panel">
                            <div class="refresh-container">
                                <div class="la-anim-1"></div>
                            </div>

                            <div   >
                                <div  class="panel-body">
                                    <div class="form-wrap">
                                        <div class="form-body">
                                            <form  id="vehicleOwnerForm"  method="post" role="form">
                                                {{--<form action="{{url('/vms')}}/VehicleInsuranceTypes" method="post">--}}
                                                @csrf
                                                <input type="hidden" name="vehicleOwner_id" id="vehicleOwner_id" class="form-control">
                                                <div class="form-group">
                                                    <label class="control-label mb-10 text-left">إسم المالك - عربي</label>
                                                    <input id="vehicle_owner_name_ar" name="vehicle_owner_name_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_owner_name_ar') }}" required>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label mb-10 text-left">إسم المالك - إنجليزي</label>
                                                    <input id="vehicle_owner_name_en" name="vehicle_owner_name_en" type="text" class="form-control input-sm" value="{{ old('vehicle_owner_name_en') }}" required>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label mb-10 text-left">رقم هوية المالك</label>
                                                    <input id="vehicle_owner_identity" name="vehicle_owner_identity" type="text" class="form-control input-sm" value="{{ old('vehicle_owner_identity ') }}" required>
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
                    <button type="submit" id="saveBtn" form="vehicleOwnerForm" class="btn btn-primary fa fa-plus"></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name= "csrf-token"]').attr('content')
                }
            });
            $('#addVehicleOwner').click(function (e) {
                e.preventDefault();
                $('#vehicleOwnerForm').trigger("reset");
                $('input#vehicleOwner_id').val('');
                $("#modalHeading").html("{{__('vms::vehicle.adding_vehicleOwner')}}");
                $("#saveBtn").html(" {{__('vms::vehicle.add_data')}}");
                $('#vehicleOwnerModel').modal('show');
            });

            $('#vehicleOwnerForm').submit(function (e) {
                e.preventDefault();

                var formData = new FormData($('#vehicleOwnerForm')[0]);
                let vehicleOwner_id = parseInt($('input#vehicleOwner_id').val());
                // check if had value assign to method PUT ( update route )
                if (!isNaN(vehicleOwner_id) && vehicleOwner_id > 0) {
                    formData.append('_method', 'PUT');
                }
                console.log(vehicleOwner_id);

                $.ajax({
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: (!isNaN(vehicleOwner_id)) && vehicleOwner_id > 0 ? '{{ route('vehicleOwner.update')}}' : "{{ route('vehicleOwner.store') }}",
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            $('#vehicleOwnerForm')[0].reset();
                            //this.reset();
                            $('input#vehicleOwner_id').val('');
                            //this condition for hidding vacationForm after Updating data.
                            if(!isNaN(vehicleOwner_id) && vehicleOwner_id >0)
                            {
                                $('#vehicleOwnerModel').modal('hide');
                            }
                            vehicleOwnerTbl.draw();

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

            let vehicleOwnerTbl =  $('table#tbl_vehicleOwner').DataTable({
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
                    {data:'vehicle_owner_name_ar',name:'vehicle_owner_name_ar'},
                    {data:'vehicle_owner_name_en',name:'vehicle_owner_name_en'},
                    {data:'vehicle_owner_identity',name:'vehicle_owner_identity'},
                    {data:'user.name',name:'user.name'},
                    {data:'created_at',name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]]
            });

            // Get Data For One Record To Update It
            $('table#tbl_vehicleOwner').on('click', ".edit_vehicleOwner_btn", function () {
                var currentID = vehicleOwnerTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('vehicleOwner.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        $("#modalHeading").html("{{__('vms::vehicle.edit_vehicleOwner')}}");
                        blockElement($('body'));
                        $("#saveBtn").html(" {{__('vms::vehicle.update')}}");
                    },
                    success: function (data) {
                        $('input#vehicleOwner_id').val(data.id);
                        $('input#vehicle_owner_name_ar').val(data.vehicle_owner_name_ar);
                        $('input#vehicle_owner_name_en').val(data.vehicle_owner_name_en);
                        $('input#vehicle_owner_identity').val(data.vehicle_owner_identity);
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });

                $('div#vehicleOwnerModel').modal();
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
                                vehicleOwnerTbl.draw(); //Make automatic refresh for yajra table in index page after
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
    </script>
@endsection
