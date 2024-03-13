@extends('layouts.main')

@section('pageContent')
    @if(!$delivery->saved_at)
        <!-- /Form Row -->
       <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default card-view border-panel">
                    <div class="refresh-container">
                        <div class="la-anim-1"></div>
                    </div>
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Packing Deliveried</h6>
                        </div>
                        <div class="pull-right">
                            <a class="pull-left inline-block mr-15" data-toggle="collapse"
                               href="#collapse_1" aria-expanded="true">
                                <i class="zmdi zmdi-chevron-down"></i>
                                <i class="zmdi zmdi-chevron-up"></i>
                            </a>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div id="collapse_1" class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="form-wrap">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('Barcode  :')}}</label>
                                            <input id="packing_barcode" name="packing_barcode" type="text" class="form-control input-sm border-light" tabindex="1" autofocus />
                                            <input type="hidden"  id="delivery_id" name="delivery_id" value="{{$delivery->id}}">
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
{{--                                <form action="{{route('deliveries.addPackingDelivery',$delivery->id)}}"--}}
{{--                                      method="post" id="frmGetDvPieces">--}}
{{--                                    @csrf--}}
{{--                                    <div class="row">--}}
{{--                                        <div class="form-group col-md-4">--}}
{{--                                            <label class="control-label mb-10 text-left">Choose--}}
{{--                                                Packing</label>--}}
{{--                                            <select class="optional" required name="packing_id"--}}
{{--                                                    id="packing_id">--}}
{{--                                                <option value=""></option>--}}
{{--                                                @foreach ($packing as $pack)--}}
{{--                                                    <option--}}
{{--                                                        value="{{$pack->id}}">{{$pack->packing_barcode}}</option>--}}
{{--                                                @endforeach--}}
{{--                                            </select>--}}
{{--                                        </div>--}}
{{--                                        <div class="form-group col-md-2">--}}
{{--                                            <button type="submit"--}}
{{--                                                    class="btn btn-primary btn-icon-anim mt-30"> Add--}}
{{--                                            </button>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </form>--}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Form Row -->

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
    <div id="collapse_1" class="panel-wrapper collapse in">
        <div class="panel-body">
            <div class="pills-struct " id="Tab">
                <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                    <li role="presentation"><a
                            aria-expanded="true" data-toggle="tab" role="tab"
                            href="#tab_pieces"> Pieces </a></li>
                    <li role="presentation"><a
                            data-toggle="tab" role="tab"
                            href="#tab_accessory"
                            aria-expanded="false"> Accessory </a></li>
                    <li role="presentation"><a
                            data-toggle="tab" role="tab"
                            href="#tab_sandwich_panel"
                            aria-expanded="false"> Sandwich Panel </a></li>
                </ul>
                <div class="tab-content">
                    <div id="tab_pieces" class="tab-pane fade"
                         role="tabpanel">
                        <div class="form-wrap">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="panel panel-default border-panel card-view">
                                        <div class="panel-heading">
                                            <div class="pull-left">
                                                <h6 class="panel-title txt-dark" style="direction: ltr !important;">
                                                    Delivery Content Pieces :
                                                    <span
                                                        class="text-danger bolder">{{$delivery->delivery_note_number}}</span>,
                                                    for Job
                                                    : <span
                                                        class="text-danger bolder">{{$delivery->job->contract->Name}}</span>
                                                </h6>
                                            </div>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="panel-wrapper collapse in">
                                            <div class="panel-body">
                                                <div class="table-wrap">
                                                    <div class="table-responsive">
                                                        <table id="delivery_pieces_table" class="table table-condensed table-hover table-bordered display txt-center print_table">
                                                            <thead class="bg-primary txt-light">
                                                            <tr>
                                                                <th>#</th>
                                                                <th>Mark Name</th>
                                                                <th>Piece Quantity</th>
                                                                <th>From Packing</th>
                                                                <th>Total Weight</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach($deliveryPieces as $piece)
                                                                <tr>
                                                                    <td>{{$loop->iteration}}</td>
                                                                    <td> {{$piece->mark->name}}</td>
                                                                    <td> {{$piece->total}}</td>
                                                                    <td>
                                                                        @php
                                                                            $uniqueBarcodes = array_unique(explode(',', $piece->packing_barcodes));
                                                                        @endphp
                                                                        {{ implode(' , ', $uniqueBarcodes) }}
                                                                    </td>
                                                                    <td> {{($piece->total)*($piece->mark->weight)}}</td>
                                                                </tr>
                                                            @endforeach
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
                    <div id="tab_accessory" class="tab-pane fade "
                         role="tabpanel">
                        <div class="form-wrap">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="panel panel-default border-panel card-view">
                                        <div class="panel-heading">
                                            <div class="pull-left">
                                                <h6 class="panel-title txt-dark" style="direction: ltr !important;">
                                                    Delivery Content Accessory:
                                                    <span
                                                        class="text-danger bolder">{{$delivery->delivery_note_number}}</span>,
                                                    for Job
                                                    : <span
                                                        class="text-danger bolder">{{$delivery->job->contract->Name}}</span>
                                                </h6>
                                            </div>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="panel-wrapper collapse in">
                                            <div class="panel-body">
                                                <div class="table-wrap">
                                                    <div class="table-responsive">
                                                        <table id="accessory_table"
                                                               class="table table-condensed table-hover table-bordered display txt-center print_table">
                                                            <thead class="bg-primary txt-light">
                                                            <tr>
                                                                <th>#</th>
                                                                <th>Accessory Name</th>
                                                                <th>Accessory Type</th>
                                                                <th>Count Of Product</th>
                                                                <th>Weight</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            {{--@php
                                                                $iteration = 1;
                                                                $metalItemsGrouped = collect();
                                                                $nonMetalItemsGrouped = collect();

                                                                foreach ($accessories as $packing) {
                                                                    if (isset($packing->metalItems)) {
                                                                        $metalItemsGrouped = $metalItemsGrouped->concat($packing->metalItems);
                                                                    }
                                                                    if (isset($packing->nonMetalItems)) {
                                                                        $nonMetalItemsGrouped = $nonMetalItemsGrouped->concat($packing->nonMetalItems);
                                                                    }
                                                                }

                                                                $metalItemsGrouped = $metalItemsGrouped->groupBy('pro_id');
                                                                $nonMetalItemsGrouped = $nonMetalItemsGrouped->groupBy('pro_id');
                                                            @endphp

                                                            @foreach ($metalItemsGrouped as $proId => $metalItems)
                                                                <tr>
                                                                    <td>{{ $iteration }}</td>
                                                                    <td>{{ $metalItems[0]->product->description }}</td>
                                                                    <td>Metal</td>
                                                                    <td>{{ $metalItems->sum('count_of_pro') }}</td>
                                                                </tr>
                                                                @php
                                                                    $iteration++;
                                                                @endphp
                                                            @endforeach

                                                            @foreach ($nonMetalItemsGrouped as $proId => $nonMetalItems)
                                                                <tr>
                                                                    <td>{{ $iteration }}</td>
                                                                    <td>{{ $nonMetalItems[0]->product->description }}</td>
                                                                    <td>Non Metal</td>
                                                                    <td>{{ $nonMetalItems->sum('count_of_pro') }}</td>
                                                                </tr>
                                                                @php
                                                                    $iteration++;
                                                                @endphp
                                                            @endforeach--}}

                                                            @foreach ($groupedMetalAndNonMetalItems as $item)
                                                                <tr>
                                                                    <td>{{$loop->iteration}}</td>
                                                                    <td>{{ $item['item_description'] }}</td>
                                                                    <td>{{$item['type']}}</td>
                                                                    <td>{{$item['total_count_of_pro']}}</td>
                                                                    <td>{{$item['item_weight']}}</td>
                                                                </tr>
                                                            @endforeach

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
                    <div id="tab_sandwich_panel" class="tab-pane fade"
                         role="tabpanel">
                        <div class="form-wrap">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="panel panel-default border-panel card-view">
                                        <div class="panel-heading">
                                            <div class="pull-left">
                                                <h6 class="panel-title txt-dark" style="direction: ltr !important;">
                                                    Delivery Content Sandwich Panel:
                                                    <span
                                                        class="text-danger bolder">{{$delivery->delivery_note_number}}</span>,
                                                    for Job
                                                    : <span
                                                        class="text-danger bolder">{{$delivery->job->contract->Name}}</span>
                                                </h6>
                                            </div>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="panel-wrapper collapse in">
                                            <div class="panel-body">
                                                <div class="table-wrap">
                                                    <div class="table-responsive">
                                                        <table id="datable_3"
                                                               class="table table-condensed table-hover table-bordered display txt-center print_table">
                                                            <thead class="bg-primary txt-light">
                                                            <tr>
                                                                <th>#</th>
                                                                <th>Description</th>
                                                                <th>Issue Quantity</th>
                                                                <th>Weight</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            @foreach ($groupedSandwichPanels as $sandwichPanel)
                                                                <tr>
                                                                    <td>{{$loop->iteration}}</td>
                                                                    <td>{{ $sandwichPanel['item_description'] }}</td>
                                                                    <td>{{$sandwichPanel['total_count_of_pro']}}</td>
                                                                    <td>{{$sandwichPanel['item_weight']}}</td>
                                                                </tr>
                                                            @endforeach

{{--                                                            @foreach ($accessories as $packing)--}}
{{--                                                                @if (isset($packing->sandwichPanels))--}}
{{--                                                                    @foreach ($packing->sandwichPanels as $sand)--}}
{{--                                                                        <tr>--}}
{{--                                                                            <td>{{$loop->iteration}}</td>--}}
{{--                                                                            <td>{{$sand->product->title_ar}}</td>--}}
{{--                                                                            <td>{{$sand->count_of_pro}}</td>--}}
{{--                                                                        </tr>--}}
{{--                                                                    @endforeach--}}
{{--                                                                @endif--}}
{{--                                                            @endforeach--}}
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
                </div>
            </div>
        </div>
    </div>



        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark" style="direction: ltr !important;">Pieces of delivery :
                                <span class="text-danger bolder">{{$delivery->delivery_note_number}}</span>, for Job
                                : <span class="text-danger bolder">{{$delivery->job->contract->Name}}</span></h6>
                        </div>
{{--                        <div class="text-{{ App::getLocale() == 'ar' ? 'left' : 'right' }}">--}}
{{--                            <button type="button" class="btn btn-primary btn-icon-anim" data-toggle="modal" data-target="#packingModal">--}}
{{--                                <span>{{ __('Add Packing') }}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>--}}
{{--                            </button>--}}
{{--                        </div>--}}

                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="datable_5"
                                           class="table table-condensed table-hover table-bordered display txt-center delivery_packing_table">
                                        <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Packing Barcode</th>
                                            <th>Delivery QC Check</th>
                                            <th style="width: 10%">{{__('production::production.Options')}}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($delivery->packing as $packing)
                                            <tr>
                                                <td>{{$loop->iteration}}</td>
                                                <td> {{$packing->packing_barcode}}</td>
                                                <td>
                                                    @if($packing->delivery_qc_status_id == 1)
                                                        <span class="label label-success">
                                                        <i class="fa fa-check-circle fa-1x text-primary" disabled></i> Packing Accept By QC </span>
                                                         @elseif ($packing->delivery_qc_status_id == 2)
                                                        <span class="label label-danger">
                                                        <i class="fa fa-times-circle fa-1x text-primary" disabled ></i> Packing Rejected By QC
                                                        </span>
                                                        @elseif ($packing->delivery_qc_status_id == 3)
                                                        <span class="label label-info">
                                                          <i class="fa fa-pause text-primary"></i> Packing On Hold By QC
                                                        </span>
                                                        @elseif ($packing->delivery_qc_status_id == 4)
                                                        <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                                                            <i class="fa fa-repeat"></i>
                                                        </button>
                                                    @else
                                                        <span class="label label-primary">Waiting QC Action</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{route('deliveries.packingItems' , ['delivery' =>$delivery->id , 'packing'=>$packing->id ])}}">
                                                        <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-folder-open"></i>
                                                        </button>
                                                    </a>
                                                    @if(!$delivery->saved_at)
                                                        <form class="inline-block frm_del_vtype" method="post"
                                                              action="{{route('deliveries.deletePacking',['delivery'=>$delivery->id,'packing'=>$packing->id]) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button"
                                                                    class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            @if(!$delivery->saved_at )
                                <form action="{{route('deliveries.saveDelivery',$delivery->id)}}" method="post"
                                      id="frmGetDvPieces">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-3"></div>
                                        <div class="form-group col-md-5 mt-25">
                                                <textarea name="notes" id="delivery_notes" class="form-control"
                                                          placeholder="Notes...">{{old('notes')??$delivery->notes}}</textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-5"></div>
                                        <div class="col-md-2">
                                            <button type="submit"
                                                    class="btn btn-primary btn-icon-anim">{{__('production::production.Save Deliveries')}}</button>
                                        </div>
                                    </div>
                                </form>
                            @else
                                <div class="row">
                                    <div class="col-md-3"></div>
                                    <div class="form-group col-md-5 mt-25">
                                            <textarea name="notes" id="delivery_notes" class="form-control" readonly>{{$delivery->notes}}</textarea>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /DataTable Row -->


