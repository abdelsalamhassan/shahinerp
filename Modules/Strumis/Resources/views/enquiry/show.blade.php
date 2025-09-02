@extends('layouts.main')

@section('pageContent')

<div class="tab-struct custom-tab-1 mt-40">
    <ul role="tablist" class="nav nav-tabs" id="cutomerTabs">
        <li role="presentation" class="active"><a data-toggle="tab" id="profile_tab_1" role="tab" href="#MakeEnquiry" aria-expanded="true">Update Enquiry</a></li>
        <!-- <li role="presentation" class=""><a  id="profile_tab_2" role="tab" href="#DesignDetails" aria-expanded="true">Design Details</a></li> -->
        <li role="presentation" class=""><a data-toggle="tab" id="profile_tab_2" role="tab" href="#FinalDetails" aria-expanded="true">Final Details</a></li>
        <!-- <li role="presentation" class=""><a  id="profile_tab_3" role="tab" href="#QuotationDetails" aria-expanded="true">Quotation Details</a></li> -->
        <!-- <li role="presentation" class=""><a  id="profile_tab_4" role="tab" href="#Notes" aria-expanded="true">Notes</a></li> -->
        <!-- <li role="presentation" class=""><a  id="profile_tab_5" role="tab" href="#CustomFieldes" aria-expanded="true">Custom Fieldes</a></li> -->
        <li role="presentation" class=""><a data-toggle="tab" id="profile_tab_6" role="tab" href="#Attachments" aria-expanded="true">Attachments</a></li>
        <li class="" role="presentation"><a aria-expanded="false" data-toggle="tab" role="tab" id="home_tab_15" href="#EnquiryDetails">Enquiry Details</a></li>

    </ul>

    <div class="tab-content" id="myTabContent_15">
        <div id="MakeEnquiry" class="tab-pane fade  active in" role="tabpanel">
            @include('strumis::enquiry.makeEnquiryTab')
        </div>

        <!-- <div id="DesignDetails" class="tab-pane fade  " role="tabpane2">

        </div> -->

        <div id="FinalDetails" class="tab-pane fade  " role="tabpane3">
            @include('strumis::enquiry.finalDetailsTab')
        </div>

        <!-- <div id="QuotationDetails" class="tab-pane fade  " role="tabpane4" >

        </div>

        <div id="Notes" class="tab-pane fade  " role="tabpane5" >

        </div> -->

        <!-- <div id="CustomFieldes" class="tab-pane fade  " role="tabpane6">

        </div> -->

        <div id="Attachments" class="tab-pane fade  " role="tabpane7">
            @include('strumis::enquiry.attachmentsTab')
        </div>

        <div id="EnquiryDetails" class="tab-pane fade " role="tabpane8">
            @include('strumis::enquiry.enquiryDetailsTab')
        </div>
    </div>
</div>


@endsection


@section('addCustomScripts')
    @include('strumis::enquiry.showScript')
@endsection


