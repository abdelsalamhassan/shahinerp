@extends('layouts.main')

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-right">
                        <a href="#collapse_1" class="btn btn-primary fa fa-plus" id="addLocation" data-toggle="collapse"  aria-expanded="true">
                            {{__('vms::vehicle.adding_location')}}
                        </a>
                    </div>
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.locations')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tbl_location" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>id</th>
                                            <th>{{__('vms::vehicle.location_name_ar')}}</th>
                                            <th>{{__('vms::vehicle.location_name_en')}}</th>
                                            <th>{{__('vms::vehicle.city')}}</th>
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

    <div class="modal fade" id="locationModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog  ">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title" id="modalHeading"></h5>
                </div>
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
                                            <form  id="locationForm"  method="post" role="form">
                                                <input type="hidden" name="location_id" id="location_id" class="form-control">

                                                <div class="form-group">
                                                    <label class="control-label mb-10 text-left" for="location_name_ar">{{__('vms::vehicle.location_name_ar')}}</label>
                                                    <input name="location_name_ar" id="location_name_ar" type="text" class="form-control input-sm" value="" required>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label mb-10 text-left" for="location_name_en">{{__('vms::vehicle.location_name_en')}} </label>
                                                    <input name="location_name_en" id="location_name_en" type="text" class="form-control input-sm" value="" required>
                                                </div>
                                                <div class="form-group">
                                                    <label class="control-label mb-10 text-left" for="city_id">{{__('vms::vehicle.select_city')}}</label>
                                                    <select name="city_id" id="city_id" class="select2 form-control optional" >
                                                        <option value=""></option>
                                                        @forelse($cities as $city)
                                                            <option value="{{$city->id}}"
                                                                {{--@if($city->id == old('city')) selected @endif--}} >
                                                                {{$city->city_name_ar}}
                                                            </option>
                                                        @empty
                                                        @endforelse
                                                    </select>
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
                    <button type="submit" id="saveBtn" form="locationForm" style="width: 130px;height: 45px;" class="btn btn-primary fa fa-plus"></button>
                    <button type="button" style="width: 90px;height: 45px;" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>
@stop
@section('addCustomScripts')
    <script>
        $(document).ready(function(){

            $('#addLocation').click(function (e) {
                e.preventDefault();

                $("#locationForm")[0].reset();
                //$('input#location_id').val('');
                $('input[type=hidden]').val('');
                $('select#city_id').trigger('change');

                $("#modalHeading").html("{{__('vms::vehicle.adding_location')}}");
                $("#saveBtn").html(" {{__('vms::vehicle.add_data')}}");
                $('#locationModel').modal('show');
            });

            $('#locationForm').submit(function (e) {
                e.preventDefault();

                var formData = new FormData($('#locationForm')[0]);
                let location_id = parseInt($('input#location_id').val());
                // check if had value assign to method PUT ( update route )
                if (!isNaN(location_id) && location_id > 0) {
                    formData.append('_method', 'PUT');
                }
                console.log(location_id);

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: (!isNaN(location_id)) && location_id > 0 ? '{{ route('location.update')}}' : "{{ route('location.store') }}",
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            $('#locationForm')[0].reset();
                            //this.reset();
                            $('input#location_id').val('');
                            $('select#city_id').trigger('change');

                            //this condition for hidding vacationForm after Updating data.
                            if(!isNaN(location_id) && location_id >0)
                            {
                                $('#locationModel').modal('hide');
                            }
                            locationTbl.draw();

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

            let locationTbl =  $('table#tbl_location').DataTable({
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
                    {data:'location_name_ar',name:'location_name_ar'},
                    {data:'location_name_en',name:'location_name_en'},
                    {data: 'city.city_name_ar', name: 'city.city_name_ar'},
                    {data:'user.name',name:'user.name'},
                    {data:'created_at',name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]]
            });

            // Get Data For One Record To Update It
            $('table#tbl_location').on('click', ".edit_location_btn", function () {
                var currentID = locationTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('location.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        $("#modalHeading").html("{{__('vms::vehicle.edit_location')}}");
                        blockElement($('body'));
                        $("#saveBtn").html(" {{__('vms::vehicle.update')}}");
                    },
                    success: function (data) {
                        $('input#location_id').val(data.id);
                        $('select#city_id').val(data.city_id).trigger('change',{city_id:data.city_id});
                        $('input#location_name_ar').val(data.location_name_ar);
                        $('input#location_name_en').val(data.location_name_en);
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });

                $('div#locationModel').modal();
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
                                locationTbl.draw(); //Make automatic refresh for yajra table in index page after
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