@endsection


@section('addCustomScripts')
    <script>
        $(document).ready(function () {

            $('table.print_table').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'print',
                        title: '<h3 class="panel-title txt-dark" style="direction: ltr !important;">' +
                            '<span class="text-danger bolder">  Job: {{$delivery->job->contract->Name}} @if ($total_delivery_pieces_weight) -- Total Pieces Weight: {{$total_delivery_pieces_weight}}@endif</span></h3>',
                        customize: function (win) {
                            $(win.document.body).find('h3').css('text-align', 'center');
                        }
                    }
                ]
            });

            $('button.frm_del_vtype_submit').click(function () {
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

            $('body').on('click' , 'button#showPackingDetailes',function(){
                let packing_id    = $(this).data('packing_id');
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: packing_id,
                    },

                    beforeSend: function() {
                        $('table#packing_item tbody').empty();
                        $('table#packing_item').DataTable().clear().destroy();
                    },
                    success: function(res) {
                        $.each(res, function(i, item) {
                            var $tr = $('<tr>').append(
                                $('<td>').text(i+1),
                                $('<td>').text(item.barcode ),
                                $('<td>').text(item.mark.name ),
                            ).appendTo('#packingItems');
                        });
                        $('table#packing_item').DataTable();
                        $('div#showPackingDetailes_modal').modal();
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                });
            });

            $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
                var targetTab = $(e.target).attr('href');
                localStorage.setItem('activeTab', targetTab);
            });
            var activeTab = localStorage.getItem('activeTab');
            if (activeTab) {
                console.log(activeTab)
                $('a[href="' + activeTab + '"]').tab('show');
                $('div.tab-pane').removeClass('active').removeClass('in');
                $('div.tab-pane'+activeTab).addClass('active').addClass('in');
            }
        });

    </script>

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
                $('button#btn_barcode_submit').click(function(event) {
                    event.preventDefault();
                    var packing_barcode = $('input#packing_barcode').val();
                    var delivery_id = $('input#delivery_id').val();

                    if (packing_barcode.length < 1) {
                        showError("Error", 'Kindly provide a valid barcode');
                        return false;
                    }

                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{ route('deliveries.addPackingDelivery',$delivery->id)}}",
                        dataType: 'json',
                        type: 'POST',
                        data: {
                            packing_barcode: packing_barcode
                        },
                        // beforeSend: function() {
                        //     blockElement($('body'));
                        //     $('table#piece_table').slideUp('slow').addClass('hide');
                        // },
                        success: function(data) {
                            showSuccess('Success', data.message);
                            location.reload();
                        },

                        error: function(data) {
                            if (data.responseJSON && data.responseJSON.errors) {
                                let errMsg = '';
                                for (let key in data.responseJSON.errors) {
                                    errMsg = data.responseJSON.errors[key][0];
                                    break;
                                }
                                showError('Error', errMsg);
                            } else {
                                showError('Error', 'An unexpected error occurred');
                            }
                        },
                        complete: function() {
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
                var tableBody = $('table#delivery_pieces_table tbody');
                // tableBody.empty(); // Clear existing table rows
                //
                // pieces.forEach(function(piece, index) {
                //     var row = $('<tr>');
                //     row.append($('<td>').text(index + 1));
                //     row.append($('<td>').text(piece.barcode));
                //     row.append($('<td>').text(piece.name));
                //     row.append($('<td>').text(piece.profile_name));
                //     row.append($('<td>').text(piece.profile_size));
                //     row.append($('<td>').text(piece.area));
                //     row.append($('<td>').text(piece.weight));
                //
                //     tableBody.append(row);
                // });

                $('table#piece_table').removeClass('hide').slideDown('slow');
            }
        </script>

@endsection

