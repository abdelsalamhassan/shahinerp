<script>
    $(document).ready(function () {


        let storeItemIssuesTbl = $('table#tblStoreItemIssues').DataTable( {
            dom: 'Blfrtip',
            buttons: [
                //Copy Table
                {
                    extend:    'copyHtml5',
                    text:      '<i class="fa fa-copy"></i>',
                    titleAttr: 'Copy'
                },
                //EXCEl Sheet
                {
                    extend:    'excelHtml5',
                    text:      '<i class="fa fa-file-excel-o"></i>',
                    titleAttr: 'Excel'
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    exportOptions: {
                        columns: ':visible'
                    },
                    customize: function ( win ) {
                        $(win.document.body)
                            .css( 'font-size', '10pt' )
                    }
                },
                //JSON Collection
                {
                    text: '<i class="fa fa-file-code-o"></i>',
                    titleAttr: 'JSON Collection',
                    action: function ( e, dt, button, config ) {
                        var data = dt.buttons.exportData();

                        $.fn.dataTable.fileSave(
                            new Blob( [ JSON.stringify( data ) ] ),
                            'Export.json'
                        );
                    }
                },
                //HIDE Colmuns
                {
                    extend:    'colvis',
                    colvis: 'Change columns',
                    columnText: function ( dt, idx, title ) {
                        return (idx+1)+': '+title;
                    },
                    text:      '<i class="fa fa-spin fa-eye-slash"></i>',
                    titleAttr: 'Column visibility'
                },

            ],
            stateSave: true,
            lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
            processing: true,
            serverSide: true,
           // ajax: window.location.href,//sys_base_url+'/strumis/customers',
            ajax: {
                    url:window.location.href,
                    data : {
                        table:'storeItemIssues'
                    }
                },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData:1, searchable:false },
                {data: 'id', name: 'id',visible:false},
                {data: 'store_item.item_code', name: 'storeItem.item_code'},
                {data: 'store_item.item_type.item_type_en', name: 'storeItem.itemType.item_type_en'},
                // {data: 'storeItem.part_number', name: 'storeItem.part_number'},
                // {data: 'storeItem.itemTrademark.vehicle_trademark_ar' , name: 'storeItem.itemTrademark.vehicle_trademark_ar'},
                // {data: 'storeItem.item_description_ar', name: 'storeItem.item_description_ar'},
                {data: 'store_item.item_unit.item_unit_ar', name: 'storeItem.itemUnit.item_unit_ar'},
                {data: 'quantity', name: 'quantity'},
                {data:'issued_for', name: 'issued_for'},
                {data: 'total_price', name: 'total_price'},
                {data: 'issue_number', name: 'issue_number'},
                {data: 'issue_date', name: 'issue_date'},
                {data: 'km_reading', name: 'km_reading'},
                {data: 'user.name', name: 'user.name'},
                {data: 'created_at', name: 'created_at'},
                {data: 'issue_notes', name: 'issue_notes'},
                {data: 'tbl_options', name: 'tbl_options'},

            ],
            order: [[ 1, "desc" ]]
        });
        let storeItemCompIssuesTbl = $('table#tblStoreItemCompIssues').DataTable( {
            dom: 'Blfrtip',
            buttons: [
                //Copy Table
                {
                    extend:    'copyHtml5',
                    text:      '<i class="fa fa-copy"></i>',
                    titleAttr: 'Copy'
                },
                //EXCEl Sheet
                {
                    extend:    'excelHtml5',
                    text:      '<i class="fa fa-file-excel-o"></i>',
                    titleAttr: 'Excel'
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    exportOptions: {
                        columns: ':visible'
                    },
                    customize: function ( win ) {
                        $(win.document.body)
                            .css( 'font-size', '10pt' )
                    }
                },
                //JSON Collection
                {
                    text: '<i class="fa fa-file-code-o"></i>',
                    titleAttr: 'JSON Collection',
                    action: function ( e, dt, button, config ) {
                        var data = dt.buttons.exportData();

                        $.fn.dataTable.fileSave(
                            new Blob( [ JSON.stringify( data ) ] ),
                            'Export.json'
                        );
                    }
                },
                //HIDE Colmuns
                {
                    extend:    'colvis',
                    colvis: 'Change columns',
                    columnText: function ( dt, idx, title ) {
                        return (idx+1)+': '+title;
                    },
                    text:      '<i class="fa fa-spin fa-eye-slash"></i>',
                    titleAttr: 'Column visibility'
                },

            ],
            stateSave: true,
            lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
            processing: true,
            serverSide: true,
           // ajax: window.location.href,//sys_base_url+'/strumis/customers',
            ajax: {
                    url:window.location.href,
                    // data : {
                    //     table_id:'tblStoreItemCompIssues'
                    // }
                    data : {
                        table:'storeItemCompIssues'
                    }
                },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData:1, searchable:false },
                {data: 'id', name: 'id',visible:false},
                {data: 'store_item.item_code', name: 'storeItem.item_code'},
                {data: 'store_item.item_type.item_type_en', name: 'storeItem.itemType.item_type_en'},
                // {data: 'storeItem.part_number', name: 'storeItem.part_number'},
                // {data: 'storeItem.itemTrademark.vehicle_trademark_ar' , name: 'storeItem.itemTrademark.vehicle_trademark_ar'},
                // {data: 'storeItem.item_description_ar', name: 'storeItem.item_description_ar'},
                {data: 'store_item.item_unit.item_unit_ar', name: 'storeItem.itemUnit.item_unit_ar'},
                {data: 'quantity', name: 'quantity'},
                {data:'issued_for', name: 'issued_for'},
                {data: 'total_price', name: 'total_price'},
                {data: 'issue_number', name: 'issue_number'},
                {data: 'issue_date', name: 'issue_date'},
                {data: 'km_reading', name: 'km_reading'},
                {data: 'user.name', name: 'user.name'},
                {data: 'created_at', name: 'created_at'},
                {data: 'issue_notes', name: 'issue_notes'},
                {data: 'tbl_options', name: 'tbl_options'},

            ],
            order: [[ 1, "desc" ]]
        });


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

          //Delete Record
        $('body').on('click', '.deleteItemIssues', function (e) {
            e.preventDefault();
            var clickedButton = $(this);
            swal({
                title: "{{__('vms::vehicle.delete_query')}}",
                text: "{{__('vms::vehicle.delete_body')}}",
                type: "warning",
                showCancelButton: true,
                dangerMode: true,
                confirmButtonText: "{{__('vms::vehicle.delete_element')}}",
                cancelButtonText: "{{__('vms::vehicle.cancel')}}",
                closeOnConfirm: false
            }, function (isConfirmed) {
                if (isConfirmed) {
                    let actionUrl = clickedButton.closest('form').attr('action');
                    $.ajax({
                    headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: actionUrl,
                        dataType: 'json',
                        type: 'delete',
                        success: function (data) {
                            showSuccess('Success', data.message);
                            storeItemIssuesTbl.draw();
                            storeItemCompIssuesTbl.draw();
                            if($('table#itemsFreeQuantitiesTable').length){
                                $('table#itemsFreeQuantitiesTable').DataTable().draw();
                            }
                            if($('table#itemsFreeCompQuantitiesTable').length){
                                $('table#itemsFreeCompQuantitiesTable').DataTable().draw();
                            }
                            if($('table#itemsVehicleQuantitiesTable').length){
                                $('table#itemsVehicleQuantitiesTable').DataTable().draw();
                            }
                            if($('table#itemsVehicleCompQuantitiesTable').length){
                                $('table#itemsVehicleCompQuantitiesTable').DataTable().draw();
                            }
                            let current_price =  $('#total_issue_price').text();
                            $('#total_issue_price').text(parseFloat(current_price) - parseFloat(data.issue.total_price));

                            let current_priceComp =  $('#total_compIssue_price').text();
                            $('#total_compIssue_price').text(parseFloat(current_priceComp) - parseFloat(data.issue.total_price));
                        },
                        error: function (data) {
                            showError('error', data.responseJSON.message);
                        },
                        complete: function () {
                            $('body').unblock();
                        }
                    });
                } else {
                    return false;
                }
            });
        });

        // Initialize with options
        onScan.attachTo(document, {
            suffixKeyCodes: [13], // enter-key expected at the end of a scan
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
            else if($(this).attr('id') == 'modal_compIssue_free_qty'){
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


        $('form#frm_add_issue_attachment').on('submit',function(e){
            e.preventDefault();
            let url = $(this).attr('action');
            let formdata = new FormData(e.target);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url,
                dataType: 'json',
                type: 'POST',
                data:formdata,
                processData: false,
                contentType: false,
                success: function (data) {
                    $('#issue_attachment_modal').modal('hide');
                    $('form#frm_add_issue_attachment')[0].reset();
                    showSuccess('Success', data.message);
                    $('.table').DataTable().draw();
                },
                error: function (data) {
                    showError('error', data.responseJSON.message);
                },
                complete: function () {
                    $('body').unblock();
                }
            });
        });
    });

    function uploadIssueAttachment(issue_id) {
        action_url = sys_base_url+'/vms/StoreItemIssues/'+issue_id+'/upload';
        $('form#frm_add_issue_attachment').attr('action',action_url);
        $('div#issue_attachment_modal').modal();
    }

    function uploadCompIssueAttachment(issue_id) {
        action_url = sys_base_url+'/vms/StoreItemCompIssues/'+issue_id+'/upload';
        $('form#frm_add_issue_attachment').attr('action',action_url);
        $('div#issue_attachment_modal').modal();
    }
    
 </script>
