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


                <div class="row">
                <div  id="collapse_1" class="panel-wrapper collapse in">

                    <div  class="panel-body">

                        <div class="form-wrap">

                            <form action="{{route('piecesRetrieves.update',$pieceRetrieve->id)}}" method="post">
                                @csrf
                                @method('put')
                                <div class="form-group col-md-4">

                                    <label class="control-label mb-10 text-left">{{__('Select Deliver')}}</label>

                                    <select name="deliver_id" id="deliver_id" class="select2" required>

                                        @forelse($delivers as $deliver)

                                            <option value="{{$deliver->id}}"

                                                    @if($deliver->id == $pieceRetrieve->deliver_id)

                                                    selected
                                                    @endif>

                                                {{ $deliver->delivery_note_number }}

                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>

                                <div class="form-group col-md-2" >
                                    <button id="btnView" class="btn btn-success btn-icon-anim mt-30">
                                        <span>View Pieces Details</span>
                                    </button>
                                </div>
                                <div class="form-group col-md-2">
                                    <a href="{{route('piecesRetrieves.index',$pieceRetrieve->id)}}" class="btn btn-default btn-icon-anim mt-30">
                                        <span>Cancel</span>
                                        <i class="fa fa-ban"></i>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                </div>



                                <div class="row" id="tableView" style="">
                                    <form action="{{route('piecesRetrieves.store',$retrieve->id)}}" method="post">
                                        @csrf
                                        <input type="hidden" name="delivery_id" id="pc_retrieve_dv_id">
                                        <!-- DataTable Row -->

                                        <div class="col-md-12 col-sm-12">
                                            <div class="table-wrap hide" id="rtrv_pices_tbl">
                                                <div class="table-responsive">
                                                    <table id="" class="table table-condensed table-hover table-bordered display txt-center">
                                                        <thead class="bg-primary txt-light">
                                                        <tr>
                                                            <th>#</th>
                                                            <th><input type="checkbox" id="chk_all_pieces"></th>
                                                            <th>Barcode</th>
                                                            <th>Mark Name</th>
                                                            <th>Length</th>
                                                            <th>Weight</th>
                                                            <th>Area</th>
                                                            <th>Status</th>
                                                            <th>Building</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        {{--@forelse($pieces as $piece)
                                                            <tr>
                                                                <td>{{$loop->iteration}}</td>
                                                                <td>
                                                                    <input type="checkbox" name="piece_id[]" id="company" value="company"
                                                                           style="vertical-align:middle; cursor: pointer;"/>&nbsp;
                                                                </td>
                                                                <td>
                                                                    <label for="internal_company">{{$piece->barcode}}</label>
                                                                </td>
                                                                <td>
                                                                    <label for="internal_company">{{$piece->mark->name}}</label>
                                                                </td>
                                                                <td>
                                                                    <label for="internal_company">{{$piece->mark->length}}</label>
                                                                </td>
                                                                <td>
                                                                    <label for="internal_company">{{$piece->mark->weight}}</label>
                                                                </td>
                                                                <td>
                                                                    <label for="internal_company">{{$piece->mark->area}}</label>
                                                                </td>
                                                                <td>
                                                                    <label for="internal_company">{{$piece->status->name}}</label>
                                                                </td>
                                                                <td>
                                                                    <label for="internal_company">{{$piece->mark->building->name}}</label>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                        @endforelse--}}
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <div class="form-group">
                                                    <button type="submit" class="btn btn-primary btn-icon-anim mt-30">
                                                        <span>Update PiecesRetrieve</span><i class="fa fa-floppy-o"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                        </div>
                    </div>
                 </div>
@endsection