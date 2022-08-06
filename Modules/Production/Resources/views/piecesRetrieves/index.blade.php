@extends('layouts.main')

@section('pageContent')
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


    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">PiecesRetrieve Details</h6>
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
                                        <th>Deliver Number</th>

                                        <th>Piece BarCode</th>
                                        <th>Piece Mark Name</th>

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
                                            <td>{{$piecesRetrieve->deliver->user->name}}</td>

                                            <td>{{$piecesRetrieve->created_at}}</td>
                                            <td>
                                                <a href="{{route('piecesRetrieves.edit',$piecesRetrieve->id)}}">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vtype" method="post" action="{{route('piecesRetrieves.delete',$piecesRetrieve->id)}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <form action="{{ route('completedSaved',$retrieve->id) }}" method="POST">
                            {{ csrf_field() }}
                            {{ method_field('PATCH') }}
                            <div class="row">

                                <div class="form-group col-md-4"></div>
                                <div class="form-group col-md-4 mt-15">
                                    <textarea name="notes" id="notes" class="form-control" rows="3" style="resize: none;" placeholder="{{$retrieve->notes??'Notes...'}}">{{$retrieve->notes}}</textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-5"></div>
                                <div class="form-group col-md-2 ml-55">
                                        <input type="hidden" name="is_saved" value="1" />
                                        <button type="submit" class="btn btn-primary btn-icon-anim" style="margin-top: 10px;">CompletedSave</button>
                                </div>
                            </div>
                        </form>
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
                        data: {
                            deliver_id,
                        },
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
                                        <input type="checkbox" name="piece_id[]" value="${element.id}" />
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
                console.log(status)
                $(this).closest('table').find('tbody input[type="checkbox"]').attr('checked',status)
            });
        });
    </script>
@endsection
