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
                url: sys_base_url+'/industrySales/enquiry_info/'+EnquiryID,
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
    $(document).on('click', '#addRow', function () {
        $(this).attr('disabled', true);
        $('.disable_on_save').prop('disabled', true);
        var table = $(this).closest('.row').siblings('.table').attr('id');
            var row = '<tr class= "loading">'
            + '<td class="ID">'
            + '</td>'
            + '<td class="Name" td_type="text">'
            + '<input type="text" class="Name form-control">'
            + '</td>'
            + '<td  class="ExpectedInvoiceDate" td_type="date">'
            + '<div class="input-group date">'
            + '<input type="text"  class="ExpectedInvoiceDate form-control date">'
            + '<div class="input-group-addon">'
            + '<i class="fa fa-calendar">'
            + '</i>'
            + '</div>'
            + '</div>'
            + '</td>'
            + '<td td_type="number" class="ExpectedInvoiceValue">'
            + '<input class="ExpectedInvoiceValue form-control" value="0" min="0" onkeypress="return (event.charCode == 8 || event.charCode == 1) ? null : event.charCode >= 48 && event.charCode <= 57 ||  event.charCode == 46"  type="number"  placeholder="0"/></td>'
            + '<td td_type="number" class="ActualInvoiceValue">'
            + '<input class="ActualInvoiceValue form-control" value="0" min="0" onkeypress="return (event.charCode == 8 || event.charCode == 1) ? null : event.charCode >= 48 && event.charCode <= 57 ||  event.charCode == 46"  type="number"  placeholder="0"/></td>'
            + '</td>'
            + '<td class="option">'
            // + '<div class="col-md-4 ">'
            + '<button type="button" class="disable_on_save btn btn-success  saveRow"><span class="fa  fa-floppy-o"></span></button>'
            + '<button type="button" class="disable_on_save btn btn-danger  deleteRow"><span class="fa fa-trash"></span></button>'
            // + '</div>'
            + '</td>'
            + '</tr>';
            $("#invoicing_table").append(row);
            $(".date").datetimepicker({format: 'YYYY-MM-DD', maxDate: today});
    });
    // {{--------  End ADD  row  --------------}}


    // {{--------   Save  row  --------------}}
    $(document).on("click", ".saveRow", function () {
        var empty = false;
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
            $('.disable_on_save').prop('disabled', true);
            var contractID           = $('#showContractID').val();
            var inputs               = $(this).parents("tr").find('input');
            var invoiceID            = parseInt($(this).parents("tr").attr('id'));
            var name                 = inputs.filter('.Name').val();
            var expectedInvoiceDate  = inputs.filter('.ExpectedInvoiceDate').val();
            var expectedInvoiceValue = inputs.filter('.ExpectedInvoiceValue').val();
            var actualInvoiceValue   = inputs.filter('.ActualInvoiceValue').val();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: (!isNaN(invoiceID)) ?  sys_base_url+'/industrySales/invoice/'+invoiceID  :sys_base_url+'/industrySales/'+contractID+'/invoice',
                dataType: 'json',
                type:(!isNaN(invoiceID)) ? 'PUT' :'POST',
                data: {
                    Name: name,
                    ExpectedInvoiceDate: expectedInvoiceDate,
                    ExpectedInvoiceValue: expectedInvoiceValue,
                    ActualInvoiceValue: actualInvoiceValue,
                },
                success: function (response) {
                    /*--------- all input  ------------------*/
                    var inputs = $(".loading").find('input');
                    inputs.each(function () {
                        $(this).parents("td").html($(this).val());
                    });
                    /*--------------------------*/
                    $(".loading > td.ID").text(response.data.ContractInvoiceScheduleID).attr("current_value",response.data.ContractInvoiceScheduleID);
                    $('#ContractValue').val(response.data.contract.expected_invoicing);
                    $('#ContractOriginalValue').val(response.data.contract.actual_invoicing);
                    // $('#ContractInvoicedValue').val(response.data.contract.ContractValue - response.data.contract.ContractOriginalValue);
                    $('#ContractInvoicedValue').val(response.data.contract.ContractInvoicedValue);
                    $(".loading").attr('id', response.data.ContractInvoiceScheduleID);
                    var saveButton = $(".loading").find(".saveRow");
                    saveButton.html('<span class="fa fa-edit"></span>');
                    saveButton.removeClass('saveRow');
                    saveButton.removeClass('btn-success');
                    saveButton.addClass('editRow');
                    saveButton.addClass('btn-primary');
                    saveButton.prop('disabled', false);
                    $('.disable_on_save').prop('disabled', false);
                    $(".loading").find("#cancel").hide('slow').delay(1000).remove();
                    $(".loading").find(".deleteRow").show('slow').delay(1000);
                    $(".loading").removeClass('loading');
                    $.toast({
                            text: response.message,
                            position:  "{{ app()->getLocale() == 'ar' ?  "top-left": "top-right" }}",
                            icon: "success",
                            loaderBg: "#e3c94b",
                    });
                },
                error: function (response){
                    $.each(response.responseJSON.errors, function (key, val) {
                        $.toast({
                            heading: key,
                            text: val,
                            position:  "{{ app()->getLocale() == 'ar' ?  "top-left": "top-right" }}",
                            icon: "error",
                            loaderBg: "#e3c94b",
                        });
                    })
                    $('.disable_on_save').prop('disabled', false);
                }
            });
        }
    });
    // {{--------End   Save  row  --------------}}

    // {{--------Delete row in table  --------------}}
    $(document).on('click', '.deleteRow', function () {
        $('.disable_on_save').prop('disabled', true);
        $(this).parents("tr").addClass("deleting");
        $(this).siblings().hide();
        $(this).hide(function () {
            $(this).closest('td').append('<button class="btn btn-danger disable_on_save" type="button" id="yes" style="display: none;">Yes</button>' +
                '<button class="btn btn-default disable_on_save" type="button" id="no" style="display: none;">No</button>');
            $(this).closest('td').find("#yes").show('slow').delay(1000);
            $(this).closest('td').find("#no").show('slow').delay(1000);
        });

    });

    $(document).on('click', '#yes', function () {
        /////////delete request here//////////////
        var invoice = $(this).parents("tr").attr('id');
        $(this).prop('disabled', true);
        if(invoice)
        {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: sys_base_url+'/industrySales/invoice/'+invoice,
                dataType: 'json',
                type: 'DELETE',
                success: function (response) {
                    $('tr.deleting').remove();
                    $('#ContractValue').val(response.data.expected_invoicing);
                    $('#ContractOriginalValue').val(response.data.actual_invoicing);
                    // $('#ContractInvoicedValue').val(response.data.ContractValue - response.data.ContractOriginalValue);
                    $('#ContractInvoicedValue').val(response.data.ContractInvoicedValue);
                    $.toast({
                        heading: "",
                        text:"Your Row Has Been Deleted",
                        position:  "{{ app()->getLocale() == 'ar' ?  "top-left": "top-right" }}",
                        icon: "success",
                        loaderBg: "#e3c94b",
                        hideAfter: 3500,
                        stack: 6,
                    });

                },
                error: function (response){
                    var errors =  response.responseJSON.errors ;
                    $.each(errors, function (key, val) {
                        $.toast({
                            heading: key,
                            text: val,
                            position:  "{{ app()->getLocale() == 'ar' ?  "top-left": "top-right" }}",
                            icon: "error",
                            loaderBg: "#e3c94b",
                        });
                    })
                }

            });
        }else{
            $(this).parents('tr').remove();
        }
        $('.disable_on_save').prop('disabled', false);
    });

    $(document).on('click', '#no', function () {
        $(this).parents('tr').removeClass('deleting');
        $(this).closest('td').find(".deleteRow").show('slow').delay(1000);
        $(this).closest('td').find(".editRow, .saveRow").show('slow').delay(1000);
        $(this).closest('td').find("#yes").hide('slow').delay(1000).remove();
        $(this).closest('td').find("#no").hide('slow').delay(1000).remove();
        $('.disable_on_save').prop('disabled', false);
    });
    // {{----------------------  Delete Row --------------------}}



    // {{----------------------  Edit row --------------------}}
    $(document).on("click", ".editRow", function () {
        $('.disable_on_save').prop('disabled', true);
        $(this).hide(function () {
            $(this).removeClass('editRow');
            $(this).addClass('saveRow');
            $(this).removeClass('btn-primary');
            $(this).addClass('btn-success');
            $(this).html('<span class="fa fa-floppy-o"></span>')
            $(this).closest('td').append('<button class="btn btn-info cancel" type="button" id="cancel" style="display: none;"><span class="fa fa-times"></span></button>');
            let optionTd= $(this).closest('td');
                optionTd.find(".saveRow").show('slow').delay(1000);
                optionTd.find("#cancel").show('slow').delay(1000);
        });
        $(this).siblings().hide();
        $(this).parents("tr").addClass('loading');
        $(this).parents("tr").find("td:not(:last-child,:first-child)").each(function () {
            if ($(this).attr('td_type') == 'number') {
                $(this).html('<input class="'+$(this).attr('class')+' form-control"  value="' + $(this).text() + '" onkeypress="return (event.charCode == 8 || event.charCode == 1) ? null : event.charCode >= 48 && event.charCode <= 57 ||  event.charCode == 46"  type="number"  placeholder="0"/>');
            }
            else if ($(this).attr('td_type') == 'text') {
                $(this).html('<input type="text" class="'+$(this).attr('class')+' form-control" value="' + $(this).text() + '">');
            }
            else if ($(this).attr('td_type') == 'date') {
                $(this).html('<div class="input-group date">'
                + '<input type="text"  class="'+$(this).attr('class')+' form-control date" value="' + $(this).text() + '">'
                + '<div class="input-group-addon">'
                + '<i class="fa fa-calendar"></i>'
                + '</div>'
                + '</div>');
                $('.date').datetimepicker({format: 'YYYY-MM-DD',maxDate:today});
            }
        });
        $(this).prop('disabled', false)

    });

    $(document).on('click', '#cancel', function () {
        $(this).parents('tr').removeClass('loading');
        let optionTd= $(this).closest('td');
            optionTd.find(".deleteRow").show('slow').delay(1000);
            optionTd.find(".saveRow").addClass('editRow');
            optionTd.find(".saveRow").removeClass('saveRow');
            optionTd.find(".editRow").addClass('btn-primary');
            optionTd.find(".editRow").removeClass('btn-success');
            optionTd.find(".editRow").html('<span class="fa fa-edit"></span>')
            optionTd.find("#cancel").hide('slow').delay(1000).remove();
        $('.disable_on_save').prop('disabled', false);
        var inputs = $(".loading").find('input');
        inputs.each(function () {
            $(this).parents("td").html($(this).val());
        });

    });

</script>



