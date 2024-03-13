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
                            <h6 class="panel-title txt-dark">Packing</h6>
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
                                            <input id="packing_barcode" name="packing_barcode" type="text" class="form-control input-sm border-light" tabindex="1" autofocus />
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
                                                    <thead class="bg-primary txt-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>{{__('production::production.Code')}}</th>
                                                        <th>{{__('production::production.Mark Name')}}</th>
                                                        <th>{{__('production::production.Profile')}}</th>
                                                        <th>{{__('production::production.Size')}}</th>
                                                        <th>{{__('production::production.Area')}}</th>
                                                        <th>{{__('production::production.Weight')}}</th>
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
            </div>
        </div>
        <!-- /DataTable Row -->

        <!-- Piece Cam Barcode Scan Modal -->
        <div id="packing_barcode_reader_modal" class="modal fade bs-example-modal-sm"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        <h5 class="modal-title">Scan Barcode</h5>
                    </div>
                    <div class="modal-body">
                        <div id="barcode_reader"></div>
                    </div>
                    <hr class="light-grey-hr" />
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

    @endif
@endsection

@section('addCustomScripts')
    <script src="{{asset('dist/js/html5-qrcode.min.js')}}"></script>
    <script src="{{asset('dist/js/qrcode.min.js')}}"></script>
    <script src="{{asset('vendors/bower_components/onScan/onscan.min.js')}}"></script>
    <script>
        let badgeColors = [
            'label-default',
            'label-primary',
            'label-warning',
            'label-danger',
            'label-success',
            'label-info',
            'label-primary'
        ];
        $(document).ready(function () {
            html5QrCode = new Html5Qrcode("barcode_reader");
            if (!html5QrCode) {
                console.error("Failed to initialize Html5Qrcode.");
                return;
            }
            onScan.attachTo(document, {
                reactToPaste:true,
                // ignoreIfFocusOn: 'input#packing_barcode',
                onScan: function(sCode)
                {
                    $('input#packing_barcode').val(sCode).trigger('change');
                },
                onScanError:function (data){
                    console.log(data)
                },
                keyCodeMapper: function(oEvent) {
                    // Look for special keycodes or other event properties specific to
                    // your scanner
                    if (oEvent.which == 189) {
                        return '-';
                    }
                    // Fall back to the default decoder in all other cases
                    return onScan.decodeKeyEvent(oEvent);
                }
            });
            $('button#btn_barcode_submit').click(function (){
                var packing_barcode = $('input#packing_barcode').val();
                if(packing_barcode.length < 1){
                    showError("Error",'Kindly provide a valid barcode');
                    return false;
                }
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('deliveries.packingDetailsScan')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        packing_barcode: packing_barcode
                    },
                    beforeSend: function() {
                        blockElement($('body'));
                        $('table#piece_table').slideUp('slow').addClass('hide');
                    },
                    success: function(data) {
                        reloadPiecetable(data.pieces);
                    },
                    error: function(data) {
                        if(typeof(data.responseJSON.errors)!=="undefined"){
                            let errMSg = "";
                            for(idx in data.responseJSON.errors){
                                errMSg+=data.responseJSON.errors[idx][0];
                                break;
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

            $('button#btn_barcode_capture').click(function (){
                $('div#packing_barcode_reader_modal').modal({});
            });

            const qrCodeSuccessCallback = (decodedText, decodedResult) => {
                $('div#packing_barcode_reader_modal').modal('hide');
                $('input#packing_barcode').val(decodedText).trigger('change');
                html5QrCode.clear();
            };
            const config = { fps: 195, qrbox: 195 };

            $('div#packing_barcode_reader_modal').on('hidden.bs.modal',function(e){
                if(html5QrCode && html5QrCode.isScanning){
                    html5QrCode.stop().then((ignore) => {
                        // QR Code scanning is stopped.
                        console.log('Stopped Scanning');
                    }).catch((err) => {
                        showError('Error','Failed to stop scanning process')
                    });
                }

                html5QrCode.clear();
            });

            $('div#packing_barcode_reader_modal').on('shown.bs.modal',function(e){
                html5QrCode.clear();
                if(html5QrCode && !html5QrCode.isScanning){
                    html5QrCode.start({ facingMode: "environment" }, config, qrCodeSuccessCallback).catch((err) => {
                        showError('Error','Failed to start scan')
                    });
                }
            });

            $('input#packing_barcode').change(function() {
                var packing_barcode = $(this).val();
                if(packing_barcode.length>0){
                    $('button#btn_barcode_submit').trigger('click')
                }
            });
        });
        function reloadPiecetable(pieces) {
            var tableBody = $('table#piece_table tbody');
            tableBody.empty(); // Clear existing table rows

            pieces.forEach(function(piece, index) {
                var row = $('<tr>');
                row.append($('<td>').text(index + 1));
                row.append($('<td>').text(piece.barcode));
                row.append($('<td>').text(piece.name));
                row.append($('<td>').text(piece.profile_name));
                row.append($('<td>').text(piece.profile_size));
                row.append($('<td>').text(piece.area));
                row.append($('<td>').text(piece.weight));

                tableBody.append(row);
            });

            $('table#piece_table').removeClass('hide').slideDown('slow');
        }
    </script>
@endsection
