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
                        {{--<h6 class="panel-title txt-dark">مسار الرحلة</h6>--}}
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
                            {{--<form action="{{url('/vms')}}/tripRoutes" method="post"  onsubmit="return validateForm()">--}}
                                {{--@csrf--}}
                                {{--<div class="form-group col-md-3">--}}
                                    {{--<label class="control-label mb-10 text-left" for="start_location"> موقع بداية الرحلة </label>--}}
                                    {{--<select name="start_location" id="start_location" class="select2 form-control optional" >--}}
                                        {{--<option value=""></option>--}}
                                        {{--@forelse($locations as $location)--}}
                                            {{--<option value="{{$location->id}}" @if($location->id == old('start_location')) selected @endif>{{$location->location_name_ar  }}--{{ $location->city->city_name_ar }}</option>--}}
                                        {{--@empty--}}
                                        {{--@endforelse--}}
                                    {{--</select>--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-3">--}}
                                    {{--<label class="control-label mb-10 text-left" for="end_location"> موقع نهاية الرحلة </label>--}}
                                    {{--<select name="end_location" id="end_location" class="select2 form-control optional" >--}}
                                        {{--<option value=""></option>--}}
                                        {{--@forelse($locations as $location)--}}
                                            {{--<option value="{{$location->id}}" @if($location->id == old('end_location')) selected @endif>{{$location->location_name_ar}}--{{ $location->city->city_name_ar }}</option>--}}
                                        {{--@empty--}}
                                        {{--@endforelse--}}
                                    {{--</select>--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-2">--}}
                                    {{--<label class="control-label mb-10 text-left" for="going_distance"> مسافة الذهاب</label>--}}
                                    {{--<input name="going_distance" id="going_distance" step="0.01" min="0.01" type="number" class="form-control input-sm" value="{{ old('going_distance') }}" required>--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-2">--}}
                                    {{--<label class="control-label mb-10 text-left" for="incoming_distance"> مسافة الإياب</label>--}}
                                    {{--<input name="incoming_distance" id="incoming_distance" step="0.01" min="0.01" type="number" class="form-control input-sm" value="{{ old('incoming_distance') }}" required>--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-2">--}}
                                    {{--<label class="control-label mb-10 text-left" for="total_distance"> المسافة الكلية </label>--}}
                                    {{--<input name="total_distance" id="total_distance"type="number" class="form-control input-sm" value="{{ old('total_distance') }}" required readonly>--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-3">--}}
                                    {{--<label class="control-label mb-10 text-left" for="price_for_liter"> سعر اللتر </label>--}}
                                    {{--<input name="price_for_liter" id="price_for_liter" type="number" step="0.01"  min="0.01" class="form-control input-sm" value="{{ old('price_for_liter') }}" required >--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-3">--}}
                                    {{--<label class="control-label mb-10 text-left" for="consumption_rate">معدل الإستهلاك( لتر/كيلو ) </label>--}}
                                    {{--<input name="consumption_rate" id="consumption_rate" step="0.01" min="0.01" type="number" class="form-control input-sm" value="{{ old('consumption_rate') }}" required >--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-2">--}}
                                    {{--<label class="control-label mb-10 text-left" for="extra_cost_value">نسبة القيمة الإضافية</label>--}}
                                    {{--<input name="extra_cost_value" id="extra_cost_value" type="number" class="form-control input-sm" --}}
                                    {{--value="{{ old('extra_cost_value') }}" placeholder="{{ old('extra_cost_value') }}" required >--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-2">--}}
                                    {{--<label class="control-label mb-10 text-left" for="total_liter"> إجمالى سعر الليترات</label>--}}
                                    {{--<input name="total_liter" id="total_liter" type="number" class="form-control input-sm" value="{{ old('total_liter') }}" required readonly>--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-2">--}}
                                    {{--<label class="control-label mb-10 text-left" for="normal_trip_cost"> تكلفة الرحلة العادية (16-20 طن) </label>--}}
                                    {{--<input name="normal_trip_cost" id="normal_trip_cost" step="0.01" min="0.01"  type="number" class="form-control input-sm"--}}
                                    {{--value="{{ old('normal_trip_cost') }}" required>--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-3">--}}
                                    {{--<label class="control-label mb-10 text-left" for="extra_trip_cost"> سعر الطن</label>--}}
                                    {{--<input name="extra_trip_cost" id="extra_trip_cost" type="number" class="form-control input-sm" step="0.01" min="0.01" value="{{ old('extra_trip_cost') }}" required >--}}
                                {{--</div>--}}
                                {{----}}
                                {{--<div class="form-group col-md-3">--}}
                                    {{--<label class="control-label mb-10 text-left" for="extra_cost"> تكلفة إضافية</label>--}}
                                    {{--<input name="extra_cost" id="extra_cost" type="number" class="form-control input-sm" value="{{ old('extra_cost') }}" required readonly>--}}
                                {{--</div>--}}
                                {{----}}
                                {{--<div class="form-group col-md-2">--}}
                                    {{--<label class="control-label mb-10 text-left" for="rounding_value"> التقريب(أقرب 5 ريال) </label>--}}
                                    {{--<input name="rounding_value" id="rounding_value" type="number" class="form-control input-sm" value="{{ old('rounding_value') }}" required readonly>--}}
                                {{--</div>--}}
                                {{--<div class="form-group col-md-2">--}}
                                    {{--<label class="control-label mb-10 text-left" for="total_cost"> إجمالى التكلفة</label>--}}
                                    {{--<input name="total_cost" id="total_cost" type="number" class="form-control input-sm" value="{{ old('total_cost') }}" required readonly>--}}
                                {{--</div>--}}

                                {{--<div class="form-group  pt-30 col-md-2">--}}
                                    {{--<button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>--}}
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
                        <a href="#collapse_1" class="btn btn-primary fa fa-plus" id="addTripRoute" data-toggle="collapse"  aria-expanded="true">
                            {{__('vms::vehicle.adding_tripRoute')}}
                        </a>
                    </div>
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.tripsRoutes')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tbl_tripRoute" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>id</th>
                                            <th>{{__('vms::vehicle.startLocation')}}</th>
                                            <th>{{__('vms::vehicle.endLocation')}}</th>
                                            <th>{{__('vms::vehicle.going_distance')}}</th>
                                            <th>{{__('vms::vehicle.incoming_distance')}}</th>
                                            <th>{{__('vms::vehicle.total_distance')}}</th>
                                            <th>{{__('vms::vehicle.price_for_liter')}}</th>
                                            <th>{{__('vms::vehicle.total_liter')}}</th>
                                            <th>{{__('vms::vehicle.consumption_rate')}}</th>
                                            <th>{{__('vms::vehicle.extra_cost')}}</th>
                                            <th>{{__('vms::vehicle.rounding_value')}}</th>
                                            <th>{{__('vms::vehicle.normal_trip_cost')}}</th>
                                            <th>{{__('vms::vehicle.extra_trip_cost')}}</th>
                                            <th>{{__('vms::vehicle.total_cost')}}</th>
                                            <th>{{__('vms::vehicle.created_by')}}</th>
                                            <th>{{__('vms::vehicle.created_at')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                    </thead>
                                    <tbody>
                                    {{--@forelse($tripRoutes as $tripRoute)--}}
                                        {{--<tr>--}}
                                            {{--<td>{{$loop->iteration}}</td>--}}
                                            {{--<td>{{ $tripRoute -> startLocation ->location_name_ar  }}</td>--}}
                                            {{--<td>{{ $tripRoute -> endLocation ->location_name_ar  }}</td>--}}
                                            {{--<td>{{ $tripRoute -> going_distance }}</td>--}}
                                            {{--<td>{{ $tripRoute -> incoming_distance	 }}</td>--}}
                                            {{--<td>{{ $tripRoute -> total_distance }}</td>--}}
                                            {{--<td>{{ $tripRoute -> price_for_liter }}</td>--}}
                                            {{--<td>{{ $tripRoute -> total_liter }}</td>--}}
                                            {{--<td>{{ $tripRoute -> consumption_rate }}</td>--}}
                                            {{--<td>{{ $tripRoute -> extra_cost }}</td>--}}
                                            {{--<td>{{ $tripRoute -> rounding_value }}</td>--}}
                                            {{--<td>{{ $tripRoute -> normal_trip_cost }}</td>--}}
                                            {{--<td>{{ $tripRoute -> extra_trip_cost }}</td>--}}
                                            {{--<td>{{ $tripRoute -> total_cost }}</td>--}}
                                            {{--<td>{{$tripRoute->user->name}}</td>--}}

                                            {{--<td>--}}
                                                {{--<a href="{{url('/vms')}}/tripRoutes/{{$tripRoute->id}}/edit">--}}
                                                    {{--<button class="btn btn-success btn-icon-anim btn-square btn-xsm">--}}
                                                        {{--<i class="fa fa-pencil"></i>--}}
                                                    {{--</button>--}}
                                                {{--</a>--}}
                                                {{--<form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/tripRoutes/{{$tripRoute->id}}">--}}
                                                    {{--@csrf--}}
                                                    {{--@method('DELETE')--}}
                                                    {{--<button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">--}}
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

    <div class="modal fade" id="tripRouteModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog  modal-lg">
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
                                            <form  id="tripRouteForm"  method="post" role="form">

                                                <input type="hidden" name="tripRoute_id" id="tripRoute_id" class="form-control">


                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left" for="start_location"> موقع بداية الرحلة </label>
                                                    <select name="start_location" id="start_location" class="select2 form-control optional" >
                                                        <option value=""></option>
                                                        @forelse($locations as $location)
                                                            <option value="{{$location->id}}" @if($location->id == old('start_location')) selected @endif>{{$location->location_name_ar  }}--{{ $location->city->city_name_ar }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left" for="end_location"> موقع نهاية الرحلة </label>
                                                    <select name="end_location" id="end_location" class="select2 form-control optional" >
                                                        <option value=""></option>
                                                        @forelse($locations as $location)
                                                            <option value="{{$location->id}}" @if($location->id == old('end_location')) selected @endif>{{$location->location_name_ar}}--{{ $location->city->city_name_ar }}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left" for="going_distance"> مسافة الذهاب</label>
                                                    <input name="going_distance" id="going_distance" step="0.01" min="0.01" type="number" class="form-control input-sm" value="{{ old('going_distance') }}" required>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left" for="incoming_distance"> مسافة الإياب</label>
                                                    <input name="incoming_distance" id="incoming_distance" step="0.01" min="0.01" type="number" class="form-control input-sm" value="{{ old('incoming_distance') }}" required>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <label class="control-label mb-10 text-left" for="total_distance"> المسافة الكلية </label>
                                                    <input name="total_distance" id="total_distance"type="number" class="form-control input-sm" value="{{ old('total_distance') }}" required readonly>
                                                </div>


                                                <div class="form-group col-md-3" style="margin-top: 50px;">
                                                    <label class="control-label mb-10 text-left" for="price_for_liter"> سعر اللتر </label>
                                                    <input name="price_for_liter" id="price_for_liter" type="number" step="0.01"  min="0.01" class="form-control input-sm" value="{{ old('price_for_liter') }}" required >
                                                </div>
                                                <div class="form-group col-md-3" style="margin-top: 50px;">
                                                    <label class="control-label mb-10 text-left" for="consumption_rate">معدل الإستهلاك( لتر/كيلو ) </label>
                                                    <input name="consumption_rate" id="consumption_rate" step="0.01" min="0.01" type="number" class="form-control input-sm" value="{{ old('consumption_rate') }}" required >
                                                </div>
                                                <div class="form-group col-md-2" style="margin-top: 30px;">
                                                    <label class="control-label mb-10 text-left" for="extra_cost_value">نسبة القيمة الإضافية</label>
                                                    <input name="extra_cost_value" id="extra_cost_value" type="number" class="form-control input-sm"
                                                           value="{{ old('extra_cost_value') }}" placeholder="{{ old('extra_cost_value') }}" required >
                                                </div>
                                                <div class="form-group col-md-2" style="margin-top: 30px;">
                                                    <label class="control-label mb-10 text-left" for="total_liter"> إجمالى سعر الليترات</label>
                                                    <input name="total_liter" id="total_liter" type="number" class="form-control input-sm" value="{{ old('total_liter') }}" required readonly>
                                                </div>
                                                <div class="form-group col-md-2" style="margin-top: 10px;">
                                                    <label class="control-label mb-10 text-left" for="normal_trip_cost"> تكلفة الرحلة العادية (16-20 طن) </label>
                                                    <input name="normal_trip_cost" id="normal_trip_cost" step="0.01" min="0.01"  type="number" class="form-control input-sm"
                                                           value="{{ old('normal_trip_cost') }}" required>
                                                </div>


                                                <div class="form-group col-md-3" style="margin-top: 30px;">
                                                    <label class="control-label mb-10 text-left" for="extra_trip_cost"> سعر الطن</label>
                                                    <input name="extra_trip_cost" id="extra_trip_cost" type="number" class="form-control input-sm" step="0.01" min="0.01" value="{{ old('extra_trip_cost') }}" required >
                                                </div>

                                                <div class="form-group col-md-3" style="margin-top: 30px;">
                                                    <label class="control-label mb-10 text-left" for="extra_cost"> تكلفة إضافية</label>
                                                    <input name="extra_cost" id="extra_cost" type="number" class="form-control input-sm" value="{{ old('extra_cost') }}" required readonly>
                                                </div>

                                                <div class="form-group col-md-2" style="margin-top: 10px;">
                                                    <label class="control-label mb-10 text-left" for="rounding_value"> التقريب(أقرب 5 ريال) </label>
                                                    <input name="rounding_value" id="rounding_value" type="number" class="form-control input-sm" value="{{ old('rounding_value') }}" required readonly>
                                                </div>
                                                <div class="form-group col-md-2" style="margin-top: 30px;">
                                                    <label class="control-label mb-10 text-left" for="total_cost"> إجمالى التكلفة</label>
                                                    <input name="total_cost" id="total_cost" type="number" class="form-control input-sm" value="{{ old('total_cost') }}" required readonly>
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
                    <button type="submit" id="saveBtn" form="tripRouteForm" class="btn btn-primary fa fa-plus"></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>
@stop
@section('addCustomScripts')
    <script>

        $(document).ready(function(){
            $('#addTripRoute').click(function (e) {
                e.preventDefault();

                $("#tripRouteForm")[0].reset();
                //$('input#tripRoute_id').val('');
                $('input[type=hidden]').val('');
                $('select#start_location').trigger('change');
                $('select#end_location').trigger('change');

                $("#modalHeading").html("{{__('vms::vehicle.adding_tripRoute')}}");
                $("#saveBtn").html(" {{__('vms::vehicle.add_data')}}");
                $('#tripRouteModel').modal('show');
            });

            $('#tripRouteForm').submit(function (e) {
                e.preventDefault();

                var formData = new FormData($('#tripRouteForm')[0]);
                let tripRoute_id = parseInt($('input#tripRoute_id').val());
                // check if had value assign to method PUT ( update route )
                if (!isNaN(tripRoute_id) && tripRoute_id > 0) {
                    formData.append('_method', 'PUT');
                }
                console.log(tripRoute_id);

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: (!isNaN(tripRoute_id)) && tripRoute_id > 0 ? '{{ route('tripRoute.update')}}' : "{{ route('tripRoute.store') }}",
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            $('#tripRouteForm')[0].reset();
                            //this.reset();
                            $('input#tripRoute_id').val('');
                            $('select#start_location').trigger('change');
                            $('select#end_location').trigger('change');

                            //this condition for hidding vacationForm after Updating data.
                            if(!isNaN(tripRoute_id) && tripRoute_id >0)
                            {
                                $('#tripRouteModel').modal('hide');
                            }
                            tripRouteTbl.draw();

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

            let tripRouteTbl =  $('table#tbl_tripRoute').DataTable({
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
                    {data:'startLocation.location_name_ar',name:'startLocation.location_name_ar'},
                    {data:'endLocation.location_name_ar',name:'endLocation.location_name_ar'},
                    {data:'going_distance',name:'going_distance'},
                    {data:'incoming_distance',name:'incoming_distance'},
                    {data:'total_distance',name:'total_distance'},
                    {data:'price_for_liter',name:'price_for_liter'},
                    {data:'total_liter',name:'total_liter'},
                    {data:'consumption_rate',name:'consumption_rate'},
                    {data:'extra_cost_value',name:'extra_cost_value'},
                    {data:'rounding_value',name:'rounding_value'},
                    {data:'normal_trip_cost',name:'normal_trip_cost'},
                    {data:'extra_trip_cost',name:'extra_trip_cost'},
                    {data:'total_cost',name:'total_cost'},
                    {data:'user.name',name:'user.name'},
                    {data:'created_at',name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]]
            });

            // Get Data For One Record To Update It
            $('table#tbl_tripRoute').on('click', ".edit_tripRoute_btn", function () {
                var currentID = tripRouteTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('tripRoute.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        $("#modalHeading").html("{{__('vms::vehicle.edit_tripRoute')}}");
                        blockElement($('body'));
                        $("#saveBtn").html(" {{__('vms::vehicle.update')}}");
                    },
                    success: function (data) {
                        $('input#tripRoute_id').val(data.id);
                        $('select#start_location').val(data.start_location.id).trigger('change');
                        $('select#end_location').val(data.end_location.id).trigger('change');
                        $('input#going_distance').val(data.going_distance);
                        $('input#incoming_distance').val(data.incoming_distance);
                        $('input#total_distance').val(data.total_distance);

                        $('input#price_for_liter').val(data.price_for_liter);
                        $('input#consumption_rate').val(data.consumption_rate);
                        $('input#extra_cost_value').val(data.extra_cost_value);
                        $('input#total_liter').val(data.total_liter);

                        $('input#normal_trip_cost').val(data.normal_trip_cost);
                        $('input#extra_trip_cost').val(data.extra_trip_cost);
                        $('input#extra_cost').val(data.extra_cost);

                        $('input#rounding_value').val(data.rounding_value);
                        $('input#total_cost').val(data.total_cost);
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });

                $('div#tripRouteModel').modal();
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
                                tripRouteTbl.draw(); //Make automatic refresh for yajra table in index page after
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

            $('#going_distance,#incoming_distance,#price_for_liter,#consumption_rate,#extra_cost_value').change(function(){
                var going_distance      = ($('#going_distance').val());
                var price_for_liter     = ($('#price_for_liter').val());
                var consumption_rate    = ($('#consumption_rate').val());
                var extra_cost_value    = ($('#extra_cost_value').val());
                calculateTrip(going_distance, price_for_liter, consumption_rate, extra_cost_value)

            });
        });

        function calculateTrip(goingDistance, litrePrice, consumptionRate, extraCost){
            if(goingDistance.length > 0 ){
                let goingDistanceVal    = parseFloat(goingDistance)  
                if(!isNaN(goingDistanceVal)){
                    let returnDist          = goingDistanceVal;
                    let totDistance         = parseFloat(returnDist+goingDistanceVal);
                    $('#going_distance').val(goingDistanceVal.toFixed(2));
                    $('#incoming_distance').val(returnDist.toFixed(2));
                    $('#total_distance').val(totDistance.toFixed(2));

                    if(litrePrice.length> 0 && consumptionRate.length> 0 && extraCost.length > 0 ){
                        let litrePriceVal       = parseFloat(litrePrice)
                        let consumptionRateVal  = parseFloat(consumptionRate)
                        let extraCostValue      = parseFloat(extraCost/100)

                        if(!isNaN(litrePriceVal) && !isNaN(consumptionRateVal) && !isNaN(extraCostValue) ){
                            let totDistanceLitersCost   = parseFloat((totDistance/consumptionRateVal)*litrePriceVal);
                            let totCostPlusTenPercent   = (totDistanceLitersCost*( 1 + extraCostValue) );
                            let rounding_value          = ( 5.00-(totCostPlusTenPercent)%5);
                            let costTenPercent          = (totDistanceLitersCost *extraCostValue );
                            let totalCost               = (parseFloat(totCostPlusTenPercent)+parseFloat(rounding_value));
                            // sadasasdasd
                            $('#total_liter').val(totDistanceLitersCost.toFixed(2));
                            $('#extra_cost').val(costTenPercent.toFixed(2));
                            $('#rounding_value').val(rounding_value.toFixed(2));
                            $('#total_cost').val(totalCost.toFixed(2));
                        }
                    }
                }
            }
        }

    </script>
@endsection
