@extends('layouts.main')
@section('pageContent')
          @include('maintenance::entries.entries')
@endsection
@section('addScripts')
<script src="{{asset('vendors/bower_components/barCode/JsBarcode.all.min.js')}}"></script>
@endsection
@section('addCustomScripts')
    @include('maintenance::entries.script')
@endsection
