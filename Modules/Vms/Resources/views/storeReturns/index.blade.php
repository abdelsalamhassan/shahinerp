@extends('layouts.main')

@section('pageContent')
    @include('vms::storeReturns.issuesTable')
@endsection
@section('addCustomScripts')
    <script src="{{asset('vendors/bower_components/onScan/onscan.min.js')}}"></script>
    @include('vms::storeReturns.jscript')
@endsection

