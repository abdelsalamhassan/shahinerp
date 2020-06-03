<script>
    $(document).ready(function () {

         $('.print').on('click',function () {
            var entry = parseInt($(this).siblings('input.entry_id').val());
            var code = $(this).siblings('input.entry_code').val();
            JsBarcode("#barCode", code, {
                  format: "CODE128",
                  width: 1,
                  height:50,
                  lineColor: "#DB3139",
                  fontOptions:"italic",
                  font:"fantasy",
                  fontSize:16
                  });
            $('div#modal_bar_code').modal(); 
        }); 

            $('#print').on('click', function() {
                  var divContents =  $('#barPrint').html(); 
                  var a = window.open();
                  a.document.write('<html>'); 
                  a.document.write('<body>'); 
                  a.document.write('<div style="padding-top: 50%;;padding-bottom:50%">'); 
                  a.document.write(divContents); 
                  a.document.write('</div></body></html>'); 
                  a.document.close(); 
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
                        '<form action="/maintenance/allocate/'+entry_id+'" method="post" enctype="multipart/form-data">'+
                            '@csrf'+
                            '<div class="row">'+
                                '<div class="form-group col-md-6">'+
                                    '<label class="control-label mb-10 text-left">الكمية المطلوبة</label>'+
                                    '<input name="allocated_quantity" id="allocated_quantity" type="number" min="0.01" step="0.01" class="form-control input-sm" max="'+allocated_qty+'" value="'+allocated_qty+'">'+
                                '</div>'+
                                '<div class="form-group col-md-6">'+
                                    '<label class="control-label mb-10 text-left"> أمر الصيانة </label>'+
                                    '<select name="maintenance_requset" id="maintenance_requset" class="select2 form-control">'+
                                        '@forelse($maintenance_requests as $request)'
                                            '<option value="{{$request->id}}">'
                                                '{{ $request->machine->machine_description }}- {{ $request->request_number }}'+
                                            '</option>'+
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
