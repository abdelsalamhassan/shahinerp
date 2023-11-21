@extends('layouts.main')

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">

                <div class="panel-heading">
                    <div class="pull-right">
                        <a href="#collapse_1" class="btn btn-primary fa fa-plus" id="addNewForeman" data-toggle="collapse"  aria-expanded="true">
                            {{__('production::production.add_new_foreman')}}
                        </a>
                    </div>
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('production::production.all_foremen')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>

                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tbl_foreman" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;">
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>id</th>
                                        <th>{{__('production::production.foreman_name')}}</th>
                                        <th>{{__('production::production.area_name')}}</th>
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

    <div class="modal fade" id="foremanModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog  ">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title" id="modalHeading"></h5>
                </div>
                <!--  <div class="modal-body" > -->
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
                                        <div class="form-body">

                                                <form id="foremanForm" method="post" role="form">
                                                    @csrf
                                                    <div class="row">
                                                        <input type="hidden" name="foreman_id" id="foreman_id" class="form-control">
                                                    <div class="form-group col-md-4" style="width: 500px !important;">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.select_foreman')}}</label>

                                                        <select name="user_id" id="user_id" class="optional" required>
                                                            <option value=""></option>

                                                            @forelse($users as $user)

                                                                <option value="{{$user->id}}">

                                                                    {{ $user->name }}

                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                    </div>

                                                    <div class="row">
                                                    <div class="form-group col-md-4" style="width: 500px !important;">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.select_area')}}</label>

                                                        <select name="area_id[]" id="area_id" class="optional" multiple required>
                                                            <option value=""></option>

                                                            @forelse($areas as $area)

                                                                <option value="{{$area->id}}">

                                                                    {{$area->ar_name}}

                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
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
                <div class="modal-footer">
                    <button type="submit" id="saveBtn" form="foremanForm" class="btn btn-primary fa fa-plus" style="height: 40px; width: 130px;"></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal" style="width: 90px;">{{__('production::production.close')}}</button>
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

            $('#addNewForeman').click(function (e) {
                e.preventDefault();
                $('#foremanForm').trigger("reset");
                $('input#foreman_id').val('');
                $('select#user_id').trigger('change');
                $('select#area_id').trigger('change');
                $("#modalHeading").html("{{__('production::production.add_new_foreman')}}");
                $("#saveBtn").html(" {{__('production::production.add_data')}}");
                $('#foremanModel').modal('show');
            });

            $('#foremanForm').submit(function (e) {
                e.preventDefault();
                var formData = new FormData($('#foremanForm')[0]);
                let foreman_id = parseInt($('input#foreman_id').val());
                // check if had value assign to method PUT ( update route )
                if (!isNaN(foreman_id) && foreman_id > 0) {
                    formData.append('_method', 'PUT');
                }
                //console.log(foreman_id);

                $.ajax({
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: (!isNaN(foreman_id)) && foreman_id > 0 ? '{{ route('foreman.update')}}' : "{{ route('foreman.store') }}",
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            $('#foremanForm')[0].reset();
                            // $('input#foreman_id').val('');
                            $('select#user_id').trigger('change');
                            $('select#area_id').trigger('change');
                            //this condition for hidding Form after Updating data.
                            if(!isNaN(foreman_id) && foreman_id >0)
                            {
                                $('#foremanModel').modal('hide');
                            }
                            showSuccess("Success", data.message);
                            foremanTbl.draw();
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

            let foremanTbl =  $('table#tbl_foreman').DataTable({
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
                    {data:'user.name',name:'user.name'},
                    {data:'areas',name:'areas'},
                    {data:'creator.name',name:'creator.name'},
                    {data:'created_at',name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]]
            });

            // Get Data For One Record To Update It
            $('table#tbl_foreman').on('click', ".edit_foreman_btn", function () {
                var currentID = foremanTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $("#modalHeading").html("{{__('production::production.edit_foreman')}}");
                $("#saveBtn").html("{{__('production::production.update')}}");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('foreman.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('body'));
                    },
                    success: function (data) {
                        $('input#foreman_id').val(data.foreman.id);
                        $('select#area_id').val(data.areas).trigger('change');
                        $('select#user_id').val(data.foreman.user_id).trigger('change');
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });

                $('div#foremanModel').modal();
            });

            $('body').on('click', 'button.frm_del_vClassification_submit', function () {
                var clickedButton = $(this);
                swal({
                    title: "{{__('production::production.delete_element')}}",
                    text: "{{__('production::production.remove_element_completely')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('production::production.remove_element')}}",
                    cancelButtonText: "{{__('production::production.cancel')}}",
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
                                foremanTbl.draw(); //Make automatic refresh for yajra table in index page after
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




            $('body').on('click', 'button.btn_restore_item', function () {
                var clickedButton = $(this);
                swal({
                    title: "{{__('production::production.Restore deleted record')}}",
                    text: "{{__('production::production.Are you sure to restore this record')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('production::production.Yes')}}",
                    cancelButtonText: "{{__('production::production.No')}}",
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
                            type: 'POST',
                            data: {
                                _method:'PUT'
                            },
                            success: function (data) {
                                showSuccess('Success',data.message);
                                foremanTbl.draw(); //Make automatic refresh for yajra table in index page after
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
