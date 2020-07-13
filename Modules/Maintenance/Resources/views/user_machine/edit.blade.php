@extends('layouts.main')

@section('pageContent')
    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.edit_supervisor')}}</h6>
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
                        <form action="{{url('/maintenance')}}/user_machines/{{$user_machine->id}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for=""> {{__('maintenance::maintenance.machine_description')}}</label>
                                <select name="maintenance_machine_id" id="maintenance_machine_id" class="select2" style="direction: ltr" required>
                                    <option value="">Pick One</option>
                                    @forelse($machines as $machine)
                                        <option value="{{$machine->id}}" {{$machine->id == $user_machine->maintenance_machine_id ? 'selected' : ''}} >{{$machine->machine_description}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group">
                                <label for=""> {{__('maintenance::maintenance.supervisors')}}  </label>
                                <select name="added_by" id="added_by" class="select2" style="direction: ltr"  >
                                    <option value="">{{__('maintenance::maintenance.choose')}}</option>
                                    @foreach($users as $user)
                                        <option value="{{$user->id}}" @if ($user->id == $user_machine->added_by) selected @endif>{{$user->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group pt-30 col-md-3">
                                <button request="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button">{{__('maintenance::maintenance.edit')}} </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection