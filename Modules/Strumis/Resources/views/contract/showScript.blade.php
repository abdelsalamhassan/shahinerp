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
                    project_ame: name,
                    project_description: desc
                },
                dataType: 'json',
                type: 'POST',
                success:function(response){
                    if(typeof(response.status) != "undefined" && response.status && typeof(response.project)!=="undefined" && response.project != null){
                        $('#ProjectID').prepend($("<option />").val(response.project.ProjectID).text((response.project.Name)?response.project.Name:'--'))
                        /*response.projects.forEach(project => {
                        });*/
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


</script>
