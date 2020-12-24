@extends('layouts.main')

@section('addStyles')
    <link href="{{asset('vendors/bower_components/jasny-bootstrap/dist/css/jasny-bootstrap.min.css')}}" rel="stylesheet" type="text/css">
@endsection

@section('addPageClass')
    pa-0 ma-0
@endsection

@section('contentTopHeader')
    <header class="sp-header">
        <div class="sp-logo-wrap pull-left">
            <a href="{{url('/')}}">
                <img class="brand-img mr-10" src="{{asset('img/logo.jpg')}}" alt="brand"/>
            </a>
        </div>
        <div class="pull-right mr-20">
           @include('partials.locale')
        </div>
        <div class="clearfix"></div>
    </header>
@endsection

@section('pageContent')
<!-- Row -->
<div class="table-struct full-width full-height">
    <div class="table-cell vertical-align-middle auth-form-wrap">
        <div class="auth-form  ml-auto mr-auto no-float card-view pt-30 pb-30">
            <div class="row">
                <div class="col-sm-12 col-xs-12">
					@if (count($errors))
					{{--@if ($errors->has('authentication'))--}}
					<div class="alert alert-danger alert-dismissable">
						<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>Error!
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{$error}}</li>
                            @endforeach
                        </ul>{{-- $errors->first('authentication') --}}
					</div>
					@endif
                    <div class="mb-30">
                        <h3 class="text-center txt-dark mb-10">{{__('auth.signinhead')}} {{ config('app.name', 'Laravel') }}</h3>
                        <h6 class="text-center nonecase-font txt-grey">{{__('auth.details')}}</h6>
                    </div>
                    <div class="form-wrap">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="form-group @if ($errors->has('email')){{' has-error has-dange'}} @endif">
                                <label for="email" class="control-label mb-10" >{{ __('validation.attributes.email') }}</label>
                                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required autofocus tabindex="1">

                                @if ($errors->has('email'))
                                    <div class="help-block with-errors">
                                        {{ $errors->first('email') }}
                                    </div>
                                @endif
                            </div>

                            <div class="form-group @if ($errors->has('password')){{' has-error has-dange'}} @endif">
                                <label for="password" class="pull-left control-label mb-10">{{ __('validation.attributes.password') }}</label>
                                <a class="capitalize-font txt-primary block mb-10 pull-right font-12" href="{{ route('password.request') }}">{{ __('auth.forgot') }}</a>
                                <div class="clearfix"></div>
                                <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required tabindex="2">

                                @if ($errors->has('password'))
                                    <div class="help-block with-errors">
                                        {{ $errors->first('password') }}
                                    </div>
                                @endif
                            </div>

                            <div class="form-group">
                                <div class="checkbox checkbox-primary pr-10 pull-left">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} tabindex="3" />
                                    <label for="remember">{{ __('auth.keep') }}</label>
                                </div>
                                <div class="clearfix"></div>
                            </div>

                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim left-icon">
                                    <span>{{ __('auth.signin') }}</span>
                                    <i class="fa fa-sign-in fa-2x"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Row -->
@endsection

@section('addScripts')
    <script src="{{asset('vendors/bower_components/bootstrap-validator/dist/validator.min.js')}}"></script>
@endsection
{{--
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="email" class="col-sm-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required autofocus>

                                @if ($errors->has('email'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>

                                @if ($errors->has('password'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>

                                <a class="btn btn-link" href="{{ route('password.request') }}">
                                    {{ __('Forgot Your Password?') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
--}}
