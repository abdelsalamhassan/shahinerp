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
                                                <label class="control-label mb-10 text-left">{{__('Job Number')}}</label>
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
                                                <label class="control-label mb-10 text-left">{{__('Status')}}</label>
                                                <select name="status_id" id="status_id" class="select2">
                                                    <option value="">All</option>
                                                    @forelse($statuses as $status)
                                                        <option value="{{$status->id}}">{{$status->name}}</option>
                                                    @empty
                                                    @endforelse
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
                                            <th>{{__('Code')}}</th>
                                            <th>{{__('Mark')}}</th>
<!--                                            <th>{{__('Building')}}</th>
                                            <th>{{__('zone')}}</th>
                                            <th>{{__('Job')}}</th>-->
<!--                                        <th>{{__('Profile')}}</th>
                                            <th>{{__('Size')}}</th>
                                            <th>{{__('Length(mm)')}}</th>
                                            <th>{!!__('Area(M<sup>2</sup>)')!!}</th>
                                            <th>{{__('Weight(Kg)')}}</th>-->
                                            <th>{{__('Status')}}</th>
                                            <th>{{__('Prep')}}</th>
                                            <th>{{__('Prep QC')}}</th>
                                            <th>{{__('Fit-Up')}}</th>
                                            <th>{{__('Fit-Up QC')}}</th>
                                            <th>{{__('Weld.')}}</th>
                                            <th>{{__('Weld. QC')}}</th>
                                            <th>{{__('Galv. Sent')}}</th>
                                            <th>{{__('Galv. Sent QC')}}</th>
                                            <th>{{__('Galv. Receive')}}</th>
                                            <th>{{__('Galv. Receive QC')}}</th>
                                            <th>{{__('Paint')}}</th>
                                            <th>{{__('Paint QC')}}</th>
                                            <th>{{__('Packing')}}</th>
                                            <th>{{__('Packing QC')}}</th>
                                            <th>{{__('Shipping Store In')}}</th>
                                            <th>{{__('Shipping Store Out')}}</th>
                                            <th>{{__('Shipping Store Out QC')}}</th>
                                            <th>{{__('Shipping Received')}}</th>
                                            <th>{{__('Delivery')}}</th>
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


        <!-- Piece qc inspection Modal -->
        <div id="piece_details_modal" class="modal fade bs-example-modal-lg"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        <h5 class="modal-title">Piece Details</h5>
                    </div>
                    <div class="modal-body">
                        <table id="piece_details_table" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                            <tbody>
                                <tr>
                                    <th class="bg-primary txt-light">{{__('Barcode')}}</th>
                                    <td></td>
                                    <th class="bg-primary txt-light">{{__('Profile')}}</th>
                                    <td></td>
                                    <th class="bg-primary txt-light">{{__('Size')}}</th>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th class="bg-primary txt-light">{{__('Length(mm)')}}</th>
                                    <td></td>
                                    <th class="bg-primary txt-light">{!!__('Area(M<sup>2</sup>)')!!}</th>
                                    <td></td>
                                    <th class="bg-primary txt-light">{{__('Weight(Kg)')}}</th>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th class="bg-primary txt-light">{{__('Building')}}</th>
                                    <td></td>
                                    <th class="bg-primary txt-light">{{__('zone')}}</th>
                                    <td></td>
                                    <th class="bg-primary txt-light">{{__('Job')}}</th>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                        <table id="piece_parts_table" class="table table-condensed table-hover table-bordered display txt-center dataTable" style="width: 100%;" >
                            <thead>
<!--                                <tr>
                                    <th class="bg-grey txt-light" colspan="7">{{__('Piece Parts')}}</th>
                                </tr>-->
                                <tr>
                                    <th class="bg-primary txt-light">{{__('#')}}</th>
                                    <th class="bg-primary txt-light">{{__('Name')}}</th>
                                    <th class="bg-primary txt-light">{{__('Profile')}}</th>
                                    <th class="bg-primary txt-light">{{__('Grade')}}</th>
                                    <th class="bg-primary txt-light">{{__('Length(mm)')}}</th>
                                    <th class="bg-primary txt-light">{{__('Weight(Kg)')}}</th>
                                    <th class="bg-primary txt-light">{{__('Quantity')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <hr class="light-grey-hr" />
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Piece History Modal -->
        <div id="piece_history_modal" class="modal fade"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        <h5 class="modal-title">History</h5>
                    </div>
                    <div class="modal-body">
                        <table id="piece_history_table" class="table table-condensed table-hover table-bordered display txt-center" style="width: 200%;" >
                            <thead>
                                <tr class="bg-primary txt-light">
                                    <th>#</th>
                                    <th>Action</th>
                                    <th>Action Desc.</th>
                                    <th>Action By</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody id="history">

                            </tbody>
                        </table>
                    </div>
                    <hr class="light-grey-hr" />
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Piece Modal -->
        <div id="single_piece_modal" class="modal fade"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        <h5 class="modal-title">Add New Piece(s)</h5>
                    </div>
                    <div class="modal-body">
                        <div class="form-wrap">
                            <form action="{{url('/production')}}/pieces/singlePiece" method="POST" id="frm_single_piece" name="frm_single_piece" >
                                <input type="hidden" name="single_piece_id" id="single_piece_id" value="" />
                                @csrf
                                @method('POST')
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('Revision Number')}}</label>
                                            <input name="revision_num" id="revision_num" type="number" min="0"  step="1" class="form-control input-sm" value="{{ old('revision_num')?:0}}" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('Job Number')}}</label>
                                            <select name="job_id" id="sp_job_id" class="optional" required>
                                                <option value=""></option>
                                                @forelse($jobs as $job)
                                                    <option value="{{$job->id}}" @if($job->id == old('job_id')) selected @endif>{{ $job->contract->Name }}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('Zone Name')}}
