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
        <div class="form-group mb-0 pull-right">
            <span class="inline-block pr-10">{{ __('auth.remembered') }} </span>
            <a class="inline-block btn btn-primary btn-icon-anim" href="{{route('login')}}">{{ __('auth.signin') }} <i class="fa fa-sign-in fa-2x"></i></a>
        </div>
        <div class="pull-right mr-20 mt-15">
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
                        <div class="mb-30">
                            <h3 class="text-center txt-dark mb-10">{{ __('auth.resetpass') }}</h3>
                        </div>
                        <div class="form-wrap">
                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf

								<input type="hidden" name="token" value="{{ $token }}">

                                <div class="form-group @if ($errors->has('email')){{' has-error has-dange'}} @endif">
                                    <label for="email" class="control-label mb-10" >{{ __('validation.attributes.email') }}</label>
                                    <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required autofocus>

                                    @if ($errors->has('email'))
                                        <div class="help-block with-errors">
                                            {{ $errors->first('email') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="form-group @if ($errors->has('password')){{' has-error has-dange'}} @endif">
                                    <label for="password" class="pull-left control-label mb-10">{{ __('validation.attributes.password') }} <i class="fa fa-info-circle" style="cursor: pointer;" data-toggle="tooltip" data-placement="top" data-original-title="Password Must Contain At Least A Capital Letter, A Small Letter, One Digit And One Special Charcter like ({{htmlspecialchars('#?!@$%^*-').'&'}})"></i></label>
                                    <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>

                                    @if ($errors->has('password'))
                                        <div class="help-block with-errors">
                                            {{ $errors->first('password') }}
                                        </div>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label for="password-confirm" class="pull-left control-label mb-10">{{ __('validation.attributes.password_confirmation') }}</label>
									<input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                                </div>

                                <div class="form-group text-center">
                                    <button type="submit" class="btn btn-primary  btn-rounded">{{ __('auth.resetpass') }}</button>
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

{{--@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Reset Password') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ $email ?? old('email') }}" required autofocus>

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
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-right">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Reset Password') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection--}}
