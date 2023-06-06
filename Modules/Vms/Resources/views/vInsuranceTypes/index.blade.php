@extends('layouts.main')

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-right">
                        <a href="#collapse_1" class="btn btn-primary fa fa-plus" id="addVehicleInsuranceType" data-toggle="collapse"  aria-expanded="true">
                            {{__('vms::vehicle.adding_vehicleInsuranceType')}}
                        </a>
                    </div>
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.vehicles_insurance_types')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tbl_vehicleInsuranceType" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>id</th>
                                            <th>{{__('vms::vehicle.insurance_type_ar')}}</th>
                                            <th>{{__('vms::vehicle.insurance_type_en')}}</th>
                                            <th>{{__('vms::vehicle.created_by')}}</th>
                                            <th>{{__('vms::vehicle.created_at')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    {{--@forelse($vInsuranceTypes as $vInsuranceType)--}}
                                        {{--<tr>--}}
                                            {{--<td>{{$loop->iteration}}</td>--}}
                                            {{--<td>{{$vInsuranceType->vehicle_insurance_type_ar}}</td>--}}
                                            {{--<td>{{$vInsuranceType->vehicle_insurance_type_en}}</td>--}}
                                            {{--<td>{{$vInsuranceType->user->name}}</td>--}}
                                            {{--<td>{{$vInsuranceType->created_at}}</td>--}}
                                            {{--<td>--}}
                                                {{--<a href="{{url('/vms')}}/VehicleInsuranceTypes/{{$vInsuranceType->id}}/edit">--}}
                                                    {{--<button class="btn btn-success btn-icon-anim btn-square btn-xsm">--}}
                                                        {{--<i class="fa fa-pencil"></i>--}}
                                                    {{--</button>--}}
                                                {{--</a>--}}
                                                {{--<form class="inline-block frm_del_vcolor" method="post" action="{{url('/vms')}}/VehicleInsuranceTypes/{{$vInsuranceType->id}}">--}}
                                                    {{--@csrf--}}
                                                    {{--@method('DELETE')--}}
                                                    {{--<button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vcolor_submit">--}}
                                                        {{--<i class="fa fa-trash"></i>--}}
                                                    {{--</button>--}}
                                                {{--</form>--}}
                                            {{--</td>--}}
                                        {{--</tr>--}}
                                        {{--@empty--}}
                                    {{--@endforelse--}}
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

    <div class="modal fade" id="vehicleInsuranceTypeModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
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
                                            <form  id="vehicleInsuranceTypeForm"  method="post" role="form">
                                                {{--<form action="{{url('/vms')}}/VehicleInsuranceTypes" method="post">--}}
                                                @csrf
                                                <input type="hidden" name="vehicleInsuranceType_id" id="vehicleInsuranceType_id" class="form-control">
                                                <div class="form-group">
                                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.insurance_type_ar')}}</label>
                                                    <input name="vehicle_insurance_type_ar" id="vehicle_insurance_type_ar" type="text" class="form-control input-sm" value="" required>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.insurance_type_en')}}</label>
                                                    <input name="vehicle_insurance_type_en" id="vehicle_insurance_type_en" type="text" class="form-control input-sm" value="" required>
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
                    <button type="submit" id="saveBtn" form="vehicleInsuranceTypeForm" class="btn btn-primary fa fa-plus"></button>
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
            $('#addVehicleInsuranceType').click(function (e) {
                e.preventDefault();
                $('#vehicleInsuranceTypeForm').trigger("reset");
                $('input#vehicleInsuranceType_id').val('');
                $("#modalHeading").html("{{__('vms::vehicle.adding_vehicleInsuranceType')}}");
                $("#saveBtn").html(" {{__('vms::vehicle.add_data')}}");
                $('#vehicleInsuranceTypeModel').modal('show');
            });

            $('#vehicleInsuranceTypeForm').submit(function (e) {
                e.preventDefault();

                var formData = new FormData($('#vehicleInsuranceTypeForm')[0]);
                let vehicleInsuranceType_id = parseInt($('input#vehicleInsuranceType_id').val());
                // check if had value assign to method PUT ( update route )
                if (!isNaN(vehicleInsuranceType_id) && vehicleInsuranceType_id > 0) {
                    formData.append('_method', 'PUT');
                }
                console.log(vehicleInsuranceType_id);

                $.ajax({
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: (!isNaN(vehicleInsuranceType_id)) && vehicleInsuranceType_id > 0 ? '{{ route('vehicleInsuranceType.update')}}' : "{{ route('vehicleInsuranceType.store') }}",
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            $('#vehicleInsuranceTypeForm')[0].reset();
                            //this.reset();
                            $('input#vehicleInsuranceType_id').val('');
                            //this condition for hidding vacationForm after Updating data.
                            if(!isNaN(vehicleInsuranceType_id) && vehicleInsuranceType_id >0)
                            {
                                $('#vehicleInsuranceTypeModel').modal('hide');
                            }
                            vehicleInsuranceTypeTbl.draw();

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

            let vehicleInsuranceTypeTbl =  $('table#tbl_vehicleInsuranceType').DataTable({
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
                    {data:'vehicle_insurance_type_ar',name:'vehicle_insurance_type_ar'},
                    {data:'vehicle_insurance_type_en',name:'vehicle_insurance_type_en'},
                    {data:'user.name',name:'user.name'},
                    {data:'created_at',name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]]
            });

            // Get Data For One Record To Update It
            $('table#tbl_vehicleInsuranceType').on('click', ".edit_vehicleInsuranceType_btn", function () {
                var currentID = vehicleInsuranceTypeTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('vehicleInsuranceType.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        $("#modalHeading").html("{{__('vms::vehicle.edit_vehicleInsuranceType')}}");
                        blockElement($('body'));
                        $("#saveBtn").html(" {{__('vms::vehicle.update')}}");
                    },
                    success: function (data) {
                        $('input#vehicleInsuranceType_id').val(data.id);
                        $('input#vehicle_insurance_type_ar').val(data.vehicle_insurance_type_ar);
                        $('input#vehicle_insurance_type_en').val(data.vehicle_insurance_type_en);
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });

                $('div#vehicleInsuranceTypeModel').modal();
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
                                vehicleInsuranceTypeTbl.draw(); //Make automatic refresh for yajra table in index page after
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
