<div class="col-md-12">
    <div class="panel panel-default card-view border-panel">
        <div class="refresh-container">
            <div class="la-anim-1"></div>
        </div>
        <div class="panel-heading">
            <div class="pull-left">
                <h6 class="panel-title txt-dark">Contract Details</h6>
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

                    <form action="{{url('/industrySales/contract/details/1')}}" method="POST" name="formContract" id="formContract">
                        @csrf
                        @method('PUT')
                       
                        <div class="row">
                            <div class="form-group col-md-3">
                                <label for="">Contract ID</label>
                                <input type="number" name="ContractID" class="form-control input-sm" value="{{$contract->ContractID}}" disabled>
                            </div>

                            <div class="form-group col-md-3">
                                <label for="StatusID">Contract Status</label>
                                    <select name="StatusID" id="StatusID" class="select2" style="direction: ltr" >
                                         <option></option>
                                        @forelse($openStatuses as $openStatus)
                                            <option value="{{$openStatus->LookupValueKey}}" @if(old('StatusID') == $openStatus->LookupValueKey || $contract->EnquiryStatusID == $openStatus->LookupValueKey || $openStatus->Default) selected @endif>{{$openStatus->Name}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label for="">Contract Name</label>
                                <input type="text" name="Name"  class="form-control input-sm" value="{{$contract->Name}}">
                            </div>

                            <div class="form-group col-md-3">
                                <label for="">Contract Description</label>
                                <input type="text" name="Description"  class="form-control input-sm" value="{{old('Description')}}">
                            </div>
        
                            
                        </div>
                      
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="">Project</label>
                                <select name="ProjectID" id="ProjectID" class="optional" style="direction: ltr">
                                    <option></option>
                                    @forelse($projects as $project)
                                        <option value="{{$project->ProjectID}}" @if(old('ProjectID') == $project->ProjectID || $contract->CustomerID == $project->ProjectID) selected @endif>{{$project->Name}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div> 
                            <div class="form-group col-md-4">
                                <label for="PhaseSource">Phase / Zone Source</label>
                                    <select name="PhaseSource" id="PhaseSource" class="optional" style="direction: ltr" readonly>
                                        <option value="CAD">CAD</option>
                                       
                                    </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="LotSource">Lot / Load Source</label>
                                    <select name="LotSource" id="LotSource" class="optional" style="direction: ltr" readonly>
                                        <option value="Manual">Manual</option>
                                       
                                    </select>
                            </div>
                        </div>

                        <div class="row">

                            <div class="form-group col-md-6">
                                <label for="EnquiryID">Enquiry</label>
                                    <select name="EnquiryID" id="EnquiryID" class="select2" style="direction: ltr">
                                        <option value="">Please Choose Enquiry</option>
                                    
                                        @forelse($enquiries as $enquiry)
                                            <option value="{{$enquiry->EnquiryID}}" @if(old('EnquiryID') == $enquiry->EnquiryID || $contract->EnquiryID == $enquiry->EnquiryID) selected @endif>{{$enquiry->Name}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="CustomerID">Customer</label>
                                    <select name="CustomerID" id="CustomerID" class="optional" style="direction: ltr" readonly>
                                        <option></option>
                                        @forelse($customers as $customer)
                                            <option value="{{$customer->CustomerID}}" @if(old('CustomerID') == $customer->CustomerID || $contract->CustomerID == $customer->CustomerID) selected @endif>{{$customer->Name}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                            </div>
                        

                           
                        </div>
                        <div class="row" id="customerData">
                            <div class="form-group col-md-6">
                                <div class="form-group col-md-6">
                                    <label for="CustomerID">Customer Reference</label>
                                    <input type="text" name="CustomerReference" id="CustomerReference" class="form-control input-sm" value="{{old('CustomerReference',$contract->CustomerReference)}}">
                                </div>
    
                                <div class="form-group col-md-6">
                                    <label for="">Address</label>
                                    <select class="select2 form-control demoselect" id="AddressID" name="AddressID" disabled>
                                       <option value="">Choose Enquiry First</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6" >
                                    <label for="ContractContact">Contract Contact</label>
                                    <input type="text" name="ContractContact" id="ContractContact" class="form-control input-sm" value="@if(old('ContractContact')){{old('ContractContact')}}@else{{$contract->ContractContact}}@endif" >
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="ContractTelephone">Contract Telephone</label>
                                    <input type="number" min="0" name="ContractTelephone" id="ContractTelephone" class="form-control input-sm" value="@if(old('ContractTelephone')){{old('ContractTelephone')}}@else{{$contract->ContractTelephone}}@endif" >
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="ContractFax">Contract Fax</label>
                                    <input type="text" min="0" name="ContractFax" id="ContractFax" class="form-control input-sm" value="@if(old('ContractFax')){{old('ContractFax')}}@else{{$contract->ContractFax}}@endif" >
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="ContractMobile">Contract Cell/Mobile</label>
                                    <input type="number" min="0" name="ContractMobile" id="ContractMobile" class="form-control input-sm" value="@if(old('ContractMobile')){{old('ContractMobile')}}@else{{$contract->ContractMobile}}@endif" >
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="ContractEmail">Contract Email</label>
                                    <input type="email"  name="ContractEmail" id="ContractEmail" class="form-control input-sm" value="@if(old('ContractEmail')){{old('ContractEmail')}}@else{{$contract->ContractEmail}}@endif" >
                                </div>
                                <div class="form-group col-md-6" >
                                    <label for="ContractPostCode">Contract Postal Code</label>
                                    <input type="number" min="0" name="ContractPostCode" id="ContractPostCode" class="form-control input-sm" value="@if(old('ContractPostCode')){{old('ContractPostCode')}}@else{{$contract->ContractPostCode}}@endif" >
                                </div>
    
                               
    
                            </div>
                            <div class="form-group col-md-6">
                               
                                <div class="form-group col-md-12">
                                    <label for="ContractLine1">Contract Line1</label>
                                    <input type="text" name="ContractLine1" id="ContractLine1" class="form-control input-sm" value="@if(old('ContractLine1')){{old('ContractLine1')}}@else{{$contract->ContractLine1}}@endif" >
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="ContractLine2">Contract Line2</label>
                                    <input type="text" name="ContractLine2" id="ContractLine2" class="form-control input-sm" value="@if(old('ContractLine2')){{old('ContractLine2')}}@else{{$contract->ContractLine2}}@endif" >
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="ContractLine3">Contract Line3</label>
                                    <input type="text" name="ContractLine3" id="ContractLine3" class="form-control input-sm" value="@if(old('ContractLine3')){{old('ContractLine3')}}@else{{$contract->ContractLine3}}@endif" >
                                </div>
                                <div class="form-group col-md-12">
                                    <label for="ContractLine4">Contract Line4</label>
                                    <input type="text" name="ContractLine4" id="ContractLine4" class="form-control input-sm" value="@if(old('ContractLine4')){{old('ContractLine4')}}@else{{$contract->ContractLine4}}@endif" >
                                </div>
                                
                            </div>
    
                        </div>
                        
                   
                    </form>
                    <div class="row">
                        <div class="col-md-4 pa-25">
                            <button type="submit" class="glyphicon glyphicon-plus btn btn-primary" form="formContract"> Update Contract</button>
                            {{-- @if(!$contract->CustomerID) --}}
                                <form class="form-inline inline-block" method="post" action="{{url('/industrySales/contract/1')}}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="glyphicon glyphicon-trash btn btn-danger btn-delete-item"> Delete Contract</button>
                                </form>
                            {{-- @endif --}}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>