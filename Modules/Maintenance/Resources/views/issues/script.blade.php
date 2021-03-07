<script>
    $(document).ready(function () {


        // Initialize with options
        onScan.attachTo(document, {
                // suffixKeyCodes: [13], // enter-key expected at the end of a scan
                reactToPaste: true, // Compatibility to built-in scanners in paste-mode (as opposed to keyboard-mode)
            onScan: function(sCode, iQty)
            { 
                // Alternative to document.addEventListener('scan') 
               
                 $('#DataTables_Table_0').DataTable().search(sCode).draw();
                 $('#DataTables_Table_0 td:contains('+sCode+')').siblings().find('button.btn_issue_free_qty').click();
                 $('#DataTables_Table_0 td:contains('+sCode+')').parent().css('color','red').css('background-color','gray');
                 
            },
        
        });

      
        $('body').on('click','button.btn_issue_free_qty',function () {
            var item_id = parseInt($(this).parent().find('input.hid_entry_id').val());
            var qty = parseFloat($(this).parent().find('input.hid_free_qty').val());
            if (isNaN(item_id) || isNaN(qty) || item_id < 0.0001 || qty < 0.0001) {
                showError('خطا', 'خطا فى بيانات أو كمية الصنف ')
            } else {
                $('select#entry_id option').attr('disabled', true);
                $("select#entry_id option[value='" + item_id + "']").attr('disabled', false);
                $('select#entry_id').val(item_id).select2().trigger('change');
                $('input#quantity').attr('max', qty).val(qty);
                $('div#modal_issue_free_qty').modal();
            }
        });
        $('body').on('click','button.btn_s_issue_free_qty',function () {
            var service_invoice_id = parseInt($(this).parent().find('input.hid_service_id').val());
            var s_qty = parseFloat($(this).parent().find('input.s_hid_free_qty').val());
            if (isNaN(service_invoice_id) || isNaN(s_qty) || service_invoice_id < 0.0001 || s_qty < 0.0001) {
                showError('خطا', 'خطا فى بيانات الخدمه ')
            } else {
                $('select#service_invoice_id option').attr('disabled', true);
                $("select#service_invoice_id option[value='" + service_invoice_id + "']").attr('disabled', false);
                $('select#service_invoice_id').val(service_invoice_id).select2().trigger('change');
                $('input#service_quantity').attr('max', s_qty).val(s_qty);
                $('div#modal_s_issue_free_qty').modal();
            }
        });


        $('body').on('click','button.btn_return_qty',function () {
            var issue_id = parseInt($(this).parent().find('input.hid_issue_id').val());
            var item_id = parseInt($(this).parent().find('input.hid_issue_item_id').val());
            var qty = parseInt($(this).parent().find('input.hid_issue_qty').val());
            if (isNaN(item_id) || isNaN(issue_id) || isNaN(qty) || item_id < 1 || issue_id < 1 || qty < 1) {
                showError('{{__('vms::vehicle.failure')}},{{__('vms::vehicle.failure_message')}}')
            }
            else {
                $('select#return_entry_id').val(item_id).trigger('change');
                $('select#issue_vehicle_id option').attr('disabled', true);
                $("select#issue_vehicle_id option[value='" + vehicle_id + "']").attr('disabled', false);
                $('select#issue_vehicle_id').val(vehicle_id).select2().trigger('change');
                $('input#item_issue_id').val(issue_id);
                $('input#return_quantity').attr('max', qty).val(qty);
                $('div#modal_return_qty').modal();
                
            }
        });


        $('body').on('click','button.IssueDeleteBtn',function () {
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
            }, function(isConfirmed){
                if(isConfirmed){
                    clickedButton.closest('form').submit();
                }else{
                    return false;
                }
            });
        });

        $('body').on('click','button.IssueSaveBtn',function () {
            var clickedButton = $(this);
            swal({
                title: 'امر اخراج الكميات',
                text: 'هل متأكد من حفظ امر اخراج الكميات ؟',
                type: "warning",
                showCancelButton: true,
                dangerMode: true,
                confirmButtonText: '{{__('vms::vehicle.save')}}',
                confirmButtonColor: "primary",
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
    });

</script>