<!--                                                <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Zone" id="add_zone_btn"></i>-->
                                            </label>
                                            <select name="zone_id" id="sp_zone_id" class="optional" required>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <div class="form-group  col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('Building Name')}}
<!--                                                <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Profile Name" id="add_building_btn"></i>-->
                                            </label>
                                            <select name="building_id" id="sp_building_id" class="optional" required>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('Mark Name')}}
<!--                                                <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Piece Mark " id="add_piece_mark_btn"></i>-->
                                            </label>
                                            <select name="piece_mark_id" id="sp_piece_mark_id" class="optional" required>
                                                <option value=""></option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('Quantity (Piece)')}}</label>
                                            <input id="quantity" name="quantity" type="number" min="1" step="1" class="form-control input-sm" value="{{ old('quantity')?:1}}" required>
                                        </div>
<!--                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">Notes</label>
                                            <textarea name="tekla_file_notes" id="tekla_file_notes" class="form-control" rows="2" style="resize: none;"></textarea>
                                        </div>-->
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <hr class="light-grey-hr" />
                    <div class="modal-footer">
                        <button type="submit" form="frm_single_piece" class="btn btn-primary btn-icon btn-icon-anim" ><span> Add Piece </span> </button>
                        <button type="button" class="btn btn-default btn-icon-anim" data-dismiss="modal" style="margin-right: 35px;">{{__('Close')}}</button>
                    </div>
                </div>
            </div>
        </div>

        @include('production::pieces.qcInspectionModal')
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
                stateSave: true,
                lengthMenu: [[10, 25, 50, 100, 200, 500], [10, 25, 50, 100, 200, 500]],
                processing: false,
                serverSide: true,
                ajax: {
                    url:window.location.href,
                    data:function(d){
                        d.mark_by_building_id   = $("#mark_by_building_id").val();
                        d.building_id           = $("#building_id").val();
                        d.zone_id               = $("#zone_id").val();
                        d.job_id                = $("#job_id").val();
                        d.status_id             = $("#status_id").val();
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                    {data: 'id', name: 'id', visible: false},
                    {data: 'revision', name: 'revision'},
                    {data: 'barcode', name: 'barcode'},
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
                            return getPreparationStatus(row)[0];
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
                    {
                        render: function (data, type, row) {
                            return getFetupStatus(row)[0];
                        },
                        searchable: false,
                        orderable: false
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
                            return getPaintingStatus(row)[0];
                        },
                        searchable: false,
                        orderable: false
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
                            return getPackingStatus(row)[1];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getStoringInStatus(row)[0];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getStoringOutStatus(row)[0];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getStoringOutStatus(row)[1];
                        },
                        searchable: false,
                        orderable: false
                    },
                    {
                        render: function (data, type, row) {
                            return getShippingStatus(row)[0];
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
                $("#zone_id").empty().append("<option><option/>");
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
                        $.each(res, function(key, value) {
                            $('#zone_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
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
                $("#building_id").empty().append("<option><option/>");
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
                        $.each(res, function(key, value) {
                            $('#building_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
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
                $("#mark_by_building_id").empty().append("<option><option/>");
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
                        $.each(res, function(key, value) {
                            $('#mark_by_building_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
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

            $('body').on('click','button.frm_del_vtype_submit',function () {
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
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });
            });

            $('body').on('click' , 'button.get_logs_btn',function(){
                let piece_id    = $(this).data('piece_id');
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('pieces.logs')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: piece_id,
                    },

                    beforeSend: function() {
                        $('table#piece_history_table tbody').empty();
                        $('table#piece_history_table').DataTable().clear().destroy();
                    },
                    success: function(res) {
                        $.each(res, function(i, item) {
                            var $tr = $('<tr>').append(
                                $('<td>').text(i+1),
                                $('<td>').text(item.action_type ),
                                $('<td>').text(item.action_description),
                                $('<td>').text( item.user.name),
                                $('<td>').text(item.action_date)
                            ).appendTo('#history');
                        });
                        $('table#piece_history_table').DataTable();
                        $('div#piece_history_modal').modal();
            },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                });
            });

            var vSettingsPopover ={
                html        : true,
                selector    : 'button.btn_options_popover',
                placement   : $('html').css('direction')=="rtl"?'right':"left",
                content     : function(){
                    return $(this).next('div').html();
                },
                animation   : true
            }

            $('body').on('click','button.btn_options_popover',function(){
                $('button.btn_options_popover').popover('hide');
            });
            $('body').on('click','a.btn_edit_single_piece',function(e){
                e.preventDefault();
                let url=$(this).attr('href');
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url,
                    dataType: 'json',
                    success: function(data){
                        let piece = data.data.piece;
                        $('#single_piece_id').val(piece.id);
                        $('#revision_num').val(piece.revision);
                        $('#quantity').val(1).attr('disabled',true);

                        $('div#single_piece_modal').modal();
                        $('#sp_job_id').val(piece.mark.building.zone.job.id).trigger('change',piece);

                    }, error:function(reject){
                        showError('Error',reject.responseJSON.message)
                    }

                })
            });
            $('body').popover(vSettingsPopover);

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
                $("#sp_zone_id").empty().append("<option><option/>");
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
                        $.each(res, function(key, value) {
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
                $("#sp_building_id").empty().append("<option><option/>");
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
                        $.each(res, function(key, value) {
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
                $("#sp_piece_mark_id").empty().append("<option><option/>");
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
                        $.each(res, function(key, value) {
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

            function resetSinglePieceForm(){
                $('#frm_single_piece')[0].reset();
                $('#sp_building_id').val('').trigger('change');
                $('#sp_zone_id').val('').trigger('change');
                $('#sp_job_id').val('').trigger('change');
                $('#sp_piece_mark_id').val('').trigger('change');
            }
        });

        function print_barcode(code){
            $("div#item_barcode").empty();
            new QRCode($("div#item_barcode")[0], code);
            $('div#modal_barcode').modal();
        }

        $('#item_barcode_print').on('click', function() {
            var divContents     = $('div#div_item_barcode_print').html();
            var is_bar_printer  = $('input#prntr_type_barcode').is(':checked');
            var a = window.open();
            a.document.write('<html>');
            a.document.write('<body>');
            if(is_bar_printer){
                a.document.write('<div>');
                a.document.write(divContents);
                a.document.write('</div>');
            }else{
                a.document.write('<table style="width: 100%;">');
                for(rcount=1;rcount<=3;rcount++){
                    a.document.write('<tr>');
                    for(ccount=1;ccount<=3;ccount++){
                        a.document.write('<td>');
                        a.document.write(divContents);
                        a.document.write('</td>');
                    }
                    a.document.write('</tr>');
                }
                a.document.write('</table>');
            }
            a.document.write('</body></html>');
            a.document.close();
            a.onafterprint = window.close;
            a.print();
        });

        function reloadPiecesTable(table){
            let pageNum = table.page();
            table.page(pageNum);
            table.draw('page');
        }

        function showPieceDetails(barcode,profName,profSize,length,area,weight,building,zone,job,parts){
            let pieceParts = JSON.parse(decodeURIComponent(parts));
            $('table#piece_details_table tbody tr:eq(0) td:eq(0)').html(barcode);
            $('table#piece_details_table tbody tr:eq(0) td:eq(1)').html(profName);
            $('table#piece_details_table tbody tr:eq(0) td:eq(2)').html(profSize);
            $('table#piece_details_table tbody tr:eq(1) td:eq(0)').html(length);
            $('table#piece_details_table tbody tr:eq(1) td:eq(1)').html(area);
            $('table#piece_details_table tbody tr:eq(1) td:eq(2)').html(weight);
            $('table#piece_details_table tbody tr:eq(2) td:eq(0)').html(building);
            $('table#piece_details_table tbody tr:eq(2) td:eq(1)').html(zone);
            $('table#piece_details_table tbody tr:eq(2) td:eq(2)').html(job);
            $('button.btn_options_popover').popover('hide');
            $('div#piece_details_modal').modal();

            $('table#piece_parts_table tbody').empty();
            $('table#piece_parts_table').DataTable().clear().destroy();
            if(pieceParts.length>0){
                pieceParts.forEach(function(part,idx){
                    $('table#piece_parts_table tbody').append(`
                        <tr>
                            <td >${idx+1}</td>
                            <td >${part.building_part.name}</td>
                            <td >${part.building_part.profile_size.name}</td>
                            <td >${part.building_part.grade.name}</td>
                            <td >${part.building_part.length.value}</td>
                            <td >${part.building_part.weight}</td>
                            <td >${part.quantity}</td>
                        </tr>
                    `);
                });
            }
            $('table#piece_parts_table').DataTable();
        }
    </script>

    @include('production::pieces.jscript')
@endsection
