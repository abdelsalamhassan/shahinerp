@extends('layouts.main')

@section('pageContent')

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">List Of Modules</h6>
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
                                            <th>Module Name</th>
                                            <th>Module Description</th>
                                            <th>Module Icon</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            <th>Options</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($modules as $module)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td><a href="{{url('/'.strtolower($module->module_name))}}" target="_blank">{{$module->module_name}}</a></td>
                                            <td>{{$module->module_desc}}</td>
                                            <td><i class="fa fa-2x {{$module->module_icon_class}}"></i></td>
                                            <td><span class="bold @if($module->module_status) txt-success @else txt-danger @endif">@if($module->module_status) Enabled @else Disabled @endif</span></td>
                                            <td>{{$module->created_at}}</td>
                                            <td>
                                                <a href="{{url('/management')}}/modules/{{$module->id}}/edit" title="Edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                @if($module->module_name != 'Management')
                                                    @if($module->module_status)
                                                        <a href="{{url('/management')}}/modules/{{$module->id}}/disable" title="Disable">
                                                            <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn-disable-module">
                                                                <i class="fa fa-times-circle"></i>
                                                            </button>
                                                        </a>
                                                    @else
                                                        <a href="{{url('/management')}}/modules/{{$module->id}}/enable" title="Enable">
                                                            <button class="btn btn-success btn-icon-anim btn-square btn-xsm btn-enable-module">
                                                                <i class="fa fa-check-square"></i>
                                                            </button>
                                                        </a>
                                                    @endif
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
            $('button.btn-disable-module').click(function (e) {
                e.preventDefault();
                return confirm($(this), 'Are you sure you want to disable module ?', '');
            });
            $('button.btn-enable-module').click(function (e) {
                e.preventDefault();
                return confirm($(this), 'Are you sure you want to enable module ?', '');
            });
        });
    </script>
@endsection
