
var en_letters  = ['A','B','J','D','R','S','X','T','E','G','K','L','Z','N','H','U','V','M','I'];
var ar_letters  = ['ا','ب','ح','د','ر','س','ص','ط','ع','ق','ك','ل','م','ن','هـ','و','ى'];
var en_digits   = ['0','1','2','3','4','5','6','7','8','9','10'];
var ar_digits   = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩','١٠'];
$(document).ready(function(){
    /* Switchery Init*/
    var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
    $('.js-switch-1').each(function() {
        new Switchery($(this)[0], $(this).data());
    });
    $('body').on('click','button.frm_del_vtype_submit',function(){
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
        format: 'YYYY-MM-DD'
    });

    $('select#vehicle_driver_id').select2({
        placeholder: "Select Option",
        allowClear: true
    }).trigger('change');
    $('select#vehicle_insurance_policy_id').select2({
        placeholder: "Select Option",
        allowClear: true
    }).trigger('change');
    $('select.select2optional').select2({
        placeholder: "Select Option",
        allowClear: true
    }).trigger('change');
    $('select.select2optionalAll').select2({
        placeholder: "الكل"
    }).trigger('change');
    $('select#vehicle_color_id,select#ex_vehicle_color_id').change(function(){
        var hex_code = $(this).find('option:selected').attr('title');
        if(hex_code!== null){
            $(this).parent('div').next('div').children('div').css('background-color',hex_code);
            // $('div#icolor_preview').css('background-color',hex_code);
        }else{
            showError('Error', 'Invalid Color Code');
        }
    });

    $('select#vehicle_trademark_id:not([multiple])').change(function(){
        var trademark   = parseInt($(this).val());
        var csrf        = $('meta[name="csrf-token"]').attr('content');
        $('select#vehicle_model_id').empty();
        if (!isNaN(trademark) && trademark>0) {
            $.ajax({
                url: sys_base_url + '/vms/Vehicles/TrademarkModels',
                type: 'POST',
                dataType: 'json',
                data: {
                    _token: csrf,
                    trademark_id: trademark
                },
                beforeSend: function () {
                    blockElement($('div#add_vehicle_panel'));
                },
                success: function (result) {
                    if (result.status) {
                        for (idx in result.models) {
                            $('select#vehicle_model_id').append('<option value="' + result.models[idx].id + '">' + result.models[idx].vehicle_model_ar + '</option>');
                        }
                    } else {
                        showError('Error', result.message);
                    }
                },
                error: function (reqObject, errStatus, errThrown) {
                    showError('Unexpected Error', 'Code(' + errStatus + ') : ' + errThrown + ', Please Contact System Admin.');
                },
                complete: function () {
                    $('div#add_vehicle_panel').unblock();
                }
            });
        }
    });

    $('input#vehicle_plate_char_en,input#ex_vehicle_plate_char_en').keypress(function(event){
        var key         = event.key.toUpperCase();
        if(-1 == $.inArray(key,en_letters)){
            return false;
        }
    });
    $('input#vehicle_plate_char_en,input#ex_vehicle_plate_char_en').keyup(function(){
        var text    = $(this).val().toUpperCase();
        var text_ar = '';
        if(text.length > 0 && text.length <= 3){
            for(i=text.length-1;i>=0;i--){
                var char = text[i];
                var index = en_letters.indexOf(char);
                if(index >= ar_letters.length){
                    text_ar = text;
                    break;
                }else{
                    var ar_key = ar_letters[en_letters.indexOf(char)];
                    if(text_ar.length ==0){
                        text_ar += ar_key;
                    }else{
                        text_ar += ' '+ar_key;
                    }
                }
            }
        }
        $(this).val(text);
        if($(this).attr('id')== 'vehicle_plate_char_en'){
            $('input#vehicle_plate_char_ar').val(text_ar);
        }else if($(this).attr('id')== 'ex_vehicle_plate_char_en'){
            $('input#ex_vehicle_plate_char_ar').val(text_ar);
        }
    });
    $('input#vehicle_plate_no_en,input#ex_vehicle_plate_no_en').keypress(function(event){
        if(event.keyCode < 48 || event.keyCode > 57){
            return false;
        }
    });
    $('input#vehicle_plate_no_en,input#ex_vehicle_plate_no_en').keyup(function(){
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
        if($(this).attr('id') == 'vehicle_plate_no_en'){
            $('input#vehicle_plate_no_ar').val(text_ar);
        }else if($(this).attr('id') == 'ex_vehicle_plate_no_en'){
            $('input#ex_vehicle_plate_no_ar').val(text_ar);
        }
    });

    /*var vehiclesTable = *//* $('table.vehicles_data_table').DataTable({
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
            { "data": "vehicle_profile" },
            { "data": "vehicle_trademark_ar" },
            { "data": "vehicle_model_ar" },
            { "data": "vehicle_color_ar" },
            { "data": "vehicle_plate" },
            { "data": "vehicle_manufacturing_year" },
            // { "data": "vehicle_license_number" },
            { "data": "vehicle_weight" },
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
            { "data": "vehicle_insurance_type","visible":false },
            { "data": "vehicle_current_price","visible":false },
            { "data": "vehicle_serial_number","visible":false },
            { "data": "vehicle_notes","visible":false },
            { "data": "user_name","visible":false },
            { "data": "vehicle_added_at","visible":false },
            { "data": "options" }
        ],
        "order": [[ 1, 'asc' ]]
    }); */

    function format ( d ) {
        console.log(d)
        // `d` is the original data object for the row
        var html= '\
            <div class="datatable_div_slider">\
                <table cellpadding="5" cellspacing="0" border="0" class="table table-bordered table_vehicle_details" style="padding-left:50px;">\
                    <tr>\
                        <th class="bg-primary">سيريال جهاز التعقب</th>\
                        <td>'+(d.vehicle_GPS_serial??'')+'</td>\
                        <th class="bg-primary">بوليصة التأمين</th>\
                        <td>'+((typeof(d.insurance_policy)!=="undefined" && typeof(d.insurance_policy.insurance_company)!=="undefined")?d.insurance_policy.insurance_company.vehicle_insurance_company_ar:'')+'</td>\
                        <th class="bg-primary">حالة المركبة</th>\
                        <td>'+(typeof(d.vehicle_status)!=="undefined"?d.vehicle_status.vehicle_status_ar:'')+'</td>\
                        <th class="bg-primary">حالة الملكية</th>\
                        <td>'+(typeof(d.vehicle_ownership_status)!=="undefined"?d.vehicle_ownership_status.vehicle_ownership_status_ar:'')+'</td>\
                    </tr>\
                    <tr>\
                        <th class="bg-primary">رقم الشاص</th>\
                        <td>'+(d.vehicle_chassis_number??'')+'</td>\
                        <th class="bg-primary">رقم المحرك</th>\
                        <td>'+(d.vehicle_engine_number??'')+'</td>\
                        <th class="bg-primary">رقم الجير</th>\
                        <td>'+(d.vehicle_gear_number??'')+'</td>\
                        <th class="bg-primary">نوع التأمين</th>\
                        <td>'+(typeof(d.insurance_type)!=="undefined"?d.insurance_type.vehicle_insurance_type_ar:'')+'</td>\
                    </tr>\
                    <tr>\
                        <th class="bg-primary">تاريخ بداية كارت الميزان</th>\
                        <td>'+(d.vehicle_balance_card_start_date??'')+'</td>\
                        <th class="bg-primary">تاريخ إنتهاء كارت الميزان</th>\
                        <td>'+(d.vehicle_balance_card_end_date??'')+'</td>\
                        <th class="bg-primary">قيمة المركبة</th>\
                        <td>'+(d.vehicle_current_price??'')+'</td>\
                        <th class="bg-primary">أضيف بواسطة</th>\
                        <td>'+(d.user.name??'')+'</td>\
                    </tr>\
                    <tr>\
                        <th class="bg-primary">الرقم التسلسلي</th>\
                        <td>'+(d.vehicle_serial_number??'')+'</td>\
                        <th class="bg-primary">الملاحظات</th>\
                        <td colspan="3">'+(d.vehicle_notes??'')+'</td>\
                        <th class="bg-primary">أضيف بتاريخ</th>\
                        <td>'+(d.created_at??'')+'</td>\
                    </tr>\
                </table>\
            </div>';
        return html;
    }

    // Add event listener for opening and closing details
    $('table.extra-details-table tbody').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = /*vehiclesTable*/$(this).closest('table.extra-details-table').DataTable().row( tr );

        if ( row.child.isShown() ) {
            // This row is already open - close it
            $('div.datatable_div_slider', row.child()).slideUp( function () {
                row.child.hide();
                tr.removeClass('shown');
            } );
            /*row.child.hide();
            tr.removeClass('shown');*/
        }
        else {
            // Open this row
            row.child( format(row.data()) ).show();
            tr.addClass('shown');
            $('div.datatable_div_slider', row.child()).slideDown();
        }
    } );


    $('select#key_received_by').select2({
        placeholder: "Select Option",
        allowClear: true
    }).trigger('change');
    var attachments_table   = $('table#vehicles_attachments_table').DataTable();
    var accessories_table   = $('table#vehicles_accessories_table').DataTable();
    var keys_table          = $('table#vehicles_keys_table').DataTable();

    $('body').on('click','button.btn_vehicle_attachments',function (e) {
        attachments_table.clear().draw();
        $('button.btn_options_popover').popover('hide');
        var id                  = parseInt($(this).closest('table').DataTable().row($(this).closest("tr").find('td:eq(0)')).data().id);
        var csrf                = $('meta[name="csrf-token"]').attr('content');
        $('input#attachment_vehicle_id').val(id);
        var attachement_modal   = $('div#vehicle_attachment_modal').modal();
        $.ajax({
            url : sys_base_url+'/vms/Vehicles/VehicleAttachments',
            type: 'POST',
            dataType: 'json',
            data: {
                _token      : csrf,
                vehicle_id  : id
            },
            beforeSend: function() {
                blockElement($('div#vehicle_attachment_modal .modal-content'));
            },
            success: function(result){
                if(result.status){
                    reload_vehicle_attachment_table(result.vehicleAttachments);
                }else{
                    showError('Error',result.message);
                }
            },
            error:function(reqObject,errStatus,errThrown){
                showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
            },
            complete:function(){
                $('div#vehicle_attachment_modal .modal-content').unblock();
            }
        });

    });

    $('body').on('click','button.btn_vehicle_accessories',function (e) {
        accessories_table.clear().draw();
        $('button.btn_options_popover').popover('hide');
        var id                  = parseInt($(this).closest('table').DataTable().row($(this).closest("tr").find('td:eq(0)')).data().id);
        var csrf                = $('meta[name="csrf-token"]').attr('content');
        $('input#accessory_vehicle_id').val(id);
        var accessories_modal   = $('div#vehicle_accessories_modal').modal();
        $.ajax({
            url : sys_base_url+'/vms/Vehicles/VehicleAccessories',
            type: 'POST',
            dataType: 'json',
            data: {
                _token      : csrf,
                vehicle_id  : id
            },
            beforeSend: function() {
                blockElement($('div#vehicle_accessories_modal .modal-content'));
            },
            success: function(result){
                if(result.status){
                    reload_vehicle_accessories_table(result.vehicleAccessories);
                }else{
                    showError('Error',result.message);
                }
            },
            error:function(reqObject,errStatus,errThrown){
                showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
            },
            complete:function(){
                $('div#vehicle_accessories_modal .modal-content').unblock();
            }
        });

    });

    $('body').on('click','button.btn_vehicle_keys',function (e) {
        keys_table.clear().draw();
        $('button.btn_options_popover').popover('hide');
        var id                  = parseInt($(this).closest('table').DataTable().row($(this).closest("tr").find('td:eq(0)')).data().id);
        var csrf                = $('meta[name="csrf-token"]').attr('content');
        $('input#key_vehicle_id').val(id);
        var accessories_modal   = $('div#vehicle_keys_modal').modal();
        $.ajax({
            url : sys_base_url+'/vms/Vehicles/VehicleKeys',
            type: 'POST',
            dataType: 'json',
            data: {
                _token      : csrf,
                vehicle_id  : id
            },
            beforeSend: function() {
                blockElement($('div#vehicle_keys_modal .modal-content'));
            },
            success: function(result){
                if(result.status){
                    reload_vehicle_keys_table(result.vehicleKeys);
                }else{
                    showError('Error',result.message);
                }
            },
            error:function(reqObject,errStatus,errThrown){
                showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
            },
            complete:function(){
                $('div#vehicle_keys_modal .modal-content').unblock();
            }
        });

    });

    $('form#frm_add_vehicle_attachment').submit(function (e) {
        e.preventDefault();
        var csrf                = $('meta[name="csrf-token"]').attr('content');
        var vehicle_id          = $('input#attachment_vehicle_id').val();
        var attachment_type_id  = $('select#attachment_type_id').val();
        var attachment_notes    = $('textarea#attachment_notes').val();
        var vehicle_attachment  = $('input#vehicle_attachment')[0].files[0];
        if(typeof(vehicle_id)!='undefined' && typeof(attachment_type_id)!='undefined' && typeof(vehicle_attachment)!='undefined'){
            var attachment_data     = new FormData();
            attachment_data.append('_token',csrf);
            attachment_data.append('vehicle_id',vehicle_id);
            attachment_data.append('attachment_type_id',attachment_type_id);
            attachment_data.append('vehicle_attachment',vehicle_attachment);
            attachment_data.append('attachment_notes',attachment_notes);
            $.ajax({
                url : sys_base_url+'/vms/Vehicles/AddVehicleAttachment',
                type: 'POST',
                processData: false,  // tell jQuery not to process the data
                contentType: false,  // tell jQuery not to set contentType
                dataType: 'json',
                data: attachment_data,
                beforeSend: function() {
                    attachments_table.clear().draw();
                    blockElement($('div#vehicle_attachment_modal .modal-content'));
                },
                success: function(result){
                    if(result.status){
                        if(result.vehicleAttachments){
                            reload_vehicle_attachment_table(result.vehicleAttachments);
                            $('.fileinput').fileinput('clear');
                            $('select#attachment_type_id').val( $('select#attachment_type_id option:first').attr('value'));
                            $('select#attachment_type_id').trigger( 'change');
                            $('textarea#attachment_notes').val('');
                        }
                        showSuccess('Success',result.message);
                    }else{
                        showError('Error',result.message);
                    }
                },
                error:function(reqObject,errStatus,errThrown){
                    showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
                },
                complete:function(){
                    $('div#vehicle_attachment_modal .modal-content').unblock();
                }
            });
        }else{
            showError('Error','Please fill in all required fields');
        }
    });

    $('form#frm_add_vehicle_accessory').submit(function (e) {
        e.preventDefault();
        var csrf                = $('meta[name="csrf-token"]').attr('content');
        var id                  = $('input#accessory_vehicle_id').val();
        var accessory_type      = $('select#accessory_type_id').val();
        var accessory_quantity  = $('input#accessory_quantity').val();
        var accessory_notes     = $('textarea#accessory_notes').val();
        if(typeof(id)!='undefined' && typeof(accessory_type)!='undefined' && typeof(accessory_quantity)!='undefined'){
            $.ajax({
                url : sys_base_url+'/vms/Vehicles/AddVehicleAccessory',
                type: 'POST',
                dataType: 'json',
                data: {
                    _token              : csrf,
                    vehicle_id          : id,
                    accessory_type_id   : accessory_type,
                    notes               : accessory_notes,
                    quantity            : accessory_quantity,
                },
                beforeSend: function() {
                    accessories_table.clear().draw();
                    blockElement($('div#vehicle_accessories_modal .modal-content'));
                },
                success: function(result){
                    if(result.status){
                        if(result.vehicleAccessories){
                            reload_vehicle_accessories_table(result.vehicleAccessories);
                            $('select#accessory_type_id').val( $('select#accessory_type_id option:first').attr('value'));
                            $('select#accessory_quantity').val(1);
                            $('select#accessory_type_id').trigger( 'change');
                            $('textarea#accessory_notes').val('');
                        }
                        showSuccess('Success',result.message);
                    }else{
                        showError('Error',result.message);
                    }
                },
                error:function(reqObject,errStatus,errThrown){
                    showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
                },
                complete:function(){
                    $('div#vehicle_accessories_modal .modal-content').unblock();
                }
            });
        }else{
            showError('Error','Please fill in all required fields');
        }
    });

    $('form#frm_add_vehicle_key').submit(function (e) {
        e.preventDefault();
        var csrf        = $('meta[name="csrf-token"]').attr('content');
        var id          = $('input#key_vehicle_id').val();
        var key_type    = $('select#key_type_id').val();
        var key_qty     = $('input#key_count').val();
        var key_holder  = $('select#key_received_by').val();
        var key_notes   = $('textarea#key_notes').val();
        if(typeof(id)!='undefined' && typeof(key_type)!='undefined' && typeof(key_holder)!='undefined' && typeof(key_qty)!='undefined'){
            $.ajax({
                url : sys_base_url+'/vms/Vehicles/AddVehicleKey',
                type: 'POST',
                dataType: 'json',
                data: {
                    _token      : csrf,
                    vehicle_id  : id,
                    key_type_id : key_type,
                    key_count   : key_qty,
                    notes       : key_notes,
                    received_by : key_holder,
                },
                beforeSend: function() {
                    keys_table.clear().draw();
                    blockElement($('div#vehicle_keys_modal .modal-content'));
                },
                success: function(result){
                    if(result.status){
                        if(result.vehicleKeys){
                            reload_vehicle_keys_table(result.vehicleKeys);
                            $('select#key_type_id').val( $('select#key_type_id option:first').attr('value'));
                            $('select#key_type_id').trigger( 'change');
                            $('select#key_received_by').val('');
                            $('select#key_received_by').trigger( 'change');
                            $('input#key_count').val(1);
                            $('textarea#key_notes').val('');
                        }
                        showSuccess('Success',result.message);
                    }else{
                        showError('Error',result.message);
                    }
                },
                error:function(reqObject,errStatus,errThrown){
                    showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
                },
                complete:function(){
                    $('div#vehicle_keys_modal .modal-content').unblock();
                }
            });
        }else{
            showError('Error','Please fill in all required fields');
        }
    });

    var vSettingsPopover ={
        html        : true,
        selector    : 'button.btn_options_popover',
        content     : function(){
            return $(this).next('div').html();
        },
        animation   : true
    }

    $('body').popover(vSettingsPopover);
    /*
    $('button.btn_options_popover').popover({
        html        : true,
        content     : function(){
            return $(this).next('div').html();
        },
        animation   : true
    });*/

    $('body').tooltip( {selector: '[data-toggle=tooltip]'} );

    $('#item_barcode_print').on('click', function() {
        var divContents     = $('div#div_item_barcode_print').html();
        var is_bar_printer  = $('input#prntr_type_barcode').is(':checked');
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

});

