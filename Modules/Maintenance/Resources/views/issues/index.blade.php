@extends('layouts.main')
@section('pageContent')
   
    @if(!$storeIssues->is_saved)
        @include('maintenance::entries.entries')
    @endif

    @if(count($storeIssues->issues))
        @include('maintenance::issues.issues')
    @endif

@endsection

@section('addCustomScripts')
    @include('maintenance::issues.script')
    @include('maintenance::entries.script')
@endsection
