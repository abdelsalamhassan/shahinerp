@extends('errors::minimal')

@section('title', __('Not Found'))
@section('code', '404')
@section('message')
    {{__('Not Found')}} {{json_decode('U+1F4A9')}}
@endsection
