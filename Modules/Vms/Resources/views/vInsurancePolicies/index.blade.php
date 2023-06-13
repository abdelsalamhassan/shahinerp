@extends('layouts.main')

@section('pageContent')
    {{--<!-- Form Row -->--}}
    {{--<div class="row">--}}
        {{--<div class="col-md-12">--}}
            {{--<div class="panel panel-default card-view border-panel">--}}
                {{--<div class="refresh-container">--}}
                    {{--<div class="la-anim-1"></div>--}}
                {{--</div>--}}
                {{--<div class="panel-heading">--}}
                    {{--<div class="pull-left">--}}
                        {{--<h6 class="panel-title txt-dark">إضافة حالة مركبة</h6>--}}
                    {{--</div>--}}
                    {{--<div class="pull-right">--}}
                        {{--<a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">--}}
                            {{--<i class="zmdi zmdi-chevron-down"></i>--}}
                            {{--<i class="zmdi zmdi-chevron-up"></i>--}}
                        {{--</a>--}}
                    {{--</div>--}}
                    {{--<div class="clearfix"></div>--}}
                {{--</div>--}}
                {{--<div  id="collapse_1" class="panel-wrapper collapse in">--}}
                    {{--<div  class="panel-body">--}}
                        {{--<div class="form-wrap">--}}
                            {{--<form action="{{url('/vms')}}/VehicleInsurancePolicies" method="post">--}}
                                {{--@csrf--}}
                                {{--<div class="form-group">--}}
                                    {{--<label class="control-label mb-10 text-left">شركة التأمين</label>--}}
                                    {{--<select name="insurance_company_id" id="insurance_company_id" class="select2" required>--}}
                                        {{--@forelse($insuranceCompanies as $insuranceCompany)--}}
                                            {{--<option value="{{$insuranceCompany->id}}" @if($insuranceCompany->id == old('insurance_company_id')) selected @endif>{{$insuranceCompany->vehicle_insurance_company_ar.' - '.$insuranceCompany->vehicle_insurance_company_en }}</option>--}}
                                            {{--@empty--}}
                                        {{--@endforelse--}}
                                    {{--</select>--}}
                                {{--</div>--}}
                                {{--<div class="form-group">--}}
                                    {{--<label class="control-label mb-10 text-left">رقم البوليصة</label>--}}
                                    {{--<input name="policy_number" type="text" class="form-control input-sm" value="{{ old('policy_number') }}" required>--}}
                                {{--</div>--}}

                                {{--<div class="form-group">--}}
                                    {{--<label class="control-label mb-10 text-left">مدة الفعالية</label>--}}
                                    {{--<div class="input-group input-daterange">--}}
                                        {{--<div class="input-group-addon">من</div>--}}
                                        {{--<input type="text" name="start_date" id="start_date" class="form-control" value="{{ old('start_date') }}" required>--}}
                                        {{--<div class="input-group-addon">إلى</div>--}}
                                        {{--<input name="expiry_date" id="expiry_date" type="text" class="form-control" value="{{ old('expiry_date') }}" required>--}}
                                    {{--</div>--}}
                                {{--</div>--}}
                                {{--<div class="form-group">--}}
                                    {{--<label class="control-label mb-10 text-left">تاريخ البدء</label>--}}
                                    {{--<input name="start_date" id="start_date" type="text" class="form-control input-sm" value="{{ old('start_date') }}" required>--}}
                                {{--</div>--}}
                                {{--<div class="form-group">--}}
                                    {{--<label class="control-label mb-10 text-left">تاريخ الإنتهاء</label>--}}
                                    {{--<input name="expiry_date" id="expiry_date" type="text" class="form-control input-sm" value="{{ old('expiry_date') }}" required>--}}
                                {{--</div>--}}
                                {{--<div class="form-group mb-0">--}}
                                    {{--<button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>--}}
                                {{--</div>--}}
                            {{--</form>--}}
                        {{--</div>--}}
                    {{--</div>--}}
                {{--</div>--}}
            {{--</div>--}}
        {{--</div>--}}
    {{--</div>--}}
    {{--<!-- /Form Row -->--}}

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-right">
                        <a href="#collapse_1" class="btn btn-primary fa fa-plus" id="addVehicleInsurancePolicy" data-toggle="collapse"  aria-expanded="true">
                            {{__('vms::vehicle.adding_vehicleInsurancePolicy')}}
                        </a>
                    </div>
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.vehicles_insurance_policies')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tbl_vehicleInsurancePolicy" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>id</th>
                                            <th>
                                                {{__('vms::vehicle.insurance_company_ar')}}/{{__('vms::vehicle.insurance_company_en')}}
                                            </th>
                                            <th>{{__('vms::vehicle.policy_number')}}</th>
                                            <th>{{__('vms::vehicle.start_date')}}</th>
                                            <th>{{__('vms::vehicle.expiry_date')}}</th>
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

    <div class="modal fade" id="vehicleInsurancePolicyModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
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
                                            <form  id="vehicleInsurancePolicyForm"  method="post" role="form">
                                                <input type="hidden" name="vehicleInsurancePolicy_id" id="vehicleInsurancePolicy_id" class="form-control">

                                                <div class="form-group">
                                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.insurance_company')}}</label>
                                                    <select name="insurance_company_id" id="insurance_company_id" class="optional" required>
                                                        <option value=""></option>
                                                        @forelse($insuranceCompanies as $insuranceCompany)
                                                            <option value="{{$insuranceCompany->id}}">
                                                                @if(app()->getLocale() == 'en')
                                                                    {{$insuranceCompany->vehicle_insurance_company_en}}
                                                                @else
                                                                    {{$insuranceCompany->vehicle_insurance_company_ar }}
                                                                @endif
                                                            </option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.policy_number')}} </label>
                                                    <input id="policy_number" name="policy_number" type="text" class="form-control input-sm" value="" required>
                                                </div>

                                                <div class="form-group">
                                                    <label class="control-label mb-10 text-left"> {{__('vms::vehicle.validation_period')}}</label>
                                                    <div class="input-group input-daterange">
                                                        <div class="input-group-addon">من</div>
                                                        <input type="text" name="start_date" id="start_date" class="form-control" value="" required>
                                                        <div class="input-group-addon">إلى</div>
                                                        <input name="expiry_date" id="expiry_date" type="text" class="form-control" value="" required>
                                                    </div>
                                                </div>
                                                {{--<div class="form-group">
                                                    <label class="control-label mb-10 text-left">تاريخ البدء</label>
                                                    <input name="start_date" id="start_date" type="text" class="form-control input-sm" value="{{ old('start_date') }}" required>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label mb-10 text-left">تاريخ الإنتهاء</label>
                                                    <input name="expiry_date" id="expiry_date" type="text" class="form-control input-sm" value="{{ old('expiry_date') }}" required>
                                                </div>--}}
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
                    <button type="submit" id="saveBtn" form="vehicleInsurancePolicyForm" class="btn btn-primary fa fa-plus"></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){

            $('input#start_date').datetimepicker({
                format: 'YYYY-MM-DD'
            });
            $('input#expiry_date').datetimepicker({
                format: 'YYYY-MM-DD',
                useCurrent: false //Important! See issue #1075
            });
            $("input#start_date").on("dp.change", function (e) {
                $('input#expiry_date').data("DateTimePicker").minDate(e.date);
            });
            $("input#expiry_date").on("dp.change", function (e) {
                $('input#start_date').data("DateTimePicker").maxDate(e.date);
            });


            $('#addVehicleInsurancePolicy').click(function (e) {
                e.preventDefault();
                $("#vehicleInsurancePolicyForm")[0].reset();
                $('select#insurance_company_id').trigger('change');
                //$('input#vehicleInsurancePolicy_id').val('');
                $('input[type=hidden]').val('');


                $("#modalHeading").html("{{__('vms::vehicle.adding_vehicleInsurancePolicy')}}");
                $("#saveBtn").html(" {{__('vms::vehicle.add_data')}}");
                $('#vehicleInsurancePolicyModel').modal('show');
            });

            $('#vehicleInsurancePolicyForm').submit(function (e) {
                e.preventDefault();

                var formData = new FormData($('#vehicleInsurancePolicyForm')[0]);
                let vehicleInsurancePolicy_id = parseInt($('input#vehicleInsurancePolicy_id').val());
                // check if had value assign to method PUT ( update route )
                if (!isNaN(vehicleInsurancePolicy_id) && vehicleInsurancePolicy_id > 0) {
                    formData.append('_method', 'PUT');
                }
                console.log(vehicleInsurancePolicy_id);

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: (!isNaN(vehicleInsurancePolicy_id)) && vehicleInsurancePolicy_id > 0 ? '{{ route('vehicleInsurancePolicy.update')}}' : "{{ route('vehicleInsurancePolicy.store') }}",
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            $('#vehicleInsurancePolicyForm')[0].reset();
                            //this.reset();
                            $('select#insurance_company_id').trigger('change');
                            $('input#vehicleInsurancePolicy_id').val('');
                            //this condition for hidding vacationForm after Updating data.
                            if(!isNaN(vehicleInsurancePolicy_id) && vehicleInsurancePolicy_id >0)
                            {
                                $('#vehicleInsurancePolicyModel').modal('hide');
                            }
                            vehicleInsurancePolicyTbl.draw();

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

            let vehicleInsurancePolicyTbl =  $('table#tbl_vehicleInsurancePolicy').DataTable({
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
                    {data: 'insurance_company.vehicle_insurance_company_ar', name: 'insuranceCompany.vehicle_insurance_company_ar'},
                    {data:'policy_number',name:'policy_number'},
                    {data:'start_date',name:'start_date'},
                    {data:'expiry_date',name:'expiry_date'},
                    {data:'user.name',name:'user.name'},
                    {data:'created_at',name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]]
            });

            // Get Data For One Record To Update It
            $('table#tbl_vehicleInsurancePolicy').on('click', ".edit_vehicleInsurancePolicy_btn", function () {
                var currentID = vehicleInsurancePolicyTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('vehicleInsurancePolicy.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        $("#modalHeading").html("{{__('vms::vehicle.edit_vehicleInsurancePolicy')}}");
                        blockElement($('body'));
                        $("#saveBtn").html(" {{__('vms::vehicle.update')}}");
                    },
                    success: function (data) {
                        $('input#vehicleInsurancePolicy_id').val(data.id);
                        $('select#insurance_company_id').val(data.insurance_company_id).trigger('change',{insurance_company_id:data.insurance_company_id});
                        $('input#policy_number').val(data.policy_number);
                        $('input#start_date').val(data.start_date);
                        $('input#expiry_date').val(data.expiry_date);
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });

                $('div#vehicleInsurancePolicyModel').modal();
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
                                vehicleInsurancePolicyTbl.draw(); //Make automatic refresh for yajra table in index page after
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
