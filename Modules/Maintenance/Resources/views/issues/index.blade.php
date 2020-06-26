@extends('layouts.main')
@section('pageContent')
   
    @if(!$storeIssues->is_saved)
        @include('maintenance::entries.entries')
    @endif

    @if(count($storeIssues->issues))
        @include('maintenance::issues.issues')
    @endif

@endsection

@section('addScripts')
<script src="{{asset('vendors/bower_components/barCode/JsBarcode.all.min.js')}}"></script>
<script src="{{asset('vendors/bower_components/onScan/onscan.min.js')}}"></script>
@endsection

@section('addCustomScripts')
    @include('maintenance::entries.script')
    @include('maintenance::issues.script')
@endsection
