@extends('layouts.main')

@section('addStyles')
    <link rel="stylesheet" href="{{asset('dist/css/fixedColumns.dataTables.min.css')}}">
    <style>
        table.dataTable thead tr>.dtfc-fixed-left, table.dataTable thead tr>.dtfc-fixed-right {
            background: #635bd6 !important;
        }
        table.dataTable tbody tr>.dtfc-fixed-left, table.dataTable tbody tr>.dtfc-fixed-right {
            z-index: 10 !important;
            /*background-color: white;*/
        }
        /*table.dataTable.display tbody tr.even > .sorting_1, table.dataTable.order-column.stripe tbody tr.even > .sorting_1,
        table.dataTable.display tbody tr.odd > .sorting_1, table.dataTable.order-column.stripe tbody tr.odd > .sorting_1 {
            z-index: 10 !important;
            background-color: @if(cookie('style') == '5') white @else #212121 @endif!important;
        }*/
        @if(request()->cookie('style') == '6')
        table.dataTable tbody tr>.dtfc-fixed-left, table.dataTable tbody tr>.dtfc-fixed-right {
            background-color: #212121 !important;
        }
        @endif
        div.popover-content{
            white-space: nowrap;
        }
        table#piece_details_table th,table#piece_details_table td{
            font-weight: bold;
            font-size: small;
            direction: ltr;
        }
        table#piece_history_table th,table#piece_history_table td{
            font-weight: bold;
            font-size: small;
            direction: ltr;
        }

        table#piece_details_table th.bg-primary{
            width:100px;
        }
        table#piece_history_table th.bg-primary{
            width:400px;
        }
        div#item_barcode{
            background-color: white;
            display: inline-block;
            padding: 7px;
        }

        td.noWrap{
            white-space: nowrap;
            direction: ltr !important;
        }
</style>
@endsection

@section('pageContent')

    @if(true)

        <!-- DataTable Row -->
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Pieces</h6>
                        </div>
                        <div class="pull-right">
                            <button class="btn btn-primary btn-icon btn-icon-anim" id="add_single_piece_btn">
                                <span>Add New</span>
                                <i class="fa fa-plus"></i>
                            </button>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">

                            <div class="form-wrap">
                                <div class="form-body">
                                        <div class="row">
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('ScsJob Number')}}</label>
                                                <select name="job_id" id="job_id" class="optional" required>
                                                    <option value=""></option>
                                                    @forelse($jobs as $job)
                                                        <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('Zone Name')}}</label>
                                                <select name="zone_id" id="zone_id" class="optional" required>
                                                    <option value=""></option>
                                                </select>
                                            </div>
                                            <div class="form-group  col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
                                                <select name="building_id" id="building_id" class="optional" required>
                                                    <option value=""></option>
                                                </select>
                                            </div>
                                            <div class="form-group  col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('Mark Name')}}</label>
                                                <select name="mark_by_building_id" id="mark_by_building_id" class="optional" required>
                                                    <option value=""></option>
                                                </select>
                                            </div>
                                            <div class="form-group  col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('Revision')}}</label>
                                                <select name="revision_by_mark_id" id="revision_by_mark_id" class="optional" required>
                                                    <option value=""></option>
                                                </select>
                                            </div>
                                            <div class="form-group  col-md-2">
                                                <label class="control-label mb-10 text-left">{{__('Status')}}</label>
                                                <select name="status_id" id="status_id" class="select2">
                                                    <option value="">All</option>
                                                    @forelse($statuses as $status)
                                                        <option value="{{$status->id}}">{{$status->name}}</option>
                                                    @empty
                                                    @endforelse
                                                    <option value="11">Rejected</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <div class="form-actions">
                                                    <div class="form-group mt-30 mr-30">
                                                        <button id="get_pieces_btn" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Find Data')}}</span>&nbsp;<i class="fa fa-search"></i> </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            <hr />
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="pieces_table" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                                        <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>{{__('ID')}}</th>
                                            <th>{{__('Rev.')}}</th>
                                            <th style="white-space: nowrap;">{{__('Code')}}</th>
                                            <th>{{__('Mark')}}</th>
<!--                                            <th>{{__('Building')}}</th>
                                            <th>{{__('zone')}}</th>
                                            <th>{{__('ScsJob')}}</th>-->
