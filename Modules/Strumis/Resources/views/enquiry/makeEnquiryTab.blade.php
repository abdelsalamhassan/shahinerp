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

                    <form action="{{url('/strumis/enquiry/details/'.$enquiry->EnquiryID)}}" method="POST" name="frmEnquiry" id="frmEnquiry">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="EnquiryID" class="form-control input-sm" value="{{old('EnquiryID')}}" >

                        <div class="row">
                                <div class="form-group col-md-2 pl-30">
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
                                                <option value="{{$openStatus->LookupValueKey}}" @if(old('EnquiryStatusID') == $openStatus->LookupValueKey || $enquiry->EnquiryStatusID == $openStatus->LookupValueKey || ($openStatus->Default&&! $enquiry->EnquiryStatusID)) selected @endif>{{$openStatus->Name}}</option>
                                            @empty
                                            @endforelse
                                        </select>
                                </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6 pl-30">
                                <label for="CustomerID">Customers</label>
                                <select name="CustomerID" id="CustomerID" class="optional" style="direction: ltr">
                                    <option></option>
                                    @forelse($customers as $customer)
                                        <option value="{{$customer->CustomerID}}" @if(old('CustomerID') == $customer->CustomerID || $enquiry->CustomerID == $customer->CustomerID) selected @endif>{{$customer->Name}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-6 pl-30">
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
                                <div class="form-group col-md-6" >
                                    <label for="Contact">Contact</label>
                                    <input type="text" name="Contact" id="Contact" class="form-control input-sm" value="@if(old('Contact')){{old('Contact')}}@else{{$enquiry->Contact}}@endif" >
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="Telephone">Telephone</label>
                                    <input type="number" name="Telephone" id="Telephone" class="form-control input-sm" value="@if(old('Telephone')){{old('Telephone')}}@else{{$enquiry->Telephone}}@endif" >
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="Fax">Fax</label>
                                    <input type="text" name="Fax" id="Fax" class="form-control input-sm" value="@if(old('Fax')){{old('Fax')}}@else{{$enquiry->Fax}}@endif" >
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="Mobile">Cell/Mobile</label>
                                    <input type="number" name="Mobile" id="Mobile" class="form-control input-sm" value="@if(old('Mobile')){{old('Mobile')}}@else{{$enquiry->Mobile}}@endif" >
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="Email">Email</label>
                                    <input type="email" name="Email" id="Email" class="form-control input-sm" value="@if(old('Email')){{old('Email')}}@else{{$enquiry->Email}}@endif" >
                                </div>
                                <div class="form-group col-md-6" >
                                    <label for="Postcode">Postal Code</label>
                                    <input type="number" name="Postcode" id="Postcode" class="form-control input-sm" value="@if(old('Postcode')){{old('Postcode')}}@else{{$enquiry->Postcode}}@endif" >
                                </div>

                                <div class="form-group col-md-6 ">
                                    <label for="">Parent Enquiry</label>
                                    <select class="optional form-control demoselect" id="ParentEnquiryID" name="ParentEnquiryID">
                                        <option></option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Enquiry Category</label>
                                    <select class="select2 form-control demoselect" id="EnquiryCategoryID" name="EnquiryCategoryID">
                                        @forelse($categories as $category)
                                            <option value="{{$category->LookupValueKey}}" @if((old('EnquiryCategoryID') && old('EnquiryCategoryID') == $category->LookupValueKey) || $enquiry->EnquiryCategoryID == $category->LookupValueKey || ($category->Default&&! $enquiry->EnquiryCategoryID)) selected @endif>{{$category->Name}}</option>
                                        @empty
                                        @endforelse
                                    </select>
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
                                    <input type="text" name="Line4" id="Line4" class="form-control input-sm" value="@if(old('Line4')){{old('Line4')}}@else{{$enquiry->Line4}}@endif" >
                                </div>

                            </div>

                        </div>

                        <div class="row">
                            <div class="form-group col-md-3 pl-30">
                                <label for="">Link To Estimate</label>
                                <select class="select2 form-control demoselect" id="EstimateID" name="EstimateID">
                                    <option value=""></option>
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="">Project</label>
                                <input type="text" name="Project" id="Project" class="form-control input-sm" value="{{$enquiry->Project}}">
                            </div>
                            <div class="form-group col-md-3 pl-30">
                                <label for="Location">Location</label>
                                <input type="text" name="Location" id="Location" class="form-control" value="{{$enquiry->Location}}">
                            </div>
                            <div class="form-group col-md-3 ">
                                <label for="SalesAreaID">Sales Area</label>
                                <select class="select2 form-control demoselect" id="SalesAreaID" name="SalesAreaID">
                                    @forelse($salesAreas as $salesArea)
                                        <option value="{{$salesArea->LookupValueKey}}" @if(old('SalesAreaID') == $salesArea->LookupValueKey || $enquiry->SalesAreaID == $salesArea->LookupValueKey || ($salesArea->Default&&! $enquiry->SalesAreaID)) selected @endif>{{$salesArea->Name}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-3 pl-30">
                                <label for="">Enquiry Received</label>
                                <div class="input-group datepicker">
                                    <input type="text" name="EnquiryReceived" id="EnquiryReceived" class="form-control" value="{{$enquiry->EnquiryReceived}}">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="">Tender Return Date</label>
                                <div class="input-group datepicker">
                                    <input type="text" name="TenderReturnDate" id="TenderReturnDate" class="form-control" value="{{$enquiry->TenderReturnDate}}">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group col-md-3 pl-30">
                                <label for="DeclinedDate">Declined Date</label>
                                <div class="input-group datepicker">
                                    <input type="text" name="DeclinedDate" id="DeclinedDate" class="form-control" value="{{$enquiry->DeclinedDate}}">
                                    <span class="input-group-addon">
                                                        <span class="glyphicon glyphicon-calendar"></span>
                                                    </span>
                                </div>
                            </div>
                            <div class="form-group col-md-3 ">
                                <label for="BuildingTypeID">Building Type</label>
                                <select class="select2 form-control demoselect" id="BuildingTypeID" name="BuildingTypeID">
                                    @forelse($buildingTypes as $buildingType)
                                        <option value="{{$buildingType->LookupValueKey}}" @if(old('BuildingTypeID') == $buildingType->LookupValueKey || $enquiry->BuildingTypeID == $buildingType->LookupValueKey || ($buildingType->Default&&! $enquiry->BuildingTypeID)) selected @endif>{{$buildingType->Name}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>

                        </div>

                        <div class="row">

                            <div class="form-group col-md-3 pl-30">
                                <label for="OrderStartDate">Order Start Date</label>
                                <div class="input-group datepicker">
                                    <input type="text" name="OrderStartDate" id="OrderStartDate" class="form-control" value="{{$enquiry->OrderStartDate}}">
                                    <span class="input-group-addon">
                                                        <span class="glyphicon glyphicon-calendar"></span>
                                                    </span>

                                </div>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="SteelStartDate">Steel Start Date</label>
                                <div class="input-group datepicker">
                                    <input type="text" name="SteelStartDate" id="SteelStartDate" class="form-control" value="{{$enquiry->SteelStartDate}}">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group col-md-3 pl-30">
                                <label for="EnquirySize">Enquiry Size(FT<sup style="font-size: x-small;">2</sup>)</label>
                                <input type="number" name="EnquirySize" class="form-control" step="0.001" value="{{$enquiry->EnquirySize}}" >
                            </div>
                            <div class="form-group col-md-3">
                                <label for="EnquiryWeight">Enquiry Weight(T)</label>
                                <input type="number" name="EnquiryWeight" id="EnquiryWeight" step="0.001" class="form-control" value="{{$enquiry->EnquiryWeight}}" >
                            </div>
                        </div>

                    </form>

                    <div class="row">
                        <div class="col-md-4 pa-25">
                            <button type="submit" class="btn btn-primary btn-icon-anim" form="frmEnquiry"><i class="fa fa-save"></i> Save Enquiry</button>
                            @if(!$enquiry->CustomerID)
                                <form class="form-inline inline-block" method="post" action="{{url('/strumis/enquiry')}}/{{$enquiry->EnquiryID}}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-icon-anim btn-delete-item"><i class="fa fa-trash"></i> Delete Enquiry</button>
                                </form>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
