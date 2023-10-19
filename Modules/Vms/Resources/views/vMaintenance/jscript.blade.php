<script>
    var invoiceItems = null;
    $(document).ready(function(){
        $('select#purchase_invoice_id').select2({
            placeholder: 'إختر الفاتورة',
            allowClear:true
        });

        $('select#invoice_service_id').change(function(){
            var serviceIndex = $(this).find('option:selected').index();
            var quantity     = parseInt($('input#quantity').val());
            if(invoiceItems != null){
                $('input#service_unit').val(invoiceItems[serviceIndex].unit.item_unit_ar);
                $('input#unit_price').val(parseFloat(invoiceItems[serviceIndex].unit_price));
                if(!isNaN(quantity)){
                    $('input#total_price').val(quantity * parseFloat(invoiceItems[serviceIndex].unit_price));
                }
            }
        });

        $('input#quantity').change(function () {
            var quantity    = parseInt($(this).val());
            var unitPrice   = parseFloat($('input#unit_price').val());
            if(!isNaN(quantity) && !isNaN(unitPrice)){
                var totalPrice = unitPrice*quantity;
                $('input#total_price').val(totalPrice);
            }
        });
    });

    function uploadServiceAttachment(service_id) {
        action_url = sys_base_url+'/vms/ExternalMaintenance/'+service_id+'/upload';
        $('form#frm_add_service_attachment').attr('action',action_url);
        $('div#service_attachment_modal').modal();
    }
</script>
