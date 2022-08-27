<script>
    $(document).ready(function () {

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
