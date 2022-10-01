
            <div class="col-sm-12">
                <div class="panel panel-default border-panel card-view">
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">

                            <div class="form-wrap">
                                <div class="form-body">
                                    <form action="{{route('pieceMarks.store')}}" method="post">
                                        @csrf
                                        <div class="row">
                                            <div class="form-group  col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
                                                <select name="building_id" id="building_id" class="optional" required>
                                                    <option value=""></option>
                                                    @forelse($buildings as $building)
                                                    <option value="{{$building->id}}" @if($building->id == old('building_id')) selected @endif>{{ $building->name }}</option>
                                                @empty
                                                @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group  col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('Profile Name')}}</label>
                                                <select name="profile_name_id" id="profile_name_id" class="optional" required>
                                                    <option value=""></option>
                                                @forelse($profileNames as $profile)
                                                    <option value="{{$profile->id}}" @if($profile->id == old('profile_name_id')) selected @endif>{{ $profile->name }}</option>
                                                @empty
                                                @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group  col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('Profile Size')}}</label>
                                                <select name="profile_size_id" id="profile_size_id" class="optional" required>
                                                    <option value=""></option>
                                                @forelse($profileSizes as $size)
                                                    <option value="{{$size->id}}" @if($size->id == old('profile_size_id')) selected @endif>{{ $size->name }}</option>
                                                @empty
                                                @endforelse
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">Mark Name</label>
                                                <input  name="name" type="text" class="form-control input-sm" value="{{ old('name') }}" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('Lenght (mm/Piece)')}}</label>
                                                <input id="length" name="length" type="number" min="1" step="1" class="form-control input-sm" value="{{ old('length')}}" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('Area (M2/Piece)')}}</label>
                                                <input id="area" name="area" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ old('area')}}" required>
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label class="control-label mb-10 text-left">{{__('Weight (KG/Piece)')}}</label>
                                                <input id="weight" name="weight" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ old('weight') }}" required>
                                            </div>

                                            <div class="form-group  mt-30 mr-30 ">
                                                <label class="control-label text-right block pull-left">
                                                    <ul>
                                                        <li class="list-group-item node-permissions_treeview">
                                                            <input name="is_painted" type="checkbox" value="1">
                                                            {{ __('Need Painting') }}
                                                        </li>
                                                    </ul>
                                                </label>
                                            </div>
                                            <div class="form-group  mt-30 mr-30 ">
                                                <label class="control-label text-right block pull-left">
                                                    <ul>
                                                        <li class="list-group-item node-permissions_treeview">
                                                            <input name="is_galvanized" type="checkbox" value="1">
                                                            {{ __('Need Galvanization') }}
                                                        </li>
                                                    </ul>
                                                </label>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="form-group  mt-25 mr-30 ">
                                                <label class="control-label text-right block pull-left">
                                                    <ul>
                                                        <li class="list-group-item node-permissions_treeview">
                                                            <input name="is_fitup" type="checkbox" value="1">
                                                            {{ __('Need Fit-Up') }}
                                                        </li>
                                                    </ul>
                                                </label>
                                            </div>
                                            <div class="form-group  col-md-3">
                                                <div class="form-group mt-5 mr-30">
                                                <button type="submit"  class="btn btn-primary btn-icon btn-icon-anim">Add New Piece Mark</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

