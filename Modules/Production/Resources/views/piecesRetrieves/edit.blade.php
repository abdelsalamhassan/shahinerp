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
                        <h6 class="panel-title txt-dark">Editting PieceRetrieve</h6>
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

                            <form action="{{route('piecesRetrieves.update',$pieceRetrieve->id)}}" method="post">
                                @csrf
                                @method('put')
                                <div class="form-group col-md-4">

                                    <label class="control-label mb-10 text-left">{{__('Select Deliver  اختر طلبيه التسليم')}}</label>

                                    <select name="deliver_id" id="deliver_id" class="select2" required>

                                        @forelse($delivers as $deliver)

                                            <option value="{{$deliver->id}}"

                                                    @if($deliver->id == $pieceRetrieve->deliver_id)

                                                    selected
                                                    @endif>

                                                {{ $deliver->deliver_number }}

                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                    <br><br><br><br>

                                    <label class="control-label mb-10 text-left">{{__('Select Retrieve  اختر المرتجع')}}</label>

                                    <select name="retrieve_id" id="retrieve_id" class="select2" required>

                                        @forelse($retrieves as $retrieve)

                                            <option value="{{$retrieve->id}}"

                                                    @if($retrieve->id == $pieceRetrieve->retrieve_id)

                                                    selected
                                                    @endif>

                                                {{ $retrieve->return_number }}

                                            </option>
                                        @empty
                                        @endforelse
                                    </select>

                                    <br><br><br><br>

                                    <label class="control-label mb-10 text-left">{{__('Select Piece BarCode  اخترالباركودوالمارك للقطعه')}}</label>

                                    <select name="retrieve_id" id="retrieve_id" class="select2" required>

                                        @forelse($pieces as $piece)

                                            <option value="{{$piece->id}}"

                                                    @if($piece->id == $pieceRetrieve->piece_id)

                                                    selected
                                                    @endif>

                                                {{ $piece->barcode }}-{{$piece->mark_id}}

                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-icon-anim mt-30"><span>Update PiecesRetrieve</span><i class="fa fa-floppy-o"></i></button>
                                    <a href="{{route('piecesRetrieves.index')}}" class="btn btn-default btn-icon-anim mt-30">
                                        <span>Cancel</span>
                                        <i class="fa fa-ban"></i>
                                    </a>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection