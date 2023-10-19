@extends('layouts.main')

@section('pageContent')
    @include('vms::vMaintenance.servicesTable')
@endsection


@section('addCustomScripts')
    @include('vms::vMaintenance.jscript')
@endsection
@section('addScripts')
@endsection
