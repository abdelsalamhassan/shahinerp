@extends('layouts.main')

@section('pageContent')
            <!-- //DataTable Pieces Row-->
            <div class="row">
                <div class="col-sm-12">
                    <div class="panel panel-default border-panel card-view">
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark" style="direction: ltr !important;">Pieces of packing :
{{--                                    <span class="text-danger bolder">{{$packing->packing_note_number}}</span>, for Job--}}
                                    <span class="text-danger bolder">{{$packing->packing_barcode}}</span>, for Job
                                    : <span class="text-danger bolder">{{$packing->job->contract->Name}}</span></h6>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body">
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table id="datable_1"
                                               class="table table-condensed table-hover table-bordered display txt-center">
                                            <thead class="bg-primary txt-light">
                                            <tr>
                                                <th>#</th>
                                                <th>{{__('production::production.Code')}}</th>
                                                <th>{{__('production::production.Mark Name')}}</th>
                                                <th>{{__('production::production.Profile')}}</th>
                                                <th>{{__('production::production.Size')}}</th>
                                                <th>{{__('production::production.Length')}}</th>
                                                <th>{{__('production::production.Area')}}</th>
                                                <th>{{__('production::production.Weight')}}</th>
                                                <th>{{__('production::production.Qc Action')}}</th>
                                                <th style="width: 10%">{{__('production::production.Options')}}</th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            @foreach($packing->pieces as $item)
                                                <tr>
                                                    <td>{{$loop->iteration}}</td>
                                                    <td>{{$item->barcode}}</td>
                                                    <td>{{$item->mark->name}}</td>
                                                    <td>{{$item->mark->profileName->name}}</td>
                                                    <td>{{$item->mark->profileSize->name}}</td>
                                                    <td>{{$item->mark->length}}</td>
                                                    <td>{{$item->mark->area}}</td>
                                                    <td>{{$item->mark->weight}}</td>
                                                    <td>
                                                        @if ($item->packing_qc_status_id === null )
                                                            @if($item->packing_date && $item->status_id == 6)
                                                                <button data-piece_id="{{$item->id}}"
                                                                        class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_packing_qc">
                                                                    <i class="fa fa-check"></i>
                                                                </button>
                                                            @else
                                                                <button
                                                                    class="btn btn-primary btn-icon-anim btn-square btn-xsm"
                                                                    disabled>
                                                                    <i class="fa fa-hourglass-half"></i>
                                                                </button>
                                                            @endif
                                                        @elseif ($item->packing_qc_status_id == 1)
                                                            <i class="fa fa-check-circle fa-2x text-success"
                                                               title="QC Accepted at {{$item->packing_qc_date}}, by {{$item->packingQcInspector->name}}, Notes : {{$item->packing_qc_note}}"></i>
                                                        @elseif ($item->packing_qc_status_id == 2)
                                                            <i class="fa fa-times-circle fa-2x text-danger"
                                                               title="QC Rejected at {{$item->packing_qc_date}}, by {{$item->packingQcInspector->name}}, Notes : {{$item->packing_qc_note}}"></i>
                                                        @elseif ($item->packing_qc_status_id == 3)
                                                            <button data-piece_id="{{$item->id}}"
                                                                    class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_packing_qc"
                                                                    title="QC put piece Onhold at {{$item->packing_qc_date}}, by {{$item->packingQcInspector->name}}, Notes : {{$item->packing_qc_note}}">
                                                                <i class="fa fa-pause"></i>
                                                            </button>
                                                        @elseif ($item->packing_qc_status_id == 4)
                                                            <button data-piece_id="{{$item->id}}"
                                                                    class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_packing_qc"
                                                                    title="QC returned piece to packing at {{$item->packing_qc_date}}, by {{$item->packingQcInspector->name}}, Notes : {{$item->packing_qc_note}}"
                                                                {{$item->packing_date ? '' : 'disabled'}}>
                                                                <i class="fa fa-repeat"></i>
                                                            </button>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if(!$packing->saved_at)
                                                            <form class="inline-block frm_del_vtype" method="post"
                                                                  action="{{route('packingPiece.deletePiece',[$packing->id,$item->id])}}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button"
                                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @else
                                                            --
                                                        @endif
                                                    </td>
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
            <!-- /DataTable Row -->

            <!-- //DataTable Accessory Row-->
            <div class="row">
                <div class="col-sm-12">
                    <div class="panel panel-default border-panel card-view">
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark" style="direction: ltr !important;">Accessory of packing :
{{--                                    <span class="text-danger bolder">{{$packing->packing_note_number}}</span>, Job :--}}
                                    <span class="text-danger bolder">{{$packing->packing_barcode}}</span>, Job :
                                    <span class="text-danger bolder">{{$packing->job->contract->Name}}</span></h6>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body">
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table id="datable_1"
                                               class="table table-condensed table-hover table-bordered display txt-center">
                                            <thead class="bg-primary txt-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Item Description</th>
                                                <th>Item Type</th>
                                                <th>Issue Quantity</th>
                                                <th>Qc Check</th>
                                                <th style="width: 10%">Options</th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            @foreach($accesories as $accesory)
                                                <tr>
                                                    <td>{{$loop->iteration}}</td>
                                                    <td>{{$accesory->product->description}}</td>
                                                    <td>{{$accesory->pivot->item_type}}</td>
                                                    <td>{{$accesory->pivot->issue_quantity}}</td>
                                                    <td>
                                                        @if ($accesory->pivot->qc_status_id=== null )
                                                            @if($packing->packing_date)
                                                                <button data-accessory_id="{{$accesory->id}}"
                                                                        class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_accessory_qc">
                                                                    <i class="fa fa-check"></i>
                                                                </button>
                                                            @else
                                                                <button
                                                                    class="btn btn-primary btn-icon-anim btn-square btn-xsm"
                                                                    disabled>
                                                                    <i class="fa fa-hourglass-half"></i>
                                                                </button>
                                                            @endif
                                                        @elseif ($accesory->pivot->qc_status_id== 1)
                                                            <i class="fa fa-check-circle fa-2x text-success"
                                                               title="QC Accepted"></i>
                                                        @elseif ($accesory->pivot->qc_status_id== 2)
                                                            <i class="fa fa-times-circle fa-2x text-danger"
                                                               title="QC Rejected "></i>
                                                        @elseif ($accesory->pivot->qc_status_id== 3)
                                                            <button data-accessory_id="{{$accesory->id}}"
                                                                    class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_accessory_qc"
                                                                    title="QC put piece Onhold ">
                                                                <i class="fa fa-pause"></i>
                                                            </button>
                                                        @elseif ($accesory->pivot->qc_status_id == 4)
                                                            <button data-accessory_id="{{$accesory->id}}"
                                                                    class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_accessory_qc">
                                                                <i class="fa fa-repeat"></i>
                                                            </button>
                                                        @endif
                                                    </td>

                                                    <td>
                                                        @if(!$packing->saved_at)
                                                            <form class="inline-block frm_del_vtype" method="post"
                                                                  action="{{route('packingAcessory.deleteAccessory',[$packing->id,$accesory->id,$accesory->pivot->item_type])}}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button"
                                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @else
                                                            --
                                                        @endif
                                                    </td>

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
            <!-- /DataTable Row -->

            <!-- //DataTable Sandwich Panel Row-->
            <div class="row">
                <div class="col-sm-12">
                    <div class="panel panel-default border-panel card-view">
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark" style="direction: ltr !important;">Sandwich Panel  :
{{--                                    <span class="text-danger bolder">{{$packing->packing_note_number}}</span>, for Job--}}
                                    <span class="text-danger bolder">{{$packing->packing_barcode}}</span>, for Job
                                    : <span class="text-danger bolder">{{$packing->job->contract->Name}}</span></h6>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body">
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table id="datable_1"
                                               class="table table-condensed table-hover table-bordered display txt-center">
                                            <thead class="bg-primary txt-light">
                                            <tr>
                                                <th>#</th>

                                                <th style="width: 10%">{{__('production::production.Options')}}</th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            {{--                                            @foreach($packing->sandwichPanel as $item)--}}
                                            {{--                                                <tr>--}}
                                            {{--                                                    <td>{{$loop->iteration}}</td>--}}
                                            {{--                                                    <td>{{$item->barcode}}</td>--}}
                                            {{--                                                    --}}
                                            {{--                                                    <td>--}}
                                            {{--                                                        @if ($item->packing_qc_status_id === null )--}}
                                            {{--                                                            @if($item->packing_date && $item->status_id == 7)--}}
                                            {{--                                                                <button data-piece_id="{{$item->id}}"--}}
                                            {{--                                                                        class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_packing_qc">--}}
                                            {{--                                                                    <i class="fa fa-check"></i>--}}
                                            {{--                                                                </button>--}}
                                            {{--                                                            @else--}}
                                            {{--                                                                <button--}}
                                            {{--                                                                    class="btn btn-primary btn-icon-anim btn-square btn-xsm"--}}
                                            {{--                                                                    disabled>--}}
                                            {{--                                                                    <i class="fa fa-hourglass-half"></i>--}}
                                            {{--                                                                </button>--}}
                                            {{--                                                            @endif--}}
                                            {{--                                                        @elseif ($item->packing_qc_status_id == 1)--}}
                                            {{--                                                            <i class="fa fa-check-circle fa-2x text-success"--}}
                                            {{--                                                               title="QC Accepted at {{$item->packing_qc_date}}, by {{$item->packingQcInspector->name}}, Notes : {{$item->packing_qc_note}}"></i>--}}
                                            {{--                                                        @elseif ($item->packing_qc_status_id == 2)--}}
                                            {{--                                                            <i class="fa fa-times-circle fa-2x text-danger"--}}
                                            {{--                                                               title="QC Rejected at {{$item->packing_qc_date}}, by {{$item->packingQcInspector->name}}, Notes : {{$item->packing_qc_note}}"></i>--}}
                                            {{--                                                        @elseif ($item->packing_qc_status_id == 3)--}}
                                            {{--                                                            <button data-piece_id="{{$item->id}}"--}}
                                            {{--                                                                    class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_packing_qc"--}}
                                            {{--                                                                    title="QC put piece Onhold at {{$item->packing_qc_date}}, by {{$item->packingQcInspector->name}}, Notes : {{$item->packing_qc_note}}">--}}
                                            {{--                                                                <i class="fa fa-pause"></i>--}}
                                            {{--                                                            </button>--}}
                                            {{--                                                        @elseif ($item->packing_qc_status_id == 4)--}}
                                            {{--                                                            <button data-piece_id="{{$item->id}}"--}}
                                            {{--                                                                    class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_packing_qc"--}}
                                            {{--                                                                    title="QC returned piece to packing at {{$item->packing_qc_date}}, by {{$item->packingQcInspector->name}}, Notes : {{$item->packing_qc_note}}"--}}
                                            {{--                                                                {{$item->packing_date ? '' : 'disabled'}}>--}}
                                            {{--                                                                <i class="fa fa-repeat"></i>--}}
                                            {{--                                                            </button>--}}
                                            {{--                                                        @endif--}}
                                            {{--                                                    </td>--}}
                                            {{--                                                    <td>--}}
                                            {{--                                                        @if(!$packing->saved_at)--}}
                                            {{--                                                            <form class="inline-block frm_del_vtype" method="post"--}}
                                            {{--                                                                  action="{{route('packingPiece.destroy',[$packing->id,$item->id])}}">--}}
                                            {{--                                                                @csrf--}}
                                            {{--                                                                @method('DELETE')--}}
                                            {{--                                                                <button type="button"--}}
                                            {{--                                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">--}}
                                            {{--                                                                    <i class="fa fa-trash"></i>--}}
                                            {{--                                                                </button>--}}
                                            {{--                                                            </form>--}}
                                            {{--                                                        @else--}}
                                            {{--                                                            ----}}
                                            {{--                                                        @endif--}}
                                            {{--                                                    </td>--}}
                                            {{--                                                </tr>--}}
                                            {{--                                            @endforeach--}}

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

            <!-- //DataTable Save packing Row-->
            <div class="row">
                <div class="col-sm-12">
                    <div class="panel panel-default border-panel card-view">
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body">
                                @if($packing->saved_at )
                                    <div class="row">
                                        <div class="col-md-5"></div>
                                        <div class="col-md-2">
                                        @if(!$delivery->saved_at)
                                            @if ($packing->delivery_qc_status_id == null)
                                                <button data-packing_id="{{$packing->id}}"
                                                        class="btn btn-primary btn-icon-anim btn_delivery_qc"
                                                        title="Qc Check Before Packing Delivery">
                                                    Qc Check To Delivery
                                                </button>
                                            @elseif ($packing->delivery_qc_status_id == 3)
                                                <button data-packing_id="{{$packing->id}}"
                                                        class="btn btn-primary btn-icon-anim btn_delivery_qc"
                                                        title="Qc Check Put Packing On Hold Click To Take A New Action">
                                                    <i class="fa fa-pause"></i>
                                                    Qc Check To Delivery
                                                </button>
                                            @elseif ($packing->delivery_qc_status_id == 1)
                                                <span class="btn btn-success">QC Already Accepted</span>
                                            @elseif ($packing->delivery_qc_status_id == 2)
                                                <span class="btn btn-danger">QC Rejected</span>
                                            @elseif ($packing->delivery_qc_status_id == 4)
                                                <span class="btn btn-success">QC Return Packing </span>
                                            @endif
                                          @endif

                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /DataTable Row -->

            @include('production::pieces.qcInspectionModal')
@endsection
@section('addScripts')
    <script>
        $(document).ready(function (){
            $('body').on('click', 'button.btn_delivery_qc', function () {
                let actionType = '';
                let packing_id = $(this).data('packing_id');
                if ($(this).hasClass('btn_delivery_qc')) {
                    actionType = 'delivery';
                }
                $('input#inscpect_packing_id').val(packing_id);
                $('input#packing_inscpect_action').val(actionType);
                $('div#packing_qc_inspection_modal').modal();
            });

            $('button#btn_submit_packing_inspect_action').click(function () {
                let dataObj = {
                    packing_id: $('input#inscpect_packing_id').val(),
                    action: $('input#packing_inscpect_action').val(),
                    inspection: $('select#sel_packing_inspect_status').val(),
                    qc_status_notes: $('#packing_qc_status_notes').val(),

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
                        blockElement($('div#packing_qc_inspection_modal'));
                    },
                    success: function (data) {
                        if (data.success) {
                            showSuccess("Success", data.message);
                            $('input#inscpect_packing_id').val('');
                            $('input#packing_inscpect_action').val('');
                            $('#packing_qc_status_notes').val('');
                            $('select#sel_packing_inspect_status').val('1').trigger('change');
                            $('div#packing_qc_inspection_modal').modal('hide');

                            window.location.reload();
                        }
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('div#packing_qc_inspection_modal').unblock();
                    }
                });
            });
        });
    </script>
@endsection

