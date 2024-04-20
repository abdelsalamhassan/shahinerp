@extends('layouts.main')

@section('pageContent')

            @if(!$packing->saved_at)
                <div id="collapse_1" class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="pills-struct " id="Tab">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                                @if(Auth::user()->hasPermission('Packing Piece', 'Create'))
                                    <li class="active" role="presentation"><a
                                            aria-expanded="true" data-toggle="tab" role="tab"
                                            href="#tab_add_piece">Add Piece</a></li>
                                @endif
                                @if(Auth::user()->hasPermission('Packing Accessory', 'Create'))
                                <li role="presentation"><a
                                        data-toggle="tab" role="tab"
                                        href="#tab_add_accessory"
                                        aria-expanded="false">Add Accessory</a></li>
                                @endif
                                @if(Auth::user()->hasPermission('Packing Sandwich Panel', 'Create'))
                                <li role="presentation"><a
                                        data-toggle="tab" role="tab"
                                        href="#tab_add_sandwich_panel"
                                        aria-expanded="false">Add Sandwich Panel</a></li>
                                @endif
                            </ul>
                            <div class="tab-content">
                                @if(Auth::user()->hasPermission('Packing Piece', 'Create'))
                                {{-- Start Add Piece --}}
                                <div id="tab_add_piece" class="tab-pane fade @if(!old('service_description')) active in @endif"
                                     role="tabpanel">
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
                                                            <h6 class="panel-title txt-dark">Pieces Packing</h6>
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
                                                                @include('production::packing.piecesForm')
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /Form Row -->
                                    </div>
                                </div>
                                @endif
                                @if(Auth::user()->hasPermission('Packing Accessory', 'Create'))
                                {{-- Start Add Accessory --}}
                                <div id="tab_add_accessory"
                                     class="tab-pane fade @if(old('service_description')) active in @endif" role="tabpanel"
                                     id="free_quantities_table_tab">
                                    <div class="form-wrap">
                                        <!-- Form Row -->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel panel-default card-view border-panel">
                                                    <div id="collapse_1" class="panel-wrapper collapse in">
                                                        <div class="panel-body">
                                                            <div class="form-wrap">
                                                                @include('production::packing.accessory')
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /Form Row -->
                                    </div>
                                </div>
                                {{--End Added Accessory --}}
                                @endif
                                @if(Auth::user()->hasPermission('Packing Sandwich Panel', 'Create'))
                                {{-- Start Add Sandwich Panel --}}
                                <div id="tab_add_sandwich_panel"
                                     class="tab-pane fade @if(old('service_description')) active in @endif" role="tabpanel"
                                     id="free_quantities_table_tab">
                                    <div class="form-wrap">
                                        <!-- Form Row -->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel panel-default card-view border-panel">
                                                    <div id="collapse_1" class="panel-wrapper collapse in">
                                                        <div class="panel-body">
                                                            <div class="form-wrap">
                                                                @include('production::packing.sandwichPanel')
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /Form Row -->
                                    </div>
                                </div>
                                {{--End Added Sandwich Panel --}}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
             @endif

            <div class="pills-struct " id="Tab">
                <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                    @if(Auth::user()->hasPermission('Packing Piece', 'Read'))
                    <li class="active" role="presentation"><a
                            aria-expanded="true" data-toggle="tab" role="tab"
                            href="#table_added_pieces">Pieces</a></li>
                    @endif
                    @if(Auth::user()->hasPermission('Packing Accessory', 'Read'))
                    <li role="presentation"><a
                            data-toggle="tab" role="tab"
                            href="#table_added_accessories"
                            aria-expanded="false">Accessories</a></li>
                    @endif
                    @if(Auth::user()->hasPermission('Packing Sandwich Panel', 'Read'))
                    <li role="presentation"><a
                            data-toggle="tab" role="tab"
                            href="#table_added_sandwich_panels"
                            aria-expanded="false">Sandwich Panels</a></li>
                    @endif
                </ul>
                <div class="tab-content">
                    @if(Auth::user()->hasPermission('Packing Piece', 'Read'))
                    <div id="table_added_pieces" class="tab-pane fade active in" role="tabpanel">

                        <!-- //DataTable Pieces Row-->
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="panel panel-default border-panel card-view">
                                    <div class="panel-heading">
                                        <div class="pull-left">
                                            <h6 class="panel-title txt-dark" style="direction: ltr !important;">Pieces of packing :
                                                <span class="text-danger bolder">{{$packing->packing_note_number}}</span>, for Job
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
{{--                                                            <th>{{__('production::production.Qc Action')}}</th>--}}
                                                            <th style="width: 10%">{{__('production::production.Options')}}</th>
                                                        </tr>
                                                        </thead>

                                                        <tbody>
                                                        @foreach($packing->pieces as $item)
                                                            <tr>
                                                                <td>{{$loop->iteration}}</td>
                                                                <td style="white-space: nowrap;direction: ltr !important;">{{$item->barcode}}</td>
                                                                <td>{{$item->mark->name}}</td>
                                                                <td>{{$item->mark->profileName->name}}</td>
                                                                <td>{{$item->mark->profileSize->name}}</td>
                                                                <td>{{$item->mark->length->value}}</td>
                                                                <td>{{$item->mark->area}}</td>
                                                                <td>{{$item->mark->weight}}</td>
{{--                                                                <td>--}}
{{--                                                                    @if($packing->saved_at)--}}
{{--                                                                        <i class="fa fa-check-circle fa-2x text-success"--}}
{{--                                                                           title="QC Accepted at {{$item->packing_qc_date}}, by {{$item->packingQcInspector->name}}, Notes : {{$item->packing_qc_note}}"></i>--}}
{{--                                                                    @else--}}
{{--                                                                    @if ($item->packing_qc_status_id === null )--}}
{{--                                                                        @if($item->packing_date && $item->status_id == 6)--}}
{{--                                                                            <button data-piece_id="{{$item->id}}"--}}
{{--                                                                                    class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_packing_qc">--}}
{{--                                                                                <i class="fa fa-check"></i>--}}
{{--                                                                            </button>--}}
{{--                                                                        @else--}}
{{--                                                                            <button--}}
{{--                                                                                class="btn btn-primary btn-icon-anim btn-square btn-xsm"--}}
{{--                                                                                disabled>--}}
{{--                                                                                <i class="fa fa-hourglass-half"></i>--}}
{{--                                                                            </button>--}}
{{--                                                                        @endif--}}
{{--                                                                    @else if ($item->packing_qc_status_id == 1)--}}
{{--                                                                        <i class="fa fa-check-circle fa-2x text-success"--}}
{{--                                                                           title="QC Accepted at {{$item->packing_qc_date}}, by {{$item->packingQcInspector->name}}, Notes : {{$item->packing_qc_note}}"></i>--}}
{{--                                                                    @elseif ($item->packing_qc_status_id == 2)--}}
{{--                                                                        <i class="fa fa-times-circle fa-2x text-danger"--}}
{{--                                                                           title="QC Rejected at {{$item->packing_qc_date}}, by {{$item->packingQcInspector->name}}, Notes : {{$item->packing_qc_note}}"></i>--}}
{{--                                                                    @elseif ($item->packing_qc_status_id == 3)--}}
{{--                                                                        <button data-piece_id="{{$item->id}}"--}}
{{--                                                                                class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_packing_qc"--}}
{{--                                                                                title="QC put piece Onhold at {{$item->packing_qc_date}}, by {{$item->packingQcInspector->name}}, Notes : {{$item->packing_qc_note}}">--}}
{{--                                                                            <i class="fa fa-pause"></i>--}}
{{--                                                                        </button>--}}
{{--                                                                    @elseif ($item->packing_qc_status_id == 4)--}}
{{--                                                                        <button data-piece_id="{{$item->id}}"--}}
{{--                                                                                class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_packing_qc"--}}
{{--                                                                                title="QC returned piece to packing at {{$item->packing_qc_date}}, by {{$item->packingQcInspector->name}}, Notes : {{$item->packing_qc_note}}"--}}
{{--                                                                            {{$item->packing_date ? '' : 'disabled'}}>--}}
{{--                                                                            <i class="fa fa-repeat"></i>--}}
{{--                                                                        </button>--}}
{{--                                                                    @endif--}}


{{--                                                                        @endif--}}
{{--                                                                </td>--}}
                                                                <td>
                                                                    @if(Auth::user()->isSystemAdmin())
{{--                                                                    @if(!$packing->saved_at)--}}
                                                                        <form class="inline-block frm_del_vtype_submit" method="post"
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
                    </div>
                    @endif
                    @if(Auth::user()->hasPermission('Packing Accessory', 'Read'))
                    <div id="table_added_accessories" class="tab-pane fade" role="tabpanel">
                        <!-- //DataTable Accessory Row-->
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="panel panel-default border-panel card-view">
                                    <div class="panel-heading">
                                        <div class="pull-left">
                                            <h6 class="panel-title txt-dark" style="direction: ltr !important;">Items of packing :
                                                <span class="text-danger bolder">{{$packing->packing_note_number}}</span>, Job :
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
                                                            <th>Wight</th>
{{--                                                            <th>Qc Check</th>--}}
                                                            <th style="width: 10%">Options</th>
                                                        </tr>
                                                        </thead>

                                                        <tbody>
                                                        @foreach($accesories as $accessory)
                                                            <tr>
                                                                <td>{{$loop->iteration}}</td>
                                                                <td>{{$accessory->product->description}}</td>
                                                                <td>{{$accessory->pivot->item_type}}</td>
                                                                <td>{{$accessory->pivot->issue_quantity}}</td>
                                                                <td>{{($accessory->pivot->issue_quantity)*($accessory->product->weight)}}</td>
{{--                                                                <td>--}}
{{--                                                                    @if ($accessory->pivot->qc_status_id=== null )--}}
{{--                                                                        @if($packing->packing_date)--}}
{{--                                                                            <button data-accessory_id="{{$accessory->id}}"--}}
{{--                                                                                    class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_accessory_qc">--}}
{{--                                                                                <i class="fa fa-check"></i>--}}
{{--                                                                            </button>--}}
{{--                                                                        @else--}}
{{--                                                                            <button--}}
{{--                                                                                class="btn btn-primary btn-icon-anim btn-square btn-xsm"--}}
{{--                                                                                disabled>--}}
{{--                                                                                <i class="fa fa-hourglass-half"></i>--}}
{{--                                                                            </button>--}}
{{--                                                                        @endif--}}
{{--                                                                    @elseif ($accessory->pivot->qc_status_id== 1)--}}
{{--                                                                        <i class="fa fa-check-circle fa-2x text-success"--}}
{{--                                                                           title="QC Accepted"></i>--}}
{{--                                                                    @elseif ($accessory->pivot->qc_status_id== 2)--}}
{{--                                                                        <i class="fa fa-times-circle fa-2x text-danger"--}}
{{--                                                                           title="QC Rejected "></i>--}}
{{--                                                                    @elseif ($accessory->pivot->qc_status_id== 3)--}}
{{--                                                                        <button data-accessory_id="{{$accessory->id}}"--}}
{{--                                                                                class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_accessory_qc"--}}
{{--                                                                                title="QC put piece Onhold ">--}}
{{--                                                                            <i class="fa fa-pause"></i>--}}
{{--                                                                        </button>--}}
{{--                                                                    @elseif ($accessory->pivot->qc_status_id == 4)--}}
{{--                                                                        <button data-accessory_id="{{$accessory->id}}"--}}
{{--                                                                                class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_accessory_qc">--}}
{{--                                                                            <i class="fa fa-repeat"></i>--}}
{{--                                                                        </button>--}}
{{--                                                                    @endif--}}
{{--                                                                </td>--}}

                                                                <td>
                                                                    @if(!$packing->saved_at)
                                                                        <form class="inline-block frm_del_vtype" method="post"
                                                                              action="{{route('packingAcessory.deleteAccessory',[$packing->id,$accessory->id,$accessory->pivot->item_type])}}">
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

                    </div>
                    @endif
                    @if(Auth::user()->hasPermission('Packing Sandwich Panel', 'Read'))
                    <div id="table_added_sandwich_panels" class="tab-pane fade" role="tabpanel">
                        <!-- //DataTable Sandwich Panel Row-->
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="panel panel-default border-panel card-view">
                                    <div class="panel-heading">
                                        <div class="pull-left">
                                            <h6 class="panel-title txt-dark" style="direction: ltr !important;">Sandwich Panel  :
                                                <span class="text-danger bolder">{{$packing->packing_note_number}}</span>, for Job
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
                                                            <th>Item Description</th>
                                                            <th>Issue Quantity</th>
{{--                                                            <th>Qc Check</th>--}}
                                                            <th style="width: 10%">Options</th>
                                                        </tr>
                                                        </thead>

                                                        <tbody>
                                                        @foreach($packing->sandwichPanels as $sandwich)
                                                            <tr>
                                                                <td>{{$loop->iteration}}</td>
                                                                <td>{{$sandwich->product->title_ar}}</td>
                                                                <td>{{$sandwich->pivot->issue_quantity}}</td>
{{--                                                                <td>--}}
{{--                                                                    @if ($sandwich->pivot->qc_status_id=== null )--}}
{{--                                                                        @if($packing->packing_date)--}}
{{--                                                                            <button data-sandwich_id="{{$sandwich->id}}"--}}
{{--                                                                                    class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_sandwich_qc">--}}
{{--                                                                                <i class="fa fa-check"></i>--}}
{{--                                                                            </button>--}}
{{--                                                                        @else--}}
{{--                                                                            <button--}}
{{--                                                                                class="btn btn-primary btn-icon-anim btn-square btn-xsm"--}}
{{--                                                                                disabled>--}}
{{--                                                                                <i class="fa fa-hourglass-half"></i>--}}
{{--                                                                            </button>--}}
{{--                                                                        @endif--}}
{{--                                                                    @elseif ($sandwich->pivot->qc_status_id== 1)--}}
{{--                                                                        <i class="fa fa-check-circle fa-2x text-success"--}}
{{--                                                                           title="QC Accepted"></i>--}}
{{--                                                                    @elseif ($sandwich->pivot->qc_status_id== 2)--}}
{{--                                                                        <i class="fa fa-times-circle fa-2x text-danger"--}}
{{--                                                                           title="QC Rejected "></i>--}}
{{--                                                                    @elseif ($sandwich->pivot->qc_status_id== 3)--}}
{{--                                                                        <button data-sandwich_id="{{$sandwich->id}}"--}}
{{--                                                                                class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_sandwich_qc"--}}
{{--                                                                                title="QC put piece Onhold ">--}}
{{--                                                                            <i class="fa fa-pause"></i>--}}
{{--                                                                        </button>--}}
{{--                                                                    @elseif ($sandwich->pivot->qc_status_id == 4)--}}
{{--                                                                        <button data-sandwich_id="{{$sandwich->id}}"--}}
{{--                                                                                class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_sandwich_qc">--}}
{{--                                                                            <i class="fa fa-repeat"></i>--}}
{{--                                                                        </button>--}}
{{--                                                                    @endif--}}
{{--                                                                </td>--}}

                                                                <td>
                                                                    @if(!$packing->saved_at)
                                                                        <form class="inline-block frm_del_vtype" method="post"
                                                                              action="{{route('packingSandwichPanel.deleteSandwichPanel',[$packing->id,$sandwich->id])}}">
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
                    </div>
                    @endif
                </div>
            </div>

            <!-- //DataTable Save packing Row-->
            <div class="row">
                <div class="col-sm-12">
                    <div class="panel panel-default border-panel card-view">
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body">
                                {{--   Save Packing Items --}}
                                @if(!$packing->saved_at )
                                    @if(
                                        Auth::user()->hasPermission('Packing', 'Create') ||
                                        Auth::user()->hasPermission('Packing Accessory', 'Create') ||
                                        Auth::user()->hasPermission('Packing Sandwich Panel', 'Create')
                                    )
                                    <form action="{{route('packing.savePacking' , $packing->id)}}" method="post">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-3"></div>
                                            <div class="form-group col-md-5 mt-25">
                                                <textarea name="notes" id="packing_notes" class="form-control"
                                                          placeholder="Notes...">{{old('notes')??$packing->notes}}</textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-5"></div>
                                            <div class="col-md-2">
                                                <button type="submit" class="btn btn-primary btn-icon-anim">Save Packing</button>
                                            </div>
                                        </div>
                                    </form>
                                    @endif
                                @else
                                    <div class="row">
                                        <div class="col-md-3"></div>
                                        <div class="form-group col-md-5 mt-25">
                                            <textarea name="notes" id="packing_notes" class="form-control"
                                                      readonly>{{$packing->notes}}</textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 text-center">
                                    {{--    Insert Packing From The Store --}}
{{--                                    @if($packing->saved_at && $packing->is_storing == 0 && $packing->in_store == 0 )--}}
{{--                                        @if (Auth::user()->hasPermission('Packing Storing ', 'Update'))--}}
{{--                                            <form class="inline-block frm_del_insert_vtype_submit" method="post"--}}
{{--                                                  action="{{route('storing.insertPacking',$packing->id)}}">--}}
{{--                                                @csrf--}}
{{--                                                <button--}}
{{--                                                    class="btn btn-primary btn-icon-anim frm_del_insert_vtype_submit"--}}
{{--                                                    title="Insert Packing To The Store"> Shipping Store Packing--}}
{{--                                                </button>--}}
{{--                                            </form>--}}
{{--                                        @endif--}}
{{--                                    @elseif($packing->saved_at && $packing->in_store == 1 && $packing->is_storing == 1 && $packing->out_of_store == 0)--}}
{{--                                        @if (Auth::user()->hasPermission('Packing Issue ', 'Update'))--}}
{{--                                            <form class="inline-block frm_del_vtype" method="post"--}}
{{--                                                  action="{{route('storing.issuePacking',$packing->id)}}">--}}
{{--                                                @csrf--}}
{{--                                                <button--}}
{{--                                                    class="btn btn-primary btn-icon-anim frm_del_out_vtype_submit"--}}
{{--                                                    title="Issue Packing From The Store By Store Keeper">--}}
{{--                                                    Issue Packing--}}
{{--                                                </button>--}}
{{--                                            </form>--}}
{{--                                        @endif--}}
                                            {{--   Block Code To Check All Pieces After Storing Out --}}
{{--                                    @elseif( ($packing->out_qc_check == 0 || $packing->out_qc_check == 3 ) /*&& $piece_storing_qc >= 1 */)--}}
{{--                                        @if (Auth::user()->hasPermission('Storing Out Qc', 'Update'))--}}
{{--                                                    <button data-packing_id="{{$packing->id}}"--}}
{{--                                                        class="btn btn-primary btn-icon-anim btn_storing_qc"--}}
{{--                                                        title="Qc Check For Issue Packing From The Store">--}}
{{--                                                    Issue Qc Check--}}
{{--                                                </button>--}}
{{--                                        @endif--}}
{{--                                    @elseif($packing->saved_at /*&& $packing->out_of_store == 1 && $packing->out_qc_check == 1*/ && $packing->is_shipping == 0)--}}
                                    @if($packing->saved_at /*&& $packing->out_of_store == 1 && $packing->out_qc_check == 1*/ && $packing->is_shipping == 0)
                                        @if (Auth::user()->hasPermission('Shipping', 'Update'))

                                                <button data-packing_id="{{$packing->id}}"
                                                        class="btn btn-primary btn-icon-anim btn_shipping_received"
                                                        title="Qc Check For Issue Packing From The Store">
                                                    Packing Shipping Receive
                                                </button>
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

@section('addCustomScripts')
    <script>

        $('body').on('click', 'button.btn_issue_free_qty', function () {
            var item_id = parseInt($(this).parent().find('input.hid_item_id').val());
            var qty = parseFloat($(this).parent().find('input.hid_free_qty').val());
            if (isNaN(item_id) || isNaN(qty) || item_id < 0.0001 || qty < 0.0001) {
                showError('خطا', 'خطا فى بيانات أو كمية الصنف ')
            } else {
                $('select#item_id option').attr('disabled', true);
                $("select#item_id option[value='" + item_id + "']").attr('disabled', false);
                $('select#item_id').val(item_id).select2().trigger('change');
                $('input#quantity').attr('max', qty).val(qty);
                $('div#modal_issue_free_qty').modal();
            }
        });

        $('.js-switch-1').each(function () {
            new Switchery($(this)[0], {
                color: '#7c8bc7', jackColor: '#9decff', disabled: false
            });
        });
        $('.js-switch-2').each(function () {
            new Switchery($(this)[0], {
                color: '#7c8bc7', jackColor: '#9decff', disabled: false
            });
        });
        $(document).ready(function () {
            $('a[data-toggle="tab"]').on('show.bs.tab', function (e) {
                localStorage.setItem('activeTab', $(e.target).attr('href'));
            });
            var activeTab = localStorage.getItem('activeTab');
            if (activeTab) {
                $('#Tab a[href="' + activeTab + '"]').tab('show');
            }
        });
    </script>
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

            $('#zone_id').change(function(e,building) {
                var zone_id = parseInt($(this).val());
                let id = $(this).attr('id');
                if(isNaN(zone_id) || zone_id<1){
                    return false;
                }

                let building_id = '';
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
                    beforeSend: function () {
                        blockElement($('body'));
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
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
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
                $(this).prop('disabled', true);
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
                            $('div#packing_pieces_div table tbody').empty();
                        },
                        success: function (res) {
                            if (res.length) {
                                res.forEach((piece, index) => {
                                    $('div#packing_pieces_div table tbody').append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td><input type="checkbox" class="chk_packing_piece" name="piece_id[]" value="${piece.id}"></td>
                            <td style=" white-space: nowrap;direction: ltr !important;">${piece.barcode}</td>
                            <td>${piece.mark.name}</td>
                            <td>${piece.mark.profile_name.name}</td>
                            <td>${piece.mark.profile_size.name}</td>
                            <td>${piece.mark.length.value}</td>
                            <td>${piece.mark.area}</td>
                            <td>${piece.mark.weight}</td>
                        </tr>
                    `);
                                });
                                $('div#packing_pieces_div').removeClass('hide').slideDown();
                            } else {
                                showWarning("Warning", "No Pieces available");
                            }
                        },
                        error: function () {
                            showError('error', 'Unexpected error occurred');
                        },
                        complete: function () {
                            $('body').unblock();
                            $(this).prop('disabled', false);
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

            // $('body').on('click', 'button.btn_packing_qc', function () {
            //     let actionType = 'packing';
            //     let piece_id = $(this).data('piece_id');
            //     $('input#inscpect_piece_id').val(piece_id);
            //     $('input#inscpect_action').val(actionType);
            //     $('div#piece_qc_inspection_modal').modal();
            // });

           /* $('body').on('click', 'button.btn_accessory_qc', function () {
                let actionType = 'packing';
                let accessory_id = $(this).data('accessory_id');
                $('input#inscpect_item_id').val(accessory_id);
                $('input#item_inscpect_action').val(actionType);
                $('div#accessory_qc_inspection_modal').modal();
                if($('button#btn_submit_accessory_inspect_action').hasClass('Sandwich_Pack_QC')){
                    $('button#btn_submit_accessory_inspect_action').removeClass('Sandwich_Pack_QC');
                }
                $('button#btn_submit_accessory_inspect_action').addClass('Accessory_Pack_QC');
            });*/

          /*    $('body').on('click', 'button.btn_sandwich_qc', function () {
                let actionType = 'packing';
                let sandwich_id = $(this).data('sandwich_id');
                $('input#inscpect_item_id').val(sandwich_id);
                $('input#item_inscpect_action').val(actionType);
                $('div#accessory_qc_inspection_modal').modal();
                if($('button#btn_submit_accessory_inspect_action').hasClass('Accessory_Pack_QC')){
                    $('button#btn_submit_accessory_inspect_action').removeClass('Accessory_Pack_QC');
                }
                $('button#btn_submit_accessory_inspect_action').addClass('Sandwich_Pack_QC');
            });*/

            $('button#btn_submit_accessory_inspect_action').click(function () {
                let dataObj = {
                    packing_item_id: $('input#inscpect_item_id').val(),
                    action: $('input#item_inscpect_action').val(),
                    inspection: $('select#sel_inspect_item_status').val(),
                    qc_status_notes: $('#qc_status_notes').val(),
                    packing_id: {{ $packing->id }}, // id of packing or id of retrieve

                };
                let url='';
                if($(this).hasClass('Accessory_Pack_QC')){
                    url = "{{ route('accessories.completeAccessoryQCAction')}}";
                }else if($(this).hasClass('Sandwich_Pack_QC')){
                    url = "{{ route('sandwichPanel.completeSandwichPanelQCAction')}}";
                }
                if(url.length<1){
                    return false;
                }
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url,
                    dataType: 'json',
                    type: 'POST',
                    data: dataObj,
                    beforeSend: function () {
                        blockElement($('div#accessory_qc_inspection_modal'));
                    },
                    success: function (data) {
                        if (data.success) {
                            showSuccess("Success", data.message);
                            $('input#inscpect_item_id').val('');
                            $('input#item_inscpect_action').val('');
                            $('#item_qc_status_notes').val('');
                            $('select#sel_inspect_item_status').val('1').trigger('change');
                            $('div#accessory_qc_inspection_modal').modal('hide');

                            window.location.reload();
                        }
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('div#accessory_qc_inspection_modal').unblock();
                    }
                });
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

            // $('body').on('click', 'button.btn_storing_qc', function () {
            //     let actionType = 'storing';
            //     let packing_id = $(this).data('packing_id');
            //     $('input#inscpect_packing_id').val(packing_id);
            //     $('input#packing_inscpect_action').val(actionType);
            //     $('div#packing_qc_inspection_modal').modal();
            // });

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

            $('body').on('click', 'button.btn_shipping_received', function () {
                let actionType = 'shipping';
                let packing_id = $(this).data('packing_id');
                let dataObject = {
                    packing_id: packing_id,
                    action: actionType
                }
                if ($('#piece_table').length === 0) {
                    dataObject.status_id = localStorage.getItem('status_id')
                }
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('pieces.completeAction')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: dataObject,
                    beforeSend: function () {
                        blockElement($('body'));
                    },
                    success: function (data) {
                        if (data.success) {
                            showSuccess("Success", data.message);
                            if ($('#pieces_table').length === 1) {
                                reloadPiecesTable($('#pieces_table').DataTable(), data.building, data.pieces, data.status);
                            } else if ($('#piece_table').length === 1) {
                                reloadPiecetable(data.pieces[0])
                            }
                            window.location.reload();
                        } else {
                            showError("Error", data.message);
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

            $("input[name=content_type]").change(function () {

                if ($("#metal_radio").is(':checked')) {
                    $("#metal_select").show();
                    $("#non_metal_select").hide();
                    $("#save_quantity").show();

                } else if ($("#non_metal_radio").is(':checked')) {
                    $("#non_metal_select").show();
                    $("#metal_select").hide();
                    $("#save_quantity").show();


                }
            });

            $("input[name=content_type]:checked").trigger('change');

            $('#from_date, input[name="content_type"]').change(function(e,extData) {
                var from_date   = $('#from_date').val();
                var packingID  = $('#packingID').val();

               if ($("#metal_radio").is(':checked')) {
                   var content_type = $("#metal_radio").val();
                } else if ($("#non_metal_radio").is(':checked')) {
                   var content_type = $("#non_metal_radio").val();
                }
                $("#from_date").empty();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('packing.accessoryByDate')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        from_date    : from_date,
                        content_type : content_type,
                        packingID    : packingID

                    },
                    success: function(res) {
                        let element = $("#metal_radio").is(':checked')?'#item_metal_id':'#item_non_metal_id';
                        $(element).empty();
                        $(element).append($("<option/>"));
                        $.each(res.data, function(key, value) {
                            $(element).append($("<option/>", {
                                value: value.id,
                                text: value.product.description+' ('+value.count_of_pro+')',
                            }));
                        });
                    },
                });
            });

        });
    </script>
@endsection
