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
                        <h6 class="panel-title txt-dark">Add New Piece Mark</h6>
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

                            <div class="col-sm-12">
                                <div class="panel panel-default border-panel card-view">
                                    <div class="panel-wrapper collapse in">
                                        <div class="panel-body">
                                            <div class="form-wrap">
                                                <div class="form-body">
                                                    <form action="{{route('pieceMarks.update',$mark)}}" method="post">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="row">
                                                            <div class="form-group  col-md-3">
                                                                <label class="control-label mb-10 text-left">{{__('Building Name')}}</label>
                                                                <select name="building_id" id="building_id" class="optional" required>
                                                                    <option value=""></option>
                                                                    @forelse($buildings as $building)
                                                                        <option value="{{$building->id}}" @if($building->id == $mark->building->id) selected @endif>{{ $building->name }}</option>
                                                                    @empty
                                                                    @endforelse
                                                                </select>
                                                            </div>
                                                            <div class="form-group  col-md-3">
                                                                <label class="control-label mb-10 text-left">{{__('Profile Name')}}</label>
                                                                <select name="profile_name_id" id="profile_name_id" class="optional" required>
                                                                    <option value=""></option>
                                                                    @forelse($profileNames as $profile)
                                                                        <option value="{{$profile->id}}" @if($profile->id == $mark->profileName->id) selected @endif>{{ $profile->name }}</option>
                                                                    @empty
                                                                    @endforelse
                                                                </select>
                                                            </div>
                                                            <div class="form-group  col-md-3">
                                                                <label class="control-label mb-10 text-left">{{__('Profile Size')}}</label>
                                                                <select name="profile_size_id" id="profile_size_id" class="optional" required>
                                                                    <option value=""></option>
                                                                    @forelse($profileSizes as $size)
                                                                        <option value="{{$size->id}}" @if($size->id == $mark->profileSize->id) selected @endif>{{ $size->name }}</option>
                                                                    @empty
                                                                    @endforelse
                                                                </select>
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label class="control-label mb-10 text-left">Mark Name</label>
                                                                <input  name="name" type="text" class="form-control input-sm" value="{{ $mark->name}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-md-3">
                                                                <label class="control-label mb-10 text-left">{{__('Lenght (mm/Piece)')}}</label>
                                                                <input id="length" name="length" type="number" min="1" step="1" class="form-control input-sm" value="{{ $mark->length}}" required>
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                                <label class="control-label mb-10 text-left">{{__('Area (M2/Piece)')}}</label>
                                                                <input id="area" name="area" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ $mark->area}}" required>
                                                            </div>

                                                            <div class="form-group col-md-3">
                                                                <label class="control-label mb-10 text-left">{{__('Weight (KG/Piece)')}}</label>
                                                                <input id="weight" name="weight" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ $mark->weight }}" required>
                                                            </div>
                                                            <div class="form-group col-md-1.5 mt-30 mr-30 ">
                                                                <label class="control-label text-right block pull-left">
                                                                    <ul>
                                                                        <li class="list-group-item node-permissions_treeview">
                                                                            <input name="is_painted" type="checkbox" value="1" @if ($mark->is_painted) checked @endif>
                                                                            {{ __(' Need Painting') }}
                                                                        </li>
                                                                    </ul>
                                                                </label>
                                                            </div>

                                                            <div class="form-group col-md-1.5 mt-30 mr-30 ">
                                                                <label class="control-label text-right block pull-left">
                                                                    <ul>
                                                                        <li class="list-group-item node-permissions_treeview">
                                                                            <input name="is_galvanized" type="checkbox" value="1" @if ($mark->is_galvanized) checked @endif>
                                                                            {{ __('  Need Galvanization') }}
                                                                        </li>
                                                                    </ul>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col-md-1.5 mt-30 mr-30 ">
                                                                <label class="control-label text-right block pull-left">
                                                                    <ul>
                                                                        <li class="list-group-item node-permissions_treeview">
                                                                            <input name="is_fitup" type="checkbox" value="1" @if ($mark->is_fitup) checked @endif>
                                                                            {{ __('  Need Fit-Up') }}
                                                                        </li>
                                                                    </ul>
                                                                </label>
                                                            </div>

                                                            <div class="form-group col-md-3">
                                                                <div class="form-group mt-5 mr-30">
                                                                    <button type="submit"  class="btn btn-primary btn-icon btn-icon-anim">Edit Piece Mark</button>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@stop
