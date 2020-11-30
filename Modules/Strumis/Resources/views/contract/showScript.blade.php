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
                    + '<div class="input-group-addon">'
                    + '<i class="fa  fa-spin fa-money"></i>'
                    + '<input class="value row_data pull-left form-control required " value="10" min="1"  onkeypress="return (event.charCode == 8 || event.charCode == 1) ? null : event.charCode >= 48 && event.charCode <= 57 ||  event.charCode == 46" data-role="input" type="number"  placeholder="0"/></td>'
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
                    $("#allow_table").prepend(row);
                    $(".date").datetimepicker({format: 'dd-MM-yyyy', maxDate: today});
                    $(".js-example-disabled-results").select2();
        });
        
       
</script>