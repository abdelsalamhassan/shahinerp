@extends('layouts.main')

@section('pageContent')
    @include('vms::storeIssues.issuesTable')
@endsection
@section('addCustomScripts')
    <script src="{{asset('vendors/bower_components/onScan/onscan.min.js')}}"></script>
    @include('vms::storeIssues.jscript')
@endsection

