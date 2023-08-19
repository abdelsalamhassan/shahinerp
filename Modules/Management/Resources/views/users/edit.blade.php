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
                        <h6 class="panel-title txt-dark">Edit User Group</h6>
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
                            <form action="{{url('/management')}}/users/{{$user->id}}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="name" class="control-label mb-10 text-left">{{ __('Name') }}</label>
                                    <input id="name" type="text" class="form-control" name="name" value="{{ $user->name }}" required autofocus>
                                </div>

                                <div class="form-group">
                                    <label for="email" class="control-label mb-10 text-left">{{ __('E-Mail Address') }}</label>
                                    <input id="email" type="email" class="form-control input-sm" name="email" value="{{ $user->email }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="user_groups" class="control-label mb-10 text-left">{{ __('User Group') }}</label>
                                    <select class="form-control select2" id="user_groups" name="user_groups[]" multiple>
                                        @foreach($groups as $group)
                                            <option value="{{$group->id}}" @if(is_array($user->groupsIds())&& in_array($group->id,$user->groupsIds())) selected @endif>{{$group->group_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">Save Data</button>
                                    <a href="{{url('/management')}}/users" class="btn btn-default ml-10 btn-icon-anim">
                                        Cancel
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

@section('addScripts')
    <script>
        $(document).ready(function(){
            /* Select2 Init*/
            $(".select2").select2();
        });
    </script>
@endsection
