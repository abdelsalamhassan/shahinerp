<div class="row">
    <form action="{{route('piecesRetrieves.store',$retrieve->id)}}" id="frm_get_delivery_pieces" method="post">
        @csrf
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.select_deliver')}}</label>
            <select name="deliver_id" id="deliver_id" class="select2" required>

                @forelse($retrieve->job->deliveries as $deliver)

                    <option value="{{$deliver->id}}"

                            @if($deliver->id == old('deliver_id'))

                            selected
                            @endif>

                        {{$deliver->delivery_note_number }}

                    </option>
                @empty
                @endforelse
            </select>
        </div>
        <div class="form-group col-md-2" >
           <button type="submit" id="btnView" class="btn btn-success btn-icon-anim mt-30">
                   <span>{{__('production::production.view_pieces_details')}}</span>
          </button>
        </div>
        <div class="form-group col-md-2" style="margin-right: -110px">
            <a href="{{route('retrieves.index')}}" class="btn btn-default btn-icon-anim mt-30">
                <span>{{__('production::production.back_to_retrieve_page')}}</span>
                <i class="fa fa-ban"></i>
            </a>
        </div>
    </form>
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
                                <th>{{__('production::production.barCode')}}</th>
                                <th>{{__('production::production.mark_name')}}</th>
                                <th>{{__('production::production.length')}}</th>
                                <th>{{__('production::production.weight')}}</th>
                                <th>{{__('production::production.area')}}</th>
                                <th>{{__('production::production.status')}}</th>
                                <th>{{__('production::production.building')}}Building</th>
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

                    <div class="form-group col-md-2">
                        <button type="submit" class="btn btn-primary btn-icon-anim mt-30">
                            <span>{{__('production::production.add_piecesRetrieve')}}Add PiecesRetrieve</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
</div>
