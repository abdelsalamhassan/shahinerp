@extends('layouts.main')

@section('pageContent')

    @if (!$retrieve->saved_at)
        <!-- Form Row -->
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default card-view border-panel">
                    <div class="refresh-container">
                        <div class="la-anim-1"></div>
                    </div>
                    <div class="panel-heading">
                        <div class="pull-left">
                            <label
                                class="panel-title txt-dark">{{ __('production::production.adding_new_piecesRetrieve') }}</label>
                        </div>
                        <div class="pull-right">
                            <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1"
                                aria-expanded="true">
                                <i class="zmdi zmdi-chevron-down"></i>
                                <i class="zmdi zmdi-chevron-up"></i>
                            </a>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div id="collapse_1" class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="pills-struct " id="Tab">
                                <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                                    <li @if (!old('service_description')) class="active" @endif role="presentation"><a
                                            aria-expanded="true" data-toggle="tab" role="tab" id="tab_add_request_item"
                                            href="#tab_add_piece">Add Piece</a></li>

                                    <li role="presentation" @if (old('service_description')) class="active" @endif>
                                        <a data-toggle="tab" id="tab_add_request_service" role="tab"
                                           href="#tab_add_accessory" aria-expanded="false">Add Accessory</a></li>

                                    <li role="presentation" @if (old('service_description')) class="active" @endif>
                                        <a data-toggle="tab" id="tab_add_sandwich_panel" role="tab"
                                           href="#tab_add_sandwich" aria-expanded="false">Add Sandwich Panel</a></li>
                                </ul>
                                <div class="tab-content">
                                    {{-- Start Add Piece --}}
                                    <div id="tab_add_piece"
                                        class="tab-pane fade @if (!old('service_description')) active in @endif"
                                        role="tabpanel">
                                        <div class="form-wrap">
                                            @include('production::PiecesRetrieves.add')
                                        </div>
                                    </div>

                                    {{-- Start Add Accessory --}}
                                    <div id="tab_add_accessory"
                                        class="tab-pane fade @if (old('service_description')) active in @endif"
                                        role="tabpanel" id="free_quantities_table_tab">
                                        <div class="form-wrap">
                                            @include('production::PiecesRetrieves.accessory')
                                        </div>

                                    </div>
                                    {{-- End Added Accessory --}}

                                    {{-- Start Add Sandwich Panel --}}
                                    <div id="tab_add_sandwich"
                                        class="tab-pane fade @if (old('service_description')) active in @endif"
                                        role="tabpanel">
                                        <div class="form-wrap">
                                            @include('production::PiecesRetrieves.sandwich')
                                        </div>

                                    </div>
                                    {{-- End Added Accessory --}}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- /Form Row -->
    @endif

    <!-- /DataTable Row -->
    <div class="pills-struct " id="Tab">
        <ul role="tablist" class="nav nav-pills nav-pills-rounded">
            <li class="active" role="presentation"><a
                    aria-expanded="true" data-toggle="tab" role="tab"
                    href="#table_added_pieces">Pieces</a></li>
            <li role="presentation"><a
                    data-toggle="tab" role="tab"
                    href="#table_added_accessories"
                    aria-expanded="false">Accessories</a></li>
            <li role="presentation"><a
                    data-toggle="tab" role="tab"
                    href="#table_added_sandwich_panels"
                    aria-expanded="false">Sandwich Panels</a></li>
        </ul>
        <div class="tab-content">
            <div id="table_added_pieces" class="tab-pane fade active in" role="tabpanel">
                <!-- DataTable Row -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark" style="direction: ltr !important;">

                                        {{ __('production::production.items_of_retrieve') }} :
                                        <span class="txt-danger bold">{{ $retrieve->return_number }}</span>
                                        ,
                                        <span class="text-danger bold">{{ $retrieve->job->contract->Name }}</span>
                                        : {{ __('production::production.for_job') }}
                                    </h6>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table id="pieces_table"
                                                   class="table table-condensed table-hover table-bordered display txt-center">
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{ __('production::production.delivery_number') }}</th>
                                                    <th>{{ __('production::production.barCode') }}</th>
                                                    <th>{{ __('production::production.mark_name') }}</th>
                                                    <th>{{ __('production::production.profile') }}</th>
                                                    <th>{{ __('production::production.size') }}</th>
                                                    <th>{{ __('production::production.length') }}</th>
                                                    <th>{{ __('production::production.area') }}</th>
                                                    <th>{{ __('production::production.weight') }}</th>
                                                    <th>{{ __('production::production.return_qc') }}</th>
                                                    <th>{{ __('production::production.created_by') }}</th>
                                                    <th>{{ __('production::production.created_at') }}</th>
                                                    <th>{{ __('production::production.options') }}</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @forelse($retrieve->piecesRetrieves as $piecesRetrieve)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $piecesRetrieve->deliver->delivery_note_number }}</td>

                                                        <td>{{ $piecesRetrieve->piece->barcode }}</td>
                                                        <td>{{ $piecesRetrieve->piece->mark->name }}</td>

                                                        <td>{{ $piecesRetrieve->piece->mark->profileName->name }}</td>
                                                        <td>{{ $piecesRetrieve->piece->mark->profileSize->name }}</td>
                                                        <td>{{ $piecesRetrieve->piece->mark->length->value }}</td>
                                                        <td>{{ $piecesRetrieve->piece->mark->area }}</td>
                                                        <td>{{ $piecesRetrieve->piece->mark->weight }}</td>


                                                        <td>
                                                            @if ($piecesRetrieve->piece->return_qc_status_id === null)
                                                                @if (!$retrieve->saved_at && $piecesRetrieve->piece->return_date && $piecesRetrieve->piece->return_by)
                                                                    <button data-piece_id="{{ $piecesRetrieve->piece->id }}"
                                                                            class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_qc">
                                                                        <i class="fa fa-check"></i>
                                                                    </button>
                                                                @else
                                                                    <button
                                                                        class="btn btn-primary btn-icon-anim btn-square btn-xsm"
                                                                        disabled>
                                                                        <i class="fa fa-hourglass-half"></i>
                                                                    </button>
                                                                @endif
                                                            @elseif($piecesRetrieve->piece->return_qc_status_id == 1)
                                                                <i class="fa fa-check-circle fa-2x text-success"
                                                                   title="QC Accepted at {{ $piecesRetrieve->return_qc_date }}, by {{ $piecesRetrieve->piece->returnQcInspector->name }}, Notes : {{ $piecesRetrieve->return_qc_note }}"></i>

                                                                {{--                                                        @if (!$retrieve->saved_at && $piecesRetrieve->piece->return_by) --}}
                                                                {{--                                                            <button data-piece_id="{{$piecesRetrieve->piece->id}}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_qc"> --}}
                                                                {{--                                                                <i class="fa fa-check"></i> --}}
                                                                {{--                                                            </button> --}}
                                                                {{--                                                        @else --}}
                                                                {{--                                                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled> --}}
                                                                {{--                                                                 <i class="fa fa-check-circle "></i> --}}
                                                                {{--                                                            </button> --}}
                                                                {{--                                                        @endif --}}
                                                            @elseif(!$retrieve->saved_at && $piecesRetrieve->piece->return_qc_status_id == 2)
                                                                <i class="fa fa-times-circle fa-2x text-danger"
                                                                   title="QC Rejected at {{ $piecesRetrieve->piece->return_qc_date }},
                                                                        by {{ $piecesRetrieve->piece->returnQcInspector->name }},
                                                                         Notes : {{ $piecesRetrieve->piece->return_qc_note }}">
                                                                </i>
                                                            @elseif(!$retrieve->saved_at && $piecesRetrieve->piece->return_qc_status_id == 3)
                                                                <button data-piece_id="{{ $piecesRetrieve->piece->id }}"
                                                                        class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_return_qc"
                                                                        title="QC put piece Onhold at {{ $piecesRetrieve->piece->return_qc_date }},
                                                             by {{ $piecesRetrieve->piece->returnQcInspector->name }},
                                                              Notes : {{ $piecesRetrieve->piece->return_qc_note }}">
                                                                    <i class="fa fa-pause"></i>
                                                                </button>
                                                            @elseif(!$retrieve->saved_at && $piecesRetrieve->piece->return_qc_status_id == 4)
                                                                <button data-piece_id="{{ $piecesRetrieve->piece->id }}"
                                                                        class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_qc"
                                                                        title="QC returned piece toa fitup t {{ $piecesRetrieve->piece->return_qc_date }},
                                                                 by {{ $piecesRetrieve->piece->returnQcInspector->name }},
                                                                  Notes : {{ $piecesRetrieve->piece->return_qc_note }}"
                                                                    {{ $piecesRetrieve->piece->return_date ? '' : 'disabled' }}>
                                                                    <i class="fa fa-repeat"></i>
                                                                </button>
                                                            @endif
                                                        </td>

                                                        <td>{{ $piecesRetrieve->deliver->user->name }}</td>

                                                        <td>{{ $piecesRetrieve->created_at }}</td>
                                                        <td>
                                                            @if (!$retrieve->saved_at)
                                                                <form class="inline-block frm_del_vtype" method="post"
                                                                      action="{{ route('piecesRetrieves.delete', $piecesRetrieve->id) }}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                            class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            @else
                                                                --
                                                                {{--                                                    <button type="button" --}}
                                                                {{--                                                            class="btn btn-danger btn-icon-anim btn-square btn-xsm" --}}
                                                                {{--                                                            disabled> --}}
                                                                {{--                                                        <i class="fa fa-trash"></i> --}}
                                                                {{--                                                    </button> --}}
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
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

            <div id="table_added_accessories" class="tab-pane fade" role="tabpanel">
                <!-- /DataTable Row -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark" style="direction: ltr !important;">Items of Retrieve : <span
                                            class="text-danger bolder">{{ $retrieve->return_number }}</span>, Job : <span
                                            class="text-danger bolder">{{ $retrieve->job->contract->Name }}</span></h6>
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
                                                @foreach ($accesories as $accessory)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $accessory->product->description }}</td>
                                                        <td>{{ $accessory->pivot->item_type }}</td>
                                                        <td>{{ $accessory->pivot->retrieve_quantity }}</td>
                                                        <td>
                                                            @if ($accessory->pivot->qc_status_id === null)
                                                                @if ($retrieve->return_date)
                                                                    <button data-accessory_id="{{ $accessory->id }}"
                                                                            class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_accessory_qc">
                                                                        <i class="fa fa-check"></i>
                                                                    </button>
                                                                @else
                                                                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm"
                                                                            disabled>
                                                                        <i class="fa fa-hourglass-half"></i>
                                                                    </button>
                                                                @endif
                                                            @elseif ($accessory->pivot->qc_status_id == 1)
                                                                <i class="fa fa-check-circle fa-2x text-success"
                                                                   title="QC Accepted"></i>
                                                            @elseif ($accessory->pivot->qc_status_id == 2)
                                                                <i class="fa fa-times-circle fa-2x text-danger"
                                                                   title="QC Rejected "></i>
                                                            @elseif ($accessory->pivot->qc_status_id == 3)
                                                                <button data-accessory_id="{{ $accessory->id }}"
                                                                        class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_accessory_qc"
                                                                        title="QC put piece On hold ">
                                                                    <i class="fa fa-pause"></i>
                                                                </button>
                                                            @elseif ($accessory->pivot->qc_status_id == 4)
                                                                <button data-accessory_id="{{ $accessory->id }}"
                                                                        class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_accessory_qc">
                                                                    <i class="fa fa-repeat"></i>
                                                                </button>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (!$retrieve->saved_at)
                                                                <form class="inline-block frm_del_vtype" method="post"
                                                                      action="{{ route('retrieveAccessory.destroy', [$retrieve->id, $accessory->id, $accessory->pivot->item_type]) }}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                            class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            @else
                                                                --
                                                                {{--  <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm" disabled> --}}
                                                                {{--  <i class="fa fa-trash"></i> --}}
                                                                {{--  </button> --}}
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
            </div>
            <div id="table_added_sandwich_panels" class="tab-pane fade" role="tabpanel">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel panel-default border-panel card-view">
                            <div class="panel-heading">
                                <div class="pull-left">
                                    <h6 class="panel-title txt-dark" style="direction: ltr !important;">Items of Sandwich Panel : <span
                                            class="text-danger bolder">{{ $retrieve->return_number }}</span>, Job : <span
                                            class="text-danger bolder">{{ $retrieve->job->contract->Name }}</span></h6>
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
                                                    <th>Returned Quantity</th>
                                                    <th>Qc Check</th>
                                                    <th style="width: 10%">Options</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach ($retrieve_sandwiches as $sandwich)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $sandwich->product->title_ar }}</td>
                                                        <td>{{ $sandwich->pivot->retrieve_quantity }}</td>
                                                        <td>
                                                            @if ($sandwich->pivot->qc_status_id === null)
                                                                @if ($retrieve->return_date)
                                                                    <button data-sandwich_id="{{ $sandwich->id }}"
                                                                            class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_sandwich_qc">
                                                                        <i class="fa fa-check"></i>
                                                                    </button>
                                                                @else
                                                                    <button class="btn btn-primary btn-icon-anim btn-square btn-xsm"
                                                                            disabled>
                                                                        <i class="fa fa-hourglass-half"></i>
                                                                    </button>
                                                                @endif
                                                            @elseif ($sandwich->pivot->qc_status_id === 1)
                                                                <i class="fa fa-check-circle fa-2x text-success"
                                                                   title="QC Accepted"></i>
                                                            @elseif ($sandwich->pivot->qc_status_id == 2)
                                                                <i class="fa fa-times-circle fa-2x text-danger"
                                                                   title="QC Rejected "></i>
                                                            @elseif ($sandwich->pivot->qc_status_id == 3)
                                                                <button data-sandwich_id="{{ $sandwich->id }}"
                                                                        class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_sandwich_qc"
                                                                        title="QC put piece On hold ">
                                                                    <i class="fa fa-pause"></i>
                                                                </button>
                                                            @elseif ($sandwich->pivot->qc_status_id == 4)
                                                                <button data-sandwich_id="{{ $sandwich->id }}"
                                                                        class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_sandwich_qc">
                                                                    <i class="fa fa-repeat"></i>
                                                                </button>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (!$retrieve->saved_at)
                                                                <form class="inline-block frm_del_vtype" method="post"
                                                                      action="{{ route('SandwichRetrieves.destroy', [$retrieve->id, $sandwich->id]) }}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                            class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </form>
                                                            @else
                                                                --
                                                                {{--  <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm" disabled> --}}
                                                                {{--  <i class="fa fa-trash"></i> --}}
                                                                {{--  </button> --}}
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

            </div>
        </div>
    </div>

    <!-- //DataTable Save packing Row-->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        @if (!$retrieve->saved_at && !$inCompleteCount)
                            <form action="{{ route('completedSaved', $retrieve->id) }}" method="POST">
                                {{ csrf_field() }}
                                {{ method_field('PATCH') }}

                                <div class="row">
                                    <div class="form-group col-md-4"></div>
                                    <div class="form-group col-md-4 mt-15">
                                        <textarea name="notes" id="notes" class="form-control" rows="3" style="resize: none;"
                                                  placeholder="{{ $retrieve->notes ?? 'Notes...' }}" @if ($retrieve->saved_at) readonly @endif>
                                        {{ $retrieve->notes }}
                                    </textarea>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="form-group col-md-5"></div>
                                    <div class="form-group col-md-2 ml-55">
                                        <!-- <input type="hidden" name="is_saved" value="1" /> -->
                                        <button type="submit" class="btn btn-primary btn-icon-anim"
                                                style="margin-top: 10px;">
                                            {{ __('production::production.completedSave') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        @elseif(!$retrieve->saved_at && $inCompleteCount >= 1)
                            <div class="row">
                                <div class="form-group col-md-4"></div>
                                <div class="form-group col-md-4 mt-15">
                                    <textarea name="notes" id="notes" class="form-control" rows="3" style="resize: none;"
                                              placeholder="{{ $retrieve->notes ?? 'Notes...' }}" @if ($retrieve->saved_at) readonly @endif>
                                            {{ $retrieve->notes }}
                                        </textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-5"></div>
                                <div class="form-group col-md-2 ml-55">
                                    <button type="submit" class="btn btn-primary btn-icon-anim"
                                            style="margin-top: 10px;" disabled="disabled">
                                        {{ __('production::production.completedSave') }}
                                    </button>
                                </div>
                            </div>
                        @elseif($retrieve->saved_at)
                            <div class="form-group col-md-2" style="margin-top:100px">
                                <a href="{{ route('retrieves.index') }}" class="btn btn-default btn-icon-anim mt-30">
                                    <span>Back To Retrieve Page</span>
                                    <i class="fa fa-ban"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('production::pieces.qcInspectionModal')

@endsection

@section('addCustomScripts')
    <script>
        $('body').on('click', 'button.btn_issue_free_qty', function() {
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

        $('.js-switch-1').each(function() {
            new Switchery($(this)[0], {
                color: '#7c8bc7',
                jackColor: '#9decff',
                disabled: false
            });
        });
        $('.js-switch-2').each(function() {
            new Switchery($(this)[0], {
                color: '#7c8bc7',
                jackColor: '#9decff',
                disabled: false
            });
        });
        $(document).ready(function() {
            $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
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
        $(document).ready(function() {

            $('body').on('click', 'button.btn_return_qc', function() {
                let actionType = '';
                let piece_id = $(this).data('piece_id');
                if ($(this).hasClass('btn_return_qc')) {
                    actionType = 'return';
                }
                $('input#inscpect_piece_id').val(piece_id);
                $('input#inscpect_action').val(actionType);
                $('div#piece_qc_inspection_modal').modal();
            });

            $('body').on('click', 'button.btn_accessory_qc', function() {
                let actionType = '';
                let accessory_id = $(this).data('accessory_id');
                if ($(this).hasClass('btn_accessory_qc')) {
                    actionType = 'return';
                }
                $('input#inscpect_item_id').val(accessory_id);
                $('input#item_inscpect_action').val(actionType);
                $('div#accessory_qc_inspection_modal').modal();
                if($('button#btn_submit_accessory_inspect_action').hasClass('Sandwich_Retrieve_QC')){
                    $('button#btn_submit_accessory_inspect_action').removeClass('Sandwich_Retrieve_QC');
                }
                $('button#btn_submit_accessory_inspect_action').addClass('Accessory_Retrieve_QC');

            });

            $('body').on('click', 'button.btn_sandwich_qc', function() {
                let actionType = '';
                let sandwich_id = $(this).data('sandwich_id');
                if ($(this).hasClass('btn_sandwich_qc')) {
                    actionType = 'return';
                }
                $('input#inscpect_item_id').val(sandwich_id);
                $('input#item_inscpect_action').val(actionType);
                $('div#accessory_qc_inspection_modal').modal();
                if($('button#btn_submit_accessory_inspect_action').hasClass('Accessory_Retrieve_QC')){
                    $('button#btn_submit_accessory_inspect_action').removeClass('Accessory_Retrieve_QC');
                }
                $('button#btn_submit_accessory_inspect_action').addClass('Sandwich_Retrieve_QC');

            });

            $('button#btn_submit_accessory_inspect_action').click(function() {

                let dataObj = {
                    retrieve_item_id: $('input#inscpect_item_id').val(),
                    action: $('input#item_inscpect_action').val(),
                    inspection: $('select#sel_inspect_item_status').val(),
                    qc_status_notes: $('#qc_status_notes').val(),
                    accessory_status_id: {!! $retrieve->id !!}, // id of delivery or id of retrieve

                };
                let url='';
                if($(this).hasClass('Accessory_Retrieve_QC')){
                    url = "{{ route('accessories.completeAccessoryQCAction')}}";
                }else if($(this).hasClass('Sandwich_Retrieve_QC')){
                    url = "{{ route('sandwichPanel.completeSandwichPanelQCAction')}}";
                }
                if(url.length<1){
                    return false;
                }
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    {{--url: "{{ route('accessories.completeAccessoryQCAction') }}",--}}
                    url,
                    dataType: 'json',
                    type: 'POST',
                    data: dataObj,
                    beforeSend: function() {
                        blockElement($('div#accessory_qc_inspection_modal'));
                    },
                    success: function(data) {
                        if (data.success) {
                            showSuccess("Success", data.message);
                            $('input#inspect_item_id').val('');
                            $('input#item_inspect_action').val('');
                            $('#item_qc_status_notes').val('');
                            $('select#sel_inspect_item_status').val('1').trigger('change');
                            $('div#accessory_qc_inspection_modal').modal('hide');

                            window.location.reload();
                        }
                    },
                    error: function() {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function() {
                        $('div#accessory_qc_inspection_modal').unblock();
                    }
                });
            });

            $('button#btn_submit_inspect_action').click(function() {
                let dataObj = {
                    id: $('input#inscpect_piece_id').val(),
                    action: $('input#inscpect_action').val(),
                    inspection: $('select#sel_inspect_status').val(),
                    qc_status_notes: $('#qc_status_notes').val()
                };
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('pieces.completeQCAction') }}",
                    dataType: 'json',
                    type: 'POST',
                    data: dataObj,
                    beforeSend: function() {
                        blockElement($('div#piece_qc_inspection_modal'));
                    },
                    success: function(data) {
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
                    error: function() {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function() {
                        $('div#piece_qc_inspection_modal').unblock();
                    }
                });
            });


            $('button.frm_del_vtype_submit').click(function() {
                var clickedButton = $(this);
                swal({
                    title: "{{__('production::production.delete_element')}}",
                    text: "{{__('production::production.remove_element_completely')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('production::production.remove_element')}}",
                    cancelButtonText: "{{__('production::production.cancel')}}",
                    closeOnConfirm: false
                }, function(isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });
            });


            $('#frm_get_delivery_pieces').submit(function(e) {
                e.preventDefault();
                var deliver_id = $('select#deliver_id').val();
                if (deliver_id)
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: '{{ route('delivery.pieces') }}',
                        dataType: 'json',
                        type: 'POST',
                        data: {
                            deliver_id,
                        },
                        beforeSend: function() {
                            blockElement($('body'));
                            $('div#rtrv_pices_tbl table tbody').empty();
                        },
                        success: function(res) {
                            if (typeof(res.pieces) !== "undefined" && res.pieces.length) {
                                res.pieces.forEach((element, index) => {
                                    $('div#rtrv_pices_tbl table tbody').append(`
                                  <tr>
                                    <td>${index + 1}</td>
                                    <td> <input type="checkbox" class="chk_retrieve_piece" name="piece_id[]" value="${element.id}" /> </td>
                                    <td> <label for="internal_company">${element.barcode}</label></td>
                                    <td><label for="internal_company">${element.mark.name}</label> </td>
                                    <td><label for="internal_company">${element.mark.length.value}</label> </td>
                                    <td><label for="internal_company">${element.mark.weight}</label> </td>
                                    <td><label for="internal_company">${element.mark.area}</label> </td>
                                    <td><label for="internal_company">${element.status.name}</label></td>
                                    <td><label for="internal_company">${element.mark.building.name}</label></td>
                                </tr>
                                    `);
                                });
                                $('input#pc_retrieve_dv_id').val(deliver_id);
                                $('div#rtrv_pices_tbl').removeClass('hide').slideDown();
                            } else {
                                showWarning('Warning', __('production::production.There is no Pieces available to retrieve'));
                            }
                        },
                        error: function() {
                            showError('error', 'Unexpected error occurred');
                        },
                        complete: function() {
                            $('body').unblock();
                        }
                    });
            });

            $('input#chk_all_pieces').click(function(e) {
                let status = $(this).is(':checked');
                $('input.chk_retrieve_piece').prop('checked', status)
            });

            $('body').on('change', 'input.chk_retrieve_piece', function() {
                $('input#chk_all_pieces').prop('checked', !$('input.chk_retrieve_piece:not(:checked)')
                    .length);
            });


            $("input[name=content_type]").change(function() {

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

        });
    </script>
@endsection
