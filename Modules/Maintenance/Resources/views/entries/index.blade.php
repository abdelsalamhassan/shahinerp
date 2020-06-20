@extends('layouts.main')
@section('pageContent')
          @include('maintenance::entries.entries')
@endsection

@section('addCustomScripts')
    @include('maintenance::entries.script')
@endsection
