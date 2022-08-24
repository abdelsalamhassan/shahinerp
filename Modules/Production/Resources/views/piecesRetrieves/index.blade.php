@extends('layouts.main')

@section('pageContent')

    @if(!$retrieve->saved_at)
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Adding New PiecesRetrieve</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>


                <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">
                        <div class="form-wrap" >

                            @include('production::PiecesRetrieves.add')

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- /Form Row -->
    @endif

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark" style="direction: ltr !important;">Items of Retrieve : <span class="txt-danger bold">{{$retrieve->return_number}}</span>, for Job : <span class="text-danger bold">{{$retrieve->job->contract->Name}}</span></h6>
                    </div>
                    <div class="clearfix"></div>
                </div>


                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="pieces_table" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Delivery Number</th>

                                        <th>BarCode</th>
                                        <th>Mark</th>

                                        <th>profile</th>
                                        <th>size</th>
                                        <th>length</th>
                                        <th>area</th>
                                        <th>weight</th>

                                        <th>{{__('Return QC')}}</th>

                                        <th>Created By</th>
                                        <th>Created At</th>
                                        <th>Options</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($retrieve->piecesRetrieves as $piecesRetrieve)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$piecesRetrieve->deliver->delivery_note_number}}</td>

                                            <td>{{$piecesRetrieve->piece->barcode}}</td>
                                            <td>{{$piecesRetrieve->piece->mark->name}}</td>

                                            <td>{{$piecesRetrieve->piece->mark->profileName->name}}</td>
                                            <td>{{$piecesRetrieve->piece->mark->profileSize->name}}</td>
                                            <td>{{$piecesRetrieve->piece->mark->length}}</td>
                                            <td>{{$piecesRetrieve->piece->mark->area}}</td>
                                            <td>{{$piecesRetrieve->piece->mark->weight}}</td>

                                            <td> </td>

                                            <td>{{$piecesRetrieve->deliver->user->name}}</td>

                                            <td>{{$piecesRetrieve->created_at}}</td>
                                            <td>
                                                @if(!$retrieve->saved_at)
                                                    <form class="inline-block frm_del_vtype" method="post" action="{{route('piecesRetrieves.delete',$piecesRetrieve->id)}}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm" disabled>
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        @if(!$retrieve->saved_at)
                        <form action="{{ route('completedSaved',$retrieve->id) }}" method="POST">
                            {{ csrf_field() }}
                            {{ method_field('PATCH') }}
                        @endif
                            <div class="row">
                                <div class="form-group col-md-4"></div>
                                <div class="form-group col-md-4 mt-15">
                                    <textarea name="notes" id="notes" class="form-control" rows="3" style="resize: none;"
                                              placeholder="{{$retrieve->notes??'Notes...'}}"  @if($retrieve->saved_at) readonly @endif>
                                        {{$retrieve->notes}}
                                    </textarea>
                                </div>
                            </div>

                        @if(!$retrieve->saved_at)
                            <div class="row">
                                <div class="form-group col-md-5"></div>
                                <div class="form-group col-md-2 ml-55">
                                   <!-- <input type="hidden" name="is_saved" value="1" /> -->
                                    <button type="submit" class="btn btn-primary btn-icon-anim" style="margin-top: 10px;">
                                        CompletedSave
                                    </button>
                                </div>
                            </div>
                            @else
                                <div class="form-group col-md-2" style="margin-right: -10px">
                                    <a href="{{route('retrieves.index')}}" class="btn btn-default btn-icon-anim mt-30">
                                        <span>Back To Retrieve Page</span>
                                        <i class="fa fa-ban"></i>
                                    </a>
                                </div>
                        </form>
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
        /*
        function reloadPiecetable(piece){
            //Return
            let returnArray = getReturnStatus(piece);
            $('table#piece_table tbody tr:eq(25) td').html(returnArray[0]);
            $('table#piece_table tbody tr:eq(26) td').html(returnArray[1]);

            $('table#piece_table').removeClass('hide').slideDown('slow');
        }
        */

        /*

        function getReturnStatus(piece) {
            let fieldsArr = [];

            if (piece.return_date) {
                fieldsArr.push(`<i class="fa fa-check-circle fa-2x text-success"
                   title="Returned At ${piece.return_date} By: ${piece.return_user ? piece.return_user.name : ''}"></i>`)
            } else if (piece.delivery_qc_status_id == 1 && !piece.return_date) {
                fieldsArr.push(`
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_complete">
                    <i class="fa fa-check"></i>
                </button>`)
            } else {
                fieldsArr.push(`
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                    <i class="fa fa-hourglass-half"></i>
                </button>`)
            }

            //Return QC check
            if (piece.return_qc_status_id === null) {
                fieldsArr.push(piece.return_date && piece.return_by ? `
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_qc">
                    <i class="fa fa-check"></i>
                </button>` : `
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                    <i class="fa fa-hourglass-half"></i>
                </button>`)
            } else if (piece.return_qc_status_id == 1) {
                fieldsArr.push(piece.return_by ? `
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_qc">
                    <i class="fa fa-check"></i>
                </button>` : `
                <button class="btn btn-primary btn-icon-anim btn-square btn-xsm" disabled>
                    <i class="fa fa-check-circle "></i>
                </button>`)
            } else if (piece.return_qc_status_id == 2) {
                fieldsArr.push(`<i class="fa fa-times-circle fa-2x text-danger"
                   title="QC Rejected at ${piece.return_qc_date}, by ${piece.return_qc_inspector.name}, Notes : ${piece.return_qc_note}"></i>`)
            } else if (piece.return_qc_status_id == 3) {
                fieldsArr.push(`
                <button data-piece_id="${piece.id}" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn_return_qc"
                        title="QC put piece Onhold at ${piece.return_qc_date}, by ${piece.return_qc_inspector.name}, Notes : ${piece.return_qc_note}">
                    <i class="fa fa-pause"></i>
                </button>`)
            } else if (piece.return_qc_status_id == 4) {
                fieldsArr.push(`
                <button data-piece_id="${piece.id}" class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_return_qc"
                        title="QC returned piece to fitup at ${piece.return_qc_date}, by ${piece.return_qc_inspector.name}, Notes : ${piece.return_qc_note}"
                        ${piece.return_date ? '' : 'disabled'}>
                <i class="fa fa-repeat"></i>
                </button>`)
            }
            return fieldsArr;
        }
        */

        $(document).ready(function(){
            /*
            $('body').on('click', 'button.btn_return_complete', function () {
                let actionType  = '';
                let piece_id    = $(this).data('piece_id');
                if ($(this).hasClass('btn_return_complete')) {
                    actionType = 'return';
                }
                let dataObject = {
                    id      : piece_id,
                    action  : actionType
                }

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url:  "",
                    dataType: 'json',
                    type: 'POST',
                    data: dataObject,
                    beforeSend: function () {
                        blockElement($('body'));
                    },
                    success: function (data) {
                        if (data.success) {
                            showSuccess("Success", data.message);
                            if($('#pieces_table').length===1){
                                reloadPiecesTable($('#pieces_table').DataTable(), data.building, data.pieces, data.status);
                            }else if($('#piece_table').length===1){
                                reloadPiecetable(data.pieces[0])
                            }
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
            }
            */

            /*
            $('body').on('click','button.btn_return_qc', function () {
                let actionType = '';
                let piece_id = $(this).data('piece_id');
                if ($(this).hasClass('btn_return_qc')) {
                    actionType = 'return';
                }
                $('input#inscpect_piece_id').val(piece_id);
                $('input#inscpect_action').val(actionType);
                $('div#piece_qc_inspection_modal').modal();
            });
            */

            /*
            $('button#btn_submit_inspect_action').click(function () {
                let dataObj = {
                    id: $('input#inscpect_piece_id').val(),
                    action: $('input#inscpect_action').val(),
                    inspection: $('select#sel_inspect_status').val(),
                    qc_status_notes: $('#qc_status_notes').val()
                };

                /*
                if($('#piece_table').length===0){
                    dataObj.status_id   = localStorage.getItem('status_id')
                }
                */
            /*

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: " ",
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

                            if($('#pieces_table').length===1){
                                reloadPiecesTable($('#pieces_table').DataTable(), data.building, data.pieces, data.status);
                            }
                            */
                            /*
                            else if($('#piece_table').length===1){
                                reloadPiecetable(data.pieces[0])
                            }
                            */

                            /*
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
            */



            $('button.frm_del_vtype_submit').click(function(){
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
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });


            $('#frm_get_delivery_pieces').submit(function(e){
                e.preventDefault();
                var deliver_id = $('select#deliver_id').val();
                if(deliver_id)
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url:'{{route('delivery.pieces')}}',
                        dataType: 'json',
                        type: 'POST',
                        data: {deliver_id, },
                        beforeSend: function(){
                            blockElement($('body'));
                            $('div#rtrv_pices_tbl table tbody').empty();
                        },
                        success: function(res) {
                            if (res.length) {
                                res.forEach((element, index) => {
                                    $('div#rtrv_pices_tbl table tbody').append(`
                                  <tr>
                                    <td>${index + 1}</td>
                                    <td>
                                        <input type="checkbox" class="chk_retrieve_piece" name="piece_id[]" value="${element.id}" />
                                    </td>
                                    <td>
                                        <label for="internal_company">${element.barcode}</label>
                                    </td>
                                    <td>
                                        <label for="internal_company">${element.mark.name}</label>
                                    </td>
                                    <td>
                                        <label for="internal_company">${element.mark.length}</label>
                                    </td>
                                    <td>
                                        <label for="internal_company">${element.mark.weight}</label>
                                    </td>
                                    <td>
                                        <label for="internal_company">${element.mark.area}</label>
                                    </td>
                                    <td>
                                        <label for="internal_company">${element.status.name}</label>
                                    </td>
                                    <td>
                                        <label for="internal_company">${element.mark.building.name}</label>
                                    </td>
                                </tr>
                                    `);
                                });
                                $('input#pc_retrieve_dv_id').val(deliver_id);
                                $('div#rtrv_pices_tbl').removeClass('hide').slideDown();
                            }else{
                                showWarning('Warning','There is no Pieces available to retrieve');
                            }
                        },
                        error: function() {
                            showError('error','Unexpected error occurred');
                        },
                        complete:function(){
                            $('body').unblock();
                        }
                    });
            });

            $('input#chk_all_pieces').click(function (e) {
                let status = $(this).is(':checked');
                $('input.chk_retrieve_piece').prop('checked',status)
            });

            $('body').on('change','input.chk_retrieve_piece',function () {
                $('input#chk_all_pieces').prop('checked', !$('input.chk_retrieve_piece:not(:checked)').length);
            });
        });


    </script>
@endsection
