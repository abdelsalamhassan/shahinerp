
<form action="{{route('packing.showPieces')}}" method="post" id="frmGetDvPieces">
    @csrf
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.Select Zone')}}</label>
            <select  class="optional" required name="zone_id" id="zone_id">
                <option value=""></option>
            @foreach ($packing->job->zones  as $zone)
                <option value="{{$zone->id}}">{{$zone->name}}</option>
            @endforeach
            </select>
        </div>

        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('production::production.Select Building')}}</label>
            <select  class="select2" required name="building_id" id="building_id">
            </select>
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Piece Mark')}}</label>
            <select  class="select2 optional"  name="mark_id" id="mark_id">
            </select>
        </div>
        <div class="form-group col-md-2">
            <button type="submit" class="btn btn-primary btn-icon-anim mt-30">{{__('production::production.Show')}}</button>
        </div>
    </div>
</form>


<form action="{{route('packingPiece.savePackingPiece',$packing->id)}}" method="post" id="frm_add_packing_pieces">
    @csrf
    <div class="row">
        <div class="col-md-12">
            <div class="table-wrap hide" id="packing_pieces_div">
                <div class="table-responsive">
                    <table id="packing_pieces_table" class="table table-condensed table-hover table-bordered display txt-center" >
                        <thead class="bg-primary txt-light">
                        <tr>
                            <th>#</th>
                            <th style="width: 10%"><input type="checkbox" id="chk_all_packing_pieces"></th>
                            <th>{{__('production::production.Code')}}</th>
                            <th>{{__('production::production.Mark Name')}}</th>
                            <th>{{__('production::production.Profile')}}</th>
                            <th>{{__('production::production.Size')}}</th>
                            <th>{{__('production::production.Length')}}</th>
                            <th>{{__('production::production.Area')}}</th>
                            <th>{{__('production::production.Weight')}}</th>

                        </tr>
                        </thead>

                        <tbody>
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Update</button>
            </div>
        </div>
    </div>
</form>











