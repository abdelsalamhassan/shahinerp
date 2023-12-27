@extends('layouts.main')

@section('addStyles')
    {{--<link href="{{Module::asset('Vms:css/vehicle.css')}}" rel="stylesheet" type="text/css"/>--}}
<style>
    button#btn_create_new_request span i{
        color: #ffffff;
    }
    button#btn_create_new_request:hover > span i{
        color: #d2252b;
    }
</style>
@endsection

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.purchace_requests')}}</h6>
                    </div>
                    <div class="pull-right">
                        <button type="button" class="btn btn-primary btn-icon-anim" data-toggle="modal" data-target="#modal_purchase" >
                            <span>{{__('vms::vehicle.Add Purchase Request')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="purchaseTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.purchace_request_no')}}</th>
                                            <th>{{__('vms::vehicle.purchace_requset_date')}}</th>
                                            <th>{{__('vms::vehicle.purchace_request_statue')}}</th>
                                            <th>{{__('vms::vehicle.notes')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->

    <!-- Issue Free Material Modal -->
    <div id="modal_purchase" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">{{__('vms::vehicle.purchace_requset_date')}}</h5>
                </div>
                <div class="modal-body">
                    <div class="form-wrap">

                        <form id="purchaseRequestForm" class="form-inline" method="post" >
                            @csrf
                            <input type="hidden" name="purchaseRequestId" id="purchaseRequestId" class="form-control" value="0">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.purchace_requset_date')}}</label>
                                    <div class="input-group date">
                                        <input name="request_date" id="request_date" type="text" class="form-control txt_date_input" required>
                                        <span class="input-group-addon">
                                            <span class="fa fa-calendar"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit"  form="purchaseRequestForm" id="purchaseRequestSave" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.add')}}</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('vms::vehicle.close')}}</button>
                </div>
            </div>
        </div>
    </div>


@endsection


@section('addCustomScripts')
    <script>
         function resetForm(){
            $('input[type=hidden]').val('');
            $("#purchaseRequestForm")[0].reset();
        }
        $(document).ready(function(){

            $('input.txt_date_input').datetimepicker({
                format: 'YYYY-MM-DD'
            });

            let purchaseTbl = $('table#purchaseTable').DataTable({
            dom: 'Blfrtip',
            buttons: [
               //Copy Table
               {
                   extend: 'copyHtml5',
                   text: '<i class="fa fa-copy"></i>',
                   titleAttr: 'Copy'
               },
               //EXCEl Sheet
               {
                   extend: 'excelHtml5',
                   text: '<i class="fa fa-file-excel-o"></i>',
                   titleAttr: 'Excel'
               },
               {
                   extend: 'print',
                   text: '<i class="fa fa-print"></i>',
                   exportOptions: {
                       columns: ':visible'
                   },
                   customize: function (win) {
                       $(win.document.body)
                           .css('font-size', '10pt')
                   }
               },
               //JSON Collection
               {
                   text: '<i class="fa fa-file-code-o"></i>',
                   titleAttr: 'JSON Collection',
                   action: function (e, dt, button, config) {
                       var data = dt.buttons.exportData();

                       $.fn.dataTable.fileSave(
                           new Blob([JSON.stringify(data)]),
                           'Export.json'
                       );
                   }
               },
               //HIDE Colmuns
               {
                   extend: 'colvis',
                   colvis: 'Change columns',
                   columnText: function (dt, idx, title) {
                       return (idx + 1) + ': ' + title;
                   },
                   text: '<i class="fa fa-spin fa-eye-slash"></i>',
                   titleAttr: 'Column visibility'
               },

           ],
           stateSave: true,
           lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
           processing: true,
           serverSide: true,
           ajax: window.location.href,//sys_base_url+'/strumis/customers',
           columns: [
               {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
               {data: 'id', name: 'id', visible: false},
               {data: 'request_number', name: 'request_number'},
               {data: 'request_date', name: 'request_date'},
               {data: 'is_saved', name: 'is_saved'},
               {data: 'request_notes', name: 'request_notes'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       });

        // // Get Data For One Record To Update It
        // $('table#vehicleAuthorizationsTable').on('click', ".edit_auth_btn", function () {
        //         var currentID = vehicleAuthorizationsTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
        //         $.ajax({
        //             headers: {
        //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //             },
        //             url: '{{ url('vms/Authorizations')}}/'+currentID+'/edit',
        //             dataType: 'json',
        //             type: 'GET',
        //             beforeSend: function () {
        //                 blockElement($('vehicleAuthorizationsForm'));
        //             },
        //             success: function (data) {
        //                 $('input#vehicleAuthorizationsId').val(data.id);
        //                 $('select#vehicle_id').val(data.vehicle_id).trigger('change',{vehicle_id:data.vehicle_id});
        //                 $('select#driver_id').val(data.driver_id).trigger('change',{driver_id:data.driver_id});
        //                 $('input#start_date').val(data.start_date);
        //                 $('input#end_date').val(data.end_date);
        //                 $('input[name = is_international]').prop('checked',false);
        //                 $('input[name = is_international][value='+data.is_international+']').prop('checked',true);
        //                 //$('input#auth_type_loc').val(data.auth_type_loc);
        //                 $('textarea#notes').val(data.notes);
        //                 $('div#vehicleAuthorizationsModal').modal();
        //             },
        //             error: function () {
        //                 showError('error', 'Unexpected error occurred');
        //             },
        //             complete: function () {
        //                 $('vehicleAuthorizationsForm').unblock();
        //             }
        //         });

        // });



        // Save purchase Request
        $('#purchaseRequestForm').submit(function(e){
            e.preventDefault();
            let purchaseRequestId = parseInt($('input#purchaseRequestId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(purchaseRequestId)) && purchaseRequestId > 0 ? '{{ url('vms/Authorizations')}}/'+vehicleAuthorizationsId : "{{ route('PurchaseRequests.store') }}" ,
            data: {
                '_token'                : "{{csrf_token()}}" ,
                'id'                    : $("input[name = 'purchaseRequestId']").val(),
                'request_date'          : $("input[name  = 'request_date']").val(),
                //'_method'               : (!isNaN(vehicleAuthorizationsId) && vehicleAuthorizationsId > 0)?"PUT":"POST"
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message+', Page will redirect withen 3 seconds...');
                        setTimeout(() => {
                            window.location.href=data.data.redirect_url;
                        }, 3000);
                    }
                    if ((!isNaN(purchaseRequestId)) && purchaseRequestId > 0) {
                        $('div#modal_purchase').modal('hide');
                    }

                    resetForm();
                    purchaseTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }

           })
        });

        /////////Clear Form///////////////

        $("#vehicleAuthorizationsModal").on("hidden.bs.modal", function(){
            resetForm();
        });



         //Delete Record
         $('body').on('click', '.deletePurchaseRequest', function (e) {
                e.preventDefault();
                var clickedButton = $(this);
                swal({
                    title:"{{__('vms::vehicle.delete_query')}}",
                    text: "{{__('vms::vehicle.delete_body')}}",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "{{__('vms::vehicle.delete_element')}}",
                    cancelButtonText: "{{__('vms::vehicle.cancel')}}",
                    closeOnConfirm: false
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        let actionUrl = clickedButton.closest('form').attr('action');
                        $.ajax({
                          headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: actionUrl,
                            dataType: 'json',
                            type: 'delete',
                            success: function (data) {
                                showSuccess('Success', data.message);
                                purchaseTbl.draw();
                            },
                            error: function (data) {
                                showError('error', data.responseJSON.message);
                            },
                            complete: function () {
                                $('body').unblock();
                            }
                        });
                    } else {
                        return false;
                    }
                });
        });


            $('a.btn_canthel_auth').click(function(e){
                e.preventDefault();
                var href = $(this).attr('href');
                swal({
                    title: '{{__('vms::vehicle.delete_permission_query')}}',
                    text: '{{__('vms::vehicle.delete_permission')}}',
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: '{{__('vms::vehicle.save')}}',
                    confirmButtonColor: "red",
                    cancelButtonText: '{{__('vms::vehicle.cancel')}}',
                    closeOnConfirm: false
                }, function(isConfirmed){
                    if(isConfirmed){
                        window.location.href=href;
                    }else{
                        return false;
                    }
                });
            });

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

            $('button#btn_create_new_request').click(function(){
                $('div#modal_purchase').modal();
            });
        });
    </script>
@endsection
