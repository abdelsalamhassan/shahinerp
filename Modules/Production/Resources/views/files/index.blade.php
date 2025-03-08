@extends('layouts.main')

@section('addStyles')

@endsection

@section('pageContent')

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('production::production.Imported_files')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal"
                                data-target="#teklaFileModal">
                            <span>  {{__('production::production.Upload File')}} </span>&nbsp;&nbsp;<i
                                class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="fileTable"
                                       class="table table-condensed table-hover table-bordered display txt-center"
                                       style="width: 100%;">
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>id</th>
                                        <th>{{__('production::production.File Name')}}</th>
                                        <th>{{__('production::production.ScsJob No.')}}</th>
                                        <th>{{__('production::production.Zone')}}</th>
                                        <th>{{__('production::production.Building')}}</th>
                                        <th>{{__('production::production.Import Status')}}</th>
                                        <th>{{__('production::production.Notes')}}</th>
                                        <th>{{__('production::production.Created By')}}</th>
                                        <th>{{__('production::production.Created Time')}}</th>
                                        <th>{{__('production::production.Options')}}</th>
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
    <div class="modal fade" id="teklaFileModal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"
         data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <table style="width:100%">
                        <tr>
                            <td>
                                <h5 class="modal-title"
                                    id="exampleModalLabel"> {{__('production::production.Material Preparation')}}</h5>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="modal-body">
                    <form id="teklaForm" method="POST" role="form" enctype="multipart/form-data">
                        @csrf
                        <div class="form-body">
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label
                                        class="control-label mb-10 text-left">{{__('production::production.ScsJob Number')}}</label>
                                    <select name="contract_id" id="contract_id" class="optional" required>
                                        <option value=""></option>
                                        @forelse($strumisContracts as $contract)
                                            <option value="{{$contract->ContractID}}"
                                                    @if($contract->ContractID == old('contract_id')) selected @endif>{{ $contract->Name }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label
                                        class="control-label mb-10 text-left">{{__('production::production.zone_name')}}</label>
                                    <select name="zone_id" id="zone_id" class="optionalHTML" required>
                                        <option value=""></option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label
                                        class="control-label mb-10 text-left">{{__('production::production.building_name')}}</label>
                                    <select name="building_id" id="building_id" class="optionalHTML" required>
                                        <option value=""></option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                </div>
                                <div class="form-group col-md-4 hide" id="new_zone_element">
                                    <label
                                        class="control-label mb-10 text-left">{{__('production::production.Zone Name')}}</label>
                                    <input id="zone_name" name="zone_name" type="text" class="form-control input-sm"
                                           value="{{ old('zone_name') }}">
                                </div>
                                <div class="form-group col-md-4 hide" id="new_building_element">
                                    <label
                                        class="control-label mb-10 text-left">{{__('production::production.Building Name')}}</label>
                                    <input id="building_name" name="building_name" type="text"
                                           class="form-control input-sm" value="{{ old('zone_name') }}">
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="tekla_file"
                                           class="control-label mb-10">{{__('production::production.assembly_list_file')}}
                                        :</label>
                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput">
                                            <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                            <span class="fileinput-filename"></span>
                                        </div>
                                        <span class="input-group-addon fileupload btn btn-default btn-anim btn-file">
                                <i class="fa fa-upload"></i>
                                <span class="fileinput-new btn-text">Select File</span>
                                <span class="fileinput-exists btn-text">Change File</span>
                                <input type="file" name="tekla_file" id="tekla_file" class="upload">
                            </span>
                                        <a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists"
                                           data-dismiss="fileinput">
                                            <i class="fa fa-trash"></i>
                                            <span class="btn-text">Remove File</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="form-group col-md-12">
                                    <label class="control-label mb-10 text-left">Notes</label>

                                    <textarea name="tekla_file_notes" id="tekla_file_notes" class="form-control"
                                              rows="3" style="resize: none;"></textarea>
                                </div>
                                <div class="form-group col-md-12">
                                    <label class="control-label mb-10 text-left"></label>
                                    <div class="checkbox checkbox-primary">
                                        <input id="check_no_revision" name="check_no_revision" value="1" type="checkbox" >
                                        <label for="check_no_revision">
                                            Don't change revision number
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button id="close_material" type="button" style="background-color: #ccc" class="btn btn-secondary"
                            data-dismiss="modal">{{__('production::production.Close')}}</button>
                    <button id="saveFile" type="submit" form="teklaForm" class="btn btn-primary btn-icon-anim ">
                        <span>{{__('production::production.Save')}}</span>&nbsp;<i class="fa fa-plus"></i></button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('addCustomScripts')
    <script>
        function resetForm() {
            $("#teklaForm")[0].reset();
            $('#contract_id').trigger('change');
        }

        function formatState(state) {
            if (!state.id) {
                return state.text;
            }
            if (state.element.value == -1) {
                return `<span><i class="fa fa-plus"> Add New </span>`;
            }
        };
        $(document).ready(function () {
            //Yajra Table
            let fileTbl = $('table#fileTable').DataTable({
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
                    {data: 'original_file_name', name: 'original_file_name'},
                    {data: 'building.zone.job.contract.Name', name: 'building.zone.job.contract.Name'},
                    {data: 'building.zone.name', name: 'building.zone.name'},
                    {data: 'building.name', name: 'building.name'},
                    {data: 'is_imported', name: 'is_imported'},
                    {data: 'notes', name: 'notes'},
                    {data: 'user.name', name: 'user.name'},
                    {data: 'created_at', name: 'created_at'},
                    {data: 'tbl_options', name: 'tbl_options'}
                ],
                order: [[1, "desc"]]
            });

            // Save File
            $('#teklaForm').submit(function (e) {
                e.preventDefault();
                // return false;
                var formData = new FormData($('#teklaForm')[0]);
                let tekla_file = $('input#tekla_file').val();
                // let part_list_file = $('input#part_list_file').val();
                let zone_id = parseInt($('#zone_id').val());
                let building_id = parseInt($('#building_id').val());
                let zone_name = $('#zone_name').val();
                let building_name = $('#building_name').val();
                if (tekla_file.length) {// || part_list_file.length
                    $.ajax({
                        type: 'post',
                        url: "{{ route('teklaFile.store')}}",
                        data: formData,
                        processData: false,
                        cache: false,
                        contentType: false,
                        beforeSend: function () {
                            $('button#close_material').attr('disabled', true);
                            $('button#saveFile').attr('disabled', true);
                            blockElement($('#teklaForm'));
                        },
                        success: function (data) {
                            console.log(data);
                            if (data.success) {
                                showSuccess("Success", data.message);
                            }
                            resetForm();
                            fileTbl.draw();
                            $('.modal').modal('hide');
                        }, error: function (reject) {
                            showError('Error', reject.responseJSON.message)
                        },
                        complete: function () {
                            $('button#close_material').removeAttr('disabled');
                            $('button#saveFile').removeAttr('disabled');
                            $('#teklaForm').unblock();
                        }
                    })
                } else {
                    showError('Error', 'Please select assembly list file');//and/or part list file(s)
                }
            });

            /////////Clear Form///////////////
            $("#teklaFileModal").on("hidden.bs.modal", function () {
                resetForm();
            });

            //Delete Record
            $('body').on('click', '.deleteFile', function (e) {
                e.preventDefault();
                var clickedButton = $(this);
                swal({
                    title: "{{__('production::production.delete_query')}}",
                    text: "{{__('production::production.delete_body')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('production::production.delete_element')}}",
                    cancelButtonText: "{{__('production::production.cancel')}}",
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
                                console.log(data);
                                showSuccess('Success', data.message);
                                fileTbl.draw();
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

            $('select.optionalHTML').select2({
                placeholder: "",
                escapeMarkup: function (m) {
                    return m;
                },
                allowClear: true
            });

            $('#contract_id').change(function () {
                var contract_id = parseInt($(this).val());
                //$('select#job_id').val('');
                $("#zone_id").empty().append("<option/>");
                if (isNaN(contract_id)) {
                    $('#zone_id').val('').trigger('change');
                    return false;
                }
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('zones.byContract')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: contract_id,
                    },
                    beforeSend: function () {
                        blockElement($('#teklaFileModal'));
                    },
                    success: function (res) {
                        $('#zone_id').append($("<option/>", {
                            value: -1,
                            text: '<span><i class="fa fa-plus"> Add New </span>'
                        }));
                        $.each(res.zones, function (key, value) {
                            $('#zone_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        $('#zone_id').val('').trigger('change');
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('#teklaFileModal').unblock();
                    }
                });
            });

            $('#zone_id').change(function () {
                var zone_id = parseInt($(this).val());
                $("#building_id").empty().append("<option/>");
                if (isNaN(zone_id)) {
                    if (!$('div#new_zone_element').hasClass('hide')) {
                        $('div#new_zone_element').addClass('hide');
                    }
                    $('#building_id').val('').trigger('change');
                    return false;
                }
                if (zone_id == -1) {
                    if ($('div#new_zone_element').hasClass('hide')) {
                        $('div#new_zone_element').removeClass('hide');
                        $('div#new_zone_element input').attr('required', true);
                    }
                    $('#building_id').append($("<option/>", {
                        value: -1,
                        text: '<span><i class="fa fa-plus"> Add New </span>'
                    })).val('-1').trigger('change');
                } else {
                    if (!$('div#new_zone_element').hasClass('hide')) {
                        $('div#new_zone_element').addClass('hide');
                        $('div#new_zone_element input').removeAttr('required');
                    }
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{ route('buildings.byZone')}}",
                        dataType: 'json',
                        type: 'POST',
                        data: {
                            id: zone_id,
                        },
                        beforeSend: function () {
                            blockElement($('#teklaFileModal'));
                        },
                        success: function (res) {
                            $('#building_id').append($("<option/>", {
                                value: -1,
                                text: '<span><i class="fa fa-plus"> Add New </span>'
                            }));
                            $.each(res.buildings, function (key, value) {
                                $('#building_id').append($("<option/>", {
                                    value: value.id,
                                    text: value.name,
                                }));
                            });
                            $('#building_id').val('').trigger('change');
                        },
                        error: function () {
                            showError('error', 'Unexpected error occurred');
                        },
                        complete: function () {
                            $('#teklaFileModal').unblock();
                        }
                    });
                }
            });

            $('#building_id').change(function () {
                var building_id = parseInt($(this).val());
                if (isNaN(building_id)) {
                    if (!$('div#new_building_element').hasClass('hide')) {
                        $('div#new_building_element').addClass('hide');
                        $('div#new_building_element input').removeAttr('required');
                    }
                    return false;
                }
                if (building_id == -1) {
                    if ($('div#new_building_element').hasClass('hide')) {
                        $('div#new_building_element').removeClass('hide');
                        $('div#new_building_element input').attr('required', true);
                    }
                } else {
                    $('div#new_building_element input').removeAttr('required');
                    $('div#new_building_element').addClass('hide');
                }
            });

        })
    </script>
@endsection
