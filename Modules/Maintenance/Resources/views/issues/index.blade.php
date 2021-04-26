@extends('layouts.main')
@section('pageContent')

    @if(!$storeIssues->is_saved)
        {{--<div class="col-sm-12">--}}
            {{--<div class="panel panel-default border-panel card-view">--}}
        <div id="collapse_1" class="panel-wrapper collapse in">
            <div class="panel-body">
                <div class="pills-struct " id="Tab">
                    <ul role="tablist" class="nav nav-pills nav-pills-rounded">
                        <li @if(!old('service_description')) class="active" @endif role="presentation"><a
                                    aria-expanded="true" data-toggle="tab" role="tab" id="materials"
                                    href="#tab_materials">مواد المستودع</a></li>
                        <li role="presentation" @if(old('service_description')) class="active" @endif><a
                                    data-toggle="tab" id="services" role="tab"
                                    href="#tab_services"
                                    aria-expanded="false">الخدمات</a></li>
                    </ul>
                    <div class="tab-content">
                        <div id="tab_materials" class="tab-pane fade @if(!old('service_description')) active in @endif"
                             role="tabpanel">

                            @include('maintenance::entries.entries')

                        </div>
                        <div id="tab_services" class="tab-pane fade @if(old('service_description')) active in @endif"
                             role="tabpanel">

                            @include('maintenance::issues.services')

                        </div>
                    </div>
                </div>
            </div>
        </div>

            {{--</div>--}}
        {{--</div>--}}
    @endif

        @if(count($storeIssues->issues) || count($storeIssues->serviceIssues))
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
