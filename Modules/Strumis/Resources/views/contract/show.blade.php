@extends('layouts.main')

@section('pageContent')

<div class="tab-struct custom-tab-1 mt-40">
    <ul role="tablist" class="nav nav-tabs" id="cutomerTabs">
        <li role="presentation" class="active"><a data-toggle="tab" id="profile_tab_1" role="tab" href="#CreateContract" aria-expanded="true">Create Contract</a></li>
        <!-- <li role="presentation" class=""><a  id="profile_tab_2" role="tab" href="#Dates" aria-expanded="true">Dates</a></li> -->
        <li role="presentation" class=""><a data-toggle="tab" id="profile_tab_3" role="tab" href="#Invoicing" aria-expanded="true">Invoicing</a></li>
        <!-- <li role="presentation" class=""><a  id="profile_tab_4" role="tab" href="#PhaseZone" aria-expanded="true">Phases / Zones</a></li> -->
        <li role="presentation" class=""><a  data-toggle="tab" id="profile_tab_5" role="tab" href="#SiteDetails" aria-expanded="true">Site Details</a></li>
        <!-- <li role="presentation" class=""><a  id="profile_tab_6" role="tab" href="#data" aria-expanded="true">Data</a></li> -->
        <!-- <li role="presentation" class=""><a  id="profile_tab_7" role="tab" href="#Notes" aria-expanded="true">Notes</a></li> -->
        <!-- <li role="presentation" class=""><a  id="profile_tab_8" role="tab" href="#CustomFieldes" aria-expanded="true">Custom Fieldes</a></li> -->
        <li role="presentation" class=""><a data-toggle="tab" id="profile_tab_9" role="tab" href="#Attachments" aria-expanded="true">Attachments</a></li>
        <li class="" role="presentation"><a data-toggle="tab" aria-expanded="false"  role="tab" id="home_tab_15" href="#ContractDetails">Contract Details</a></li>

    </ul>

    <div class="tab-content" id="myTabContent_15">
        <div id="CreateContract" class="tab-pane fade  active in" role="tabpanel">
            @include('strumis::contract.makeContractTab')
        </div>

        <div id="Dates" class="tab-pane fade  " role="tabpane2">

        </div>

        <div id="Invoicing" class="tab-pane fade  " role="tabpane3">
            @include('strumis::contract.invoicing')

        </div>

        <div id="PhaseZone" class="tab-pane fade  " role="tabpane4" >

        </div>

        <div id="SiteDetails" class="tab-pane fade  " role="tabpane5" >
            @include('strumis::contract.address')

        </div>

        <div id="data" class="tab-pane fade  " role="tabpane6">

        </div>

        <div id="CustomFieldes" class="tab-pane fade  " role="tabpane7">

        </div>

        <div id="Attachments" class="tab-pane fade " role="tabpane8">
            @include('strumis::contract.attachmentsTab')
            
        </div>

        <div id="ContractDetails" class="tab-pane fade " role="tabpane9">
            @include('strumis::contract.contractDetailsTab')
            
        </div>
    </div>
</div>


@endsection


@section('addCustomScripts')
    @include('strumis::contract.showScript')
@endsection


