{{--@extends('layouts.main')--}}
@extends('layouts.main')
@section('breadCrumbs')
    @include('partials.breadCrumb')
@endsection

@section('pageContent')
    <div class="row">
        <div class="col-md-12">
            @if (session('status'))
                {{--<div class="alert alert-success" role="alert">
					{{ session('status') }}
				</div>--}}
                <div class="alert alert-success alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <i class="zmdi zmdi-check pr-15 pull-left"></i><p class="pull-left">Success! {{ session('status') }}.</p>
                    <div class="clearfix"></div>
                </div>
            @endif

        </div>
    </div>
    <div class="row">
        <div class="col-md-2">
            <div class="panel panel-default card-view">
                <div class="panel-wrapper collapse in">
                    <div class="panel-body sm-data-box-1">
                        <span class="uppercase-font weight-500 font-14 block text-center txt-dark">project completed</span>
                        <div class="cus-sat-stat weight-500 txt-primary text-center mt-5">
                            <i class="icon-handbag"></i>
                        </div>
                        <div class="progress-anim mt-20">
                            <div class="progress">
                                <div class="progress-bar progress-bar-primary wow animated progress-animated" role="progressbar" aria-valuenow="40.13" aria-valuemin="0" aria-valuemax="100" style="width: 40.13%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
{{--
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Dashboard</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    You are logged in!
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
--}}
