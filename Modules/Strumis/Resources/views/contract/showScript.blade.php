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
            $('#customerData').removeClass('hide');
            $('#customerData >>> input').not('#CustomerReference').val("");

            $.ajax({
                url: sys_base_url+'/industrySales/find_address',
                dataType: 'json',
                type: 'GET',
                success: function (response) {
                    $.each(response, function (i, cutomer) {
                        $('#CustomerID').append($("<option />").val(cutomer.CustomerID).text((cutomer.Name)))
                    });
                    var addresses = response.address ; 
                    localStorage.setItem('customerAddress', addresses);
                    $.each(, function (i, address) {
                        $('#AddressID').append($("<option />").val(address.AddressID).text((address.Name)?member.Name:'--'))
                    });
                    $("#AddressID").select2().trigger('change');
                    $('#AddressID').removeAttr('disabled');
                },
                error: function (){
                    $('#CustomerID').removeAttr('disabled');
                }
            });
        });

    $(document).on('change', '#AddressID', function () {
            var address = $('#AddressID').val();
            $('#customerData >>> input').not('#CustomerReference').val("");

            var addressInfo = localStorage.getItem('customerAddress');
            
                    /*$.each(response, function (key, value) {
                        console.log(key);
                        $("#"+key).val(response.key),
                    });*/

                    $("#ContractContact").val(response.Contact);
                    $("#ContractTelephone").val(response.Telephone);
                    $("#ContractFax").val(response.Fax);
                    $("#ContractMobile").val(response.Mobile);
                    $("#ContractEmail").val(response.Email);
                    $("#ContractLine1").val(response.Line1);
                    $("#ContractLine2").val(response.Line2);
                    $("#ContractLine3").val(response.Line3);
                    $("#ContractLine4").val(response.Line4);
                    $("#ContractPostcode").val(response.Postcode);
               
    });
        
       
</script>