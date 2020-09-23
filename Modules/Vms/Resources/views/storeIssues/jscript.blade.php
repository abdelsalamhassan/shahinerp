<script>
    $(document).ready(function () {

        $('button.btn_return_qty').click(function () {
            var issue_id    = parseInt($(this).parent().find('input.hid_issue_id').val());
            var item_id     = parseInt($(this).parent().find('input.hid_issue_item_id').val());
            var qty         = parseInt($(this).parent().find('input.hid_issue_qty').val());
            if(isNaN(item_id) || isNaN(issue_id) || isNaN(qty) || item_id < 1 || issue_id <1 || qty <1){
                showError('{{__('vms::vehicle.failure')}}','{{__('vms::vehicle.failure_message')}}');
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

        $('body').on('click','button.frm_del_vClassification_submit',function(){
            var clickedButton = $(this);
            swal({
                title: '{{__('vms::vehicle.delete_query')}}',
                text: '{{__('vms::vehicle.delete_body')}}',
                type: "warning",
                showCancelButton: true,
                dangerMode: true,
                confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
                cancelButtonText: '{{__('vms::vehicle.cancel')}}',
                closeOnConfirm: false
            }, function(isConfirmed){
                if(isConfirmed){
                    clickedButton.closest('form').submit();
                }else{
                    return false;
                }
            });
        });

        @if($issued_for_type == 'Vehicle')
        $('select.select2optionalv').select2({
            placeholder: '{{__('vms::vehicle.workshop_inventory')}}',
            allowClear:true
        }).trigger('change');
        @endif
    });

    function uploadIssueAttachment(issue_id) {

        action_url = sys_base_url+'/vms/StoreItemIssues/'+issue_id+'/upload';
        $('form#frm_add_issue_attachment').attr('action',action_url);
        $('div#issue_attachment_modal').modal();
    }
</script>
