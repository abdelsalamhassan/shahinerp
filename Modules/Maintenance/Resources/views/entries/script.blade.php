<script>
    $(document).ready(function () {

            let entriesTbl = $('table#entriesTbl').DataTable({
                dom: 'Blfrtip',
                buttons: [
                    //Copy Table
                    {
                        extend: 'copyHtml5',
                        text: '<i class="fa fa-copy"></i>',
                        titleAttr: 'Copy'
                    },
                    //EXCEl Sheet
                    {
                        extend: 'excelHtml5',
                        text: '<i class="fa fa-file-excel-o"></i>',
                        titleAttr: 'Excel'
                    },
                    {
                        extend: 'print',
                        text: '<i class="fa fa-print"></i>',
                        exportOptions: {
                            columns: ':visible'
                        },
                        customize: function (win) {
                            $(win.document.body)
                                .css('font-size', '10pt')
                        }
                    },
                    //JSON Collection
                    {
                        text: '<i class="fa fa-file-code-o"></i>',
                        titleAttr: 'JSON Collection',
                        action: function (e, dt, button, config) {
                            var data = dt.buttons.exportData();

                            $.fn.dataTable.fileSave(
                                new Blob([JSON.stringify(data)]),
                                'Export.json'
                            );
                        }
                    },
                    //HIDE Colmuns
                    {
                        extend: 'colvis',
                        colvis: 'Change columns',
                        columnText: function (dt, idx, title) {
                            return (idx + 1) + ': ' + title;
                        },
                        text: '<i class="fa fa-spin fa-eye-slash"></i>',
                        titleAttr: 'Column visibility'
                    },

                ],
                stateSave: true,
                lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
                processing: true,
                serverSide: true,
                ajax: {
                    url : '{{route('maintenanceEntries.index')}}',
                    data: {
                        issue : '{{isset($storeIssues)?1:0}}'
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                    {data: 'id', name: 'id', visible: false},
                    {data: 'code', name: 'code'},
                    {data: 'item.alpha_code', name: 'item.alpha_code'},
                    {data: 'item.item_name_en', name: 'item.item_name_en'},
                    {data: 'available_secondary_quantity', name: 'available_secondary_quantity'},
                    {data: 'secondary_unit_quantity', name: 'secondary_unit_quantity'},
                    {data: 'price_discount', name: 'price_discount'},
                    {data: 'storage.storage_name_en', name: 'storage.storage_name_en'},
                    {data: 'maintenance_invoice.invoice_number', name: 'MaintenanceInvoice.invoice_number'},
                    {data: 'tbl_options', name: 'tbl_options'}
                ],
                order: [[1, "desc"]]
            });

            $('select#vehicle_id').select2({
                placeholder: '{{__('vms::vehicle.workshop_inventory')}}',
                allowClear:true
            }).trigger('change');
            $('button.frm_del_vClassification_submit').click(function(){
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

        $('body').on('click','button.print',function () {
            var entry = parseInt($(this).siblings('input.entry_id').val());
            var fullCode = $(this).siblings('input.entry_code').val();
            var code = $(this).siblings('input.code').val();
            JsBarcode("#barCode", code, {
                format: "CODE128",
                width: 1.5,
                height:50,
                lineColor: "#000",
                fontOptions:"normal",
                font:"arial",
                fontSize:16
            });
            $('#code').text(fullCode);
            $('div#modal_bar_code').modal();
        });

        $('#print').on('click', function() {
            var divContents =  $('#barPrint').html();
            var is_bar_printer  = $('input#prntr_type_barcode').is(':checked');
            var code = 'AL SHAHIN METAL INDUSTRIAL'
            var a = window.open();
            a.document.write('<html>');
            a.document.write('<body>');

            if(is_bar_printer){
                a.document.write('<div>');
                a.document.write(divContents);
                a.document.write('</div>');
            }else{
                a.document.write('<table style="width: 100%;">');
                for(rcount=1;rcount<=6;rcount++){
                    a.document.write('<tr>');
                    for(ccount=1;ccount<=3;ccount++){
                        a.document.write('<td>');
                        a.document.write(divContents);
                        a.document.write('</td>');
                    }
                    a.document.write('</tr>');
                }
                a.document.write('</table>');
            }
            a.document.write('</body></html>');
            a.document.close();
            a.onafterprint = window.close;
            a.print();
        });

        $('body').on('click','button.btn_allocate',function () {
            var entry_id = parseInt($(this).parent().find('input.entry_allocated').val());
            var allocated_qty = parseFloat($(this).parent().find('input.allocated_qty').val());
            if (isNaN(entry_id) || isNaN(allocated_qty) || entry_id < 1 || allocated_qty < 0.0001) {
                showError('خطا', 'خطا فى بيانات أو كمية الصنف ')
            } else {
                $('#allocate').empty();
                $('#allocate').append(
                        '<form action="{{url('/maintenance')}}/allocate/'+entry_id+'" method="post" enctype="multipart/form-data">'+
                            '@csrf'+
                            '<div class="row">'+
                                '<div class="form-group col-md-6">'+
                                    '<label class="control-label mb-10 text-left">الكمية المطلوبة</label>'+
                                    '<input name="allocated_quantity" id="allocated_quantity" type="number" min="0.01" step="0.01" class="form-control input-sm" max="'+allocated_qty+'" value="'+allocated_qty+'">'+
                                '</div>'+
                                '<div class="form-group col-md-6">'+
                                    '<label class="control-label mb-10 text-left"> أمر الصيانة </label>'+
                                    '<select name="maintenance_requset" id="maintenance_requset" class="select2 form-control">'+
                                        '@forelse($maintenance_requests as $request)'+
                                        '<option value=""></option>'+
                                            '<option value="{{$request->id}}">{{ $request->request_number }}</option>'+
                                        '@empty'+
                                        '@endforelse'+
                                    '</select>'+
                                '</div>'+
                            '</div>'+
                            '<div class="form-group pt-30 col-md-2">'+
                                '<button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>'+
                            '</div>'+
                        '</form>'
                        );
                $('select#maintenance_requset').select2().trigger('change');
                $('div#modal_allocate').modal();
            }
        });
    });
</script>
