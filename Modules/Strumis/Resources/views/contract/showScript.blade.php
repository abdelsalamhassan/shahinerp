<script>
    var today = new Date();
    today.setDate(today.getDate());
    $('div.datepicker input,div.datetimepickerDate input').datetimepicker({
        format: 'YYYY-MM-DD',
        maxDate: today
    });
    $(document).ready(function(){


        $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
            localStorage.setItem('activeTab', $(e.target).attr('href'));
        });
        var activeTab = localStorage.getItem('activeTab');

        if(activeTab){
            $('#cutomerTabs a[href="' + activeTab + '"]').tab('show');
        }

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
    });

    

    $(document).on('change', '#EnquiryID', function () {
            var EnquiryID = $('#EnquiryID').val();
            $('#customerData >>> input').not('#CustomerReference').val("");
        if(EnquiryID){
            $.ajax({
                url: /*sys_base_url+*/'/industrySales/enquiry_info/'+EnquiryID,
                dataType: 'json',
                type: 'GET',
                success: function (response) {
                    if(response){
                        $('#CustomerID,#AddressID').empty();
                        $('#CustomerID').append($("<option />").val(response.CustomerID).text((response.Name)))
                        
                        response.addresses.forEach(address => {
                            $('#AddressID').append($("<option />").val(address.AddressID).text((address.Name)?address.Name:'--'))
                        });
                       
                        localStorage.setItem('customerAddress', JSON.stringify(response.addresses));
                        $("#AddressID").val($("#AddressID option:first").val());
                        $("#AddressID").select2().trigger('change');
                        $('#AddressID').removeAttr('disabled');
                    }
                },
                error: function (){

                }
            });
        }    
    });

    $(document).on('change', '#AddressID', function () {
            var addressID = $('#AddressID').val();
            $('#customerData >>> input').not('#CustomerReference').val("");
            var addressInfo = JSON.parse(localStorage.getItem('customerAddress'));
                if(addressInfo){
                    const address = addressInfo.find( ({ AddressID }) => AddressID == addressID );
                    if(address){
                        $("#ContractContact").val(address.Contact);
                        $("#ContractTelephone").val(address.Telephone);
                        $("#ContractFax").val(address.Fax);
                        $("#ContractMobile").val(address.Mobile);
                        $("#ContractEmail").val(address.Email);
                        $("#ContractLine1").val(address.Line1);
                        $("#ContractLine2").val(address.Line2);
                        $("#ContractLine3").val(address.Line3);
                        $("#ContractLine4").val(address.Line4);
                        $("#ContractPostcode").val(address.Postcode);
                    }
                }  
    });

    /////////////////////////////////////////////ADD Row///////////////////////////////////
    $(document).on('click', '#add_row', function () {
            $(this).attr('disabled', true);
            $('#save_po').prop('disabled', true);
            $('.edit_row').prop('disabled', true);
            $('.delete_row').prop('disabled', true);
            var table = $(this).closest('.row').siblings('.table').attr('id');
                    var row = '<tr class= "added_now" >' 
                    + '<td td_type="input">' 
                    + '<input type="text" id="Name" class="form-control  Name" name="Name">'
                    +'</td>'
                    + '<td td_type="date">'
                    + '<div class="input-group date">'
                    + '<input type="text" id="ExpectedInvoiceDate" class="form-control date ExpectedInvoiceDate" name="ExpectedInvoiceDate">'
                    + '<div class="input-group-addon">'
                    + '<i class="fa fa-calendar">'
                    + '</i>'
                    + '</div>'
                    + '</div>'
                    + '</td>'
                    + '<td td_type="input">'
                    + '<input class="ExpectedInvoiceValue row_data pull-left form-control required " value="0" min="1"  onkeypress="return (event.charCode == 8 || event.charCode == 1) ? null : event.charCode >= 48 && event.charCode <= 57 ||  event.charCode == 46" data-role="input" type="number"  placeholder="0"/></td>'
                    + '<td>'
                    + '<input class="ActualInvoiceValue row_data pull-left form-control required " value="0" min="0"  onkeypress="return (event.charCode == 8 || event.charCode == 1) ? null : event.charCode >= 48 && event.charCode <= 57 ||  event.charCode == 46" data-role="input" type="number"  placeholder="0"/></td>'
                    + '</td>'
                    + '<td>'
                    // + '<div class="col-md-4 ">'
                    + '<button type="button" class="set_all_disabled btn btn-primary btn-xs Save_row"><span class="fa  fa-floppy-o"></span></button>'
                    + '<button type="button" class="set_all_disabled btn btn-danger btn-xs delete_row"><span class="fa fa-trash"></span></button>'
                    // + '</div>'
                    + '</td>'
                    + '</tr>';
                    $("#invoicing_table").prepend(row);
                    $(".date").datetimepicker({format: 'DD-MM-YYYY', maxDate: today});
                    $(".js-example-disabled-results").select2();
        });

        // {{--------  End ADD  row  --------------}}




        // {{--------   save  row  --------------}}
        $(document).on("click", ".Save_row", function () {
        var empty = false;
        var call_save = false;
        var input = $(this).parents("tr").find('input[type="text"],input[type="number"]');
        var selectors = $(this).parents("tr").find('select');
        input.each(function () {
            if (!$(this).val() || $(this).val() == "") {
                $(this).addClass("error");
                empty = true;
            } else {
                $(this).removeClass("error");
            }
        });
        selectors.each(function () {
            if (!$(this).val() || $(this).val() == "" || $(this).val() < 0  ) {
                $(this).addClass("error");
                empty = true;
            } else {
                $(this).removeClass("error");
            }
        });

        $(this).parents("tr").find(".error").first().focus();
            var acadimic_from2 = $('#academic_year').find('option:selected').attr('from');
            var acadimic_to2 = $('#academic_year').find('option:selected').attr('to');
            var from_date = $(this).parents("tr").find('.from_date').val();
            var to_date = $(this).parents("tr").find('.to_date').val();
            var value = $(this).parents("tr").find('.value ').val();
            if (from_date < to_date && from_date > acadimic_from2&& from_date < acadimic_to2 && to_date < acadimic_to2&& to_date > acadimic_from2)
            {
            if (!empty) {
                $(this).prop('disabled', true);
                save_table_effect($(this));
                $('.errorMessage2').hide();
                $('.errorMessage1').hide();
                $('.errorMessage3').hide();
            }
            }else {
                if(from_date > to_date){
                    $( ".from_date" ).addClass( "error" );
                    $( ".to_date" ).addClass( "error" );
                }
                else if(from_date<acadimic_from2){
                    $( ".from_date" ).addClass( "error" );
                }
                else if(to_date > acadimic_to2){
                    $( ".to_date" ).addClass( "error" );
                }
                else if (value != null || value == ""){
                    $( ".value" ).addClass( "error" );
                }
            }
    });
    function save_table_effect(thiss) {
        $('.disable_on_save').prop('disabled', true);
        var row = [];
        row.push({
            "ContractID": $('#ContractID').val(),
            "allow_id": thiss.parents("tr").find('.allow_name').val(),
            "from_date": thiss.parents("tr").find('.from_date').val(),
            "to_date": thiss.parents("tr").find('.to_date').val(),
            "value": thiss.parents("tr").find('.value').val(),
            "employee_id": $('#employee').val(),
        })
        var employee_allowances = $('#employee_allowances').val();
        var academic_year_id = $('#academic_year').val();
        var id = thiss.parents("tr").attr('id');
        var allow_id = thiss.parents("tr").find('.allow_name').val();
        var from_date = thiss.parents("tr").find('.from_date').val();
        var to_date = thiss.parents("tr").find('.to_date').val();
        var value = thiss.parents("tr").find('.value').val();
        var employee_id = $('#employee').val();
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '/employees_allowance',
            dataType: 'json',
            type: 'POST',
            data: {
                id: id,
                employee_allowances: employee_allowances,
                from_date: from_date,
                academic_year_id: academic_year_id,
                allow_id: allow_id,
                employee_id: employee_id,
                to_date: to_date,
                value: value,
            },
            success: function (response) {
                if (response['error']) {
                    $('.errorMessage').addClass('hide');
                    $.each(response['error'], function (key, val) {
                        $("#" + key + '_error').removeClass('hide').html(val[0]);
                    })
                    $('#save_details').removeAttr('disabled');
                    $('.disable_on_save').prop('disabled', false);
                }
                else {
                    var table = thiss.parents('table').attr('id');
                    var academic_year = $('#academic_year').val();
                    var allow_name = thiss.parents("tr").find('.allow_name').val();
                    var value = thiss.parents("tr").find('.value').val();
                    var from_date = thiss.parents("tr").find('.from_date').val();
                    var to_date = thiss.parents("tr").find('.to_date').val();
                    /*--------------  all select ------------*/
                    var select_array = ['allow_name_v'];
                    var r = 0;
                    var all_dowp_down = thiss.parents("tr").find('select');
                    all_dowp_down.each(function () {
                        var value_select = $(this).val();
                        var text_select = $(this).find('option:selected').text();
                        $(this).parent("td").addClass(select_array[r]).attr('current_value', value_select).html(text_select);
                        r++;
                    });
                    /*--------- all input  ------------------*/
                    var input_array = ['from_date_v', 'to_date_v', 'value_v'];
                    var all_input = thiss.parents("tr").find('input[type="text"],[type="number"]');
                    var i = 0;
                    all_input.each(function () {
                        var value_select = $(this).val();
                        $(this).parents("td").addClass(input_array[i]).attr('current_value', value_select).html(value_select);
                        i++;
                    });
                    /*--------------------------*/
                    if (thiss.parents("tr").hasClass('added_now')) {
                        thiss.parents("tr").removeClass('added_now');
                    }
                    if (thiss.parents("tr").hasClass('edited_now')) {
                        thiss.parents("tr").removeClass('edited_now');
                    }
                    thiss.parents("tr").attr('id', response['employee_allowance_id']);
                    $('#save_po').prop('disabled', false);
                    $('.add_row').prop('disabled', false);
                    $('.delete_row').prop('disabled', false);
                    $('.edit_row').prop('disabled', false);
                    thiss.text('{{__('admin.Edit')}}');
                    thiss.removeClass('Save_row');
                    thiss.addClass('edit_row');
                    thiss.prop('disabled', false);
                    $(".errorTableMessage").hide();
                }
            }
        });
    }
        // {{--------End   save  row  --------------}}

        // {{--------delete row in table  --------------}}
        $(document).on('click', '.delete_row', function () {
            $('#save_po').prop('disabled', true);
            $('.add_row').prop('disabled', true);
            $('.edit_row').prop('disabled', true);
            $(this).hide(function () {
                $(this).closest('td').append('<button class="btn btn-danger set_all_disabled" type="button" id="yes" style="display: none;">yes</button>' +
                    '<button class="btn btn-default set_all_disabled" type="button" id="no" style="display: none;">no</button>');
                $(this).closest('td').find("#yes").show('slow').delay(1000);
                $(this).closest('td').find("#no").show('slow').delay(1000);
            });
        });
        $(document).on('click', '#yes', function () {
            /////////delete request here//////////////
            var invoice = $(this).parents("tr").attr('id');
            var deleted = $(this);
            // $.ajax({
            //     headers: {
            //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //     },
            //     url: '/industrySales/invoice/'+id,
            //     dataType: 'json',
            //     type: 'DELETE',
            //     data: {
            //         invoice: invoice,
            //     },
            //     success: function (response) {
            //         if (response['error']) {
            //             $('.errorMessage').addClass('hide');
            //             $.each(response['error'], function (key, val) {
            //                 notification('glyphicon glyphicon-warning-sign','warning',val,'danger');
            //             });
            //             $('#save_details').removeAttr('disabled');
            //             $('.disable_on_save').prop('disabled', false);
            //         }
            //         else if (response['Not Valid']){
            //             notification('glyphicon glyphicon-warning-sign','warning','{{__('admin.This_Row_Had_Been_Used_in_Salary_Calculation')}}','danger');
            //             $('#save_details').removeAttr('disabled');
            //             $('.disable_on_save').prop('disabled', false);
            //             // deleted.closest('td').find(".delete_row").show('slow').delay(1000);
            //             deleted.closest('td').find("#yes").hide('slow').delay(1000).remove();
            //             deleted.closest('td').find("#no").hide('slow').delay(1000).remove();
            //         }
            //         else {
            //             notification('glyphicon glyphicon-success-sign','Congratulations','Your Row Has Been Deleted')','success');
            //             deleted.parents('tr').remove();
            //             $(".add_row").removeAttr("disabled");
            //             $('#save_po').prop('disabled', false);
            //             $('.add_row').prop('disabled', false);
            //             $('.edit_row').prop('disabled', false);
            //         }
            //     }
            // });
            $.toast({
            heading: "Congratulations",
            text:"Your Row Has Been Deleted",
            position:  "top-left",
            icon: "success",
            loaderBg: "#e3c94b",
            hideAfter: 3500,
            stack: 6,
        });
            deleted.parents('tr').remove();
            $('.add_row').prop('disabled', false);
            $('.edit_row').prop('disabled', false);
        });
        $(document).on('click', '#no', function () {
            $(this).closest('td').find(".delete_row").show('slow').delay(1000);
            $(this).closest('td').find("#yes").hide('slow').delay(1000).remove();
            $(this).closest('td').find("#no").hide('slow').delay(1000).remove();
            $('.add_row').prop('disabled', false);
            $('.edit_row').prop('disabled', false);
        });
       
</script>
