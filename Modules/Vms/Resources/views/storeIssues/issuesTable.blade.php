<!-- DataTable Row -->
<div class="row">
    <div class="col-sm-12">
        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{__('vms::vehicle.store_issues')}}</h6>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="panel-wrapper collapse in">
              <div class="panel-body">
               <div  class="pills-struct">

                        <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="store_quantities_tab_menu">
                            <li class="active" role="presentation">
                                <a aria-expanded="true"  data-toggle="tab" role="tab" id="store_issues_tab_lnk" href="#store_issues_table_tab">
                                    {{__('vms::vehicle.storeItemIssues')}}
                                </a>
                            </li>
                            <li role="presentation">
                                <a aria-expanded="true"  data-toggle="tab" role="tab" id="store_compIssues_tab_lnk" href="#store_compIssues_table_tab">
                                    {{__('vms::vehicle.storeItemCompIssues')}}
                                </a>
                            </li>
                        </ul>
                  <div class="tab-content">
                   <div id="store_issues_table_tab" class="tab-pane fade active in" role="tabpanel">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="tblStoreItemIssues"
                                   class="table table-condensed table-hover table-bordered display txt-center" >
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    <th>id</th>
                                    <th>{{__('vms::vehicle.item_code')}}</th>
                                    <th>{{__('vms::vehicle.item_type')}}</th>
                                    <th>{{__('vms::vehicle.unit')}}</th>
                                    <th>{{__('vms::vehicle.quantity')}}</th>
                                    <th>{{__('vms::vehicle.issued_for')}}</th>
                                    <th>{{__('vms::vehicle.total_price')}}</th>
                                    <th>{{__('vms::vehicle.issue_number')}}</th>
                                    <th>{{__('vms::vehicle.issue_date')}}</th>
                                    <th>{{__('vms::vehicle.vjob_km_read')}}</th>
                                    <th>{{__('vms::vehicle.added_by')}}</th>
                                    <th>{{__('vms::vehicle.added_date')}}</th>
                                    <th>{{__('vms::vehicle.notes')}}</th>
                                    <th>{{__('vms::vehicle.options')}}</th>
                                </tr>
                                </thead>

                                <tbody>
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <div class="form-group col-md-6">
                            <h6 class="panel-title txt-dark">{{__('vms::vehicle.Total_Issues_Price')}}</h6>
                            <label style="font-weight:bold;" id="total_issue_price">{{$total_issue_price}} </label><label style="font-weight:bold;">&nbsp;SAR</label>
                        </div>
                    </div>
                   </div>

                      <div id="store_compIssues_table_tab" class="tab-pane fade" role="tabpanel">
                          <div class="table-wrap">
                              <div class="table-responsive">
                                  <table id="tblStoreItemCompIssues"
                                         class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%" >
                                      <thead class="bg-primary txt-light">
                                      <tr>
                                          <th>#</th>
                                          <th>id</th>
                                          <th>{{__('vms::vehicle.item_code')}}</th>
                                          <th>{{__('vms::vehicle.item_type')}}</th>
                                          <th>{{__('vms::vehicle.unit')}}</th>
                                          <th>{{__('vms::vehicle.quantity')}}</th>
                                          <th>{{__('vms::vehicle.issued_for')}}</th>
                                          <th>{{__('vms::vehicle.total_price')}}</th>
                                          <th>{{__('vms::vehicle.issue_number')}}</th>
                                          <th>{{__('vms::vehicle.issue_date')}}</th>
                                          <th>{{__('vms::vehicle.vjob_km_read')}}</th>
                                          <th>{{__('vms::vehicle.added_by')}}</th>
                                          <th>{{__('vms::vehicle.added_date')}}</th>
                                          <th>{{__('vms::vehicle.notes')}}</th>
                                          <th>{{__('vms::vehicle.options')}}</th>
                                      </tr>
                                      </thead>

                                      <tbody>
                                      </tbody>
                                  </table>
                              </div>
                              <br>
                              <div class="form-group col-md-6">
                                  <h6 class="panel-title txt-dark">{{__('vms::vehicle.total_compIssues_price')}}:</h6>
                                  <label style="font-weight:bold;" id="total_compIssue_price">{{$total_compIssue_price}} </label><label style="font-weight:bold;">&nbsp;SAR</label>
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
<!-- /DataTable Row -->

<!-- Issue Attachments Modal -->
<div id="issue_attachment_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog bd-example-modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">مرفقات عملية الإخراج</h5>
            </div>
            <div class="modal-body">
                <form id="frm_add_issue_attachment" method="post" action="" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="attachment_notes" class="control-label mb-10">{{__('vms::vehicle.attachment')}}</label>
                        <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                            <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                            <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.choose_attachment')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                <input type="file" name="add_issue_attachment" id="add_issue_attachment" class="upload" required>
                            </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add_attachment')}}</button>
                    </div>
                </form>
{{--                </table>--}}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
            </div>
        </div>
    </div>
</div>