<!--                                        <th>{{__('Profile')}}</th>
                                            <th>{{__('Size')}}</th>
                                            <th>{{__('Length(mm)')}}</th>
                                            <th>{!!__('Area(M<sup>2</sup>)')!!}</th>
                                            <th>{{__('Weight(Kg)')}}</th>-->
                                            <th>{{__('Status')}}</th>
                                            <th>{{__('Prep')}}</th>
                                            <th>{{__('Prep Timer')}}</th>
                                            <th>{{__('Prep QC')}}</th>
{{--                                            <th>{{__('Timer')}}</th>--}}
                                            <th>{{__('Fit-Up')}}</th>
                                            <th>{{__('Timer')}}</th>
                                            <th>{{__('Fit-Up QC')}}</th>
                                            <th>{{__('Weld.')}}</th>
                                            <th>{{__('Timer')}}</th>
                                            <th>{{__('Weld. QC')}}</th>
                                            <th>{{__('Galv. Sent')}}</th>
                                            <th>{{__('Galv. Sent QC')}}</th>
                                            <th>{{__('Galv. Receive')}}</th>
                                            <th>{{__('Galv. Receive QC')}}</th>
                                            <th>{{__('Paint')}}</th>
                                            <th>{{__('Timer')}}</th>
                                            <th>{{__('Paint QC')}}</th>
                                            <th>{{__('Packing')}}</th>
                                            <th>{{__('Timer')}}</th>
{{--                                            <th>{{__('Packing QC')}}</th>--}}
{{--                                            <th>{{__('Shipping Store In')}}</th>--}}
{{--                                            <th>{{__('Shipping Store Out')}}</th>--}}
{{--                                            <th>{{__('Shipping Store Out QC')}}</th>--}}
                                            <th>{{__('Shipping Received')}}</th>
                                            <th>{{__('Timer')}}</th>
                                            <th>{{__('Delivery')}}</th>
                                            <th>{{__('Timer')}}</th>
                                            <th>{{__('Delivery QC')}}</th>
                                            <th>{{__('Return')}}</th>
                                            <th>{{__('Return QC')}}</th>
                                            <th>{{__('Options')}}</th>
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



        @include('production::pieces.extraOptionsModal')
        @include('production::pieces.qcInspectionModal')
        @include('production::pieces.foremanAreasModal')
        @include('production::pieces.barcodeModal')
    @endif
@endsection

