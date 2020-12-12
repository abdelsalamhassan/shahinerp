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

                        <form action="{{url('/strumis/enquiry/final_details/')}}/{{$enquiry->EnquiryID}}" method="POST" >
                                @csrf
                                @method('PUT')
                            <div class="row">

                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="StatusID" class="col-sm-2 control-label">Bid Status</label>
                                        <div class="col-sm-6">
                                            <select name="StatusID" id="StatusID" class="select2 " style="direction: ltr" >
                                                @forelse($bidStatuses as $bidStatus)
                                                    <option value="{{$bidStatus->LookupValueKey}}" @if(old('StatusID') == $bidStatus->LookupValueKey || $enquiry->StatusID == $bidStatus->LookupValueKey || ($bidStatus->Default&&! $enquiry->StatusID)) selected @endif>{{$bidStatus->Name}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                            {{--<div class="input-group">
                                                <div class="input-group-addon"><i class="fa fa-tachometer"></i></div>
                                                <input type="text" name="StatusID" class="form-control input-sm" value="@if(old('Contact')){{old('Contact')}}@else{{$enquiry->Contact}}@endif{{old('StatusID')}}">
                                            </div>--}}
                                        </div>
                                    </div>

                                <br>
                                <br>
                                    <div class="form-group">
                                            <label for="BidDate" class="col-sm-2 control-label">Bid Date</label>

                                            <div class="col-sm-6">
                                                <div class="input-group datepicker">

                                                        <div class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></div>
                                                        <input type="text" name="BidDate" class="form-control input-sm" value="@if(old('BidDate')){{old('BidDate')}}@else{{$enquiry->BidDate}}@endif">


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
                                                    <input type="text" name="DateWon" class="form-control input-sm" value="@if(old('DateWon')){{old('DateWon')}}@else{{$enquiry->DateWon}}@endif">

                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <br>
                                        <div class="form-group">
                                            <label for="FinalWeight" class="col-sm-2 control-label">Final Weight (t)</label>

                                            <div class="col-sm-6">
                                                <div class="input-group">
                                                    <div class="input-group-addon"><i class="fa fa-info"></i></div>
                                                    <input type="number" step="0.001" name="FinalWeight" class="form-control input-sm" value="@if(old('FinalWeight')){{old('FinalWeight')}}@else{{$enquiry->FinalWeight}}@endif" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <br>
                                        <div class="form-group">
                                            <label for="FinalArea" class="col-sm-2 control-label">Final Area (ft<sup style="font-size: x-small">2</sup>)</label>


                                            <div class="col-sm-6">
                                                <div class="input-group">
                                                    <div class="input-group-addon"><i class="fa fa-info"></i></div>
                                                    <input type="number" step="0.001" name="FinalArea" class="form-control input-sm" value="@if(old('FinalArea')){{old('FinalArea')}}@else{{$enquiry->FinalArea}}@endif" readonly>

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
                                                    <input type="number" step="0.001" name="FinalValue" class="form-control input-sm" value="@if(old('FinalValue')){{old('FinalValue')}}@else{{$enquiry->FinalValue}}@endif" readonly>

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
                                                    <input type="number" step="0.001" name="PercentReturn" class="form-control input-sm" value="@if(old('PercentReturn')){{old('PercentReturn')}}@else{{$enquiry->PercentReturn}}@endif">
                                                </div>
                                            </div>
                                        </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group pt-30 col-md-2">
                                    <button type="submit" class=" btn btn-primary btn-icon-anim"><i class="fa fa-save"></i> Save Final Details</button>
                                </div>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
