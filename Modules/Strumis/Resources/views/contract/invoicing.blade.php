@section('addCustomCss')
 <style>
    .panel .table > thead > tr > td:first-child, .panel .table > thead > tr > th:first-child, .panel .table > tbody > tr > td:first-child, .panel .table > tbody > tr > th:first-child, .panel .table > tfoot > tr > td:first-child, .panel .table > tfoot > tr > th:first-child {
        padding-left: 0px;
    }
    ul {
        margin: 0;
        padding: 0;
        list-style: none;
    }
</style>

@endsection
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

                    <div class="col-md-12">
                        <table class="table table-bordred table-striped table-bordered table-striped table-hover table-condensed table-responsive "id="allow_table">
                            <thead>
                            <th>Details</th>
                            <th>Expected Invoice Data</th>
                            <th>Cost Code</th>
                            <th>Expected Invoice Value</th>
                            <th>Actual Invoice Sent/Posted</th>
                            <th>Option</th>
                            </thead>
                            <tbody>
                                @forelse($invoicing as $invoice)
                                <tr class="" id="{{$invoice->id}}">
                                    <td td_type="search" class="allow_name_v" current_value="{{$invoice->allow_id}}">{{$invoice->allow_name}}</td>
                                    <td td_type="date" class="from_date_v" current_value="{{$invoice->from_date}}">{{$invoice->from_date}}</td>
                                    <td td_type="date" class="to_date_v" current_value="{{$invoice->to_date}}">{{$invoice->to_date}}</td>
                                    <td td_type="input" class="value_v" current_value="{{$invoice->value}}">{{$invoice->value}}</td>
                                    <td>
                                        <button type="button" class="set_all_disabled btn btn-primary btn-xs edit_row">Edit</button>

                                        <button type="button" class="set_all_disabled btn btn-danger btn-xs delete_row">
                                            <span class="lnr lnr-trash"></span>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                @endforelse
                            </tbody>
                        </table>
                            <div class="row">
                                <div class="col-md-4 col-lg-4 ">
                                    <button type="button"  class="btn btn-primary add_row set_all_disabled" id="add_row">Add Row</button>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>