function reload_vehicle_attachment_table(vehicle_attachments){
    var serial              = 1;
    var attachments_table   = $('table#vehicles_attachments_table').DataTable();
    attachments_table.clear();
    if(typeof(vehicle_attachments) != "undefined" && vehicle_attachments.length > 0){
        for(idx in vehicle_attachments){
            attachments_table.row.add([
                serial++,
                vehicle_attachments[idx].attachment_type.attachment_type_ar,
                vehicle_attachments[idx].notes,
                vehicle_attachments[idx].user.name,
                vehicle_attachments[idx].created_at,
                '<a href="'+sys_base_url +'/vms/Vehicles/Download/'+vehicle_attachments[idx].id+'"><i class="fa fa-download"></i></a>'
            ]);
        }
    }
    attachments_table.draw();
}

function reload_vehicle_accessories_table(vehicle_accessories){
    var serial              = 1;
    var accessories_table   = $('table#vehicles_accessories_table').DataTable();
    accessories_table.clear();
    if(typeof(vehicle_accessories) != "undefined" && vehicle_accessories.length > 0){
        console.log(vehicle_accessories)
        for(idx in vehicle_accessories){
            accessories_table.row.add([
                serial++,
                vehicle_accessories[idx].accessory_type.accessory_type_ar,
                vehicle_accessories[idx].quantity,
                vehicle_accessories[idx].notes,
                vehicle_accessories[idx].user.name,
                vehicle_accessories[idx].created_at
            ]);
        }
    }
    accessories_table.draw();
}

function reload_vehicle_keys_table(vehicle_keys){
    var serial              = 1;
    var keys_table   = $('table#vehicles_keys_table').DataTable();
    keys_table.clear();
    if(typeof(vehicle_keys) != "undefined" && vehicle_keys.length > 0){
        for(idx in vehicle_keys){
            keys_table.row.add([
                serial++,
                vehicle_keys[idx].key_type.key_type_ar,
                vehicle_keys[idx].quantity,
                (vehicle_keys[idx].key_holder != null)?vehicle_keys[idx].key_holder.employee_name_ar:'',
                vehicle_keys[idx].notes,
                vehicle_keys[idx].user.name,
                vehicle_keys[idx].created_at
            ]);
        }
    }
    keys_table.draw();
}

function print_vms_item_barcode(code,desc){
    JsBarcode("#item_barcode", code, {
        format: "CODE128",
        width: 1.5,
        height:50,
        lineColor: "#000",
        fontOptions:"normal",
        font:"arial",
        fontSize:17
    });
    $('div#item_code').text(desc);
    $('div#modal_barcode').modal();
}
