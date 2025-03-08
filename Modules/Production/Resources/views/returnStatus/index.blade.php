@extends('layouts.main')

@section('pageContent')

    <div class="form-wrap">
        <!-- Form Row -->
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default card-view border-panel">
                    <div class="refresh-container">
                        <div class="la-anim-1"></div>
                    </div>
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Pieces</h6>
                        </div>
                    </div>
                    <div id="collapse_1" class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="form-wrap">


                                <form action="{{route('returnStatus.showPieces')}}" method="post" id="frmGetDvPieces">
                                    @csrf
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('production::production.Select ScsJob')}}</label>
                                            <select  class="optional" required name="job_id" id="job_id">
                                                <option value=""></option>
                                                @foreach ($jobs as $job)
                                                    <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('production::production.Select Zone')}}</label>
                                            <select  class="optional" required name="zone_id" id="zone_id">
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('production::production.Select Building')}}</label>
                                            <select  class="select2" required name="building_id" id="building_id">
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('Piece Mark')}}</label>
                                            <select  class="select2 optional"  name="mark_id" id="mark_id">
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <button type="submit" class="btn btn-primary btn-icon-anim mt-30">{{__('production::production.Show')}}</button>
                                        </div>
                                    </div>
                                </form>


                                <form action="{{route('returnStatus.editPieces')}}" method="post"
                                      id="frm_add_packing_pieces">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-wrap hide" id="pieces_div">
                                                <div class="table-responsive">
                                                    <table id="packing_pieces_table"
                                                           class="table table-condensed table-hover table-bordered display txt-center">
                                                        <thead class="bg-primary txt-light">
                                                        <tr>
                                                            <th>#</th>
                                                            <th style="width: 10%"><input type="checkbox"
                                                                                          id="chk_all_packing_pieces">
                                                            </th>
                                                            <th>{{__('production::production.Code')}}</th>
                                                            <th>{{__('Current Status')}}</th>
                                                            <th>{{__('production::production.Mark Name')}}</th>
                                                            <th>{{__('production::production.Profile')}}</th>
                                                            <th>{{__('production::production.Size')}}</th>
                                                            <th>{{__('production::production.Length')}}</th>
                                                            <th>{{__('production::production.Area')}}</th>
                                                            <th>{{__('production::production.Weight')}}</th>

                                                        </tr>
                                                        </thead>

                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label
                                                        class="control-label mb-10 text-left">{{__('production::production.Select ScsJob')}}</label>
                                                    <select class="optional" required name="status_id" id="status_id">
                                                        <option value=""></option>
                                                        @foreach ($statuses as $status)
                                                            <option value="{{$status->id}}">{{$status->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Add
                                                </button>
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
        <!-- /Form Row -->
    </div>




@endsection


@section('addScripts')
    <script>
        $(document).ready(function () {


            $('#job_id').change(function(e,building) {
                var job_id = parseInt($(this).val());
                let id = $(this).attr('id');
                if(isNaN(job_id) || job_id<1){
                    return false;
                }
                let zone_id = '';
                let building_id = '';
                let mark_id = '';

                if (id=='job_id') {
                    zone_id     = '#zone_id';
                    building_id = '#building_id';
                }
                $(zone_id).empty().append("<option/>");
                $(building_id).empty().append("<option/>");
                $(mark_id).empty().append("<option/>");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('zones.byJob')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: job_id,
                    },
                    beforeSend: function() {
                        blockElement($('#job_id').closest('form'));
                    },
                    success: function(res) {
                        $.each(res.zones, function(key, value) {
                            $(zone_id).append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        if(typeof(building)!=="undefined")
                            $(zone_id).val(building.zone.id).trigger('change',building);
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('#job_id').closest('form').unblock();
                    }
                });
            });
            $('#zone_id').change(function(e,building) {
                var zone_id = parseInt($(this).val());
                let id = $(this).attr('id');
                if(isNaN(zone_id) || zone_id<1){
                    return false;
                }

                let building_id = '';
                let part_id = '';
                if (id=='zone_id') {
                    building_id = '#building_id';
                    mark_id     = '#mark_id';
                }
                $(building_id).empty().append("<option/>");
                $(mark_id).empty().append("<option/>");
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
                    beforeSend: function() {
                        blockElement($('#job_id').closest('form'));
                    },
                    success: function(res) {
                        $.each(res.buildings, function(key, value) {
                            $(building_id).append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        if(typeof(building)!=="undefined")
                            $(building_id).val(building.id).trigger('change',building);
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('#job_id').closest('form').unblock();
                    }
                });
            });
            $('#building_id').change(function(e,building) {
                var building_id = parseInt($(this).val());
                let id = $(this).attr('id');
                if(isNaN(building_id) || building_id<1){
                    return false;
                }

                if (id=='building_id') {
                    mark_id     = '#mark_id';
                }
                $(mark_id).empty().append("<option/>");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('getBuildingMarks')}}",
                    dataType: 'json',
                    data: {
                        id: building_id,
                    },
                    beforeSend: function() {
                        blockElement($('#zone_id').closest('form'));
                    },
                    success: function(res) {
                        $.each(res.marks, function(key, value) {
                            $(mark_id).append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        if(typeof(piece_mark)!=="undefined")
                            $(mark_id).val(piece_mark.id);
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('#zone_id').closest('form').unblock();
                    }
                });
            });

            $('#frmGetDvPieces').submit(function (e) {
                e.preventDefault();
                var url = $(this).attr('action');
                var building_id = $('#building_id').val();
                var mark_id = $('#mark_id').val();
                if (building_id)
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url,
                        dataType: 'json',
                        type: 'POST',
                        data: {
                            building_id,
                            mark_id,
                        },
                        beforeSend: function () {
                            blockElement($('body'));
                            $('div#pieces_div table tbody').empty();
                        },
                        success: function (res) {
                            if (res.length) {
                                res.forEach((piece, index) => {
                                    $('div#pieces_div table tbody').append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td><input type="checkbox" class="chk_packing_piece" name="piece_id[]" value="${piece.id}"></td>
                            <td style=" white-space: nowrap;direction: ltr !important;">${piece.barcode}</td>
                            <td>${piece.status.name}</td>
                            <td>${piece.mark.name}</td>
                            <td>${piece.mark.profile_name.name}</td>
                            <td>${piece.mark.profile_size.name}</td>
                            <td>${piece.mark.length.value}</td>
                            <td>${piece.mark.area}</td>
                            <td>${piece.mark.weight}</td>
                        </tr>
                    `);
                                });
                                $('div#pieces_div').removeClass('hide').slideDown();
                            } else {
                                showWarning("Warning", "No Pieces available");
                            }
                        },
                        error: function () {
                            showError('error', 'Unexpected error occurred');
                        },
                        complete: function () {
                            $('body').unblock();
                        }
                    });
            });

            $('form#frm_add_packing_pieces').submit(function (e) {
                e.preventDefault();
                let selected = $('input.chk_packing_piece:checked').length;
                if (selected >= 1) {
                    $(this).unbind('submit').submit();
                } else {
                    showError('Error', 'Please select pieces to packing');
                }
            });

            $('input#chk_all_packing_pieces').change(function (e) {
                let status = $(this).is(':checked');
                $('input.chk_packing_piece').prop('checked', status);
            });

            $('body').on('change', 'input.chk_packing_piece', function () {
                console.log($('input.chk_packing_piece:not(:checked)').length);
                $('input#chk_all_packing_pieces').prop('checked', $('input.chk_packing_piece:not(:checked)').length ? false : true)

            });



            $('button#btn_submit_inspect_action').click(function () {
                let dataObj = {
                    id: $('input#inscpect_piece_id').val(),
                    action: $('input#inscpect_action').val(),
                    inspection: $('select#sel_inspect_status').val(),
                    qc_status_notes: $('#qc_status_notes').val(),
                };
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('pieces.completeQCAction')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: dataObj,
                    beforeSend: function () {
                        blockElement($('div#piece_qc_inspection_modal'));
                    },
                    success: function (data) {
                        if (data.success) {
                            showSuccess("Success", data.message);
                            $('input#inscpect_piece_id').val('');
                            $('input#inscpect_action').val('');
                            $('#qc_status_notes').val('');
                            $('select#sel_inspect_status').val('1').trigger('change');
                            $('div#piece_qc_inspection_modal').modal('hide');

                            window.location.reload();
                        }
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('div#piece_qc_inspection_modal').unblock();
                    }
                });
            });


        });
    </script>
@endsection
