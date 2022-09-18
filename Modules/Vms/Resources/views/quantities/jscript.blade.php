<script>
    $(document).ready(function(){
        $('body').on('click','button.btn_issue_free_qty',function () {
            var item_id = parseInt($(this).parent().find('input.hid_store_item_id').val());
            var qty     = parseFloat($(this).parent().find('input.hid_free_qty').val());
            if(isNaN(item_id) || isNaN(qty) || item_id < 1 || qty <0.01){
                showError('{{__('vms::vehicle.wrong')}}','{{__('vms::vehicle.failure_message')}}');

            }else{
                $('select#store_item_id option').attr('disabled',true);
                $("select#store_item_id option[value='"+item_id+"']").attr('disabled',false);
                $('select#store_item_id').val(item_id).select2().trigger('change');
                $('input#quantity').attr('max',qty).val('');
                $('div#modal_issue_free_qty').modal();
            }
        });

        $('body').on('click','button.btn_issue_reserved_qty',function () {
            var item_id     = parseInt($(this).parent().find('input.hid_item_id').val());
            var vehicle_id  = parseInt($(this).parent().find('input.hid_vehicle_id').val());
            var qty_id      = parseInt($(this).parent().find('input.hid_qty_id').val());
            var qty         = parseFloat($(this).parent().find('input.hid_qty').val());
            if(isNaN(item_id) || isNaN(vehicle_id) || isNaN(qty_id) || isNaN(qty) || item_id < 1 || vehicle_id <1 || qty_id < 1 || qty <0.01){
                showError('{{__('vms::vehicle.wrong')}}','{{__('vms::vehicle.failure_message')}}');

            }else{
                $('select#issue_store_item_id').val(item_id).trigger('change');

                // $('select#issue_vehicle_id option').attr('disabled',true);
                $("select#issue_vehicle_id option[value='"+vehicle_id+"']").attr('disabled',false);
                $('select#issue_vehicle_id').val(vehicle_id).select2().trigger('change');

                $('input#hid_issue_qty_id').val(qty_id);
                $('input#quantity').attr('max',qty).val('');
                $('div#modal_issue_reserved_qty').modal();
            }
        });

        $('input.inpt_dt_pkr').datetimepicker({
            format: 'YYYY-MM-DD'
        });
    });
</script>
