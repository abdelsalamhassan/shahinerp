<script>
    $(document).ready(function () {

        $('button.btn_return_qty').click(function () {
            var issue_id    = parseInt($(this).parent().find('input.hid_issue_id').val());
            var item_id     = parseInt($(this).parent().find('input.hid_issue_item_id').val());
            var qty         = parseInt($(this).parent().find('input.hid_issue_qty').val());
            if(isNaN(item_id) || isNaN(issue_id) || isNaN(qty) || item_id < 1 || issue_id <1 || qty <1){
                showError({{__('kitcheninventory::vehicle.failure')}},{{__('kitcheninventory::vehicle.failure_message')}})
            }else{
                $('select#return_store_item_id').val(item_id).trigger('change');
                $('select#issue_vehicle_id option').attr('disabled',true);
                $("select#issue_vehicle_id option[value='"+vehicle_id+"']").attr('disabled',false);
                $('select#issue_vehicle_id').val(vehicle_id).select2().trigger('change');
                $('input#item_issue_id').val(issue_id);
                $('input#return_quantity').attr('max',qty).val(qty);
                $('div#modal_return_qty').modal();
            }
        });
    });

    function uploadAttachment(issue_id) {

        action_url = '/kitcheninventory/StoreItemIssues/'+issue_id+'/upload';
        $('form#frm_add_issue_attachment').attr('action',action_url);
        $('div#issue_attachment_modal').modal();
    }
</script>
