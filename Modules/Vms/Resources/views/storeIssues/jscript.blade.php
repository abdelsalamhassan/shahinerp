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

        @if(isset($issued_for_type) && $issued_for_type == 'Vehicle')
        $('select.select2optionalv').select2({
            placeholder: '{{__('vms::vehicle.workshop_inventory')}}',
            allowClear:true
        }).trigger('change');
        @endif

        // Initialize with options
        onScan.attachTo(document, {
            // suffixKeyCodes: [13], // enter-key expected at the end of a scan
            ignoreIfFocusOn:'textarea',
            reactToPaste: true, // Compatibility to built-in scanners in paste-mode (as opposed to keyboard-mode)
            onScan: function(sCode)
            {
                // Alternative to document.addEventListener('scan')
                var visibleTable = $('div#store_quantities_tab .active .table-wrap .table-responsive table.datatables').DataTable();
                visibleTable.search(sCode).draw();
                var count = visibleTable.rows({search:'applied'}).count();
                if(count==1){
                    console.log(visibleTable.row({search:'applied'}).node())
                    var itemQuantity = parseFloat( $('div#store_quantities_tab .active .table-wrap .table-responsive table.datatables tbody tr:first td:eq(6)').text());

                    if(!isNaN(itemQuantity) && itemQuantity > 0){
                        $('div#store_quantities_tab .active .table-wrap .table-responsive table.datatables tr td:last button').trigger('click');
                        // $($(visibleTable.row(0).data()[7]).find('button')).trigger('click');
                    }else{
                        $('.modal').modal('hide');
                        showWarning('Attention','There is no quantity of this item');
                    }
                    // var row = visibleTable.row(0).data()[7].trigger('click');
                    // console.log(row.data()[7].trigger(click));
                }else if(count>1){
                    $('.modal').modal('hide');
                    showWarning('Attention','There Are Many Records For Scanned Barcode , Kindly Issue Required Material Manually');
                }else{
                    $('.modal').modal('hide');
                    visibleTable.search('').draw();
                    showError('Error', 'Invalid Barcode Scanned');
                }

                // alert(count);
                /*$('#DataTables_Table_0').DataTable().search(sCode).draw();
                $('#DataTables_Table_0 td:contains('+sCode+')').siblings().find('button.btn_issue_free_qty').click();
                $('#DataTables_Table_0 td:contains('+sCode+')').parent().css('color','red').css('background-color','gray');*/

            },

        });
        $('.modal').on('show.bs.modal', function () {
            swal.close();
            $('.modal').not($(this)).each(function () {
                $(this).modal('hide');
            });
            if($(this).attr('id') == 'modal_issue_free_qty'){
                $('select#store_item_id').trigger('change');
            }
        });
        $('select#store_item_id').change(function(){
            if($(this).val() != 467){// id val for diesel
                $('input#km_reading').val('');
                $('input#km_reading').removeAttr('required');
                $('input#km_reading').parent().hide();
            }else{
                $('input#km_reading').val('');
                $('input#km_reading').attr('required',true);
                $('input#km_reading').parent().show();
            }
        });
    });

    function uploadIssueAttachment(issue_id) {

        action_url = sys_base_url+'/vms/StoreItemIssues/'+issue_id+'/upload';
        $('form#frm_add_issue_attachment').attr('action',action_url);
        $('div#issue_attachment_modal').modal();
    }
</script>
