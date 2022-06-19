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
                            <table class="table table-bordered table-condensed text-center align-center">
                                <tbody>
                                    <tr>
                                        <th class="bg-primary" style="width: 13%;">{{__('Job Number')}}</th>
                                        <td id="td_job_number" style="width: 12%;font-weight: bolder"></td>
                                        <th class="bg-primary" style="width: 13%;font-weight: bolder">{{__('Zone')}}</th>
                                        <td id="td_zone_name" style="width: 12%;font-weight: bolder"></td>
                                        <th class="bg-primary" style="width: 13%;">{{__('Building')}}</th>
                                        <td id="td_building_name" style="width: 12%;font-weight: bolder"></td>
                                        <th class="bg-primary" style="width: 13%;">{{__('Status')}}</th>
                                        <td id="td_status_name" style="width: 12%;font-weight: bolder"></td>
                                    </tr>
                                </tbody>
                            </table>
                            <hr />
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="pieces_table" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                                        <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>{{__('Rev.')}}</th>
                                            <th>{{__('Code')}}</th>
                                            <th>{{__('Mark')}}</th>
                                            <th>{{__('Profile')}}</th>
                                            <th>{{__('Size')}}</th>
                                            <th>{{__('Length(mm)')}}</th>
                                            <th>{!!__('Area(M<sup>2</sup>)')!!}</th>
                                            <th>{{__('Weight(Kg)')}}</th>
                                            <th>{{__('Status')}}</th>
                                            <th>{{__('Options')}}</th>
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
                                            <th>{{__('Shipping Received')}}</th>
                                            <th>{{__('Delivery')}}</th>
                                            <th>{{__('Delivery QC')}}</th>
                                            <th>{{__('Return')}}</th>
                                            <th>{{__('Return QC')}}</th>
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
        <div id="piece_qc_inspection_modal" class="modal fade bs-example-modal-sm"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        <h5 class="modal-title">QC Inspection</h5>
                    </div>
                    <div class="modal-body">
                        <form id="frm_submit_qc_inspect_status">
                            <input type="hidden" name="inscpect_piece_id" id="inscpect_piece_id" />
                            <input type="hidden" name="inscpect_action" id="inscpect_action" />
                            <div class="form-group">
                                <label class="control-label mb-10 text-left">{{__('Inspect Status')}}</label>
                                <select name="sel_inspect_status" id="sel_inspect_status" class="select2">
                                    @forelse($qc_statuses as $qc_status)
                                      <option value="{{$qc_status->id}}">{{$qc_status->status_name_en}}</option>
                                    @empty
                                    @endforelse
                                </select>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">Notes</label>
                                    <textarea name="qc_status_notes" id="qc_status_notes" class="form-control" rows="2" style="resize: none;"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <hr class="light-grey-hr" />
                    <div class="modal-footer">
                        <button type="button" id="btn_submit_inspect_action" class="btn btn-primary btn-icon-anim">{{__('Save Status')}}</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        @include('production::pieces.barcodeModal')
    @endif
@endsection

