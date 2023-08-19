@extends('layouts.main')

@section('addStyles')
    <style>
        img.user-img-preview{
            width: 75px !important;
            height: 75px !important;
        }
    </style>
@endsection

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
                        <h6 class="panel-title txt-dark">Add New System User</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15 collapsed" data-toggle="collapse" href="#collapse_1" aria-expanded="false">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div  id="collapse_1" class="panel-wrapper collapse">
                    <div  class="panel-body">
                        <div class="form-wrap">
                            <form method="POST" action="{{url('/management')}}/users">
                                @csrf
                                <div class="form-group">
                                    <label for="name" class="control-label mb-10 text-left">{{ __('Name') }}</label>
                                    <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required autofocus>
                                </div>

                                <div class="form-group">
                                    <label for="email" class="control-label mb-10 text-left">{{ __('E-Mail Address') }}</label>
                                    <input id="email" type="email" class="form-control input-sm" name="email" value="{{ old('email') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="user_groups" class="control-label mb-10 text-left">{{ __('User Group') }}</label>
                                    <select class="form-control select2" id="user_groups" name="user_groups[]" multiple>
                                    @foreach($groups as $group)
                                        <option value="{{$group->id}}" @if(is_array(old('user_groups'))&& in_array($group->id,old('user_groups'))) selected @endif>{{$group->group_name}}</option>
                                    @endforeach
                                    </select>
                                </div>

                                <div class="form-group mb-0">
                                    <div class="col-md-6 offset-md-4">
                                        <button type="submit" class="btn btn-primary">
                                            {{ __('Register') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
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
                        <h6 class="panel-title txt-dark">List Of System Users</h6>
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
                                            <th>User Full Name</th>
                                            <th>User E-mail</th>
                                            <th>User Status</th>
                                            <th>User Groups</th>
                                            {{--<th>Profile Picture</th>--}}
                                            <th>Created At</th>
                                            <th>Options</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($users as $user)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$user->name}}</td>
                                            <td>{{$user->email}}</td>
                                            <td>
                                                @if($user->is_active)
                                                    <span class="txt-success font-weight-bold" >{{__('Active')}}</span>
                                                @else
                                                    <span class="txt-danger font-weight-bold" >{{__('Inactive')}}</span>
                                                @endif
                                            </td>
                                            <td>
                                            @foreach($user->groups as $group)
                                                <span class="label label-success">{{$group->group_name}}</span>
                                                @if(!$loop->last)
                                                    <br />
                                                    @endif
                                                @endforeach
                                            </td>
                                            {{--<td><img src="{{($user->profile_pic)?url(Storage::url($user->profile_pic)):asset('img/profile.jpg')}}" alt="user_profile_pic" class="img-thumbnail user-img-preview"/></td>--}}
                                            <td>{{$user->created_at}}</td>
                                            <td>
                                                <a href="{{url('/management')}}/users/{{$user->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm" title="Edit user info">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                @if($user->name != 'admin')
                                                    @if($user->is_active)
                                                    <form class="inline-block" method="post" action="{{url('/management')}}/users/{{$user->id}}/deactivate">
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger btn-icon-anim btn-square btn-xsm btn-deactivate-user" title="Deactivate User">
                                                            <i class="fa fa-ban"></i>
                                                        </button>
                                                    </form>
                                                    @else
                                                    <form class="inline-block" method="post" action="{{url('/management')}}/users/{{$user->id}}/activate">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success btn-icon-anim btn-square btn-xsm btn-activate-user" title="Activate User">
                                                            <i class="fa fa-check"></i>
                                                        </button>
                                                    </form>
                                                    @endif
                                                @endif
                                                @if($user->is_active)
                                                    <form class="inline-block" method="post" action="{{url('/management')}}/users/{{$user->id}}/resetPassword">
                                                        @csrf
                                                        <button type="submit" class="btn btn-warning btn-icon-anim btn-square btn-xsm btn-reset-user-pass" title="Reset Password">
                                                            <i class="fa fa-key"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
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

            $('button.btn-activate-user').click(function (e) {
                e.preventDefault();
                confirm($(this), 'Are you sure you want to activate user ?', '');
            });

            $('button.btn-deactivate-user').click(function (e) {
                e.preventDefault();
                confirm($(this), 'Are you sure you want to deactivate user ?', '');
            });

            $('button.btn-reset-user-pass').click(function (e) {
                e.preventDefault();
                confirm($(this), 'Are you sure you want to reset user password ?', '');
            });
        });
    </script>
@endsection
