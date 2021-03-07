@extends('layouts.main')
@section('pageContent')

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
                    <div id="tab_materials" class="tab-pane fade @if(!old('service_description')) active in @endif" role="tabpanel">
                        @if(!$storeIssues->is_saved)
                            @include('maintenance::entries.entries')
                        @endif

                    </div>
                    <div id="tab_services" class="tab-pane fade @if(old('service_description')) active in @endif" role="tabpanel">
                        @if(!$storeIssues->is_saved)
                            @include('maintenance::issues.services')
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>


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
