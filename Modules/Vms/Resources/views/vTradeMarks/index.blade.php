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
                        <h6 class="panel-title txt-dark">إضافة علامة تجارية</h6>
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
                            <form action="{{url('/vms')}}/VehicleTrademarks" method="post">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">العلامة التجارية - عربى</label>
                                    <input name="vehicle_trademark_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_trademark_ar') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">العلامة التجارية - إنجليزى</label>
                                    <input name="vehicle_trademark_en" type="text" class="form-control input-sm" value="{{ old('vehicle_trademark_en') }}" required>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">إضافة</button>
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.Vehicles Trademarks')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#vehicleTradeMarksModal" >
                       <span>{{__('vms::vehicle.Add Tread Mark')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="vehicleTradeMarksTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.Tread Mark - Arabic')}}</th>
                                            <th>{{__('vms::vehicle.Tread Mark - English')}}</th>
                                            <th>{{__('vms::vehicle.Created By')}}</th>
                                            <th>{{__('vms::vehicle.Created Time')}}</th>
                                            <th>{{__('vms::vehicle.Options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($vTrademarks as $vTrademark)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$vTrademark->vehicle_trademark_ar}}</td>
                                            <td>{{$vTrademark->vehicle_trademark_en}}</td>
                                            <td>{{$vTrademark->user->name}}</td>
                                            <td>{{$vTrademark->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/VehicleTrademarks/{{$vTrademark->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vtype" method="post" action="{{url('/vms')}}/VehicleTrademarks/{{$vTrademark->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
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

    <div class="modal fade" id="vehicleTradeMarksModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.Add Tread Mark')}}</h5>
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
              <form id="vehicleTradeMarksForm" method="POST" role="form">
                  @csrf
                <input type="hidden" name="vehicleTradeMarksId" id="vehicleTradeMarksId" class="form-control" value="0">
                <div class="form-group">
                  <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Tread Mark - Arabic')}}</label>
                  <input type="text"  name="vehicle_trademark_ar" id="vehicle_trademark_ar" class="form-control"  value=""/>
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Tread Mark - English')}}</label>
                    <input type="text"  name="vehicle_trademark_en" id="vehicle_trademark_en" class="form-control"  value=""/>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc;width: 90px; height: 40px;" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="vehicleTradeMarksSave" type="submit" form="vehicleTradeMarksForm" style="width: 90px; height: 40px;" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Save')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
      
@endsection



@section('addCustomScripts')
    <script>
         function resetForm(){
            $('input[type=hidden]').val('');
            $("#vehicleTradeMarksForm")[0].reset();
        }
               
      $(document).ready(function(){
       //Yajra Table
       let vehicleTradeMarksTbl = $('table#vehicleTradeMarksTable').DataTable({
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
               {data: 'vehicle_trademark_ar', name: 'vehicle_trademark_ar'},
               {data: 'vehicle_trademark_en', name: 'vehicle_trademark_en'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 

        // Get Data For One Record To Update It
        $('table#vehicleTradeMarksTable').on('click', ".edit_vehicleTradeMarks_btn", function () {
                var currentID = vehicleTradeMarksTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('VehicleTrademarks.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('vehicleTradeMarksForm'));
                    },
                    success: function (data) {
                        $('input#vehicleTradeMarksId').val(data.id);
                        $('input#vehicle_trademark_ar').val(data.vehicle_trademark_ar);
                        $('input#vehicle_trademark_en').val(data.vehicle_trademark_en);
                        $('div#vehicleTradeMarksModal').modal();
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('vehicleTradeMarksForm').unblock();
                    }
                });

        });



        // Save Trade Mark
        $('#vehicleTradeMarksForm').submit(function(e){
            e.preventDefault();
            let vehicleTradeMarksId = parseInt($('input#vehicleTradeMarksId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(vehicleTradeMarksId)) && vehicleTradeMarksId > 0 ? '{{ route('VehicleTrademarks.update')}}' : "{{ route('VehicleTrademarks.store') }}" ,
            data: {
                '_token'                : "{{csrf_token()}}" ,
                'id'                    : $("input[name = 'vehicleTradeMarksId']").val(),
                'vehicle_trademark_ar'  : $("input[name = 'vehicle_trademark_ar']").val(),
                'vehicle_trademark_en'  : $("input[name = 'vehicle_trademark_en']").val(),
                '_method'               : (!isNaN(vehicleTradeMarksId) && vehicleTradeMarksId > 0)?"PUT":"POST"
            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(vehicleTradeMarksId)) && vehicleTradeMarksId > 0) {
                        $('div#vehicleTradeMarksModal').modal('hide');
                    }
                    resetForm();
                    vehicleTradeMarksTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
        });

        /////////Clear Form///////////////

        $("#vehicleTradeMarksModal").on("hidden.bs.modal", function(){
            resetForm();
        });



         //Delete Record
         $('body').on('click', '.deleteVehicleTradeMarks', function (e) {
                e.preventDefault();
                var clickedButton = $(this);
                swal({
                    title: "هل تريد حقا حذف العنصر ؟",
                    text: "سيتم حذف العنصر نهائيا من النظام",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "حذف العنصر",
                    cancelButtonText: "إلغاء",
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
                                vehicleTradeMarksTbl.draw();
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

       
      })
    </script>
@endsection