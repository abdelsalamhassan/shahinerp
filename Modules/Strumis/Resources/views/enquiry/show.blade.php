@extends('layouts.main')

@section('pageContent')

<div class="tab-struct custom-tab-1 mt-40">
    <ul role="tablist" class="nav nav-tabs" id="cutomerTabs">
        <li role="presentation" class=""><a data-toggle="tab" id="profile_tab_1" role="tab" href="#MakeEnquiry" aria-expanded="true">Update Enquiry</a></li>
        <li role="presentation" class=""><a  id="profile_tab_2" role="tab" href="#DesignDetails" aria-expanded="true">Design Details</a></li>
        <li role="presentation" class=""><a data-toggle="tab" id="profile_tab_2" role="tab" href="#FinalDetails" aria-expanded="true">Final Details</a></li>
        <li role="presentation" class=""><a  id="profile_tab_3" role="tab" href="#QuotationDetails" aria-expanded="true">Quotation Details</a></li>
        <li role="presentation" class=""><a  id="profile_tab_4" role="tab" href="#Notes" aria-expanded="true">Notes</a></li>
        <li role="presentation" class=""><a  id="profile_tab_5" role="tab" href="#CustomFieldes" aria-expanded="true">Custom Fieldes</a></li>
        <li role="presentation" class=""><a data-toggle="tab" id="profile_tab_6" role="tab" href="#Attachments" aria-expanded="true">Attachments</a></li>
        <li class="active" role="presentation"><a aria-expanded="false" data-toggle="tab" role="tab" id="home_tab_15" href="#EnquiryDetails">Enquiry Details</a></li>

    </ul>


    <div class="tab-content" id="myTabContent_15">

        <div id="MakeEnquiry" class="tab-pane fade  " role="tabpanel">
            <div class="col-md-12">
                <div class="panel panel-default card-view border-panel">
                    <div class="refresh-container">
                        <div class="la-anim-1"></div>
                    </div>
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Enquiry Details</h6>
                        </div>
                        <div class="pull-right">
                            <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1"
                               aria-expanded="true">
                                <i class="zmdi zmdi-chevron-down"></i>
                                <i class="zmdi zmdi-chevron-up"></i>
                            </a>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div id="collapse_1" class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="form-wrap">

                                <form action="{{url('/industrySales/enquiry/details/'.$enquiry->EnquiryID)}}" method="POST" name="frmEnquiry" id="frmEnquiry">
                                    @csrf
                                    @method('PUT')

                                    <input type="hidden" name="EnquiryID" class="form-control input-sm" value="{{old('EnquiryID')}}" >
                                    <div class="row">
                                            <div class="form-group col-md-2">
                                                <label for="EnquiryID">Enquiry ID</label>
                                                <input type="number" name="EnquiryShowID" class="form-control input-sm" value="{{$enquiry->EnquiryID}}" disabled>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="Name">Enquiry</label>
                                                <input type="text" name="Name" class="form-control input-sm" value="{{$enquiry->Name}}" disabled>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="status">Status</label>
                                                    <select name="EnquiryStatusID" id="EnquiryStatusID" class="select2 " style="direction: ltr" >
                                                        @forelse($openStatuses as $openStatus)
                                                            <option value="{{$openStatus->LookupValueKey}}" @if(old('EnquiryStatusID') == $openStatus->LookupValueKey || $enquiry->EnquiryStatusID == $openStatus->LookupValueKey || $openStatus->Default) selected @endif>{{$openStatus->Name}}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                            </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label for="CustomerID">Customers</label>
                                            <select name="CustomerID" id="CustomerID" class="optional" style="direction: ltr">
                                                <option></option>
                                                @forelse($customers as $customer)
                                                    <option value="{{$customer->CustomerID}}" @if(old('CustomerID') == $customer->CustomerID || $enquiry->CustomerID == $customer->CustomerID) selected @endif>{{$customer->Name}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="">Address</label>
                                            <select class="select2 form-control demoselect" id="AddressID" name="AddressID">
                                                @forelse($addresses as $address)
                                                    <option value="{{$address->AddressID}}" @if(old('AddressID') == $address->AddressID || $enquiry->AddressID == $address->AddressID) selected @endif>@if($address->Name){{$address->Name}}@else{{'--'}}@endif</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                    </div>

                                <div class="row" id="customerData">
                                    <div class="form-group col-md-6">
                                        <div class="form-group col-md-12" >
                                            <label for="Contact">Contact</label>
                                            <input type="text" name="Contact" id="Contact" class="form-control input-sm" value="@if(old('Contact')){{old('Contact')}}@else{{$enquiry->Contact}}@endif" >
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="Telephone">Telephone</label>
                                            <input type="number" name="Telephone" id="Telephone" class="form-control input-sm" value="@if(old('Telephone')){{old('Telephone')}}@else{{$enquiry->Telephone}}@endif" >
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="Fax">Fax</label>
                                            <input type="text" name="Fax" id="Fax" class="form-control input-sm" value="@if(old('Fax')){{old('Fax')}}@else{{$enquiry->Fax}}@endif" >
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="Mobile">Cell/Mobile</label>
                                            <input type="number" name="Mobile" id="Mobile" class="form-control input-sm" value="@if(old('Mobile')){{old('Mobile')}}@else{{$enquiry->Mobile}}@endif" >
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="Email">Email</label>
                                            <input type="email" name="Email" id="Email" class="form-control input-sm" value="@if(old('Email')){{old('Email')}}@else{{$enquiry->Email}}@endif" >
                                        </div>

                                    </div>
                                    <div class="form-group col-md-6">
                                        <div class="form-group col-md-12">
                                            <label for="Line1">Line1</label>
                                            <input type="text" name="Line1" id="Line1" class="form-control input-sm" value="@if(old('Line1')){{old('Line1')}}@else{{$enquiry->Line1}}@endif" >
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="Line2">Line2</label>
                                            <input type="text" name="Line2" id="Line2" class="form-control input-sm" value="@if(old('Line2')){{old('Line2')}}@else{{$enquiry->Line2}}@endif" >
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="Line3">Line3</label>
                                            <input type="text" name="Line3" id="Line3" class="form-control input-sm" value="@if(old('Line3')){{old('Line3')}}@else{{$enquiry->Line3}}@endif" >
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="Line4">Line4</label>
                                            <input type="email" name="Line4" id="Line4" class="form-control input-sm" value="@if(old('Line4')){{old('Line4')}}@else{{$enquiry->Line4}}@endif" >
                                        </div>
                                        <div class="form-group col-md-12" >
                                            <label for="Postcode">Postal Code</label>
                                            <input type="number" name="Postcode" id="Postcode" class="form-control input-sm" value="@if(old('Postcode')){{old('Postcode')}}@else{{$enquiry->Postcode}}@endif" >
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="form-group col-md-6 ">
                                        <label for="">Parent Enquiry</label>
                                        <select class="optional form-control demoselect" id="" name="">
                                            <option></option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="">Enquiry Category</label>
                                        <select class="select2 form-control demoselect" id="EnquiryCategoryID" name="EnquiryCategoryID">
                                            @forelse($categories as $category)
                                                <option value="{{$category->LookupValueKey}}" @if((old('EnquiryCategoryID') && old('EnquiryCategoryID') == $category->LookupValueKey) || $enquiry->EnquiryCategoryID == $category->LookupValueKey || $category->Default) selected @endif>{{$category->Name}}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="form-group col-md-6 ">
                                        <label for="">Link To Estimate</label>
                                        <select class="select2 form-control demoselect" id="EstimateID" name="EstimateID">
                                            <option value=""></option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="">Project</label>
                                        <input type="text" name="Project" id="Project" class="form-control input-sm" value="">
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="form-group col-md-6">
                                        <label for="">Enquiry Received</label>
                                        <div class="input-group datepicker">
                                            <input type="text" name="EnquiryReceived" id="EnquiryReceived" class="form-control" placeholder="">
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="Location">Location</label>
                                        <div class="input-group ">
                                            <input type="text" name="Location" id="Location" class="form-control" placeholder="">

                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="">Tender Return Date</label>
                                        <div class="input-group datepicker">
                                            <input type="text" name="tenderReturnDate" id="tenderReturnDate" class="form-control"
                                                    placeholder="Tender Return Date">
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6 ">
                                        <label for="SalesAreaID">Sales Area</label>
                                        <select class="select2 form-control demoselect" id="SalesAreaID" name="SalesAreaID">
                                            @forelse($salesAreas as $salesArea)
                                                <option value="{{$salesArea->LookupValueKey}}" @if(old('SalesAreaID') == $salesArea->LookupValueKey || $enquiry->SalesAreaID == $salesArea->LookupValueKey || $salesArea->Default) selected @endif>{{$salesArea->Name}}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>

                                </div>
                                <div class="row">

                                    <div class="form-group col-md-6">
                                        <label for="DeclinedDate">Declined Date</label>
                                        <div class="input-group datepicker">
                                            <input type="text" name="DeclinedDate" id="DeclinedDate" class="form-control" placeholder="">
                                            <span class="input-group-addon">
                                                                <span class="glyphicon glyphicon-calendar"></span>
                                                            </span>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6 ">
                                        <label for="BuildingTypeID">Building Type</label>
                                        <select class="select2 form-control demoselect" id="BuildingTypeID" name="BuildingTypeID">
                                            @forelse($buildingTypes as $buildingType)
                                                <option value="{{$buildingType->LookupValueKey}}" @if(old('BuildingTypeID') == $buildingType->LookupValueKey || $enquiry->BuildingTypeID == $buildingType->LookupValueKey || $buildingType->Default) selected @endif>{{$buildingType->Name}}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="form-group col-md-6">
                                        <label for="OrderStartDate">Order Start Date</label>
                                        <div class="input-group datepicker">
                                            <input type="text" name="OrderStartDate" id="OrderStartDate" class="form-control" placeholder="">
                                            <span class="input-group-addon">
                                                                <span class="glyphicon glyphicon-calendar"></span>
                                                            </span>

                                        </div>
                                    </div>
                                    <div class="form-group col-md-6 ">
                                        <label for="EnquirySize">Enquiry Size</label>
                                        <input type="number" name="EnquirySize" class="form-control" placeholder="EnquirySize" >
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="form-group col-md-6">
                                        <label for="SteelStartDate">Steel Start Date</label>
                                        <div class="input-group datepicker">
                                            <input type="text" name="SteelStartDate" id="SteelStartDate" class="form-control" placeholder="">
                                            <span class="input-group-addon">
                                                <span class="glyphicon glyphicon-calendar"></span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="EnquiryWeight">Enquiry Weight</label>
                                        <input type="number" name="EnquiryWeight" id="EnquiryWeight" class="form-control" placeholder="Enquiry Weight" >
                                    </div>
                                </div>

                                </form>
                                <div class="row">
                                    <div class="col-md-4 pa-25">
                                        <button type="submit" class="glyphicon glyphicon-plus btn btn-primary" form="frmEnquiry"> Update Enquiry</button>
                                        @if(!$enquiry->CustomerID)
                                            <form class="form-inline inline-block" method="post" action="{{url('/industrySales/enquiry')}}/{{$enquiry->EnquiryID}}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="glyphicon glyphicon-trash btn btn-danger btn-delete-item"> Delete Enquiry</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="DesignDetails" class="tab-pane fade  " role="tabpane2">

        </div>

        <div id="FinalDetails" class="tab-pane fade  " role="tabpane3">

            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default card-view border-panel">
                        <div class="refresh-container">
                            <div class="la-anim-1"></div>
                        </div>
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark">Update Enquiry Final Details</h6>
                            </div>
                            <div class="pull-right">
                                <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_2" aria-expanded="true">
                                    <i class="zmdi zmdi-chevron-down"></i>
                                    <i class="zmdi zmdi-chevron-up"></i>
                                </a>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div  id="collapse_2" class="panel-wrapper collapse in">
                            <div  class="panel-body">
                                <div class="form-wrap">

                                    <form action="{{url('/industrySales/enquiry/final_details/')}}" method="POST" >
                                            @csrf
                                            @method('PUT')
                                        <div class="row">

                                            <div class="col-md-6">

                                                <div class="form-group">
                                                    <label for="StatusID" class="col-sm-2 control-label">Bid Status</label>
                                                    <div class="col-sm-6">
                                                        <div class="input-group">
                                                            <div class="input-group-addon"><i class="fa fa-tachometer"></i></div>
                                                            <input type="text" name="StatusID" class="form-control input-sm" value="{{old('StatusID')}}">
                                                        </div>
                                                    </div>
                                                </div>

                                            <br>
                                            <br>
                                                <div class="form-group">
                                                        <label for="BidDate" class="col-sm-2 control-label">Bid Date</label>

                                                        <div class="col-sm-6">
                                                            <div class="input-group datepicker">

                                                                    <div class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></div>
                                                                    <input type="text" name="BidDate" class="form-control input-sm" value="{{old('BidDate')}}">


                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <br>
                                                    <div class="form-group">
                                                        <label for="DateWon" class="col-sm-2 control-label">Date Won</label>

                                                        <div class="col-sm-6">
                                                            <div class="input-group datepicker">
                                                                <div class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></div>
                                                                <input type="text" name="DateWon" class="form-control input-sm" value="{{old('DateWon')}}">

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <br>
                                                    <div class="form-group">
                                                        <label for="FinalWeight" class="col-sm-2 control-label">Final Weight (ton)</label>

                                                        <div class="col-sm-6">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa fa-info"></i></div>
                                                                <input type="number" name="FinalWeight" class="form-control input-sm" value="{{old('FinalWeight')}}" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <br>
                                                    <div class="form-group">
                                                        <label for="FinalArea" class="col-sm-2 control-label">Final Area (ft2)</label>


                                                        <div class="col-sm-6">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa fa-info"></i></div>
                                                                <input type="number" name="FinalArea" class="form-control input-sm" value="{{old('FinalArea')}}" readonly>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <br>
                                                    <div class="form-group">
                                                        <label for="FinalValue" class="col-sm-2 control-label">Final Value</label>

                                                        <div class="col-sm-6">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa fa-bank (alias)"></i></div>
                                                                <input type="number" name="FinalValue" class="form-control input-sm" value="{{old('FinalValue')}}" readonly>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <br>
                                                    <div class="form-group">
                                                        <label for="PercentReturn" class="col-sm-2 control-label">Percent Return</label>

                                                        <div class="col-sm-6">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa fa-percent"></i></div>
                                                                <input type="number" name="PercentReturn" class="form-control input-sm" value="{{old('PercentReturn')}}">
                                                            </div>
                                                        </div>
                                                    </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="form-group pt-30 col-md-2">
                                                <button type="submit" class=" btn btn-primary btn-animate">Update Final Details</button>
                                            </div>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div id="QuotationDetails" class="tab-pane fade  " role="tabpane4" >

        </div>

        <div id="Notes" class="tab-pane fade  " role="tabpane5" >

        </div>

        <div id="CustomFieldes" class="tab-pane fade  " role="tabpane6">

        </div>

        <div id="Attachments" class="tab-pane fade  " role="tabpane7">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default card-view border-panel">
                        <div class="refresh-container">
                            <div class="la-anim-1"></div>
                        </div>
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark">Create Enquiry Attachments</h6>
                            </div>
                            <div class="pull-right">
                                <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_3" aria-expanded="true">
                                    <i class="zmdi zmdi-chevron-down"></i>
                                    <i class="zmdi zmdi-chevron-up"></i>
                                </a>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div  id="collapse_3" class="panel-wrapper collapse in">
                            <div  class="panel-body">
                                <div class="form-wrap">

                                    <form action="{{url('/industrySales/attachment')}}" method="POST" >
                                        @csrf
                                        @method('POST')

                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="">Attachment Name</label>
                                                <input type="text" name="attachment_name"  class="form-control input-sm" value="{{old('attachment_name')}}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="">Attachment Type</label>
                                                <input type="text" name="attachment_type"  class="form-control input-sm" value="{{old('attachment_type')}}">
                                            </div>
                                        </div>
                                        <div class="row">

                                            <div class="form-group col-md-12">
                                                <label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>
                                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                                    <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                        <input type="file" name="attachment" id="attachment" />
                                                    </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="form-group pt-30 col-md-2">
                                                <button type="submit" class="glyphicon glyphicon-upload btn btn-primary ">Upload</button>
                                            </div>
                                        </div>

                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default border-panel card-view">
                        <div class="panel-heading">
                            <div class="pull-left">
                                <h6 class="panel-title txt-dark">Enquiry Attachments</h6>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <br>
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body">
                                <div class="table-wrap">
                                    <div class="table-responsive">
                                        <table id="datable_1"
                                            class="table table-condensed table-hover table-bordered display txt-center">
                                            <thead class="bg-primary txt-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Attachment Type</th>
                                                <th>Options</th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                            {{--@forelse($customers_address as $customer)--}}
                                                {{--<tr>--}}
                                                    {{--<td>{{$loop->iteration}}</td>--}}
                                                    {{--<td>{{$customer->address_type }}</td>--}}
                                                    {{--<td>{{$customer-> line1}}</td>--}}


                                                    {{--<td>--}}
                                                        {{--<a href="{{url('/customer_address')}}/{{$customer->id}}/edit">--}}
                                                            {{--<button class="btn btn-success btn-icon-anim btn-square btn-xsm"><i class="fa fa-pencil"></i></button>--}}
                                                        {{--</a>--}}
                                                        {{--<form class="inline-block frm_del_vClassification" method="post"--}}
                                                            {{--action="{{url('/customer_address')}}/{{$customer->id}}">--}}
                                                            {{--@csrf--}}
                                                            {{--@method('DELETE')--}}
                                                            {{--<button type="button"--}}
                                                                    {{--class="btn btn-danger btn-icon-anim btn-square btn-xsm result">--}}
                                                                {{--<i class="fa fa-trash"></i>--}}
                                                            {{--</button>--}}
                                                        {{--</form>--}}
                                                    {{--</td>--}}
                                                {{--</tr>--}}
                                            {{--@empty--}}
                                            {{--@endforelse--}}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="EnquiryDetails" class="tab-pane fade active in" role="tabpane8">

            <div class="col-md-12">
                <div class="panel panel-default card-view border-panel">
                    <div class="refresh-container">
                        <div class="la-anim-1"></div>
                    </div>
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Enquiry Information</h6>
                        </div>
                        <div class="pull-right">
                            <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_4" aria-expanded="true">
                                <i class="zmdi zmdi-chevron-down"></i>
                                <i class="zmdi zmdi-chevron-up"></i>
                            </a>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div  id="collapse_4" class="panel-wrapper collapse in">
                        <div  class="panel-body">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-wrap">
                                        <form class="form-horizontal" role="form">
                                            <div class="form-body">
                                                <h6 class="txt-dark capitalize-font"><i class="zmdi zmdi-account mr-10"></i>Person's Info</h6>
                                                <hr class="light-grey-hr">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="control-label col-md-3">Created BY:</label>
                                                                <div class="col-md-9">
                                                                    <p class="form-control-static"> Ali Doe </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--/span-->
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="control-label col-md-3">Created ON:</label>
                                                                <div class="col-md-9">
                                                                    <p class="form-control-static">{{date('Y-m-d h-s-i')}}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--/span-->

                                                    <!-- /Row -->
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="control-label col-md-3">Last Updated By:</label>
                                                                <div class="col-md-9">
                                                                    <p class="form-control-static"> El-Zengaaaaaaaaaaaaawy </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--/span-->
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="control-label col-md-3">Last Updated On:</label>
                                                                <div class="col-md-9">
                                                                    <p class="form-control-static">{{date('Y-m-d h-s-i')}}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--/span-->
                                                    </div>
                                                </div>

                                            </div>

                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


@endsection

@section('addCustomScripts')
    <script>
        var today = new Date();
        today.setDate(today.getDate());
        $('div.datepicker input,div.datetimepickerDate input').datetimepicker({
            format: 'YYYY-MM-DD',
            maxDate: today
        });
        $(document).ready(function(){


            $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
                localStorage.setItem('activeTab', $(e.target).attr('href'));
            });
            var activeTab = localStorage.getItem('activeTab');

            if(activeTab){
                $('#cutomerTabs a[href="' + activeTab + '"]').tab('show');
            }

            $('button.frm_del_vClassification_submit').click(function(){
                var clickedButton = $(this);
                swal({
                    title: '{{__('vms::vehicle.delete_query')}}',
                    text: '{{__('vms::vehicle.delete_body')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });
        });

        $(document).on('change', '#CustomerID', function () {
                var customer = $('#CustomerID').val();
                $('#AddressID').attr('disabled');
                $("#AddressID").empty();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: sys_base_url+'/industrySales/customer_addresses/'+customer,
                    dataType: 'json',
                    type: 'GET',/*
                    data: {
                        customer: customer,
                    },*/
                    success: function (response) {
                        $.each(response, function (i, member) {
                            $('#AddressID').append($("<option />").val(member.AddressID).text((member.Name)?member.Name:'--'))
                        });
                        $("#AddressID").select2().trigger('change');
                        $('#AddressID').removeAttr('disabled');

                    },
                    error: function (){

                    }
                });
            });

            $(document).on('change', '#AddressID', function () {
                var address = $('#AddressID').val();
                $('#CustomerID').attr('disabled');
                $('#customerData').removeClass('hide');
                $('#customerData >>> input').val("");

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: sys_base_url+'/industrySales/find_address',
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        address: address,
                    },
                    success: function (response) {
                        $('#customerData').removeClass('hide');
                        /*$.each(response, function (key, value) {
                            console.log(key);
                            $("#"+key).val(response.key),
                        });*/
                        $("#Contact").val(response.Contact);
                        $("#Telephone").val(response.Telephone);
                        $("#Fax").val(response.Fax);
                        $("#Mobile").val(response.Mobile);
                        $("#Email").val(response.Email);
                        $("#Line1").val(response.Line1);
                        $("#Line2").val(response.Line2);
                        $("#Line3").val(response.Line3);
                        $("#Line4").val(response.Line4);
                        $("#Postcode").val(response.Postcode);
                        $("#CustomerID").select2();
                        $('#CustomerID').removeAttr('disabled');
                    },
                    error: function (){
                        $('#CustomerID').removeAttr('disabled');
                    }
                });
            });
    </script>

@endsection

