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
                        <h6 class="panel-title txt-dark">Insert New Foreman</h6>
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
                            <form action="{{ route('foremen.update',$foreman->id)}}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('Update Foreman')}}</label>
                                    <select name="user_id" id="user_id" class="select2" required>

                                        @forelse($users as $user)

                                            <option value="{{$user->id}}"

                                                    @if($user->id == $foreman->user_id || $user->id == old('user_id') )

                                                    selected
                                                    @endif>

                                                {{ $user->name }}

                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>

                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('Update Area')}}</label>
                                    <select name="area_id" id="area_id" class="select2" required>

                                        @forelse($areas as $area)

                                            <option value="{{$area->id}}"

                                                    @if($area->id == $foreman->area_id || $area->id == old('area_id') )

                                                    selected
                                                    @endif>

                                                {{ $area->ar_name }}

                                            </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-icon-anim mt-30"><span>Update Foreman</span>
                                        <i class="fa fa-floppy-o"></i>
                                    </button>
                                    <a href="{{route('foremen.index')}}" class="btn btn-default btn-icon-anim mt-30">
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
    <!-- /Form Row -->
@endsection


