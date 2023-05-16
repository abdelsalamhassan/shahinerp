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
                                            <th>{{__('Storing In')}}</th>
                                            <th>{{__('Storing Out')}}</th>
                                            <th>{{__('Storing Out QC')}}</th>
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
        <div id="piece_details_modal" class="modal fade bs-example-modal-sm"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        <h5 class="modal-title">QC Inspection</h5>
                    </div>
                    <div class="modal-body">
                        <table id="piece_details_table" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                            <tbody>
                                <tr>
                                    <th class="bg-primary txt-light">{{__('Barcode')}}</th>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th class="bg-primary txt-light">{{__('Profile')}}</th>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th class="bg-primary txt-light">{{__('Size')}}</th>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th class="bg-primary txt-light">{{__('Length(mm)')}}</th>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th class="bg-primary txt-light">{!!__('Area(M<sup>2</sup>)')!!}</th>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th class="bg-primary txt-light">{{__('Weight(Kg)')}}</th>
                                    <td></td>
                                </tr>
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

        @include('production::pieces.qcInspectionModal')
        @include('production::pieces.barcodeModal')
    @endif
@endsection

@section('addCustomScripts')
    <script src="{{asset('vendors/bower_components/barCode/JsBarcode.all.min.js')}}"></script>
    <script src="{{asset('dist/js/dataTables.fixedColumns.min.js')}}"></script>
    <script>
        $(document).ready(function (){
            var pieces_table   = $('table#pieces_table').DataTable({
                /*fixedHeader: {
                    header: true,
                    footer: true
                },
                fixedColumns:   {
                    left: 11
                }*/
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
                if(isNaN(building_id) || building_id < 1){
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
            a.onafterprint = window.close;
            a.print();
        });


        function reloadPiecesTable(table, building, pieces, status){
            let serial  = 1;
            let pageNum = table.page();

            table.clear();
            if(typeof(building) != "undefined"){
                $('td#td_building_name').text(building.name);
                $('td#td_zone_name').text(building.zone.name);
                $('td#td_job_number').text(building.zone.job.contract.Name);
                $('td#td_status_name').text(status);
            }
            let badgeColors = [
                'label-default',
                'label-primary',
                'label-warning',
                'label-danger',
                'label-success',
                'label-info',
                'label-primary',

            ]
            if(typeof(pieces) != "undefined" && pieces.length > 0){
                for(idx in pieces){
                    let rowArray = [
                        serial++,
                        pieces[idx].revision,
                        pieces[idx].barcode,
                        pieces[idx].mark.name,
                        // pieces[idx].mark.profile_name.name,
                        // pieces[idx].mark.profile_size.name,
                        // pieces[idx].mark.length,
                        // pieces[idx].mark.area,
                        // pieces[idx].mark.weight,
                        `<span class="label ${badgeColors[pieces[idx].status.id%6]}">${pieces[idx].status.name}</span>`,

                    ]

                    //preparation check
                    rowArray = rowArray.concat(getPreparationStatus(pieces[idx]));

                    //fitup check
                    rowArray = rowArray.concat(getFetupStatus(pieces[idx]));

                    //Welding check
                    rowArray = rowArray.concat(getWeldingStatus(pieces[idx]));

                    //Galvanization
                    rowArray = rowArray.concat(getGalvanizationStatus(pieces[idx]));

                    //Painting
                    rowArray = rowArray.concat(getPaintingStatus(pieces[idx]));

                    //Packing
                    rowArray = rowArray.concat(getPackingStatus(pieces[idx]));

                    //Storing In
                    rowArray = rowArray.concat(getStoringInStatus(pieces[idx]));

                    //Storing Out
                    rowArray = rowArray.concat(getStoringOutStatus(pieces[idx]));

                    //Shipping
                    rowArray = rowArray.concat(getShippingStatus(pieces[idx]));

                    //Delivery
                    rowArray = rowArray.concat(getDeliveryStatus(pieces[idx]));

                    //Return
                    rowArray = rowArray.concat(getReturnStatus(pieces[idx]));

                    rowArray.push(
                        `<button class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">
                                <i class="ti-more"></i>
                            </button>
                            <div class="tbl_options_div hidden">
                                <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm" title="Print Item Barcode" onclick="print_barcode('${pieces[idx].barcode}')">
                                    <i class="fa fa-barcode"></i>
                                </button>
                                <a href=" {{route('pieces.edit','' )}}/${pieces[idx].id}" title="Edit Piece Data">
                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                </a>
                                <form class="inline-block frm_del_vtype" method="post" action="{{route('pieces.delete','' )}}/${pieces[idx].id} ">
                                    @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit" title="Delete Piece">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>
                    <button type="button" class="btn btn-warning btn-icon-anim btn-square btn-xsm" title="Piece Details" onclick="showPieceDetails(
                    '${pieces[idx].barcode}',
                                '${pieces[idx].mark.profile_name.name}',
                                '${pieces[idx].mark.profile_size.name}',
                                '${pieces[idx].mark.length.value}',
                                '${pieces[idx].mark.area}',
                                '${pieces[idx].mark.weight}'
                                )">
                                    <i class="fa fa-info-circle"></i>
                                </button>
                                <button data-piece_id="${pieces[idx].id}" type="button" class="btn btn-default btn-icon-anim btn-square btn-xsm get_logs_btn"
                                title="Piece History">
                                    <i class="fa fa-history"></i>
                                </button>
                            </div>`
                    );
                    table.row.add(rowArray);
                }
            }
            table.draw();
            table.page(pageNum);
            table.draw('page');
        }

        function showPieceDetails(barcode,profName,profSize,length,area,weight) {
            $('table#piece_details_table tbody tr:eq(0) td').html(barcode);
            $('table#piece_details_table tbody tr:eq(1) td').html(profName);
            $('table#piece_details_table tbody tr:eq(2) td').html(profSize);
            $('table#piece_details_table tbody tr:eq(3) td').html(length);
            $('table#piece_details_table tbody tr:eq(4) td').html(area);
            $('table#piece_details_table tbody tr:eq(5) td').html(weight);
            $('button.btn_options_popover').popover('hide');
            $('div#piece_details_modal').modal();
        }
    </script>

    @include('production::pieces.jscript')
@endsection
