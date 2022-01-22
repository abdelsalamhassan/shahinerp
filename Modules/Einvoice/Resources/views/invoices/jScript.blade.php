<script>
    $(document).ready(function(){
        $('form.formOnce').submit(function(e){
            $(this).find('button[type="submit"]').attr('disabled',true);
        });

        $('input[name="billable_type"]').change(function(){
            const billable_type = $('input[name="billable_type"]:checked').val();
            if(billable_type=='Service'){
                $('div#div_billable_product').slideUp().addClass('hide');
                $('select#billable_product_id').attr('required',false);
                $('select#billable_product_id').attr('disabled',true);

                $('select#billable_service_id').attr('disabled',false);
                $('select#billable_service_id').attr('required',true);
                $('select#billable_service_id').trigger('change');
                $('div#div_billable_service').removeClass('hide').slideDown();
            }else{
                $('div#div_billable_service').slideUp().addClass('hide');
                $('select#billable_service_id').attr('required',false);
                $('select#billable_service_id').attr('disabled',true);

                $('select#billable_product_id').attr('disabled',false);
                $('select#billable_product_id').attr('required',true);
                $('select#billable_product_id').trigger('change');
                $('div#div_billable_product').removeClass('hide').slideDown();
            }
        });

        $('select[name="billable_id"]').change(function(){
            const text = $.trim($(this).find('option:selected').text());
            $('input#service_description').val(text);
        })

        $('input[name="billable_type"]:checked').trigger('change');

        $('#quantity,#unit_price,#vat_percentage,#currency_rate,#total_discount').change(function(){
            var quantity        = parseFloat($('#quantity').val());
            var unitPriceNoVat  = parseFloat($('#unit_price').val());//($(this).val()).toFixed(2)
            var vatPercent      = parseFloat($('#vat_percentage').val());//($(this).val()).toFixed(2)
            var currencyRate    = parseFloat($('#currency_rate').val());//($(this).val()).toFixed(2)
            var discount        = parseFloat($('#total_discount').val());//($(this).val()).toFixed(2)
            if(!isNaN(quantity) && !isNaN(unitPriceNoVat) && !isNaN(vatPercent) && !isNaN(currencyRate) && !isNaN(discount) && quantity > 0 && unitPriceNoVat >= 0 && vatPercent >= 0 && currencyRate >= 0 && discount >= 0){
                $('#quantity').val(quantity.toFixed(4));
                $('#unit_price').val(unitPriceNoVat.toFixed(4));
                $('#vat_percentage').val(vatPercent.toFixed(4));
                $('#currency_rate').val(currencyRate.toFixed(4));
                $('#total_discount').val(discount.toFixed(4));
                const total_amount              = parseFloat(quantity * unitPriceNoVat);
                const total_amount_no_vat       = parseFloat(total_amount - discount);
                const vat_amount_in_orig_curr   = parseFloat(total_amount_no_vat * vatPercent / 100.00);
                const vat_amount_in_vat_curr    = parseFloat(total_amount_no_vat * vatPercent / 100.00 * currencyRate);
                const total_amount_with_vat     = parseFloat(total_amount_no_vat + vat_amount_in_orig_curr);

                if(!(isNaN(total_amount) || isNaN(total_amount_no_vat) || isNaN(vat_amount_in_orig_curr) || isNaN(vat_amount_in_vat_curr) || isNaN(total_amount_with_vat))){
                    $('#total_amount').val(total_amount.toFixed(5));
                    $('#total_amount_no_vat').val(total_amount_no_vat.toFixed(5));
                    $('#vat_amount').val(vat_amount_in_vat_curr.toFixed(5));
                    $('#total_amount_with_vat').val(total_amount_with_vat.toFixed(5));
                }else{
                    showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}');
                }
            }else{
                showError('{{__('vms::vehicle.error')}}','{{__('vms::vehicle.data_error')}}')
            }
        });

        $('button.frm_del_vClassification_submit').click(function () {
            var clickedButton = $(this);
            swal({
                title: '{{__('vms::vehicle.delete_query')}}',
                text: '{{__('vms::vehicle.delete_body')}}',
                type: "warning",
                showCancelButton: true,
                dangerMode: true,
                confirmButtonText: '{{__('vms::vehicle.delete_element')}}',
                confirmButtonColor: "red",
                cancelButtonText: '{{__('vms::vehicle.cancel')}}',
                closeOnConfirm: false
            }, function (isConfirmed) {
                if (isConfirmed) {
                    clickedButton.closest('form').submit();
                } else {
                    return false;
                }
            });
        });
    });
</script>
