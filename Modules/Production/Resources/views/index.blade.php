@extends('layouts.main')

@section('pageContent')
    <h1>Hello World</h1>

    <p>
        This view is loaded from module: {!! config('production.name') !!}
    </p>
@stop
