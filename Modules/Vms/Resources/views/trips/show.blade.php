@extends('layouts.main')

{{-- @section('addStyles')
    <link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>
@endsection --}}

@section('pageContent')
     <!-- DataTable Row -->
     <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-right">
                        <a href="#collapse_1" class="btn btn-primary fa fa-plus" id="addTotalCostProject" data-toggle="collapse"  aria-expanded="true">
                            {{__('vms::vehicle.adding_trip_details_and_totalCostProject')}}
                        </a>
                    </div>
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.trips_details')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tbl_totalCostProject" class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>id</th>
                                        <th>{{__('vms::vehicle.project_number')}}</th>
                                        <th>{{__('vms::vehicle.cargo_weight')}}</th>
                                        <th>{{__('vms::vehicle.cargo_cost')}}</th>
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
                        <hr class="light-grey-hr" />
                        <h6 id="totalProCost">{{__('إجمالى وزن الحمولة')}} <span id="span_totalWeight">0.00</span> {{__('KG')}}, {{__('إجمالى قيمة الحمولة')}} <span id="span_totalProCost">0.00</span> {{__('vms::vehicle.sar')}}</h6>
                        <hr class="light-grey-hr" />
                        <div class="row">

                            @if (!$trip->saved_by)
                                <div class="col-sm-4 text-center">
                                    <form  id="saveForm" class="inline-block" style="width: 75%;margin-right: -90px" method="post"
                                        action="{{url('/vms')}}/trips/{{$trip->id}}/save" >
                                        <button type="submit" style="float: right;" class="btn btn-primary btn-sm btn-icon btn-icon-anim">
                                            <span>حفظ</span>
                                            <i class="fa fa-floppy-o"></i>
                                        </button>
                                    </form>
                                </div>
                            @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
     </div>
    <!-- /DataTable Row -->


         <div class="modal fade" id="totalCostProjectModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
             <div class="modal-dialog modal-lg">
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
                                                 <form  id="totalCostProjectForm"  method="post" role="form">
                                                     <div class="form-group col-md-4">
                                                         <label class="control-label mb-10 text-left">{{__('vms::vehicle.project_number')}} </label>
                                                         <select name="project_id" id="project_id" style="direction: ltr" required>
                                                             <option value="">-- Select Project --</option>
                                                         </select>
                                                     </div>
                                                     <div class="form-group col-md-3">
                                                         <label class="control-label mb-10 text-left" for="cargo_weight">{{__('vms::vehicle.cargo_weight')}}</label>
                                                         <input name="cargo_weight" id="cargo_weight" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ old('cargo_weight') }}" required>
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
                         <button type="submit" id="saveBtn" form="totalCostProjectForm" style="width: 125px;height: 40px;" class="btn btn-primary fa fa-plus"></button>
                         <button type="button" class="btn btn-default" style="width: 85px;height: 40px;" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                     </div>
                 </div>
             </div>
         </div>

@endsection

 @section('addCustomScripts')

    <script>

        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
            $(document).ready(function(){

                $("#project_id").select2({
                    ajax: {
                    url: "{{route('trips.getProject')}}",
                    type: "post",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                        _token: CSRF_TOKEN,
                        search: params.term // search term
                        };
                    },
                    processResults: function (response) {
                        return {
                        results: response
                        };
                    },
                    cache: true
                    }
                });
            });
        $(document).ready(function(){

            $('#addTotalCostProject').click(function (e) {
                e.preventDefault();

                $("#totalCostProjectForm")[0].reset();
                $('select#project_id').trigger('change');

                $("#modalHeading").html("{{__('vms::vehicle.adding_totalCostProject')}}");
                $("#saveBtn").html(" {{__('vms::vehicle.add_data')}}");
                $('#totalCostProjectModel').modal('show');
            });

            $('#totalCostProjectForm').submit(function (e) {
                e.preventDefault();

                var formData = new FormData($('#totalCostProjectForm')[0]);
                $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data:formData, //get all values from Form and then pass this Form to URL.
                        url: '{{ route('trip.addItem',['trip'=>$trip->id]) }}',
                        type:"POST",
                        dataType:'json',
                        processData: false,
                        contentType: false,
                        cache: false,
                        success: function (data) {
                            if (data.success) {
                                $('#totalCostProjectForm')[0].reset();
                                $('select#project_id').trigger('change');
                                totalCostProjectTbl.draw();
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

            let totalCostProjectTbl =  $('table#tbl_totalCostProject').DataTable({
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
                    {data:'project.project_number',name:'project.project_number'},
                    {data:'cargo_weight',name:'cargo_weight'},
                    {data:'cargo_cost', name:'cargo_cost'},
                    {data:'user.name',name:'user.name'},
                    {data:'created_at',name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]],
                "drawCallback": function( settings ) {
                    $('span#span_totalWeight').text(settings.json.total_weight);
                    $('span#span_totalProCost').text(settings.json.total_cost);
                }
            });


            $('#saveForm').submit(function (e) {
                let url = $(this).attr('action');
                e.preventDefault();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url,
                    type:"POST",
                    dataType:'json',
                    success: function (data) {
                        if (data.success) {
                            showSuccess("Success", data.message);
                            $('.frm_del_vClassification').remove();
                            $('#saveForm').remove();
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
                                totalCostProjectTbl.draw(); //Make automatic refresh for yajra table in index page after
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
