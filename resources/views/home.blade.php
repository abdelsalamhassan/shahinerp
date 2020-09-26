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
			/*background-color:#d2252b;*/
			background: #635bd6 !important;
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

{{--
@section('breadCrumbs')
    @include('partials.breadCrumb')
@endsection
--}}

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
		@forelse($modules as $module)
			<div class="col-md-2">
				<div class="panel panel-default card-view module-panel">
					<div class="panel-wrapper collapse in">
						<a href="{{url('/'.strtolower($module->module_name))}}">
							<div class="panel-body sm-data-box-1">
								<div class=" weight-500 text-center mt-5">
									<i class="fa {{$module->module_icon_class}} fa-3x"></i>
								</div>
								<span class="uppercase-font block text-center pt-15">@lang($module->module_name){{--{{$module->module_desc}}--}}</span>
							</div>
						</a>
					</div>
				</div>
			</div>
		@empty
            {{--<div class="col-md-2">
                <div class="panel panel-default card-view module-panel">
                    <div class="panel-wrapper collapse in">
                        <a href="{{url('/vms')}}">
                            <div class="panel-body sm-data-box-1">
                                <div class=" weight-500 text-center mt-5">
                                    <i class="fa fa-car fa-3x"></i>
                                </div>
                                <span class="uppercase-font block text-center pt-15">إدارة المركبات</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>--}}
			<div class="col-md-12">
				<div class="alert alert-danger alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
					<i class="zmdi zmdi-block pr-15 pull-left"></i><p class="pull-left">Opps! There are no modules to Access.</p>
					<div class="clearfix"></div>
				</div>
			</div>
		@endforelse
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
