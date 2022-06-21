@extends('layouts.main')

@section('addStyles')
    <style>
        th.bg-primary{
            width:200px;
        }
        .btn.btn-icon i, .wizard > .actions a.btn-icon i, .dt-buttons .btn-icon.dt-button i, .tablesaw-sortable th.tablesaw-sortable-head button.btn-icon i, .sweet-alert button.btn-icon i, .owl-theme .owl-nav .btn-icon[class*="owl-"] i, button.btn-icon.fc-agendaDay-button.fc-state-default.fc-corner-right i, button.btn-icon.fc-month-button.fc-state-default.fc-corner-left i, button.btn-icon.fc-agendaWeek-button i, .btn-icon.fc-prev-button i, .btn-icon.fc-next-button i, .btn-icon.fc-today-button i {
            padding: 0px !important;
        }
        table#piece_table th,table#piece_table td,span.lbl_status{
            font-weight: bold;
            font-size: medium;
            direction: ltr;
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
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('Barcode  :')}}</label>
                                            <input id="piece_barcode" name="piece_barcode" type="text" class="form-control input-sm border-light" tabindex="1" autofocus />
                                        </div>
                                        <div class="form-group col-md-2">
                                            <div class="form-actions">
                                                <div class="form-group mt-30 mr-30">
                                                    <button id="btn_barcode_submit" class="btn btn-primary btn-icon btn-icon-anim btn-small">
                                                        <span></span><i class="fa fa-search"></i>
                                                    </button>
                                                    <button id="btn_barcode_capture" class="btn btn-primary btn-icon btn-icon-anim btn-small">
                                                        <span></span><i class="fa fa-camera"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-12">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="piece_table" class="table table-condensed table-hover table-bordered display txt-center hide" style="width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th colspan="2" class="bg-primary txt-light">{{__('Piece Details')}}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Job Number')}}</th>
                                                        <td id="td_job_number"></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Zone')}}</th>
                                                        <td id="td_zone_name"></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Building')}}</th>
                                                        <td id="td_building_name"></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Rev.')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Code')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Mark')}}</th>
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
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Status')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Fit-Up')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Fit-Up QC')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Weld.')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Weld. QC')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Galv. Sent')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Galv. Sent QC')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Galv. Receive')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Galv. Receive QC')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Paint')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Paint QC')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Shipping Received')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Delivery')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Delivery QC')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Return')}}</th>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <th class="bg-primary txt-light">{{__('Return QC')}}</th>
                                                        <td></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /DataTable Row -->

        <!-- Piece Cam Barcode Scan Modal -->
        <div id="piece_barcode_reader_modal" class="modal fade bs-example-modal-sm"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        <h5 class="modal-title">Scan Barcode</h5>
                    </div>
                    <div class="modal-body">
                        <div style="width: 570px" id="barcode_reader"></div>
                    </div>
                    <hr class="light-grey-hr" />
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        @include('production::pieces.qcInspectionModal')
    @endif
@endsection

