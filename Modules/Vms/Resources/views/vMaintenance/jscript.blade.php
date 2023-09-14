<script>
    var invoiceItems = null;
    $(document).ready(function(){
        $('select#purchase_invoice_id').select2({
            placeholder: 'إختر الفاتورة',
            allowClear:true
        });

        /* $('select#purchase_invoice_id').change(function(){
            var invoiceID   = $(this).val();
            var csrf        = $('meta[name="csrf-token"]').attr('content');
            var quantity    = parseInt($('input#quantity').val());
            $('select#invoice_service_id').empty();
            $('input#service_unit').val('');
            $('input#unit_price').val('');
            $('input#total_price').val('');
            invoiceItems = null;
            if(invoiceID.length>0){
                $.ajax({
                    url : sys_base_url+'/vms/ExternalMaintenance/GetServiceItems',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token      : csrf,
                        invoice_id  : invoiceID
                    },
                    beforeSend: function() {
                        blockElement($('div#collapse_1'));
                    },
                    success: function(result){
                        if(result.status){
                            invoiceItems = result.serviceItems;
                            console.log(invoiceItems);
                            for(idx in result.serviceItems){
                                $('select#invoice_service_id').append('<option value="'+result.serviceItems[idx].id+'">'+result.serviceItems[idx].service_description+'</option>');
                                if(idx == 0){
                                    $('input#service_unit').val(result.serviceItems[idx].unit.item_unit_ar);
                                    $('input#unit_price').val(parseFloat(result.serviceItems[idx].unit_price));
                                    if(!isNaN(quantity)){
                                        $('input#total_price').val(quantity * parseFloat(result.serviceItems[idx].unit_price));
                                    }
                                }
                            }
                        }else{
                            showError('Error',result.message);
                        }
                    },
                    error:function(reqObject,errStatus,errThrown){
                        showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
                    },
                    complete:function(){
                        $('div#collapse_1').unblock();
                    }
                });
            }
        }); */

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

        $('button.frm_del_vClassification_submit').click(function(){
            var clickedButton = $(this);
            swal({
                title: "هل تريد حقا حذف العنصر ؟",
                text: "سيتم حذف العنصر نهائيا من النظام",
                type: "warning",
                showCancelButton: true,
                dangerMode: true,
                confirmButtonText: "حذف العنصر",
                cancelButtonText: "إلغاء",
                closeOnConfirm: false
            }, function(isConfirmed){
                if(isConfirmed){
                    clickedButton.closest('form').submit();
                }else{
                    return false;
                }
            });
        });
    });

    function uploadServiceAttachment(service_id) {

        action_url = sys_base_url+'/vms/ExternalMaintenance/'+service_id+'/upload';
        $('form#frm_add_service_attachment').attr('action',action_url);
        $('div#service_attachment_modal').modal();
    }
</script>
