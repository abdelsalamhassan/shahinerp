@extends('layouts.main')

@section('pageContent')
    @if(!$delivery->saved_at)
        <div id="collapse_1" class="panel-wrapper collapse in">
            <div class="panel-body">
                <div class="pills-struct " id="Tab">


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

                                                        <form action="{{route('deliveries.addPackingDelivery',$delivery->id)}}" method="post" id="frmGetDvPieces">
                                                            @csrf
                                                            <div class="row">
                                                                <div class="form-group col-md-4">
                                                                    <label class="control-label mb-10 text-left">Choose Packing</label>
                                                                    <select class="optional" required name="packing_id" id="packing_id">
                                                                        <option value=""></option>
                                                                        @foreach ($packing as $pack)
                                                                            <option value="{{$pack->id}}">{{$pack->packing_barcode}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="form-group col-md-2">
                                                                    <button type="submit" class="btn btn-primary btn-icon-anim mt-30"> Add </button>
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

                </div>
            </div>


        </div>
        <!-- //DataTable Row-->
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark" style="direction: ltr !important;">Items of delivery :
                                <span class="text-danger bolder">{{$delivery->delivery_note_number}}</span>, Job :
                                <span class="text-danger bolder">{{$delivery->job->contract->Name}}</span></h6>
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
{{--                                        @foreach($accesories as $accesory)--}}
{{--                                            <tr>--}}
{{--                                                <td>{{$loop->iteration}}</td>--}}
{{--                                                <td>{{$accesory->product->description}}</td>--}}
{{--                                                <td>{{$accesory->pivot->item_type}}</td>--}}
{{--                                                <td>{{$accesory->pivot->issue_quantity}}</td>--}}
{{--                                                <td>--}}
{{--                                                    @if ($accesory->pivot->qc_status_id=== null )--}}
{{--                                                        @if($delivery->delivery_date)--}}
{{--                                                            <button data-accessory_id="{{$accesory->id}}"--}}
{{--                                                                    class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_accessory_qc">--}}
{{--                                                                <i class="fa fa-check"></i>--}}
{{--                                                            </button>--}}
{{--                                                        @else--}}
{{--                                                            <button--}}
{{--                                                                class="btn btn-primary btn-icon-anim btn-square btn-xsm"--}}
{{--                                                                disabled>--}}
{{--                                                                <i class="fa fa-hourglass-half"></i>--}}
{{--                                                            </button>--}}
{{--                                                        @endif--}}
{{--                                                    @elseif ($accesory->pivot->qc_status_id== 1)--}}
{{--                                                        <i class="fa fa-check-circle fa-2x text-success"--}}
{{--                                                           title="QC Accepted"></i>--}}
{{--                                                    @elseif ($accesory->pivot->qc_status_id== 2)--}}
{{--                                                        <i class="fa fa-times-circle fa-2x text-danger"--}}
{{--                                                           title="QC Rejected "></i>--}}
{{--                                                    @elseif ($accesory->pivot->qc_status_id== 3)--}}
{{--                                                        <button data-accessory_id="{{$accesory->id}}"--}}
{{--                                                                class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_accessory_qc"--}}
{{--                                                                title="QC put piece Onhold ">--}}
{{--                                                            <i class="fa fa-pause"></i>--}}
{{--                                                        </button>--}}
{{--                                                    @elseif ($accesory->pivot->qc_status_id == 4)--}}
{{--                                                        <button data-accessory_id="{{$accesory->id}}"--}}
{{--                                                                class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_accessory_qc">--}}
{{--                                                            <i class="fa fa-repeat"></i>--}}
{{--                                                        </button>--}}
{{--                                                    @endif--}}
{{--                                                </td>--}}

{{--                                                <td>--}}
{{--                                                    @if(!$delivery->saved_at)--}}
{{--                                                        <form class="inline-block frm_del_vtype" method="post"--}}
{{--                                                              action="{{route('deliveryAcessory.destroy',[$delivery->id,$accesory->id,$accesory->pivot->item_type])}}">--}}
{{--                                                            @csrf--}}
{{--                                                            @method('DELETE')--}}
{{--                                                            <button type="button"--}}
{{--                                                                    class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">--}}
{{--                                                                <i class="fa fa-trash"></i>--}}
{{--                                                            </button>--}}
{{--                                                        </form>--}}
{{--                                                    @else--}}
{{--                                                        ----}}
{{--                                                        --}}{{--  <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm" disabled>--}}
{{--                                                        --}}{{--   <i class="fa fa-trash"></i>--}}
{{--                                                        --}}{{--    </button>--}}
{{--                                                    @endif--}}
{{--                                                </td>--}}

{{--                                            </tr>--}}
{{--                                        @endforeach--}}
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

        <!-- //DataTable Row-->
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark" style="direction: ltr !important;">Pieces of delivery :
                                <span class="text-danger bolder">{{$delivery->delivery_note_number}}</span>, for Job
                                : <span class="text-danger bolder">{{$delivery->job->contract->Name}}</span></h6>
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
                                            <th>Packing Barcode</th>
{{--                                            <th>{{__('production::production.Code')}}</th>--}}
{{--                                            <th>{{__('production::production.Mark Name')}}</th>--}}
{{--                                            <th>{{__('production::production.Profile')}}</th>--}}
{{--                                            <th>{{__('production::production.Size')}}</th>--}}
{{--                                            <th>{{__('production::production.Length')}}</th>--}}
{{--                                            <th>{{__('production::production.Area')}}</th>--}}
{{--                                            <th>{{__('production::production.Weight')}}</th>--}}
{{--                                            <th>{{__('production::production.Qc Action')}}</th>--}}
                                            <th style="width: 10%">{{__('production::production.Options')}}</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                        @foreach($delivery->packing as $packing)
                                            <tr>
                                                <td>{{$loop->iteration}}</td>
                                                <td> {{$packing->packing_barcode}}</td>
{{--                                            <td>--}}
{{--                                            @foreach($packing->pieces as $item)--}}
{{--                                            <tr>--}}
{{--                                                <td>{{$loop->iteration}}</td>--}}
{{--                                                <td>{{$item->barcode}}</td>--}}
{{--                                                <td>{{$item->mark->name}}</td>--}}
{{--                                                <td>{{$item->mark->profileName->name}}</td>--}}
{{--                                                <td>{{$item->mark->profileSize->name}}</td>--}}
{{--                                                <td>{{$item->mark->length}}</td>--}}
{{--                                                <td>{{$item->mark->area}}</td>--}}
{{--                                                <td>{{$item->mark->weight}}</td>--}}
{{--                                                <td>--}}
{{--                                                    @if ($item->delivery_qc_status_id === null )--}}
{{--                                                        @if($item->delivery_date && $item->status_id == 8)--}}
{{--                                                            <button data-piece_id="{{$item->id}}"--}}
{{--                                                                    class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_delivery_qc">--}}
{{--                                                                <i class="fa fa-check"></i>--}}
{{--                                                            </button>--}}
{{--                                                        @else--}}
{{--                                                            <button--}}
{{--                                                                class="btn btn-primary btn-icon-anim btn-square btn-xsm"--}}
{{--                                                                disabled>--}}
{{--                                                                <i class="fa fa-hourglass-half"></i>--}}
{{--                                                            </button>--}}
{{--                                                        @endif--}}
{{--                                                    @elseif ($item->delivery_qc_status_id == 1)--}}
{{--                                                        <i class="fa fa-check-circle fa-2x text-success"--}}
{{--                                                           title="QC Accepted at {{$item->delivery_qc_date}}, by {{$item->deliveryQcInspector->name}}, Notes : {{$item->delivery_qc_note}}"></i>--}}
{{--                                                    @elseif ($item->delivery_qc_status_id == 2)--}}
{{--                                                        <i class="fa fa-times-circle fa-2x text-danger"--}}
{{--                                                           title="QC Rejected at {{$item->delivery_qc_date}}, by {{$item->deliveryQcInspector->name}}, Notes : {{$item->delivery_qc_note}}"></i>--}}
{{--                                                    @elseif ($item->delivery_qc_status_id == 3)--}}
{{--                                                        <button data-piece_id="{{$item->id}}"--}}
{{--                                                                class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_delivery_qc"--}}
{{--                                                                title="QC put piece Onhold at {{$item->delivery_qc_date}}, by {{$item->deliveryQcInspector->name}}, Notes : {{$item->delivery_qc_note}}">--}}
{{--                                                            <i class="fa fa-pause"></i>--}}
{{--                                                        </button>--}}
{{--                                                    @elseif ($item->delivery_qc_status_id == 4)--}}
{{--                                                        <button data-piece_id="{{$item->id}}"--}}
{{--                                                                class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_delivery_qc"--}}
{{--                                                                title="QC returned piece to delivery at {{$item->delivery_qc_date}}, by {{$item->deliveryQcInspector->name}}, Notes : {{$item->delivery_qc_note}}"--}}
{{--                                                            {{$item->delivery_date ? '' : 'disabled'}}>--}}
{{--                                                            <i class="fa fa-repeat"></i>--}}
{{--                                                        </button>--}}
{{--                                                    @endif--}}
{{--                                                </td>--}}
                                                <td>
                                                    @if(!$delivery->saved_at)
                                                        <form class="inline-block frm_del_vtype" method="post"
                                                              action="{{route('deliveryPiece.destroy',[$delivery->id,$packing->id])}}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button"
                                                                    class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        --
                                                        <button type="button"
                                                                class="btn btn-danger btn-icon-anim btn-square btn-xsm"
                                                                disabled>
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    @endif
                                                </td>
                                            </tr>
{{--                                            @endforeach--}}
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
    @endif


@endsection


@section('addScripts')
    <script>
        $(document).ready(function () {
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
        });


    </script>
@endsection
