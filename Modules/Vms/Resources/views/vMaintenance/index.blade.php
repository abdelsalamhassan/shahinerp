@extends('layouts.main')

@section('pageContent')
    {{--
    @include('vms::vMaintenance.AddForm')
    --}}
    @include('vms::vMaintenance.servicesTable')
@endsection


@section('addCustomScripts')
    @include('vms::vMaintenance.jscript')
@endsection
@section('addScripts')
    {{--<script src="{{Module::asset('Vms:js/vehicle.js')}}"></script>--}}
@endsection
