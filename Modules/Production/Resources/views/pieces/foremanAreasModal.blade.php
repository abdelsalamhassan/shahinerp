
<!-- Piece Foreman Action Area Modal -->
<div id="foreman_action_area_modal" class="modal fade bs-example-modal-sm"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h5 class="modal-title">Foreman Areas</h5>
            </div>
            <div class="modal-body">
                <form id="frm_piece_action_with_areas">
                    <input type="hidden" name="foreman_action_area_piece_id" id="foreman_action_area_piece_id" />
                    <input type="hidden" name="foreman_area_action" id="foreman_area_action" />
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('Select Work Area')}}</label>
                        <select name="sel_action_area" id="sel_action_area" class="select2">
                        </select>
                    </div>
                </form>
            </div>
            <hr class="light-grey-hr" />
            <div class="modal-footer">
                <button type="button" id="btn_submit_foreman_action" class="btn btn-primary btn-icon-anim">{{__('Save Action')}}</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
