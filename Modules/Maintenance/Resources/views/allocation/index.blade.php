@extends('layouts.main')
@section('pageContent')
   
       @include('maintenance::allocation.allocations')

@endsection
@section('addCustomScripts')
    @include('maintenance::allocation.script')
@endsection
