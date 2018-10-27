{{--@extends('layouts.main')--}}

@extends('layouts.main')

@section('addStyles')
    <style>
		.module-panel{
			cursor: pointer;
			border:1px solid darkgrey;
			border-radius:15px;
			color:#000000;
		}
		.module-panel:hover{
			color:#ffffff;
			background-color:#635bd6;
		}
		.module-panel:hover a{
			color:#ffffff;
		}
		.module-panel i {
			-webkit-transition: -webkit-transform .5s ease-in-out;
			transition:         transform .5s ease-in-out;
		}
		.module-panel:hover i {
			-webkit-transform: rotate(360deg);
			transform: rotate(360deg);
		}
    </style>
@endsection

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
            <div class="panel panel-default card-view module-panel">
                <div class="panel-wrapper collapse in">
					<a href="#">
						<div class="panel-body sm-data-box-1">
							<div class=" weight-500 text-center mt-5">
								<i class="fa fa-car fa-3x"></i>
							</div>
							<span class="uppercase-font block text-center pt-15">Vehicles</span>
						</div>
					</a>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="panel panel-default card-view module-panel">
                <a href="#">
					<div class="panel-wrapper collapse in">
						<div class="panel-body sm-data-box-1">
							<div class=" weight-500 text-center mt-5">
								<i class="fa fa-male fa-3x"></i>
							</div>
							<span class="uppercase-font block text-center pt-15">Human Resources</span>
						</div>
					</div>
				</a>
            </div>
        </div>
        <div class="col-md-2">
            <div class="panel panel-default card-view module-panel">
                <a href="{{route('management.home')}}">
					<div class="panel-wrapper collapse in">
						<div class="panel-body sm-data-box-1">
							<div class=" weight-500 text-center mt-5">
								<i class="fa fa-users fa-3x"></i>
							</div>
							<span class="uppercase-font block text-center pt-15">User Management</span>
						</div>
					</div>
				</a>
            </div>
        </div>
        <div class="col-md-2">
            <div class="panel panel-default card-view module-panel">
                <a href="#">
					<div class="panel-wrapper collapse in">
						<div class="panel-body sm-data-box-1">
							<div class=" weight-500 text-center mt-5">
								<i class="fa fa-gear fa-3x"></i>
							</div>
							<span class="uppercase-font block text-center pt-15">System Settings</span>
						</div>
					</div>
				</a>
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
