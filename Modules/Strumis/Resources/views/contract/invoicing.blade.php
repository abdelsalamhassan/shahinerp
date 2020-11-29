<div class="col-md-12">
    <div class="panel panel-default card-view border-panel">
        <div class="refresh-container">
            <div class="la-anim-1"></div>
        </div>
        <div class="panel-heading">
            <div class="pull-left">
                <h6 class="panel-title txt-dark "><i class="glyphicon glyphicon-file mr-10"></i>Sales Invoice Totals</h6>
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
                            <form action="{{url('/industrySales/enquiry/final_details/')}}" method="POST" >

                                <div class="form-body">
                                    <h6 class="txt-dark capitalize-font"><i class=" mr-10"></i></h6>
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
            
                                            <div class="col-md-6">
                                                    
                                                    <div class="form-group">
                                                        <label for="ContractValue" class="col-sm-3 control-label">Expected Invoice Value:</label>
                                                        <div class="col-sm-5">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa  fa-spin fa-money"></i></div>
                                                                <input type="number" min="0" name="ContractValue" id="ContractValue" class="form-control col-md-6" value="{{old('ContractValue',$contract->ContractValue)}}" readonly>
                                                                <div class="input-group-addon">SAR</i></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <br>
                                                    <div class="form-group">
                                                        <label for="ContractOriginalValue" class="col-sm-3 control-label">Actual Milestone Invoice Sent/Posted:</label>
            
                                                        <div class="col-sm-5">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa fa-spin fa-money"></i></div>
                                                                <input type="number" min="0" name="ContractOriginalValue" id="ContractOriginalValue" class="form-control input-sm" value="{{old('ContractOriginalValue',$contract->ContractOriginalValue)}}" readonly>
                                                                <div class="input-group-addon">SAR</i></div>

                                                            </div>
                                                        </div>

                                                    </div>
                                                    <br>
                                                    <br>
                                                
                                                    <div class="form-group">
                                                        <label for="ContractInvoicedValue" class="col-sm-3 control-label">Total Invoiced For The Contract:</label>
                                                        <div class="col-sm-5">
                                                            <div class="input-group">
                                                                <div class="input-group-addon"><i class="fa fa-spin fa-money"></i></div>
                                                                <input type="number" min="0" name="ContractInvoicedValue" id="ContractInvoicedValue" class="form-control input-sm" value="{{old('ContractInvoicedValue',$contract->ContractInvoicedValue)}}" readonly>
                                                                <div class="input-group-addon">SAR</i></div>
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
        
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>