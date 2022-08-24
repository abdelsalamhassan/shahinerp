@extends('layouts.main')

@section('pageContent')

@if(!$delivery->saved_at)
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Pieces Deliveried</h6>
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
                        <div class="form-wrap">
                            @include('production::deliveries.piecesForm')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->
@endif
        <!-- //DataTable Row-->

        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark" style="direction: ltr !important;">Items of delivery : <span class="text-danger bolder">{{$delivery->delivery_note_number}}</span>, for Job : <span class="text-danger bolder">{{$delivery->job->contract->Name}}</span></h6>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">
                                <div class="table-responsive">
                                    <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                        <thead class="bg-primary txt-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Code</th>
                                                <th>Mark Name</th>
                                                <th>Profile</th>
                                                <th>Size</th>
                                                <th>Length</th>
                                                <th>Area</th>
                                                <th>Weight</th>
                                                <th>Qc Action</th>
                                                <th>Status</th>
                                                <th style="width: 10%">Options</th>
                                            </tr>
                                        </thead>
    
                                        <tbody>
                                            @foreach($delivery->pieces as $item)
                                            <tr>
                                                <td>{{$loop->iteration}}</td>
                                                <td >{{$item->barcode}}</td>
                                                <td>{{$item->mark->name}}</td>
                                                <td>{{$item->mark->profileName->name}}</td>
                                                <td>{{$item->mark->profileSize->name}}</td>
                                                <td>{{$item->mark->length}}</td>
                                                <td>{{$item->mark->area}}</td>
                                                <td>{{$item->mark->weight}}</td>
                                                <td>
                                                    <a href="{{route('deliveries.editQcStatus',$item->id)}}">
                                                        <button type="button" class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-flag-checkered"></i>
                                                        </button>
                                                    </a>
                                                </td>
                                                <td>{{$item->deliveryQcStatus->status_name_en}}</td>
                                                {{-- <td>..</td> --}}
                                                <td>
                                                    @if(!$delivery->saved_at)
                                                    <form class="inline-block frm_del_vtype" method="post" action="{{route('deliveryPiece.destroy',[$delivery->id,$item->id])}}">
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
                                            @endforeach
                                       
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            @if(!$delivery->saved_at)
                            <form action="{{route('deliveries.saveDelivery',$delivery->id)}}" method="post" id="frmGetDvPieces">
                                @csrf
                                <div class="row">
                                    <div class="col-md-3"></div>
                                    <div class="form-group col-md-5 mt-25">
                                        <textarea name="notes" id="delivery_notes" class="form-control" placeholder="Notes...">{{old('notes')??$delivery->notes}}</textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-5"></div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary btn-icon-anim">Save Deliveries</button>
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

@section('addScripts')
    <script>
        $(document).ready(function(){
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

            

            $('#zone_id').change(function() {
                var zone_id = $(this).val();
                $("#building_id").empty();
                if(zone_id){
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
                }
            });

            $('#frmGetDvPieces').submit(function(e) {
                e.preventDefault();
                var url = $(this).attr('action');
                var building_id = $('#building_id').val();
                if(building_id)
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url,
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        building_id,
                    },
                    beforeSend: function() {
                        blockElement($('body'));
                        $('div#delivery_pieces_div table tbody').empty();
                    },
                    success: function(res) {
                        if(res.length){
                            res.forEach((piece, index) => {
                                $('div#delivery_pieces_div table tbody').append(`
                                    <tr>
                                        <td>${index+1}</td>
                                        <td><input type="checkbox" class="chk_delivery_piece" name="piece_id[]" value="${piece.id}"></td>
                                        <td>${piece.barcode}</td>
                                        <td>${piece.mark.name}</td>
                                        <td>${piece.mark.profile_name.name}</td>
                                        <td>${piece.mark.profile_size.name}</td>
                                        <td>${piece.mark.length}</td>
                                        <td>${piece.mark.area}</td>
                                        <td>${piece.mark.weight}</td>
                                    </tr>
                                `);
                            });
                            $('div#delivery_pieces_div').removeClass('hide').slideDown();
                        }else{
                            showWarning("Warning","No Pieces available");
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

            $('form#frm_add_delivery_pieces').submit(function(e){
                e.preventDefault();
                let selected = $('input.chk_delivery_piece:checked').length;
                if(selected>=1){
                    $(this).unbind('submit').submit();
                }else{
                    showError('Error','Please select pieces to deliver');
                }
            });

            $('input#chk_all_delivery_pieces').change(function(e){
                let status = $(this).is(':checked');
                $('input.chk_delivery_piece').prop('checked',status);
            });

            $('body').on('change','input.chk_delivery_piece',function(){
                console.log($('input.chk_delivery_piece:not(:checked)').length);
                $('input#chk_all_delivery_pieces').prop('checked',$('input.chk_delivery_piece:not(:checked)').length?false:true)
                
            });
        });
    </script>
@endsection
