@extends('layouts.main')

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.StoreItemQuantities')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        @include('vms::quantities.quantities')
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->
    {{--    @include('vms::storeIssues.issuesTable')--}}
    @include('vms::storeIssues.issueFreeModal')
    @include('vms::storeIssues.issueReservedModal')

@endsection

@section('addCustomScripts')
    <script src="{{asset('vendors/bower_components/onScan/onscan.min.js')}}"></script>
    @include('vms::quantities.jscript')
    {{--    @include('vms::storeIssues.jscript')--}}
@endsection
