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


        $('i#add_project_modal_btn').click(function () {
            $('div#modal_add_project').modal();
        });

        $('form:has("a.cancel_edit_lnk") input, form:has("a.cancel_edit_lnk") select').on('change',function () {
            $('a.cancel_edit_lnk').removeClass('disabled');
        });

        $('select#PhaseSource').change(function(){
            if($(this).val()==1){
                $('select#LotSource').val(1);
                $('select#LotSource option[value="2"]').attr("disabled",true);
            }else{
                $('select#LotSource option[value="2"]').attr("disabled",false);
            }
            $('select#LotSource').select2().trigger('change');
        });

        $('select#PhaseSource').trigger('change');
        $('button#modal_add_project_btn').click(function(){
            var formAction  = $(this).closest('form').attr('action');
            var name        = $.trim($('input#project_name').val());
            var desc        = $.trim($('input#project_description').val());
            if(name.length < 1){
                showError('Error','Please Enter Project Name');
            }else
            $.ajax({
                url:formAction,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    project_name: name,
                    project_description: desc
                },
                dataType: 'json',
                type: 'POST',
                success:function(response){
                    if(typeof(response.status) != "undefined" && response.status && typeof(response.project)!=="undefined" && response.project != null){
                        $('#ProjectID option:first').after($("<option />").val(response.project.ProjectID).text((response.project.Name)?response.project.Name:'--'))
                        $('#ProjectID').val(response.project.ProjectID).trigger('change');
                        $('input#project_name').val('');
                        $('input#project_description').val('');
                        $('div#modal_add_project').modal('hide');
                    }else if(typeof(response.status) != "undefined" && !response.status){
                        var message ='';
                        for (var key in  response.errors) {
                            message+= response.errors[key][0]+',';
                        }
                        showError('Error',message);
                    }
                },
                error:function(reqObject,errStatus,errThrown){
                    showError('Unexpected Error','Code('+errStatus+') : '+errThrown+', Please Contact System Admin.');
                }
            });
        });
    });



    $(document).on('change', '#EnquiryID', function () {
        var EnquiryID = $('#EnquiryID').val();
        // $('#customerData >>> input').not('#CustomerReference').val("");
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

    $(document).on('change', '#CustomerID', function () {
        var CustomerID = parseInt($('#CustomerID').val());
        // $('#customerData >>> input').not('#CustomerReference').val("");
        if(!isNaN(CustomerID)){
            $.ajax({
                url: sys_base_url+'/industrySales/customer/'+CustomerID,
                dataType: 'json',
                type: 'GET',
                success: function (response) {
                    if(typeof(response.status!="undefined" && response.status)){
                        $('#AddressID').empty();

                        localStorage.setItem('customerAddress', JSON.stringify(response.customer.addresses));
                        if(response.customer.addresses){
                            response.customer.addresses.forEach(address => {
                                    $('#AddressID').append($("<option />").val(address.AddressID).text((address.Name)?address.Name:'--'))
                            });
                            $("#AddressID").val($("#AddressID option:first").val()).trigger('change');;
                        }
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
            $('.editRow').prop('disabled', true);
            $('.deleteRow').prop('disabled', true);
            var table = $(this).closest('.row').siblings('.table').attr('id');
                    var row = '<tr class= "added_now" >' 
                    + '<td td_type="input">' 
                    + '<input type="text" id="Name" class="form-control  Name" name="Name">'
                    + '</td>'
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
                    + '<input class="ExpectedInvoiceValue row_data pull-left form-control required" value="0" min="1"  onkeypress="return (event.charCode == 8 || event.charCode == 1) ? null : event.charCode >= 48 && event.charCode <= 57 ||  event.charCode == 46" data-role="input" type="number"  placeholder="0"/></td>'
                    + '<td td_type="input">'
                    + '<input class="ActualInvoiceValue row_data pull-left form-control required" value="0" min="0"  onkeypress="return (event.charCode == 8 || event.charCode == 1) ? null : event.charCode >= 48 && event.charCode <= 57 ||  event.charCode == 46" data-role="input" type="number"  placeholder="0"/></td>'
                    + '</td>'
                    + '<td>'
                    // + '<div class="col-md-4 ">'
                    + '<button type="button" class="set_all_disabled btn btn-primary  saveRow"><span class="fa  fa-floppy-o"></span></button>'
                    + '<button type="button" class="set_all_disabled btn btn-danger  deleteRow"><span class="fa fa-trash"></span></button>'
                    // + '</div>'
                    + '</td>'
                    + '</tr>';
                    $("#invoicing_table").prepend(row);
                    $(".date").datetimepicker({format: 'DD-MM-YYYY', maxDate: today});
        });
        // {{--------  End ADD  row  --------------}}


        // {{--------   save  row  --------------}}
        $(document).on("click", ".saveRow", function () {
            var empty = false;
            var call_save = false;
            var input = $(this).parents("tr").find('input[type="text"],input[type="number"]');

            input.each(function () {
                if (!$(this).val() || $(this).val() == "") {
                    $(this).parent().addClass("has-error");
                    empty = true;
                } else {
                    $(this).parent().removeClass("has-error");
                }
            });

            $(this).parents("tr").find(".has-error").first().focus();


            if (!empty) {
                $(this).prop('disabled', true);
                $('.disable_on_save').prop('disabled', true);
                var contractID = $('#ContractID').val();
                var name = $(this).parents("tr").find('.Name').val();
                var expectedInvoiceDate = $(this).parents("tr").find('.ExpectedInvoiceDate').val();
                var expectedInvoiceValue = $(this).parents("tr").find('.ExpectedInvoiceValue').val();
                var actualInvoiceValue = $(this).parents("tr").find('.ActualInvoiceValue').val();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: '/industrySales/invoice/',
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        ContractID: contractID,
                        Name: name,
                        ExpectedInvoiceDate: expectedInvoiceDate,
                        ExpectedInvoiceValue: expectedInvoiceValue,
                        ActualInvoiceValue: actualInvoiceValue,
                    },
                    success: function (response) {
                        alert("Bingo!!")
                            /*--------- all input  ------------------*/
                            var input_array = ['Name_v', 'ExpectedInvoiceDate_v', 'ExpectedInvoiceValue_v','ActualInvoiceValue_v'];
                            var all_input = $(this).parents("tr").find('input[type="text"],[type="number"]');
                            var i = 0;
                            all_input.each(function () {
                                var value_select = $(this).val();
                                $(this).parents("td").addClass(input_array[i]).attr('current_value', value_select).html(value_select);
                                i++;
                            });
                            /*--------------------------*/
                            if ($(this).parents("tr").hasClass('added_now')) {
                                $(this).parents("tr").removeClass('added_now');
                            }
                            if ($(this).parents("tr").hasClass('edited_now')) {
                                $(this).parents("tr").removeClass('edited_now');
                            }
                            $(this).parents("tr").attr('id', response.invoice.id);
                            $('#save_po').prop('disabled', false);
                            $('.add_row').prop('disabled', false);
                            $('.deleteRow').prop('disabled', false);
                            $('.editRow').prop('disabled', false);
                            $(this).text(Edit);
                            $(this).removeClass('saveRow');
                            $(this).addClass('editRow');
                            $(this).prop('disabled', false);
                            $(".errorTableMessage").hide();
                        
                    },
                    error: function (response){
                        alert("a7a!!")
                        console.log(response.responseJSON.errors)
                            $.each(response.responseJSON.errors, function (key, val) {
                                $.toast({
                                    heading: key,
                                    text: val,
                                    position:  "{{ app()->getLocale() == 'ar' ?  "top-left": "top-right" }}",
                                    icon: "error",
                                    loaderBg: "#e3c94b",
                                });
                            })
                            $('#save_details').removeAttr('disabled');
                            $('.disable_on_save').prop('disabled', false);
                            $(this).prop('disabled', false);
                        }

                });
            }
        });
        
        // {{--------End   save  row  --------------}}

        // {{--------delete row in table  --------------}}
        $(document).on('click', '.deleteRow', function () {
            $('#save_po').prop('disabled', true);
            $('.add_row').prop('disabled', true);
            $('.editRow').prop('disabled', true);
            $(this).siblings().hide();
            $(this).hide(function () {
                $(this).closest('td').append('<button class="btn btn-danger set_all_disabled" type="button" id="yes" style="display: none;">Yes</button>' +
                    '<button class="btn btn-default set_all_disabled" type="button" id="no" style="display: none;">No</button>');
                $(this).closest('td').find("#yes").show('slow').delay(1000);
                $(this).closest('td').find("#no").show('slow').delay(1000);
            });
           
        });
        $(document).on('click', '#yes', function () {
            /////////delete request here//////////////
            var invoice = $(this).parents("tr").attr('id');
            // $.ajax({
            //     headers: {
            //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //     },
            //     url: '/industrySales/invoice/'+invoice,
            //     dataType: 'json',
            //     type: 'DELETE',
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
            //             // deleted.closest('td').find(".deleteRow").show('slow').delay(1000);
            //             deleted.closest('td').find("#yes").hide('slow').delay(1000).remove();
            //             deleted.closest('td').find("#no").hide('slow').delay(1000).remove();
            //         }
            //         else {
            //             notification('glyphicon glyphicon-success-sign','Congratulations','Your Row Has Been Deleted')','success');
            //             deleted.parents('tr').remove();
            //             $(".add_row").removeAttr("disabled");
            //             $('#save_po').prop('disabled', false);
            //             $('.add_row').prop('disabled', false);
            //             $('.editRow').prop('disabled', false);
            //         }
            //     }
            // });
            $.toast({
                heading: "",
                text:"Your Row Has Been Deleted",
                position:  "{{ app()->getLocale() == 'ar' ?  "top-left": "top-right" }}",
                icon: "success",
                loaderBg: "#e3c94b",
                hideAfter: 3500,
                stack: 6,
            });
            $(this).parents('tr').remove();
            $('.add_row').prop('disabled', false);
            $('.editRow').prop('disabled', false);
        });
        $(document).on('click', '#no', function () {
            $(this).closest('td').find(".deleteRow").show('slow').delay(1000);
            $(this).closest('td').find(".saveRow").show('slow').delay(1000);
            $(this).closest('td').find("#yes").hide('slow').delay(1000).remove();
            $(this).closest('td').find("#no").hide('slow').delay(1000).remove();
            $('.add_row').prop('disabled', false);
            $('.editRow').prop('disabled', false);
        });




       
</script>
