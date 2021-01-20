<script>
    $(document).ready(function(){


        $('button#btn_purchase_attachment').click(function () {
            $('div#purchase_attachment_modal').modal();
        })
        $('button.frm_del_vClassification_submit').click(function(){
            var clickedButton = $(this);
            swal({
                title: "{{__('maintenance::maintenance.delete_element')}} ",
                text: " {{__('maintenance::maintenance.remove_element')}}",
                type: "warning",
                showCancelButton: true,
                dangerMode: true,
                confirmButtonText: " {{__('maintenance::maintenance.remove')}} ",
                confirmButtonColor: "red",
                cancelButtonText: "{{__('maintenance::maintenance.close')}}",
                closeOnConfirm: false
            }, function(isConfirmed){
                if(isConfirmed){
                    clickedButton.closest('form').submit();
                }else{
                    return false;
                }
            });
        });

        $('#closePR').click(function(){
            var clickedButton = $(this);
            swal({
                title: "{{__('maintenance::maintenance.closePR')}} ",
                text: " {{__('maintenance::maintenance.closeQuery')}}",
                type: "warning",
                showCancelButton: true,
                dangerMode: true,
                confirmButtonText: " {{__('maintenance::maintenance.close')}} ",
                confirmButtonColor: "orange",
                cancelButtonText: "{{__('maintenance::maintenance.cancel')}}",
                closeOnConfirm: false
            }, function(isConfirmed){
                if(isConfirmed){
                    clickedButton.closest('form').submit();
                }else{
                    return false;
                }
            });
        });

        // Select PR Item Type
        $('#PRType').on('change',function(){

            if($(this).val()=="maintenancejobOrder")
            {
                $('#TypeSelect').empty();
                $('#TypeSelect').append(
                    '<label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.JobNumber')}} </label>'+
                    '<select name="jobNumber" id="jobNumber" class="select2 form-control">'+
                    '<option value="">{{__('maintenance::maintenance.ChooseJobOrder')}}</option>'+
                    '@forelse($jobOrders as $job)'+
                    '<option value="{{$job->id}}">{{$job->job_order_number." ".$job->location->ar_name.' '.$job->location->en_name }}</option>'+
                    '@empty'+
                    '@endforelse'+
                    '</select>'
                )
                $('#jobNumber').select2();
            }
            else if($(this).val()=="maintenanceRequest")
            {
                $('#TypeSelect').empty();
                $('#TypeSelect').append(
                    '<label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.RequestNumber')}} </label>'+
                    '<select name="requestNumber" id="requestNumber" class="select2 form-control">'+
                    '<option value="">{{__('maintenance::maintenance.ChooseMaintenanceRequests')}}</option>'+
                    '@forelse($maintenanceRequests as $request)'+
                    '<option value="{{$request->id}}">{{ $request->request_number }}</option>'+
                    '@empty'+
                    '@endforelse'+
                    '</select>'
                )
                $('#requestNumber').select2();
            }
            else
            {
                $('#TypeSelect').empty();
            }


        });
        // END Select  PR Item Type
        $(document).on('change', '#store_item_id', function () {
            var item = $('#store_item_id').val();
            $('#units').attr('disabled');
            $("#units").empty();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: sys_base_url+'/maintenance/item_details',
                dataType: 'json',
                type: 'POST',
                data: {
                    item: item,
                },
                success: function (response) {
                    $("#stock_quantity").val(response.secondary_quantity),
                        $("#units").removeAttr('disabled');
                    $('#units').append($("<option />").val(response.item_primary_unit.unit_name_en).text(response.item_primary_unit.unit_name_en)),
                        $('#units').append($("<option />").val(response.item_secondary_unit.unit_name_en).text(response.item_secondary_unit.unit_name_en)),
                        $("#units").select2()

                },
                error: function (){

                }
            });
        });


        //-----------------------------------------       Service Script                   -----------------------------------------------//
        $('#machine').hide();

        // Select PR Service Type
        $('#PRType2').on('change',function(){

            if($(this).val()=="maintenancejobOrder")
            {



                $('#TypeSelect2').empty();
                $('#TypeSelect2').append(
                    '<label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.JobNumber')}} </label>'+
                    '<select name="jobNumber" id="jobNumber2" class="select2 form-control">'+
                    '<option value="">{{__('maintenance::maintenance.ChooseJobOrder')}}</option>'+
                    '@forelse($jobOrders as $job)'+
                    '<option value="{{$job->id}}">{{$job->job_order_number." ".$job->location->ar_name.' '.$job->location->en_name }}</option>'+
                    '@empty'+
                    '@endforelse'+
                    '</select>'
                )
                $('#jobNumber2').select2();
            }
            else if($(this).val()=="maintenanceRequest")
            {
                $('#TypeSelect2').empty();
                $('#TypeSelect2').append(
                    '<label class="control-label mb-10 text-left">  {{__('maintenance::maintenance.RequestNumber')}} </label>'+
                    '<select name="requestNumber" id="requestNumber2" class="select2 form-control">'+
                    '<option value="">{{__('maintenance::maintenance.ChooseMaintenanceRequests')}}</option>'+
                    '@forelse($maintenanceRequests as $request)'+
                    '<option value="{{$request->id}}">{{ $request->request_number }}</option>'+
                    '@empty'+
                    '@endforelse'+
                    '</select>'
                )
                $('#requestNumber2').select2();
            }
            else
            {
                $('#TypeSelect2').empty();
            }


        });
        // END Select  PR Service Type


        $(document).on('change' , '#PRType2' , function () {
            $("#machine_id").empty();
            var typeValue = $('#PRType2').val();
            if ( typeValue == 'maintenanceRequest')
            {
                $('#machine').show();
            }else
            {
                $('#machine').hide();
            }
            $(document).on('change' , '#requestNumber2' , function () {

                var requestNumber2 = $('#requestNumber2').val();
                $.ajax({
                    headers:{
                        'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content')
                    },
                    url : sys_base_url + '/maintenance/get_request_machine/'+requestNumber2,
                    dataType : 'json',
                    type : 'GET' ,

                    success : function (response) {
                        $('#machine_id').empty();
                        $('#machine_id').append($("<option />").val(response.id).text(response.machine_description));
                        $('#machine_id').select2();

                        // if(response)
                        // {
                        //     // $('#machine_id').empty();
                        //     $.each(response,function(key,value){
                        //         $('#machine_id').append($("<option/>", {
                        //             value: response.id,
                        //             text: response.machine_description
                        //         }));
                        //         $('#machine_id').select2()
                        //     });
                        // }
                    },
                    error:function () {

                    }

                })
            });

        })


    });

    $(document).ready(function(){
        $('a[data-toggle="tab"]').on('show.bs.tab', function(e) {
            localStorage.setItem('activeTab', $(e.target).attr('href'));
        });
        var activeTab = localStorage.getItem('activeTab');
        if(activeTab){
            $('#Tab a[href="' + activeTab + '"]').tab('show');
            $('#Tab2 a[href="' + activeTab + '"]').tab('show');
        }
    });
</script>