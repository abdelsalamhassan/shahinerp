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
                    type: 'GET',/*
                    data: {
                        customer: customer,
                    },*/
                    success: function (response) {
                        $.each(response, function (i, member) {
                            $('#AddressID').append($("<option />").val(member.AddressID).text((member.Name)?member.Name:'--'))
                        });
                        $("#AddressID").select2().trigger('change');
                        $('#AddressID').removeAttr('disabled');

                    },
                    error: function (){

                    }
                });
            });

            $(document).on('change', '#AddressID', function () {
                var address = $('#AddressID').val();
                $('#CustomerID').attr('disabled');
                $('#customerData').removeClass('hide');
                $('#customerData >>> input').val("");

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: sys_base_url+'/industrySales/find_address',
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        address: address,
                    },
                    success: function (response) {
                        $('#customerData').removeClass('hide');
                        /*$.each(response, function (key, value) {
                            console.log(key);
                            $("#"+key).val(response.key),
                        });*/
                        $("#Contact").val(response.Contact);
                        $("#Telephone").val(response.Telephone);
                        $("#Fax").val(response.Fax);
                        $("#Mobile").val(response.Mobile);
                        $("#Email").val(response.Email);
                        $("#Line1").val(response.Line1);
                        $("#Line2").val(response.Line2);
                        $("#Line3").val(response.Line3);
                        $("#Line4").val(response.Line4);
                        $("#Postcode").val(response.Postcode);
                        $("#CustomerID").select2();
                        $('#CustomerID').removeAttr('disabled');
                    },
                    error: function (){
                        $('#CustomerID').removeAttr('disabled');
                    }
                });
            });
    </script>