<div class="col-md-12">
    <div class="panel panel-default card-view border-panel">
        <div class="refresh-container">
            <div class="la-anim-1"></div>
        </div>
        <div class="panel-heading">
            <div class="pull-left">
                <h6 class="panel-title txt-dark">Contract Information</h6>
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
                                    <h6 class="txt-dark capitalize-font"><i class="glyphicon glyphicon-file mr-10"></i>Contact's Info</h6>
                                    <hr class="light-grey-hr">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label col-md-3">Created BY:</label>
                                                    <div class="col-md-9">
                                                        <p class="form-control-static"> {{$contract->CreatedBy}} </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label col-md-3">Created ON:</label>
                                                    <div class="col-md-9">
                                                        <p class="form-control-static">{{$contract->CreatedOn}}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--/span-->

                                        <!-- /Row -->
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label col-md-3">Last Updated By:</label>
                                                    <div class="col-md-9">
                                                        <p class="form-control-static"> {{$contract->UpdatedBy}} </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--/span-->
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="control-label col-md-3">Last Updated On:</label>
                                                    <div class="col-md-9">
                                                        <p class="form-control-static">{{$contract->UpdatedOn}}</p>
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
