
var en_letters  = ['A','B','J','D','R','S','X','T','E','G','K','L','Z','N','H','U','V'];
var ar_letters  = ['ا','ب','ح','د','ر','س','ص','ط','ع','ق','ك','ل','م','ن','هـ','و','ى'];
var en_digits   = ['0','1','2','3','4','5','6','7','8','9','10'];
var ar_digits   = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩','١٠'];
$(document).ready(function(){
    /* Switchery Init*/
    var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
    $('.js-switch-1').each(function() {
        new Switchery($(this)[0], $(this).data());
    });
    $('button.frm_del_vtype_submit').click(function(){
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
    });//txt_date_input

    $('input.txt_date_input').datetimepicker({
        format: 'Y-MM-D'
    });

    $('select#vehicle_driver_id').select2({
        placeholder: "Select Option",
        allowClear: true
    }).trigger('change');
    $('select#vehicle_color_id').change(function(){
        var hex_code = $(this).find('option:selected').attr('title');
        if(hex_code!== null){
            $('div#icolor_preview').css('background-color',hex_code);
        }else{
            showError('Error', 'Invalid Color Code');
        }
    });

    $('select#vehicle_trademark_id').change(function(){
        var trademark   = $(this).val();
        var csrf        = $('meta[name="csrf-token"]').attr('content');
        $('select#vehicle_model_id').empty();
        $.ajax({
            url : '/vms/Vehicles/TrademarkModels/',
            type: 'POST',
            dataType: 'json',
            data: {
                _token      : csrf,
                trademark_id   : trademark
            },
            beforeSend: function() {
                blockElement($('div#add_vehicle_panel'));
            },
            success: function(result){
                if(result.status){
                    for(idx in result.models){
                        $('select#vehicle_model_id').append('<option value="'+result.models[idx].id+'">'+result.models[idx].vehicle_model_ar+'</option>');
                    }
                }else{
                    showError('Error',result.message);
                }
            },
            error:function(reqObject,errStatus,errThrown){
                showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
            },
            complete:function(){
                $('div#add_vehicle_panel').unblock();
            }
        });
    });

    $('input#vehicle_plate_char_en').keypress(function(event){
        var key         = event.key.toUpperCase();
        if(-1 == $.inArray(key,en_letters)){
            return false;
        }
    });
    $('input#vehicle_plate_char_en').keyup(function(){
        var text    = $(this).val().toUpperCase();
        var text_ar = '';
        if(text.length > 0 && text.length <= 3){
            for(i=text.length-1;i>=0;i--){
                var char = text[i];
                var ar_key = ar_letters[en_letters.indexOf(char)];
                if(text_ar.length ==0){
                    text_ar += ar_key;
                }else{
                    text_ar += ' '+ar_key;
                }
            }
        }
        $(this).val(text);
        $('input#vehicle_plate_char_ar').val(text_ar);
    });
    $('input#vehicle_plate_no_en').keypress(function(event){
        if(event.keyCode < 48 || event.keyCode > 57){
            return false;
        }
    });
    $('input#vehicle_plate_no_en').keyup(function(){
        var number  = parseInt($(this).val());
        var text    = '';
        var text_ar = '';
        if(!isNaN(number) && number > 0 && number < 9999){
            var text    = number.toString();
            for(i in text){//i=text.length-1;i>=0;i--
                var char = text[i];
                var ar_key = ar_digits[en_digits.indexOf(char)];
                text_ar += ''+ar_key;/*
                    if(text_ar.length ==0){
                        text_ar += ar_key;
                    }else{
                        text_ar += ' '+ar_key;
                    }*/
            }
        }
        $(this).val(text);
        $('input#vehicle_plate_no_ar').val(text_ar);
    });

    var vehiclesTable = $('table#vehicles_table').DataTable({
        "columns": [
            {
                "class":          "details-control",
                "orderable":      false,
                "data":           null,
                "defaultContent": ""
            },
            { "data": "serial" },
            { "data": "vehicle_classification_ar" },
            { "data": "vehicle_type_ar" },
            { "data": "vehicle_trademark_ar" },
            { "data": "vehicle_model_ar" },
            { "data": "vehicle_color_ar" },
            { "data": "vehicle_plate" },
            { "data": "vehicle_manufacturing_year" },
            { "data": "vehicle_license_number" },
            { "data": "vehicle_license_end_date" },
            { "data": "vehicle_periodic_inspection_end_date" },
            { "data": "employee_name_ar" },
            { "data": "vehicle_owner_name_ar" },
            { "data": "vehicle_service_location_ar" },
            { "data": "vehicle_working_status" },
            { "data": "vehicle_GPS_serial","visible":false },
            { "data": "vehicle_insurance_policy","visible":false },
            { "data": "vehicle_status","visible":false },
            { "data": "vehicle_ownership_status","visible":false },
            { "data": "vehicle_chassis_number","visible":false },
            { "data": "vehicle_engine_number","visible":false },
            { "data": "vehicle_gear_number","visible":false },
            { "data": "vehicle_balance_card_start_date","visible":false },
            { "data": "vehicle_balance_card_end_date","visible":false },
            { "data": "vehicle_notes","visible":false },
            { "data": "user_name","visible":false },
            { "data": "vehicle_added_at","visible":false },
            { "data": "options" }
        ],
        "order": [[ 1, 'asc' ]]
    });

    function format ( d ) {
        // `d` is the original data object for the row
        var html= '<table cellpadding="5" cellspacing="0" border="0" class="table table-bordered table_vehicle_details" style="padding-left:50px;">\
                    <tr>\
                        <th class="bg-primary">سيريال جهاز التعقب</th>\
                        <td>'+d.vehicle_GPS_serial+'</td>\
                        <th class="bg-primary">بوليصة التأمين</th>\
                        <td>'+d.vehicle_insurance_policy+'</td>\
                        <th class="bg-primary">حالة المركبة</th>\
                        <td>'+d.vehicle_status+'</td>\
                        <th class="bg-primary">حالة الملكية</th>\
                        <td>'+d.vehicle_ownership_status+'</td>\
                    </tr>\
                    <tr>\
                        <th class="bg-primary">رقم الشاص</th>\
                        <td>'+d.vehicle_chassis_number+'</td>\
                        <th class="bg-primary">رقم المحرك</th>\
                        <td>'+d.vehicle_engine_number+'</td>\
                        <th class="bg-primary">رقم الجير</th>\
                        <td>'+d.vehicle_gear_number+'</td>\
                        <th class="bg-primary">أضيف بواسطة</th>\
                        <td>'+d.user_name+'</td>\
                    </tr>\
                    <tr>\
                        <th class="bg-primary">تاريخ بداية كارت الميزان</th>\
                        <td>'+d.vehicle_balance_card_start_date+'</td>\
                        <th class="bg-primary">تاريخ إنتهاء كارت الميزان</th>\
                        <td>'+d.vehicle_balance_card_end_date+'</td>\
                        <th class="bg-primary">الملاحظات</th>\
                        <td>'+d.vehicle_notes+'</td>\
                        <th class="bg-primary">أضيف بتاريخ</th>\
                        <td>'+d.vehicle_added_at+'</td>\
                    </tr>\
                </table>';
        return html;
    }

    // Add event listener for opening and closing details
    $('table#vehicles_table tbody').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = vehiclesTable.row( tr );

        if ( row.child.isShown() ) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        }
        else {
            // Open this row
            row.child( format(row.data()) ).show();
            tr.addClass('shown');
        }
    } );
});
