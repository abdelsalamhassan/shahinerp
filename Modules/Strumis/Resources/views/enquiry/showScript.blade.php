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

        $(document).on('change', '#CustomerID', function () {
                var customer = $('#CustomerID').val();
                $('#AddressID').attr('disabled');
                $("#AddressID").empty();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: sys_base_url+'/industrySales/customer_addresses/'+customer,
                    dataType: 'json',
                    type: 'GET',
                    success: function (response) {
                        $.each(response, function (i, member) {
                            $('#AddressID').append($("<option />").val(member.AddressID).text((member.Name)?member.Name:'--'))
                        });
                        localStorage.setItem('Addresses', JSON.stringify(response));
                        $("#AddressID").val($("#AddressID option:first").val());
                        $("#AddressID").select2().trigger('change');
                        $('#AddressID').removeAttr('disabled');

                    },
                    error: function (){

                    }
                });
            });

            $(document).on('change', '#AddressID', function () {
                var addressID = $('#AddressID').val();
                $('#CustomerID').attr('disabled');
                $('#customerData').removeClass('hide');
                $('#customerData >>> input').val("");

                var addressInfo = JSON.parse(localStorage.getItem('Addresses'));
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
    </script>