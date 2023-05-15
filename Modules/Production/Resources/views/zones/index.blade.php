{{--
@extends('layouts.main')

@section('pageContent')

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">All Jobs</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>

                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Job Name</th>
                                        <th>Zones</th>
                                        <th>Customer Name</th>
                                        <th>Created By</th>
                                        <th>Created At</th>
                                        <th>Options</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($zones as $zone)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td style="direction: ltr;">{{$zone->job->contract->Name}}</td>

                                            <td>{{$zone->name}}</td>

                                            <td>{{$zone->job->contract->customer->Name}}</td>
                                            <td>{{$zone->user->name}}</td>
                                            <td>{{$zone->created_at}}</td>
                                            <td>
                                                <a href="{{route('zones.edit',$zone->id)}}">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vtype" method="post" action="{{route('zones.delete',$zone->id)}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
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
@endsection
!--}}

@extends('layouts.main')

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">

                <div class="panel-heading">
                    <div class="pull-right">
                        <a href="javascript:void(0)" class="btn btn-primary fa fa-plus" id="addZone"> {{__('production::production.adding_new_zone')}}</a>
                    </div>
                    <div class="pull-left"  >
                        <label class="panel-title txt-dark">{{__('production::production.all_zones')}}</label>
                    </div>
                    <div class="clearfix"></div>
                </div>

                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tbl_zone" class="table table-condensed table-hover table-bordered data-table display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>id</th>
                                        <th>{{__('production::production.job_name')}}</th>
                                        <th>{{__('production::production.name')}}</th>
                                        <th>{{__('production::production.customer_name')}}</th>
                                        <th>{{__('production::production.created_by')}}</th>
                                        <th>{{__('production::production.created_at')}}</th>
                                        <th>{{__('production::production.options')}}</th>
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

    <div class="modal fade" id="zoneModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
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
                            <div>
                                <div class="panel-body">
                                    <div class="form-wrap">
                                        <form id="zoneForm"  method="post" role="form">
                                            @csrf
                                            <div class="row">
                                            <input type="hidden" name="zone_id" id="zone_id" class="form-control">
                                            <div class="form-group col-md-4">
                                                <label class="control-label mb-10 text-left">{{__('production::production.select_job')}}</label>
                                                <select name="job_id" id="job_id" class="select2" required>
                                                    @forelse($jobs as $job)

                                                        <option value="{{$job->id}}"

                                                                @if($job->id == old('job_id'))

                                                                selected
                                                                @endif>

                                                            {{ $job->contract->Name }}

                                                            @if($job->contract && $job->contract->customer)

                                                                - {{$job->contract->customer->Name}}
                                                            @endif
                                                        </option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                                <div class="form-group col-md-4">
                                                    <label class="control-label mb-10 text-left">{{__('production::production.name')}}</label>
                                                    <input type="text" id="name" name="name"
                                                           value="{{old('name')}}" class="form-control"
                                                           required>
                                                </div>
                                                <div class="form-group col-md-2">
                                                    <div class="form-actions">
                                                        <div class="form-group mt-30 mr-30">
                                                            <button type="submit" id="saveBtn"
                                                                    class="btn btn-primary">
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('production::production.close')}}</button>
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

            $('#addZone').click(function () {
                $('input#zone_id').val('');
                $('#zoneForm').trigger("reset");
                $("#modalHeading").html("{{__('production::production.adding_new_zone')}}");
                $("#saveBtn").html("{{__('production::production.add_data')}}");
                $('#zoneModel').modal('show');
            });

            $('#zoneForm').submit(function (e) {
                e.preventDefault();
                // let jobForm = $(this);
                var formData = new FormData($('#zoneForm')[0]);
                let zone_id = parseInt($('input#zone_id').val());
                // check if had value assign to method PUT ( update route )
                if (!isNaN(zone_id) && zone_id > 0) {
                    formData.append('_method', 'PUT');
                }
                console.log(zone_id);

                $.ajax({
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: (!isNaN(zone_id)) && zone_id > 0 ? '{{ route('zone.update')}}' : "{{ route('zone.store') }}",
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            showSuccess("Success", data.message);
                        }
                        $('#zoneForm').each(function () {
                            $('input#zone_id').val('');
                            this.reset();
                            //this condition for hidding vacationForm after Updating data.
                            if(!isNaN(zone_id) && zone_id >0)
                            {
                                $('#zoneModel').modal('hide');
                            }
                        });
                        zoneTbl.draw();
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

            let zoneTbl =  $('table#tbl_zone').DataTable({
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
                    {data:'job.contract.Name',name:'job.contract.Name'},
                    {data:'name',name:'name'},
                    {data:'job.contract.customer.Name',name:'job.contract.customer.Name'},
                    {data:'user.name',name:'user.name'},
                    {data:'created_at',name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]]
            });

            // Get Data For One Record To Update It
            $('table#tbl_zone').on('click', ".edit_zone_btn", function () {
                var currentID = zoneTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('zone.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        $("#modalHeading").html("{{__('production::production.edit_zone')}}");
                        blockElement($('body'));
                        $("#saveBtn").html("{{__('production::production.update')}}");
                    },
                    success: function (data) {
                        $('input#zone_id').val(data.id);
                        $('input#name').val(data.name);
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });

                $('div#zoneModel').modal();
            });

            $('body').on('click', 'button.frm_del_vClassification_submit', function () {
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
                                zoneTbl.draw(); //Make automatic refresh for yajra table in index page after
                                // deleting record to show remaining values.
                            },
                            error: function () {
                                showError('error', 'Unexpected error occurred');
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