@section('addCustomScripts')
    <script src="{{asset('vendors/bower_components/barCode/JsBarcode.all.min.js')}}"></script>
    <script src="{{asset('dist/js/dataTables.fixedColumns.min.js')}}"></script>
    <script>
        $(document).ready(function (){
            var pieces_table   = $('table#pieces_table').DataTable({
                fixedHeader: {
                    header: true,
                    footer: true
                },
                fixedColumns:   {
                    left: 11
                }
            });

            $('#job_id').change(function() {
                var job_id = $(this).val();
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
                var zone_id = $(this).val();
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
            $('#get_pieces_btn').click(function() {
                var building_id = parseInt($("#building_id").val());
                var status_id = $("#status_id").val();
                // pieces_table.clear();
                if(isNaN(building_id) || building_id <1){
                    showError("Error",'Kindly Select Building');
                    return false;
                }
                localStorage.setItem('building_id',building_id);
                localStorage.setItem('status_id',status_id);
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('pieces.get')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        building_id,
                        status_id
                    },
                    beforeSend: function() {
                        blockElement($('body'));
                    },
                    success: function(data) {
                        reloadPiecesTable(pieces_table, data.building, data.pieces, data.status);
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('body').unblock();
                    }
                });
            });

            function reloadPiecesTable(table, building, pieces, status){
                let serial  = 1;
                let pageNum = pieces_table.page();

                table.clear();
                if(typeof(building) != "undefined"){
                    $('td#td_building_name').text(building.name);
                    $('td#td_zone_name').text(building.zone.name);
                    $('td#td_job_number').text(building.zone.job.contract.Name);
                    $('td#td_status_name').text(status);
                }
                let badgeColors = [
                    'label-success',
                    'label-warning',
                    'label-primary',
                    'label-danger',
                    'label-default',
                    'label-info'
                ]
                if(typeof(pieces) != "undefined" && pieces.length > 0){
                    for(idx in pieces){
                        let rowArray = [
                            serial++,
                            pieces[idx].revision,
                            pieces[idx].barcode,
                            pieces[idx].mark.name,
                            pieces[idx].mark.profile_name.name,
                            pieces[idx].mark.profile_size.name,
                            pieces[idx].mark.length,
                            pieces[idx].mark.area,
                            pieces[idx].mark.weight,
                            `<span class="label ${badgeColors[pieces[idx].status.id%6]}">${pieces[idx].status.name}</span>`,
                            `<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">
                                <i class="ti-more"></i>
                            </button>
                            <div class="tbl_options_div hidden">
                                <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm" title="Print Item Barcode" onclick="print_barcode('${pieces[idx].barcode}')">
                                    <i class="fa fa-barcode"></i>
                                </button>
                                <a href=" {{route('pieces.edit','' )}}/${pieces[idx].id} ">
                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                </a>
                                <form class="inline-block frm_del_vtype" method="post" action="{{route('pieces.delete','' )}}/${pieces[idx].id} ">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </div>`
                        ]

                        //fitup check
                        if(pieces[idx].fit_up_date){
                            rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="Completed At ${pieces[idx].fit_up_date} By: ${pieces[idx].fit_up_user.name} in Area: ${pieces[idx].fit_up_area.code}"></i>`);
                        }else{
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_fitup_complete">
                                        <i class="fa fa-check"></i>
                                </button>`);
                        }

                        //fitup QC check
                        if(pieces[idx].fit_up_qc_status_id === null){
                            rowArray.push(pieces[idx].fit_up_date?`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_fitup_qc">
                                        <i class="fa fa-check"></i>
                                </button>`:`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                        }else if(pieces[idx].fit_up_qc_status_id == 1) {
                            rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at ${pieces[idx].fit_up_qc_date}, by ${pieces[idx].fit_up_qc_inspector.name}, Notes : ${pieces[idx].fit_up_qc_note}"></i>`)
                        }else if(pieces[idx].fit_up_qc_status_id == 2) {
                            rowArray.push(`<i class="fa fa-times-circle fa-2x text-danger" title="QC Rejected at ${pieces[idx].fit_up_qc_date}, by ${pieces[idx].fit_up_qc_inspector.name}, Notes : ${pieces[idx].fit_up_qc_note}"></i>`)
                        }else if(pieces[idx].fit_up_qc_status_id == 3) {
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_fitup_qc" title="QC put piece Onhold at ${pieces[idx].fit_up_qc_date}, by ${pieces[idx].fit_up_qc_inspector.name}, Notes : ${pieces[idx].fit_up_qc_note}">
                                    <i class="fa fa-pause"></i>
                            </button>`)
                        }else if(pieces[idx].fit_up_qc_status_id == 4) {
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_fitup_qc" title="QC returned piece to fitup at ${pieces[idx].fit_up_qc_date}, by ${pieces[idx].fit_up_qc_inspector.name}, Notes : ${pieces[idx].fit_up_qc_note}" ${pieces[idx].fit_up_date?'':'disabled'}>
                                    <i class="fa fa-repeat"></i>
                            </button>`)
                        }

                        //Welding check
                        if(pieces[idx].welding_date){
                            rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="Completed At ${pieces[idx].welding_date} By: ${pieces[idx].welding_user.name} in Area: ${pieces[idx].welding_area.code}"></i>`)
                        }else if( ( pieces[idx].fit_up_qc_status_id == 1) && !pieces[idx].welding_date ){
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_welding_complete">
                                        <i class="fa fa-check"></i>
                                </button>`)
                        }else{
                            rowArray.push(`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                        }

                        //Welding QC check
                        if(pieces[idx].welding_qc_status_id === null){
                            rowArray.push(pieces[idx].welding_date?`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_welding_qc">
                                        <i class="fa fa-check"></i>
                                </button>`:`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                        }else if (pieces[idx].welding_qc_status_id == 1) {
                            rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at ${pieces[idx].welding_qc_date}, by ${pieces[idx].welding_qc_inspector.name}, Notes : ${pieces[idx].welding_qc_note}"></i>`)
                        }else if (pieces[idx].welding_qc_status_id == 2) {
                            rowArray.push(`<i class="fa fa-times-circle fa-2x text-danger" title="QC Rejected at ${pieces[idx].welding_qc_date}, by ${pieces[idx].welding_qc_inspector.name}, Notes : ${pieces[idx].welding_qc_note}"></i>`)
                        }else if (pieces[idx].welding_qc_status_id == 3) {
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_welding_qc" title="QC put piece Onhold at ${pieces[idx].welding_qc_date}, by ${pieces[idx].welding_qc_inspector.name}, Notes : ${pieces[idx].welding_qc_note}">
                                    <i class="fa fa-pause"></i>
                            </button>`)
                        }else if (pieces[idx].welding_qc_status_id == 4) {
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_welding_qc" title="QC returned piece to fitup at ${pieces[idx].welding_qc_date}, by ${pieces[idx].welding_qc_inspector.name}, Notes : ${pieces[idx].welding_qc_note}" ${pieces[idx].welding_date?'':'disabled'}>
                                    <i class="fa fa-repeat"></i>
                            </button>`)
                        }

                        //Galvanization
                        if(pieces[idx].is_galvanized){
                            //Galvanization Send check
                            if(pieces[idx].galvanize_send_date){
                                rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="Completed At ${pieces[idx].galvanize_send_date} By: ${pieces[idx].galvanize_send_user.name}"></i>`)
                            }else if( ( pieces[idx].welding_qc_status_id == 1) && !pieces[idx].galvanize_send_date ){
                                rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanize_send">
                                        <i class="fa fa-check"></i>
                                </button>`)
                            }else{
                                rowArray.push(`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                            }

                            //Galvanization Send QC check
                            if(pieces[idx].galvanize_send_qc_status_id === null){
                                rowArray.push(pieces[idx].galvanize_send_date?`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanize_send_qc">
                                        <i class="fa fa-check"></i>
                                </button>`:`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                            }else if (pieces[idx].galvanize_send_qc_status_id == 1) {
                                rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at ${pieces[idx].galvanize_send_qc_date}, by ${pieces[idx].galvanize_send_qc_inspector.name}, Notes : ${pieces[idx].galvanize_send_qc_note}"></i>`)
                            }else if (pieces[idx].galvanize_send_qc_status_id == 2) {
                                rowArray.push(`<i class="fa fa-times-circle fa-2x text-danger" title="QC Rejected at ${pieces[idx].galvanize_send_qc_date}, by ${pieces[idx].galvanize_send_qc_inspector.name}, Notes : ${pieces[idx].galvanize_send_qc_note}"></i>`)
                            }else if (pieces[idx].galvanize_send_qc_status_id == 3) {
                                rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_galvanize_send_qc" title="QC put piece Onhold at ${pieces[idx].galvanize_send_qc_date}, by ${pieces[idx].galvanize_send_qc_inspector.name}, Notes : ${pieces[idx].galvanize_send_qc_note}">
                                    <i class="fa fa-pause"></i>
                            </button>`)
                            }else if (pieces[idx].galvanize_send_qc_status_id == 4) {
                                rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanize_send_qc" title="QC returned piece to fitup at ${pieces[idx].galvanize_send_qc_date}, by ${pieces[idx].galvanize_send_qc_inspector.name}, Notes : ${pieces[idx].galvanize_send_qc_note}" ${pieces[idx].galvanize_send_date?'':'disabled'}>
                                    <i class="fa fa-repeat"></i>
                            </button>`)
                            }

                            //Galvanization Receive check
                            if(pieces[idx].galvanize_receive_date){
                                rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="Completed At ${pieces[idx].galvanize_receive_date} By: ${pieces[idx].galvanize_receive_user.name}"></i>`)
                            }else if( ( pieces[idx].galvanize_send_qc_status_id == 1) && !pieces[idx].galvanize_receive_date ){
                                rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanize_receive">
                                        <i class="fa fa-check"></i>
                                </button>`)
                            }else{
                                rowArray.push(`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                            }

                            //Galvanization Receive QC check
                            if(pieces[idx].galvanize_receive_qc_status_id === null){
                                rowArray.push(pieces[idx].galvanize_receive_date?`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanize_receive_qc">
                                        <i class="fa fa-check"></i>
                                </button>`:`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                            }else if (pieces[idx].galvanize_receive_qc_status_id == 1) {
                                rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at ${pieces[idx].galvanize_receive_qc_date}, by ${pieces[idx].galvanize_receive_qc_inspector.name}, Notes : ${pieces[idx].galvanize_receive_qc_note}"></i>`)
                            }else if (pieces[idx].galvanize_receive_qc_status_id == 2) {
                                rowArray.push(`<i class="fa fa-times-circle fa-2x text-danger" title="QC Rejected at ${pieces[idx].galvanize_receive_qc_date}, by ${pieces[idx].galvanize_receive_qc_inspector.name}, Notes : ${pieces[idx].galvanize_receive_qc_note}"></i>`)
                            }else if (pieces[idx].galvanize_receive_qc_status_id == 3) {
                                rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_galvanize_receive_qc" title="QC put piece Onhold at ${pieces[idx].galvanize_receive_qc_date}, by ${pieces[idx].galvanize_receive_qc_inspector.name}, Notes : ${pieces[idx].galvanize_receive_qc_note}">
                                    <i class="fa fa-pause"></i>
                            </button>`)
                            }else if (pieces[idx].galvanize_receive_qc_status_id == 4) {
                                rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_galvanize_receive_qc" title="QC returned piece to fitup at ${pieces[idx].galvanize_receive_qc_date}, by ${pieces[idx].galvanize_receive_qc_inspector.name}, Notes : ${pieces[idx].galvanize_receive_qc_note}" ${pieces[idx].galvanize_receive_date?'':'disabled'}>
                                    <i class="fa fa-repeat"></i>
                            </button>`)
                            }
                        }else{
                            rowArray.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Painting is not required"></i>`);
                            rowArray.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Painting is not required"></i>`);
                            rowArray.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Painting is not required"></i>`);
                            rowArray.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Painting is not required"></i>`);
                        }

                        //Painting
                        if(pieces[idx].is_painted){
                            //Painting check
                            if(pieces[idx].paint_date){
                                rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="Completed At ${pieces[idx].paint_date} By: ${pieces[idx].paint_user.name}"></i>`)
                            }else if( ( pieces[idx].galvanize_receive_qc_status_id == 1 || (pieces[idx].welding_qc_status_id==1) && !pieces[idx].is_galvanized) && !pieces[idx].paint_date ){
                                rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_paint_complete">
                                        <i class="fa fa-check"></i>
                                </button>`)
                            }else{
                                rowArray.push(`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                            }

                            //Painting QC check
                            if(pieces[idx].paint_qc_status_id === null){
                                rowArray.push(pieces[idx].paint_date?`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_paint_qc">
                                        <i class="fa fa-check"></i>
                                </button>`:`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                            }else if (pieces[idx].paint_qc_status_id == 1) {
                                rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at ${pieces[idx].paint_qc_date}, by ${pieces[idx].paint_qc_inspector.name}, Notes : ${pieces[idx].paint_qc_note}"></i>`)
                            }else if (pieces[idx].paint_qc_status_id == 2) {
                                rowArray.push(`<i class="fa fa-times-circle fa-2x text-danger" title="QC Rejected at ${pieces[idx].paint_qc_date}, by ${pieces[idx].paint_qc_inspector.name}, Notes : ${pieces[idx].paint_qc_note}"></i>`)
                            }else if (pieces[idx].paint_qc_status_id == 3) {
                                rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_paint_qc" title="QC put piece Onhold at ${pieces[idx].paint_qc_date}, by ${pieces[idx].paint_qc_inspector.name}, Notes : ${pieces[idx].paint_qc_note}">
                                    <i class="fa fa-pause"></i>
                            </button>`)
                            }else if (pieces[idx].paint_qc_status_id == 4) {
                                rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_paint_qc" title="QC returned piece to fitup at ${pieces[idx].paint_qc_date}, by ${pieces[idx].paint_qc_inspector.name}, Notes : ${pieces[idx].paint_qc_note}" ${pieces[idx].paint_date?'':'disabled'}>
                                    <i class="fa fa-repeat"></i>
                            </button>`)
                            }

                        }else{
                            rowArray.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Painting is not required"></i>`);
                            rowArray.push(`<i class="fa fa-times-circle fa-2x text-danger" title="Painting is not required"></i>`);
                        }

                        //Shipping check
                        if(pieces[idx].shipping_date){
                            rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="Shipping received At ${pieces[idx].shipping_date} By: ${pieces[idx].shipping_user.name}"></i>`)
                        }else if(
                            (
                                (pieces[idx].is_painted && pieces[idx].paint_qc_status_id == 1) ||
                                (pieces[idx].is_galvanized && pieces[idx].galvanize_receive_qc_status_id == 1 && !pieces[idx].is_painted) ||
                                (pieces[idx].welding_qc_date && (!pieces[idx].is_galvanized) && (!pieces[idx].is_painted))
                            ) && !pieces[idx].shipping_date
                        ){
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_shipping_received">
                                        <i class="fa fa-check"></i>
                                </button>`)
                        }else{
                            rowArray.push(`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                        }

                        //Delivery check
                        if(pieces[idx].delivery_date){
                            rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="Delivered  At ${pieces[idx].delivery_date} By: ${pieces[idx].delivery_user.name}"></i>`)
                        }else if(pieces[idx].shipping_date && !pieces[idx].delivery_date){
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_delivery_complete">
                                        <i class="fa fa-check"></i>
                                </button>`)
                        }else{
                            rowArray.push(`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                        }

                        //Delivery QC check
                        if(pieces[idx].delivery_qc_status_id === null){
                            rowArray.push(pieces[idx].delivery_date?`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_delivery_qc">
                                        <i class="fa fa-check"></i>
                                </button>`:`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                        }else if(pieces[idx].delivery_qc_status_id == 1) {
                            rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at ${pieces[idx].delivery_qc_date}, by ${pieces[idx].delivery_qc_inspector.name}, Notes : ${pieces[idx].delivery_qc_note}"></i>`)
                        }else if(pieces[idx].delivery_qc_status_id == 2) {
                            rowArray.push(`<i class="fa fa-times-circle fa-2x text-danger" title="QC Rejected at ${pieces[idx].delivery_qc_date}, by ${pieces[idx].delivery_qc_inspector.name}, Notes : ${pieces[idx].delivery_qc_note}"></i>`)
                        }else if(pieces[idx].delivery_qc_status_id == 3) {
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_delivery_qc" title="QC put piece Onhold at ${pieces[idx].delivery_qc_date}, by ${pieces[idx].delivery_qc_inspector.name}, Notes : ${pieces[idx].delivery_qc_note}">
                                    <i class="fa fa-pause"></i>
                            </button>`)
                        }else if(pieces[idx].delivery_qc_status_id == 4) {
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_delivery_qc" title="QC returned piece to fitup at ${pieces[idx].delivery_qc_date}, by ${pieces[idx].delivery_qc_inspector.name}, Notes : ${pieces[idx].delivery_qc_note}" ${pieces[idx].delivery_date?'':'disabled'}>
                                    <i class="fa fa-repeat"></i>
                            </button>`)
                        }


                        //Return check
                        if(pieces[idx].return_date){
                            rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="Returned At ${pieces[idx].return_date} By: ${pieces[idx].return_user?pieces[idx].return_user.name:''}"></i>`)
                        }else if(pieces[idx].delivery_qc_status_id==1 && !pieces[idx].return_date){
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_complete">
                                        <i class="fa fa-check"></i>
                                </button>`)
                        }else{
                            rowArray.push(`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                        }

                        //Return QC check
                        if(pieces[idx].return_qc_status_id === null){
                            rowArray.push(pieces[idx].return_date && pieces[idx].return_by?`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_qc">
                                        <i class="fa fa-check"></i>
                                </button>`:`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-hourglass-half"></i>
                                </button>`)
                        }else if(pieces[idx].return_qc_status_id == 1) {
                            rowArray.push(pieces[idx].return_by?`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_qc">
                                        <i class="fa fa-check"></i>
                                </button>`:`<button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                        <i class="fa fa-check-circle "></i>
                                </button>`)
                            // rowArray.push(`<i class="fa fa-check-circle fa-2x text-success" title="QC Accepted at ${pieces[idx].return_qc_date}, by ${pieces[idx].return_qc_inspector.name}, Notes : ${pieces[idx].return_qc_note}"></i>`)
                        }else if(pieces[idx].return_qc_status_id == 2) {
                            rowArray.push(`<i class="fa fa-times-circle fa-2x text-danger" title="QC Rejected at ${pieces[idx].return_qc_date}, by ${pieces[idx].return_qc_inspector.name}, Notes : ${pieces[idx].return_qc_note}"></i>`)
                        }else if(pieces[idx].return_qc_status_id == 3) {
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_return_qc" title="QC put piece Onhold at ${pieces[idx].return_qc_date}, by ${pieces[idx].return_qc_inspector.name}, Notes : ${pieces[idx].return_qc_note}">
                                    <i class="fa fa-pause"></i>
                            </button>`)
                        }else if(pieces[idx].return_qc_status_id == 4) {
                            rowArray.push(`<button data-piece_id="${pieces[idx].id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_qc" title="QC returned piece to fitup at ${pieces[idx].return_qc_date}, by ${pieces[idx].return_qc_inspector.name}, Notes : ${pieces[idx].return_qc_note}" ${pieces[idx].return_date?'':'disabled'}>
                                    <i class="fa fa-repeat"></i>
                            </button>`)
                        }

                        table.row.add(rowArray);
                    }
                }
                table.draw();
                table.page(pageNum);
                table.draw('page');
            }

            $('body').on('click','button.btn_fitup_complete,button.btn_welding_complete,button.btn_galvanize_send,button.btn_galvanize_receive,button.btn_paint_complete,button.btn_shipping_received,button.btn_delivery_complete,button.btn_return_complete',function(){
                let actionType = '';
                let piece_id = $(this).data('piece_id');
                if($(this).hasClass('btn_fitup_complete')){
                    actionType = 'fitup';
                }else if($(this).hasClass('btn_welding_complete')){
                    actionType = 'welding';
                }else if($(this).hasClass('btn_galvanize_send')){
                    actionType = 'galvanization_send';
                }else if($(this).hasClass('btn_galvanize_receive')){
                    actionType = 'galvanization_receive';
                }else if($(this).hasClass('btn_paint_complete')){
                    actionType = 'paint';
                }else if($(this).hasClass('btn_shipping_received')){
                    actionType = 'shipping';
                }else if($(this).hasClass('btn_delivery_complete')){
                    actionType = 'delivery';
                }else if($(this).hasClass('btn_return_complete')){
                    actionType = 'return';
                }
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('pieces.completeAction')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id          : piece_id,
                        action      : actionType,
                        status_id   : localStorage.getItem('status_id')
                    },
                    beforeSend: function() {
                        blockElement($('body'));
                    },
                    success: function(data) {
                        if(data.success){
                            showSuccess("Success",data.message);
                            reloadPiecesTable(pieces_table, data.building, data.pieces, data.status);
                        }else{
                            showError("Error",data.message);
                        }
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('body').unblock();
                    }
                });
            })

            $('body').on('click','button.btn_fitup_qc,button.btn_welding_qc,button.btn_galvanize_send_qc,button.btn_galvanize_receive_qc,button.btn_paint_qc,button.btn_delivery_qc,button.btn_return_qc',function(){
                let actionType  = '';
                let piece_id    = $(this).data('piece_id');
                if($(this).hasClass('btn_fitup_qc')){
                    actionType = 'fitup';
                }else if($(this).hasClass('btn_welding_qc')) {
                    actionType  = 'welding';
                    galvCheck   = true;
                }else if($(this).hasClass('btn_galvanize_send_qc')){
                    actionType = 'galvanization_send';
                }else if($(this).hasClass('btn_galvanize_receive_qc')){
                    actionType = 'galvanization_receive';
                }else if($(this).hasClass('btn_paint_qc')){
                    actionType = 'paint';
                }else if($(this).hasClass('btn_delivery_qc')){
                    actionType = 'delivery';
                }else if($(this).hasClass('btn_return_qc')){
                    actionType = 'return';
                }
                $('input#inscpect_piece_id').val(piece_id);
                $('input#inscpect_action').val(actionType);
                $('div#piece_qc_inspection_modal').modal();
            });

            $('button#btn_submit_inspect_action').click(function(){
                dataObj = {
                    id              : $('input#inscpect_piece_id').val(),
                    action          : $('input#inscpect_action').val(),
                    status_id       : localStorage.getItem('status_id'),
                    inspection      : $('select#sel_inspect_status').val(),
                    qc_status_notes : $('#qc_status_notes').val()
                };
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('pieces.completeQCAction')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: dataObj,
                    beforeSend: function() {
                        blockElement($('div#piece_qc_inspection_modal'));
                    },
                    success: function(data) {
                        if(data.success){
                            showSuccess("Success",data.message);
                            $('input#inscpect_piece_id').val('');
                            $('input#inscpect_action').val('');
                            $('#qc_status_notes').val('');
                            $('select#sel_inspect_status').val('1').trigger('change');
                            $('div#piece_qc_inspection_modal').modal('hide');
                            reloadPiecesTable(pieces_table, data.building, data.pieces, data.status);
                        }
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('div#piece_qc_inspection_modal').unblock();
                    }
                });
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

            var vSettingsPopover ={
                html        : true,
                selector    : 'button.btn_options_popover',
                content     : function(){
                    return $(this).next('div').html();
                },
                animation   : true
            }

            $('body').on('click','button.btn_options_popover',function(){
                $('button.btn_options_popover').popover('hide');
            });
            $('body').popover(vSettingsPopover);
        });

        function print_barcode(code){
            JsBarcode("#item_barcode", code, {
                format: "CODE128",
                width: 1.5,
                height:50,
                lineColor: "#000",
                fontOptions:"normal",
                font:"arial",
                fontSize:17
            });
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
                for(rcount=1;rcount<=6;rcount++){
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
            a.print();
        });
    </script>
@endsection
