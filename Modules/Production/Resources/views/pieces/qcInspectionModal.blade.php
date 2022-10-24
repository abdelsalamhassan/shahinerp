
<!-- Piece qc inspection Modal -->
<div id="piece_qc_inspection_modal" class="modal fade bs-example-modal-sm"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">QC Inspection</h5>
            </div>
            <div class="modal-body">
                <form id="frm_submit_qc_inspect_status">
                    <input type="hidden" name="inscpect_piece_id" id="inscpect_piece_id" />
                    <input type="hidden" name="inscpect_action" id="inscpect_action" />
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('Inspect Status')}}</label>
                        <select name="sel_inspect_status" id="sel_inspect_status" class="select2">
                            @forelse($qc_statuses as $qc_status)
                            <option value="{{$qc_status->id}}">{{$qc_status->status_name_en}}</option>
                            @empty
                            @endforelse
                        </select>
                        <div class="form-group">
                            <label class="control-label mb-10 text-left">Notes</label>
                            <textarea name="qc_status_notes" id="qc_status_notes" class="form-control" rows="2" style="resize: none;"></textarea>
                        </div>

                    </div>
                </form>
            </div>
            <hr class="light-grey-hr" />
            <div class="modal-footer">
                <button type="button" id="btn_submit_inspect_action" class="btn btn-primary btn-icon-anim">{{__('Save Status')}}</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Packing qc inspection Modal -->
<div id="packing_qc_inspection_modal" class="modal fade bs-example-modal-sm"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">QC Inspection</h5>
            </div>
            <div class="modal-body">
                <form id="frm_submit_qc_packing_inspect_status">
                    <input type="hidden" name="inscpect_packing_id" id="inscpect_packing_id" />
                    <input type="hidden" name="packing_inscpect_action" id="packing_inscpect_action" />
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('Inspect Status')}}</label>
                        <select name="sel_packing_inspect_status" id="sel_packing_inspect_status" class="select2">
                            @forelse($qc_statuses as $qc_status)
                            <option value="{{$qc_status->id}}">{{$qc_status->status_name_en}}</option>
                            @empty
                            @endforelse
                        </select>
                        <div class="form-group">
                            <label class="control-label mb-10 text-left">Notes</label>
                            <textarea name="packing_qc_status_notes" id="packing_qc_status_notes" class="form-control" rows="2" style="resize: none;"></textarea>
                        </div>

                    </div>
                </form>
            </div>
            <hr class="light-grey-hr" />
            <div class="modal-footer">
                <button type="button" id="btn_submit_packing_inspect_action" class="btn btn-primary btn-icon-anim">{{__('Save Status')}}</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<!-- Packing Piece qc inspection Modal -->
<div id="accessory_qc_inspection_modal" class="modal fade bs-example-modal-sm"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">QC Inspection</h5>
            </div>
            <div class="modal-body">
                <form id="frm_submit_qc_inspect_status">
                    <input type="hidden" name="inscpect_item_id" id="inscpect_item_id" />
                    <input type="hidden" name="item_inscpect_action" id="item_inscpect_action" />
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('Inspect Status')}}</label>
                        <select name="sel_inspect_item_status" id="sel_inspect_item_status" class="select2">
                            @forelse($qc_statuses as $qc_status)
                                <option value="{{$qc_status->id}}">{{$qc_status->status_name_en}}</option>
                            @empty
                            @endforelse
                        </select>
                        <div class="form-group">
                            <label class="control-label mb-10 text-left">Notes</label>
                            <textarea name="item_qc_status_notes" id="qc_status_notes" class="form-control" rows="2" style="resize: none;"></textarea>
                        </div>

                    </div>
                </form>
            </div>
            <hr class="light-grey-hr" />
            <div class="modal-footer">
                <button type="button" id="btn_submit_accessory_inspect_action" class="btn btn-primary btn-icon-anim">{{__('Save Status')}}</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Delivey Piece qc inspection Modal -->
{{--<div id="accessory_qc_inspection_modal" class="modal fade bs-example-modal-sm"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">--}}
{{--    <div class="modal-dialog modal-sm">--}}
{{--        <div class="modal-content">--}}
{{--            <div class="modal-header">--}}
{{--                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>--}}
{{--                <h5 class="modal-title">QC Inspection</h5>--}}
{{--            </div>--}}
{{--            <div class="modal-body">--}}
{{--                <form id="frm_submit_qc_inspect_status">--}}
{{--                    <input type="hidden" name="inscpect_item_id" id="inscpect_item_id" />--}}
{{--                    <input type="hidden" name="item_inscpect_action" id="item_inscpect_action" />--}}
{{--                    <div class="form-group">--}}
{{--                        <label class="control-label mb-10 text-left">{{__('Inspect Status')}}</label>--}}
{{--                        <select name="sel_inspect_item_status" id="sel_inspect_item_status" class="select2">--}}
{{--                            @forelse($qc_statuses as $qc_status)--}}
{{--                                <option value="{{$qc_status->id}}">{{$qc_status->status_name_en}}</option>--}}
{{--                            @empty--}}
{{--                            @endforelse--}}
{{--                        </select>--}}
{{--                        <div class="form-group">--}}
{{--                            <label class="control-label mb-10 text-left">Notes</label>--}}
{{--                            <textarea name="item_qc_status_notes" id="qc_status_notes" class="form-control" rows="2" style="resize: none;"></textarea>--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                </form>--}}
{{--            </div>--}}
{{--            <hr class="light-grey-hr" />--}}
{{--            <div class="modal-footer">--}}
{{--                <button type="button" id="btn_submit_accessory_inspect_action" class="btn btn-primary btn-icon-anim">{{__('Save Status')}}</button>--}}
{{--                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}
