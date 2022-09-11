
<form action="{{route('deliveries.showPieces')}}" method="post" id="frmGetDvPieces">
    @csrf
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Select Zone')}}</label>
            <select  class="optional" required name="zone_id" id="zone_id">
                <option value=""></option>
            @foreach ($delivery->job->zones  as $zone)
                <option value="{{$zone->id}}">{{$zone->name}}</option>
            @endforeach
            </select>
        </div>

        <div class="form-group col-md-4">
            <label class="control-label mb-10 text-left">{{__('Select Building')}}</label>
            <select  class="select2" required name="building_id" id="building_id">
             {{-- @foreach ($delivery->job->zones->first()->buildings as $building)
                <option value="{{$building->id}}">{{$building->name}}</option>
            @endforeach --}}
            </select>
        </div>
        <div class="form-group col-md-2">
            <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Show</button>
        </div>
    </div>
</form>


<form action="{{route('deliveryPiece.store',$delivery->id)}}" method="post" id="frm_add_delivery_pieces">
    @csrf
    <div class="row">
        <div class="col-md-12">
            <div class="table-wrap hide" id="delivery_pieces_div">
                <div class="table-responsive">
                    <table class="table table-condensed table-hover table-bordered display txt-center" >
                        <thead class="bg-primary txt-light">
                        <tr>
                            <th>#</th>
                            <th style="width: 10%"><input type="checkbox" id="chk_all_delivery_pieces"></th>
                            <th>Code</th>
                            <th>Mark Name</th>
                            <th>Profile</th>
                            <th>Size</th>
                            <th>Length</th>
                            <th>Area</th>
                            <th>Weight</th>

                        </tr>
                        </thead>

                        <tbody>
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-primary btn-icon-anim mt-30">Add</button>
            </div>
        </div>
    </div>
</form>











