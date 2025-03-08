
<!-- Piece qc inspection Modal -->
<div id="piece_details_modal" class="modal fade bs-example-modal-lg"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">Piece Details</h5>
            </div>
            <div class="modal-body">
                <div style="width:100%;overflow-x: scroll;">
                    <table id="piece_details_table"
                           class="table table-condensed table-hover table-bordered display txt-center"
                           style="width: 100%;">
                        <tbody>
                        <tr>
                            <th class="bg-primary txt-light">{{__('Barcode')}}</th>
                            <td></td>
                            <th class="bg-primary txt-light">{{__('Profile')}}</th>
                            <td></td>
                            <th class="bg-primary txt-light">{{__('Size')}}</th>
                            <td></td>
                        </tr>
                        <tr>
                            <th class="bg-primary txt-light">{{__('Length(mm)')}}</th>
                            <td></td>
                            <th class="bg-primary txt-light">{!!__('Area(M<sup>2</sup>)')!!}</th>
                            <td></td>
                            <th class="bg-primary txt-light">{{__('Weight(Kg)')}}</th>
                            <td></td>
                        </tr>
                        <tr>
                            <th class="bg-primary txt-light">{{__('Building')}}</th>
                            <td></td>
                            <th class="bg-primary txt-light">{{__('zone')}}</th>
                            <td></td>
                            <th class="bg-primary txt-light">{{__('ScsJob')}}</th>
                            <td></td>
                        </tr>
                        </tbody>
                    </table>
                    <table id="piece_parts_table"
                           class="table table-condensed table-hover table-bordered display txt-center dataTable"
                           style="width: 100%;">
                        <thead>
                        <!--                                <tr>
                                    <th class="bg-grey txt-light" colspan="7">{{__('Piece Parts')}}</th>
                                </tr>-->
                        <tr>
                            <th class="bg-primary txt-light">{{__('#')}}</th>
                            <th class="bg-primary txt-light">{{__('Name')}}</th>
                            <th class="bg-primary txt-light">{{__('Profile')}}</th>
                            <th class="bg-primary txt-light">{{__('Grade')}}</th>
                            <th class="bg-primary txt-light">{{__('Length(mm)')}}</th>
                            <th class="bg-primary txt-light">{{__('Weight(Kg)')}}</th>
                            <th class="bg-primary txt-light">{{__('Quantity')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
            <hr class="light-grey-hr" />
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
<!-- Piece History Modal -->
<div id="piece_history_modal" class="modal fade"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">History</h5>
            </div>
            <div class="modal-body">
                <table id="piece_history_table" class="table table-condensed table-hover table-bordered display txt-center" style="width: 200%;" >
                    <thead>
                    <tr class="bg-primary txt-light">
                        <th>#</th>
                        <th>Action</th>
                        <th>Action Desc.</th>
                        <th>Action By</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody id="history">

                    </tbody>
                </table>
            </div>
            <hr class="light-grey-hr" />
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Piece Modal -->
<div id="single_piece_modal" class="modal fade"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">Add New Piece(s)</h5>
            </div>
            <div class="modal-body">
                <div class="form-wrap">
                    <form action="{{url('/production')}}/pieces/singlePiece" method="POST" id="frm_single_piece" name="frm_single_piece" >
                        <input type="hidden" name="single_piece_id" id="single_piece_id" value="" />
                        @csrf
                        @method('POST')
                        <div class="form-body">
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('Revision Number')}}</label>
                                    <input name="revision_num" id="revision_num" type="number" min="0"  step="1" class="form-control input-sm" value="{{ old('revision_num')?:0}}" required>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('ScsJob Number')}}</label>
                                    <select name="job_id" id="sp_job_id" class="optional" required>
                                        <option value=""></option>
                                        @forelse($jobs as $job)
                                            <option value="{{$job->id}}" @if($job->id == old('job_id')) selected @endif>{{ $job->contract->Name }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('Zone Name')}}
                                        <!--                                                <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Zone" id="add_zone_btn"></i>-->
                                    </label>
                                    <select name="zone_id" id="sp_zone_id" class="optional" required>
                                        <option value=""></option>
                                    </select>
                                </div>
                                <div class="form-group  col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('Building Name')}}
                                        <!--                                                <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Profile Name" id="add_building_btn"></i>-->
                                    </label>
                                    <select name="building_id" id="sp_building_id" class="optional" required>
                                        <option value=""></option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('Mark Name')}}
                                        <!--                                                <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;" title="Add Piece Mark " id="add_piece_mark_btn"></i>-->
                                    </label>
                                    <select name="piece_mark_id" id="sp_piece_mark_id" class="optional" required>
                                        <option value=""></option>
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('Quantity (Piece)')}}</label>
                                    <input id="quantity" name="quantity" type="number" min="1" step="1" class="form-control input-sm" value="{{ old('quantity')?:1}}" required>
                                </div>
                                <!--                                        <div class="form-group col-md-4">
                                                                            <label class="control-label mb-10 text-left">Notes</label>
                                                                            <textarea name="tekla_file_notes" id="tekla_file_notes" class="form-control" rows="2" style="resize: none;"></textarea>
                                                                        </div>-->
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <hr class="light-grey-hr" />
            <div class="modal-footer">
                <button type="submit" form="frm_single_piece" class="btn btn-primary btn-icon btn-icon-anim" ><span> Add Piece </span> </button>
                <button type="button" class="btn btn-default btn-icon-anim" data-dismiss="modal" style="margin-right: 35px;">{{__('Close')}}</button>
            </div>
        </div>
    </div>
</div>
