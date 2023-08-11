@extends('layouts.main')

@section('pageContent')
    <!-- Form Row -->
    {{-- <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.addItemClassification')}}</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div  id="collapse_1" class="panel-wrapper collapse in">
                    <div  class="panel-body">
                        <div class="form-wrap">
                            <form action="{{url('/vms')}}/StoreItemClassifications" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.ItemClassificationAR')}}</label>
                                    <input name="item_classification_ar" type="text" class="form-control input-sm" value="{{ old('item_classification_ar') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.ItemClassificationEN')}}</label>
                                    <input name="item_classification_en" type="text" class="form-control input-sm" value="{{ old('item_classification_en') }}" required>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.save')}}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- /Form Row -->

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.ItemsClassification')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#itemClassificationModal" >
                       <span>{{__('vms::vehicle.addItemClassification')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="itemClassificationTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.ItemClassificationAR')}}</th>
                                            <th>{{__('vms::vehicle.ItemClassificationEN')}}</th>
                                            <th>{{__('vms::vehicle.added_by')}}</th>
                                            <th>{{__('vms::vehicle.added_date')}}</th>
                                            <th>{{__('vms::vehicle.options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($itemClassifications as $itemClassification)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$itemClassification->item_classification_ar}}</td>
                                            <td>{{$itemClassification->item_classification_en}}</td>
                                            <td>{{$itemClassification->user->name}}</td>
                                            <td>{{$itemClassification->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/StoreItemClassifications/{{$itemClassification->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post" action="{{url('/vms')}}/StoreItemClassifications/{{$itemClassification->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                    @endforelse --}}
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

    <div class="modal fade" id="itemClassificationModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.addItemClassification')}}</h5>
                      </td>
                      <td>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                            <span aria-hidden="true">&times;</span>
                          </button>
                      </td>
                  </tr>
              </table>
            </div>
            <div class="modal-body">
                <form id="itemClassificationForm" action="" method="post">
                    @csrf
                    <input type="hidden" name="itemClassificationId" id="itemClassificationId" class="form-control" value="0">
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.ItemClassificationAR')}}</label>
                        <input name="item_classification_ar" id="item_classification_ar" type="text" class="form-control input-sm" value="{{ old('item_classification_ar') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label mb-10 text-left">{{__('vms::vehicle.ItemClassificationEN')}}</label>
                        <input name="item_classification_en" id="item_classification_en" type="text" class="form-control input-sm" value="{{ old('item_classification_en') }}" required>
                    </div>
                    {{-- <div class="form-group mb-0">
                        <button type="submit" class="btn btn-primary btn-icon-anim">{{__('vms::vehicle.save')}}</button>
                    </div> --}}
                </form>
             
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="itemClassificationSave" type="submit" form="itemClassificationForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Add')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
@endsection

@section('addCustomScripts')
    <script>
         function resetForm(){
            $('input[type=hidden]').val('');
            $("#itemClassificationForm")[0].reset();
        }

        $(document).ready(function(){

        let itemClassificationTbl = $('table#itemClassificationTable').DataTable({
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
        {data: 'item_classification_ar', name: 'item_classification_ar'},
        {data: 'item_classification_en', name: 'item_classification_en'},
        {data: 'user.name', name: 'user.name'},
        {data: 'created_at', name: 'created_at'},
        {data: 'tbl_options', name: 'tbl_options'},
        ],
        order: [[1, "desc"]]
        }); 

        // Get Data For One Record To Update It
        $('table#itemClassificationTable').on('click', ".edit_itemClassification_btn", function () {
            var currentID = itemClassificationTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{ url('vms/StoreItemClassifications')}}/'+currentID+'/edit',
                dataType: 'json',
                type: 'GET',
                beforeSend: function () {
                    blockElement($('itemClassificationForm'));
                },
                success: function (data) {
                    $('input#itemClassificationId').val(data.id);
                    $('input#item_classification_ar').val(data.item_classification_ar);
                    $('input#item_classification_en').val(data.item_classification_en);
                    $('div#itemClassificationModal').modal();
                },
                error: function () {
                    showError('error', 'Unexpected error occurred');
                },
                complete: function () {
                    $('itemClassificationForm').unblock();
                }
            });

        });



        // Save 
        $('#itemClassificationForm').submit(function(e){
        e.preventDefault();
        let itemClassificationId = parseInt($('input#itemClassificationId').val());
        console.log( $("input[name = 'name']").val());
        $.ajax({
        type: 'post',
        url : (!isNaN(itemClassificationId)) && itemClassificationId > 0 ? '{{ url('vms/StoreItemClassifications')}}/'+itemClassificationId : "{{ route('StoreItemClassifications.store')}}" ,
        data: {
            '_token'                    : "{{csrf_token()}}" ,
            'id'                        : $("input[name = 'itemClassificationId']").val(),
            'item_classification_ar'    : $("input[name  = 'item_classification_ar']").val(),
            'item_classification_en'    : $("input[name  = 'item_classification_en']").val(),
            '_method'                   : (!isNaN(itemClassificationId) && itemClassificationId > 0)?"PUT":"POST"
        },
        success: function(data){
            if (data.success) {
                    showSuccess("Success", data.message);
                }
                if ((!isNaN(itemClassificationId)) && itemClassificationId > 0) {
                    $('div#itemClassificationModal').modal('hide');
                }
                resetForm();
                itemClassificationTbl.draw();
        }, error:function(reject){
        showError('Error',reject.responseJSON.message)
        }

        })
        });

        /////////Clear Form///////////////

        $("#itemClassificationModal").on("hidden.bs.modal", function(){
            resetForm();
        });



        //Delete Record
        $('body').on('click', '.deleteItemClassification', function (e) {
            e.preventDefault();
            var clickedButton = $(this);
            swal({
                title: "{{__('vms::vehicle.delete_query')}}",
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
                            itemClassificationTbl.draw();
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

                // $(document).ready(function(){
                //     $('button.frm_del_vClassification_submit').click(function(){
                //         var clickedButton = $(this);
                //         swal({
                //             title: "{{__('vms::vehicle.delete_query')}}",
                //             text: "{{__('vms::vehicle.delete_body')}}",
                //             type: "warning",
                //             showCancelButton: true,
                //             dangerMode: true,
                //             confirmButtonText: "{{__('vms::vehicle.delete_element')}}",
                //             cancelButtonText: "{{__('vms::vehicle.cancel')}}",
                //             closeOnConfirm: false
                //         }, function(isConfirmed){
                //             if(isConfirmed){
                //                 clickedButton.closest('form').submit();
                //             }else{
                //                 return false;
                //             }
                //         });
                //     });
                // });
        });
    </script>
@endsection