@section('addCustomScripts')
{{--    <script src="{{asset('vendors/bower_components/barCode/JsBarcode.all.min.js')}}"></script>--}}
    <script src="{{asset('dist/js/qrcode.min.js')}}"></script>
    <script src="{{asset('dist/js/dataTables.fixedColumns.min.js')}}"></script>
    <script>
        $(document).ready(function (){
            let badgeColors = [
                'label-default',
                'label-primary',
                'label-warning',
                'label-danger',
                'label-success',
                'label-info',
                'label-primary'
            ];
            var pieces_table   = $('table#pieces_table').on('processing.dt', function (e, settings, processing) {
                if (processing) {
                    blockElement($('table#pieces_table'));
                } else {
                    $('table#pieces_table').unblock();
                }
            }).DataTable({
                // dom: 'Blfrtip',
                // buttons: [
                //     {
                //         extend: 'excelHtml5',
                //         text: '<i class="fa fa-file-excel-o"></i>',
                //         titleAttr: 'Excel',
                //         exportOptions: {
                //             columns: ':visible',  // Export only visible columns
                //             format: {
                //                 body: function (data, row, column, node) {
                //                     // Use a temporary div to strip the HTML and get plain text
                //                     return $(node).text().trim();
                //                 }
                //             }
                //         }
                //     }
                // ],

                stateSave: true,
                lengthMenu: [[10, 25, 50, 100, 200, 500], [10, 25, 50, 100, 200, 500]],
                processing: false,
                serverSide: true,
                ajax: {
                    url:window.location.href,
                    data:function(d){
                        d.revision   = $("#revision_by_mark_id").val();
                        d.mark_id   = $("#mark_by_building_id").val();
                        d.building_id           = $("#building_id").val();
                        d.zone_id               = $("#zone_id").val();
                        d.job_id                = $("#job_id").val();
                        d.status_id             = $("#status_id").val();
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                    {data: 'id', name: 'id', visible: false},
                    {data: 'mark.revision', name: 'mark.revision'},
                    {data: 'barcode', name: 'barcode',className:'noWrap'},
                    {data: 'mark.name', name: 'mark.name'},
                    {
                        data: 'status',
                        name: 'status_id',
                        render: function (data, type, row) {
                            return `<span class="label ${badgeColors[data.id%6]}">${data.name}</span>`;
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getPreparationStatus(row)[0]|| '';
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getPreparationStatusTimer(row)[0]|| '';
                        },
                        searchable: false,
                        orderable: false
                    },

                    {
                        render: function (data, type, row) {
                            return getPreparationStatus(row)[1];
                        },
                        searchable: false,
                        orderable: false
                    },

                    // {
                    //     render: function (data, type, row) {
                    //         return getPreparationQCTimer(row)[0] || '';
                    //     },
                    //     searchable: false,
                    //     orderable: false
                    // },
                    {
                        render: function (data, type, row) {
                            return getFetupStatus(row)[0]|| '';
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getFitupStatusTimer(row)[0]|| '';
                        },
                        searchable: false,
                        orderable: false,
                    },
                    {
                        render: function (data, type, row) {
                            return getFetupStatus(row)[1];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getWeldingStatus(row)[0];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getWeldingStatusTimer(row)[0]|| '';
                        },
                        searchable: false,
                        orderable: false,
                    },
                    {
                        render: function (data, type, row) {
                            return getWeldingStatus(row)[1];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getGalvanizationStatus(row)[0];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getGalvanizationStatus(row)[1];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getGalvanizationStatus(row)[2];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getGalvanizationStatus(row)[3];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getPaintingStatus(row)[0] || '';
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getPaintingStatusTimer(row)[0] || '';
                        },
                        searchable: false,
                        orderable: false,
                    },
                    {
                        render: function (data, type, row) {
                            return getPaintingStatus(row)[1];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getPackingStatus(row)[0];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getPackingStatusTimer(row)[0] || '';
                        },
                        searchable: false,
                        orderable: false
                    },
                    // {
                    //     render: function (data, type, row) {
                    //         return getPackingStatus(row)[1];
                    //     },
                    //     searchable: false,
                    //     orderable: false
                    // },
                    // {
                    //     render: function (data, type, row) {
                    //         return getStoringInStatus(row)[0];
                    //     },
                    //     searchable: false,
                    //     orderable: false
                    // },
                    // {
                    //     render: function (data, type, row) {
                    //         return getStoringOutStatus(row)[0];
                    //     },
                    //     searchable: false,
                    //     orderable: false
                    // },
                    // {
                    //     render: function (data, type, row) {
                    //         return getStoringOutStatus(row)[1];
                    //     },
                    //     searchable: false,
                    //     orderable: false
                    // },
                    {
                        render: function (data, type, row) {
                            return getShippingStatus(row)[0];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getShippingStatusTimer(row)[0] || '';
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getDeliveryStatus(row)[0];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getDeliveryStatusTimer(row)[0] || '';
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getDeliveryStatus(row)[1];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getReturnStatus(row)[0];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getReturnStatus(row)[1];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getPieceOptions(row)[0];
                        },
                        searchable: false,
                        orderable: false
                    }
                ],
                order: [[1, "asc"]]
            });

            $('#job_id').change(function() {
                var job_id = parseInt($(this).val());
                if(isNaN(job_id) || job_id<1){
                    return false;
                }
                $("#zone_id").empty().append("<option/>");
                $("#building_id").empty().append("<option/>");
                $("#mark_by_building_id").empty().append("<option/>");
                $("#revision_by_mark_id").empty().append("<option/>");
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
                        blockElement($('body'));
                    },
                    success: function(res) {
                        $.each(res.zones, function(key, value) {
                            $('#zone_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        $.each(res.revisions, function(key, value) {
                            $('#revision_by_mark_id').append($("<option/>", {
                                value: value,
                                text: value,
                            }));
                        });
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('body').unblock();
                    }
                });
            });

            $('#zone_id').change(function() {
                var zone_id = parseInt($(this).val());
                if(isNaN(zone_id) || zone_id<1){
                    return false;
                }
                $("#building_id").empty().append("<option/>");
                $("#mark_by_building_id").empty().append("<option/>");
                $("#revision_by_mark_id").empty().append("<option/>");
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
                        blockElement($('body'));
                    },
                    success: function(res) {
                        $.each(res.buildings, function(key, value) {
                            $('#building_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        $.each(res.revisions, function(key, value) {
                            $('#revision_by_mark_id').append($("<option/>", {
                                value: value,
                                text: value,
                            }));
                        });
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('body').unblock();
                    }
                });
            });

            $('#building_id').change(function(e,data) {
                var building_id = parseInt($(this).val());
                if(isNaN(building_id) || building_id<1){
                    return false;
                }
                $("#mark_by_building_id").empty().append("<option/>");
                $("#revision_by_mark_id").empty().append("<option/>");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('pieceMark.byBuilding')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: building_id,
                    },
                    beforeSend: function() {
                        blockElement($('body'));
                    },
                    success: function(res) {
                        $.each(res.marks, function(key, value) {
                            $('#mark_by_building_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        $.each(res.revisions, function(key, value) {
                            $('#revision_by_mark_id').append($("<option/>", {
                                value: value,
                                text: value,
                            }));
                        });
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('body').unblock();
                    }
                });
            });

            $('#mark_by_building_id').change(function(e,data) {
                var mark_by_building_id = parseInt($(this).val());
                if(isNaN(mark_by_building_id) || mark_by_building_id<1){
                    return false;
                }
                $("#revision_by_mark_id").empty().append("<option/>");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('piecesRevision.getByMarkId')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: mark_by_building_id,
                    },
                    beforeSend: function() {
                        blockElement($('body'));
                    },
                    success: function(res) {
                        // $.each(res.pieces, function(key, value) {
                        //     $('#mark_by_building_id').append($("<option/>", {
                        //         value: value.id,
                        //         text: value.name,
                        //     }));
                        // });
                        $.each(res.revisions, function(key, value) {
                            $('#revision_by_mark_id').append($("<option/>", {
                                value: value,
                                text: value,
                            }));
                        });
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('body').unblock();
                    }
                });
            });



            $('#get_pieces_btn').click(function() {
                var status_id = $("#status_id").val();
                pieces_table.draw();
            });

            $('button#add_single_piece_btn').click(function(){

                $('#quantity').val(1).attr('disabled',false);
                $('div#single_piece_modal').modal();
            });

            $("div#single_piece_modal").on("hidden.bs.modal", function(){
                resetSinglePieceForm();
            });

            $('#sp_job_id').change(function(e,data) {
                var job_id = parseInt($(this).val());
                if(isNaN(job_id) || job_id<1){
                    return false;
                }
                $("#sp_zone_id").empty().append("<option/>");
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
                        blockElement($('#frm_single_piece'));
                    },
                    success: function(res) {
                        $.each(res.zones, function(key, value) {
                            $('#sp_zone_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        if(typeof(data) !== "undefined"){
                            $('#sp_zone_id').val(data.mark.building.zone.id).trigger('change',data);
                        }
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('#frm_single_piece').unblock();
                    }
                });
            });
            $('#sp_zone_id').change(function(e,data) {
                var zone_id = parseInt($(this).val());
                if(isNaN(zone_id) || zone_id<1){
                    return false;
                }
                $("#sp_building_id").empty().append("<option/>");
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
                        blockElement($('#frm_single_piece'));
                    },
                    success: function(res) {
                        $.each(res.buildings, function(key, value) {
                            $('#sp_building_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });

                        if(typeof(data) !== "undefined"){
                            $('#sp_building_id').val(data.mark.building.id).trigger('change',data);
                        }
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('#frm_single_piece').unblock();
                    }
                });
            });
            $('#sp_building_id').change(function(e,data) {
                var building_id = parseInt($(this).val());
                if(isNaN(building_id) || building_id<1){
                    return false;
                }
                $("#sp_piece_mark_id").empty().append("<option/>");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('pieceMark.byBuilding')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: building_id,
                    },
                    beforeSend: function() {
                        blockElement($('#frm_single_piece'));
                    },
                    success: function(res) {
                        $.each(res.marks, function(key, value) {
                            $('#sp_piece_mark_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });

                        if(typeof(data) !== "undefined"){
                            $('#sp_piece_mark_id').val(data.mark.id).trigger('change');
                        }
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('#frm_single_piece').unblock();
                    }
                });
            });

            // Save Insurance Grade
            $('#frm_single_piece').submit( function(e){
                e.preventDefault();
                let formData = new FormData(e.target);
                let pieceId  = parseInt(formData.get('single_piece_id'));
                if((!isNaN(pieceId)) && pieceId > 0){
                    formData.set('_method','PUT');
                }
                $.ajax({
                    type: 'post',
                    url : ((!isNaN(pieceId)) && pieceId > 0 )? '{{ url('production/pieces')}}/'+pieceId : "{{ route('singlePiece.store') }}" ,
                    data: formData,
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function(data){
                        if (data.success) {
                            showSuccess("Success", data.message);
                        }
                        if ((!isNaN(pieceId)) && pieceId > 0) {
                            $('div#single_piece_modal').modal('hide');
                        }
                        resetSinglePieceForm();
                        pieces_table.draw();
                    }, error:function(reject){
                        showError('Error',reject.responseJSON.message)
                    }

                })
            });

        });


        function reloadPiecesTable(table){
            let pageNum = table.page();
            table.page(pageNum);
            table.draw('page');
        }

        function resetSinglePieceForm(){
            $('#frm_single_piece')[0].reset();
            $('#frm_single_piece #single_piece_id').val('');
            $('#sp_building_id').val('').trigger('change');
            $('#sp_zone_id').val('').trigger('change');
            $('#sp_job_id').val('').trigger('change');
            $('#sp_piece_mark_id').val('').trigger('change');
        }
    </script>

    @include('production::pieces.jscript')
@endsection
