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

                    <form action="{{url('/industrySales/contract/details/'.$contract->ContractID)}}" method="POST" name="formContract" id="formContract">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="form-group col-md-2">
                                <label for="">Contract ID</label>
                                <input type="number" name="showContractID" id="showContractID" class="form-control input-sm" value="{{$contract->ContractID}}" disabled>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="StatusID">Contract Status</label>
                                <select name="StatusID" id="StatusID" class="select2" style="direction: ltr" required>
                                     <option></option>
                                    @forelse($openStatuses as $openStatus)
                                        <option value="{{$openStatus->LookupValueKey}}" @if(old('StatusID') == $openStatus->LookupValueKey || $contract->StatusID == $openStatus->LookupValueKey || ($openStatus->Default && !$contract->StatusID)) selected @endif>{{$openStatus->Name}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="">Contract Name</label>
                                <input type="text" name="Name"  class="form-control input-sm" value="@if(old('Name')){{old('Name')}}@elseif($contract->customer){{$contract->Name}}@endif" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="">Contract Description</label>
                                <input type="text" name="Description"  class="form-control input-sm" value="@if(old('Description')){{old('Description')}}@else{{$contract->Description}}@endif">
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="">Project <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Project" id="add_project_modal_btn"></i></label>
                                <select name="ProjectID" id="ProjectID" class="optional" style="direction: ltr">
                                    <option></option>
                                    @forelse($projects as $project)
                                        <option value="{{$project->ProjectID}}" @if(old('ProjectID') == $project->ProjectID || $contract->CustomerID == $project->ProjectID) selected @endif>{{$project->Name}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="PhaseSource">Phase / Zone Source</label>
                                <select name="PhaseSource" id="PhaseSource" class="optional" style="direction: ltr" required>
                                    <option></option>
                                    @forelse($phaseSources as $phaseSource)
                                        <option value="{{$phaseSource->LookupValueKey}}" @if(old('PhaseSource') == $phaseSource->LookupValueKey || $contract->PhaseSource == $phaseSource->LookupValueKey || ($phaseSource->Default && !$contract->PhaseSource)) selected @endif>{{$phaseSource->Name}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="LotSource">Lot / Load Source</label>
                                <select name="LotSource" id="LotSource" class="optional" style="direction: ltr" required>
                                    <option></option>
                                    @forelse($phaseSources as $lotSource)
                                        <option value="{{$lotSource->LookupValueKey}}" @if(old('LotSource') == $lotSource->LookupValueKey || $contract->LotSource == $lotSource->LookupValueKey || ($lotSource->Default && !$contract->LotSource)) selected @endif>{{$lotSource->Name}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="">Address</label>
                                <select class="select2 form-control demoselect" id="AddressID" name="AddressID" >
                                    <option value="">Choose Customer First</option>
                                    @if($contract->customer && $contract->customer->addresses)
                                    @foreach($contract->customer->addresses as $address)
                                        <option value="{{$address->AddressID}}" @if(old('AddressID') == $address->AddressID || $contract->AddressID == $address->AddressID) selected @endif>{{$address->Name?:'--'}}</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="EnquiryID">Enquiry</label>
                                <select name="EnquiryID" id="EnquiryID" class="select2" style="direction: ltr">
                                    <option value="">Please Choose Enquiry</option>
                                    @forelse($enquiries as $enquiry)
                                        <option value="{{$enquiry->EnquiryID}}" @if(old('EnquiryID') == $enquiry->EnquiryID || $contract->EnquiryID == $enquiry->EnquiryID) selected @endif>{{$enquiry->Name}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="CustomerReference">Customer Reference</label>
                                <input type="text" name="CustomerReference" id="CustomerReference" class="form-control input-sm" value="{{old('CustomerReference',$contract->CustomerReference)}}">
                            </div>
                            <div class="form-group col-md-2" >
                                <label for="ContractContact">Contract Contact</label>
                                <input type="text" name="ContractContact" id="ContractContact" class="form-control input-sm" value="@if(old('ContractContact')){{old('ContractContact')}}@else{{$contract->Contact}}@endif" >
                            </div>
                            <div class="form-group col-md-4">
                                <label for="ContractLine1">Contract Line1</label>
                                <input type="text" name="ContractLine1" id="ContractLine1" class="form-control input-sm" value="@if(old('ContractLine1')){{old('ContractLine1')}}@else{{$contract->ContractLine1}}@endif" >
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="CustomerID">Customer</label>
                                <select name="CustomerID" id="CustomerID" class="select2" style="direction: ltr" required>
                                    <option value="">Choose Enquiry First</option>
                                    @forelse($customers as $customer)
                                        <option value="{{$customer->CustomerID}}" @if(old('CustomerID') == $customer->CustomerID || $contract->CustomerID == $customer->CustomerID) selected @endif>{{$customer->Name}}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="ContractTelephone">Contract Telephone</label>
                                <input type="number" min="0" name="ContractTelephone" id="ContractTelephone" class="form-control input-sm" value="@if(old('ContractTelephone')){{old('ContractTelephone')}}@else{{$contract->Telephone}}@endif" >
                            </div>
                            <div class="form-group col-md-2">
                                <label for="ContractFax">Contract Fax</label>
                                <input type="number" min="0" name="ContractFax" id="ContractFax" class="form-control input-sm" value="@if(old('ContractFax')){{old('ContractFax')}}@else{{$contract->Fax}}@endif" >
                            </div>
                            <div class="form-group col-md-4">
                                <label for="ContractLine2">Contract Line2</label>
                                <input type="text" name="ContractLine2" id="ContractLine2" class="form-control input-sm" value="@if(old('ContractLine2')){{old('ContractLine2')}}@else{{$contract->ContractLine2}}@endif" >
                            </div>
                        </div>

                        <div class="row" id="customerData">
                            <div class="form-group col-md-2">
                                <label for="ContractMobile">Contract Cell/Mobile</label>
                                <input type="number" min="0" name="ContractMobile" id="ContractMobile" class="form-control input-sm" value="@if(old('ContractMobile')){{old('ContractMobile')}}@else{{$contract->Mobile}}@endif" >
                            </div>
                            <div class="form-group col-md-2" >
                                <label for="ContractPostCode">Contract Postal Code</label>
                                <input type="number" min="0" name="ContractPostCode" id="ContractPostCode" class="form-control input-sm" value="@if(old('ContractPostCode')){{old('ContractPostCode')}}@else{{$contract->ContractPostCode}}@endif" >
                            </div>
                            <div class="form-group col-md-4">
                                <label for="ContractEmail">Contract Email</label>
                                <input type="email"  name="ContractEmail" id="ContractEmail" class="form-control input-sm" value="@if(old('ContractEmail')){{old('ContractEmail')}}@else{{$contract->Email}}@endif" >
                            </div>
                            <div class="form-group col-md-4">
                                <label for="ContractLine3">Contract Line3</label>
                                <input type="text" name="ContractLine3" id="ContractLine3" class="form-control input-sm" value="@if(old('ContractLine3')){{old('ContractLine3')}}@else{{$contract->ContractLine3}}@endif" >
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2 col-md-offset-6 pt-20">
                                <button type="submit" class="btn btn-primary btn-icon-anim"><i class="fa fa-floppy-o"></i> Save Contract</button>
                                <a class="btn btn-default btn-icon-anim cancel_edit_lnk" href="{{url('/industrySales/contracts')}}"><i class="fa fa-times"></i> Cancel</a>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="ContractLine4">Contract Line4</label>
                                <input type="text" name="ContractLine4" id="ContractLine4" class="form-control input-sm" value="@if(old('ContractLine4')){{old('ContractLine4')}}@else{{$contract->ContractLine4}}@endif" >
                            </div>
                        </div>
                    </form>
                    <div class="row" style="margin-top:">
                        <div class="col-md-4 pl-15">
                             @if(!$contract->CustomerID)
                                <form class="form-inline inline-block" method="post" action="{{url('/industrySales/contract')}}/{{$contract->ContractID}}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-delete-item"><i class="fa fa-trash"></i> Delete Contract</button>
                                </form>
                             @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>



<!-- Add Item Type Modal -->
<div id="modal_add_project" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">Add Project</h5>
            </div>
            <div class="modal-body">
                <div class="form-wrap">
                    <form action="{{url('/industrySales/project/')}}" method="post">
                        <div class="form-group">
                            <label class="control-label mb-10 text-left">Name</label>
                            <input name="project_name" id="project_name" type="text" class="form-control input-sm" value="" required>
                        </div>
                        <div class="form-group">
                            <label class="control-label mb-10 text-left">Description</label>
                            <input name="project_description" id="project_description" type="text" class="form-control input-sm" value="" required>
                        </div>
                        <div class="form-group mb-0">
                            <button type="button" id="modal_add_project_btn" class="btn btn-primary btn-icon-anim">Save</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
