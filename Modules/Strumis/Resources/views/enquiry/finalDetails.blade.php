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