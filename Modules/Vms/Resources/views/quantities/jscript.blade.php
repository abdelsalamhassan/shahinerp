<script>
    $(document).ready(function(){
        $('body').on('click','button#btn_issue_free_qty',function () {
            var item_id = parseInt($(this).parent().find('input.hid_store_item_id').val());
            var qty     = parseFloat($(this).parent().find('input.hid_free_qty').val());
            if(isNaN(item_id) || isNaN(qty) || item_id < 1 || qty <0.01){
                showError('{{__('vms::vehicle.wrong')}}','{{__('vms::vehicle.failure_message')}}');

            }else{
                $('select#store_item_id option').attr('disabled',true);
                $("select#store_item_id option[value='"+item_id+"']").attr('disabled',false);
                $('select#store_item_id').val(item_id).select2().trigger('change');
                $('input#quantity').attr('max',qty).val('');
                {{--$("saveBtnIssue").html(" {{__('vms::vehicle.add_data')}}");--}}
                $('div#modal_issue_free_qty').modal();
            }
        });

        $('body').on('click','button#btn_compIssue_free_qty',function () {
            var item_id = parseInt($(this).parent().find('input#hid_store_itemComp_id').val());
            var qty     = parseFloat($(this).parent().find('input#hid_free_compQty').val());
            if(isNaN(item_id) || isNaN(qty) || item_id < 1 || qty <0.01){
                showError('{{__('vms::vehicle.wrong')}}','{{__('vms::vehicle.failure_message')}}');

            }else{
                $('select#store_item_id option').attr('disabled',true);
                $("select#store_item_id option[value='"+item_id+"']").attr('disabled',false);
                $('select#store_item_id').val(item_id).select2().trigger('change');
                $('input#quantity').attr('max',qty).val('');
                {{--$("saveBtnCompIssue").html(" {{__('vms::vehicle.add_data')}}");--}}
                $('div#modal_compIssue_free_qty').modal();
            }
        });

        /////////////// Button of Return Free Quantities and Reserved Quantities. //////////////////////////////////

        $('body').on('click','button.btn_return_qty',function () {
            var return_id= parseInt($(this).parent().find('input.hid_return_id').val());
            var item_id = parseInt($(this).parent().find('input.hid_store_item_id').val());
            var qty     = parseFloat($(this).parent().find('input.hid_free_qty').val());
          //  var vehicle_id = parseInt($(this).parent().find('input.hid_vehicle_id').val());
            if(isNaN(item_id) || isNaN(qty) || item_id < 1 || qty <0.01){
                showError('{{__('vms::vehicle.wrong')}}','{{__('vms::vehicle.failure_message')}}');

            }else{
                $('input#item_return_id').val(return_id);

                $('select#store_item_id').val(item_id).trigger('change');

                $('select#return_vehicle_id option').attr('disabled',true);
                $("select#return_vehicle_id option[value='"+vehicle_id+"']").attr('disabled',false);
                $('select#return_vehicle_id').val(vehicle_id).select2().trigger('change');

                $('input#return_quantity').attr('max',qty).val(qty);
                $('div#modal_return_qty').modal();
            }
        });
        {{--$('body').on('click','button.btn_return_qty',function () {--}}

            {{--var item_id = parseInt($(this).parent().find('input.hid_store_item_id').val());--}}
            {{--var qty     = parseFloat($(this).parent().find('input.hid_free_qty').val());--}}

            {{--if(isNaN(item_id) || isNaN(qty) || item_id < 1 || qty <0.01){--}}
                {{--showError('{{__('vms::vehicle.wrong')}}','{{__('vms::vehicle.failure_message')}}');--}}

            {{--}else{--}}
                 {{--$('select#store_item_id option').attr('disabled',true);--}}
                 {{--$("select#store_item_id option[value='"+item_id+"']").attr('disabled',false);--}}
                 {{--$('select#store_item_id').val(item_id).select2().trigger('change');--}}

                {{--$('input#return_quantity').attr('max',qty).val(qty);--}}
                {{--$('div#modal_return_qty').modal();--}}
            {{--}--}}
        {{--});--}}

        $('body').on('click','button.btn_issue_reserved_qty',function () {
            var item_id     = parseInt($(this).parent().find('input.hid_item_id').val());
            var vehicle_id  = parseInt($(this).parent().find('input.hid_vehicle_id').val());
            var qty_id      = parseInt($(this).parent().find('input.hid_qty_id').val());
            var qty         = parseFloat($(this).parent().find('input.hid_qty').val());
            if(isNaN(item_id) || isNaN(vehicle_id) || isNaN(qty_id) || isNaN(qty) || item_id < 1 || vehicle_id <1 || qty_id < 1 || qty <0.01){
                showError('{{__('vms::vehicle.wrong')}}','{{__('vms::vehicle.failure_message')}}');

            }else{
                $('select#issue_store_item_id').val(item_id).trigger('change');

                $("select#issue_vehicle_id option[value='"+vehicle_id+"']").attr('disabled',false);
                $('select#issue_vehicle_id').val(vehicle_id).select2().trigger('change');

                $('input#hid_issue_qty_id').val(qty_id);
                $('input#quantity').attr('max',qty).val('');
                $('div#modal_issue_reserved_qty').modal();
            }
        });


        $('body').on('click','button.btn_return_reserved_qty',function () {
            var return_id= parseInt($(this).parent().find('input.hid_return_id').val());

            var item_id     = parseInt($(this).parent().find('input.hid_item_id').val());
            var vehicle_id  = parseInt($(this).parent().find('input.hid_vehicle_id').val());
            var qty_id      = parseInt($(this).parent().find('input.hid_qty_id').val());
            var qty         = parseFloat($(this).parent().find('input.hid_qty').val());
            if(isNaN(item_id) || isNaN(vehicle_id) || isNaN(qty_id) || isNaN(qty) || item_id < 1 || vehicle_id <1 || qty_id < 1 || qty <0.01){
                showError('{{__('vms::vehicle.wrong')}}','{{__('vms::vehicle.failure_message')}}');

            }else{
                $('input#item_return_id').val(return_id);

                $('select#return_store_item_id').val(item_id).trigger('change');

                $("select#return_reserved_vehicle_id option[value='"+vehicle_id+"']").attr('disabled',false);
                $('select#return_reserved_vehicle_id').val(vehicle_id).select2().trigger('change');

                $('input#hid_returnReserved_qty_id').val(qty_id);
                $('input#quantity').attr('max',qty).val('');

                 $('div#modal_return_reserved_qty').modal();
                 //$('div#modal_return_qty').modal();
            }
        });



        $('input.inpt_dt_pkr').datetimepicker({
            format: 'YYYY-MM-DD'
        });
    });
</script>