@section('addCustomScripts')
    <script src="{{asset('dist/js/html5-qrcode.min.js')}}"></script>
    <script src="{{asset('vendors/bower_components/onScan/onscan.min.js')}}"></script>
    <script>
        $(document).ready(function () {
            let badgeColors = [
                'label-success',
                'label-warning',
                'label-primary',
                'label-danger',
                'label-default',
                'label-info'
            ];

            onScan.attachTo(document, {
                suffixKeyCodes: [13], // enter-key expected at the end of a scan
                // ignoreIfFocusOn:'textarea',
                reactToPaste: true, // Compatibility to built-in scanners in paste-mode (as opposed to keyboard-mode)
                onScan: function(sCode)
                {
                    $('input#piece_barcode').val(sCode).trigger('change');
                }
            });

            $('button#btn_barcode_submit').click(function (){
                $('input#piece_barcode').trigger('change');
            });

            $('button#btn_barcode_capture').click(function (){
                let html5QrCode = null;
                const qrCodeSuccessCallback = (decodedText, decodedResult) => {
                    $('div#piece_barcode_reader_modal').modal('hide');
                    $('input#piece_barcode').val(decodedText).trigger('change');
                };
                const config = { fps: 10, qrbox: { width: 250, height: 250 } };
                $('div#piece_barcode_reader_modal').modal({});
                $('div#piece_barcode_reader_modal').on('hidden.bs.modal',function(e){
                    if(html5QrCode && html5QrCode.isScanning){
                        html5QrCode.stop().then((ignore) => {
                            // QR Code scanning is stopped.
                            console.log('Stopped Scanning');
                        }).catch((err) => {
                            showError('Error','Failed to stop scanning process')
                        });
                    }
                    html5QrCode = null;
                    $('div#barcode_reader').empty();
                });
                $('div#piece_barcode_reader_modal').on('shown.bs.modal',function(e){
                    html5QrCode = new Html5Qrcode("barcode_reader");
                    // If you want to prefer front camera
                    html5QrCode.start({ facingMode: "user" }, config, qrCodeSuccessCallback).catch((err) => {
                        showError('Error','Failed to start scan')
                    });
                    // Select back camera or fail with `OverconstrainedError`.
                    // html5QrCode.start({ facingMode: { exact: "environment"} }, config, qrCodeSuccessCallback);
                });
                /*
                // If you want to prefer front camera
                html5QrCode.start({ facingMode: "user" }, config, qrCodeSuccessCallback);

                // If you want to prefer back camera
                html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback);

                // Select front camera or fail with `OverconstrainedError`.
                html5QrCode.start({ facingMode: { exact: "user"} }, config, qrCodeSuccessCallback);*/
            });

            $('input#piece_barcode').change(function() {
                var piece_barcode = $(this).val();
                if(piece_barcode.length < 1){
                    showError("Error",'Kindly provide a valid barcode');
                    return false;
                }
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('pieces.get')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        piece_barcode
                    },
                    beforeSend: function() {
                        $('table#piece_table').slideUp('slow').addClass('hide');
                        blockElement($('body'));
                    },
                    success: function(data) {
                        console.log(data);
                        $('table#piece_table tbody tr:eq(0) td').html(data.pieces[0].mark.building.zone.job.contract.Name);
                        $('table#piece_table tbody tr:eq(1) td').html(data.pieces[0].mark.building.zone.name);
                        $('table#piece_table tbody tr:eq(2) td').html(data.pieces[0].mark.building.name);
                        $('table#piece_table tbody tr:eq(3) td').html(data.pieces[0].revision);
                        $('table#piece_table tbody tr:eq(4) td').html(data.pieces[0].barcode);
                        $('table#piece_table tbody tr:eq(5) td').html(data.pieces[0].mark.name);
                        $('table#piece_table tbody tr:eq(6) td').html(data.pieces[0].mark.profile_name.name);
                        $('table#piece_table tbody tr:eq(7) td').html(data.pieces[0].mark.profile_size.name);
                        $('table#piece_table tbody tr:eq(8) td').html(data.pieces[0].mark.length);
                        $('table#piece_table tbody tr:eq(9) td').html(data.pieces[0].mark.area);
                        $('table#piece_table tbody tr:eq(10) td').html(data.pieces[0].mark.weight);
                        $('table#piece_table tbody tr:eq(11) td').html(`<span class="lbl_status label ${badgeColors[data.pieces[0].status.id%6]}">${data.pieces[0].status.name}</span>`);

                        //fitup check
                        let fitupArray = getFetupStatus(data.pieces[0]);
                        $('table#piece_table tbody tr:eq(12) td').html(fitupArray[0]);
                        $('table#piece_table tbody tr:eq(13) td').html(fitupArray[1]);

                        //Welding check
                        let weldingArray = getWeldingStatus(data.pieces[0]);
                        $('table#piece_table tbody tr:eq(14) td').html(weldingArray[0]);
                        $('table#piece_table tbody tr:eq(15) td').html(weldingArray[1]);

                        //Galvanization
                        let galvArray = getGalvanizationStatus(data.pieces[0]);
                        $('table#piece_table tbody tr:eq(16) td').html(galvArray[0]);
                        $('table#piece_table tbody tr:eq(17) td').html(galvArray[1]);
                        $('table#piece_table tbody tr:eq(18) td').html(galvArray[2]);
                        $('table#piece_table tbody tr:eq(19) td').html(galvArray[3]);

                        //Painting
                        let paintArray = getPaintingStatus(data.pieces[0]);
                        $('table#piece_table tbody tr:eq(20) td').html(paintArray[0]);
                        $('table#piece_table tbody tr:eq(21) td').html(paintArray[1]);

                        //Shipping
                        let shippingArray = getShippingStatus(data.pieces[0]);
                        $('table#piece_table tbody tr:eq(22) td').html(shippingArray[0]);

                        //Delivery
                        let deliveryArray = getDeliveryStatus(data.pieces[0]);
                        $('table#piece_table tbody tr:eq(23) td').html(deliveryArray[0]);
                        $('table#piece_table tbody tr:eq(24) td').html(deliveryArray[1]);

                        //Return
                        let returnArray = getReturnStatus(data.pieces[0]);
                        $('table#piece_table tbody tr:eq(25) td').html(returnArray[0]);
                        $('table#piece_table tbody tr:eq(26) td').html(returnArray[1]);

                        $('table#piece_table').removeClass('hide').slideDown('slow');
                        // reloadPiecesTable(pieces_table, data.building, data.pieces, data.status);
                    },
                    error: function(data) {
                        if(typeof(data.responseJSON.errors)!=="undefined"){
                            let errMSg = "";
                            for(idx in data.responseJSON.errors){
                                errMSg+=data.responseJSON.errors[idx][0]+'<br />';
                            }
                            showError('error',errMSg);
                        }else{
                            showError('error','Unexpected error occurred');
                        }
                    },
                    complete:function(){
                        $('body').unblock();
                    }
                });
            });


            @include('production::pieces.jscript')
        });
    </script>
@endsection
