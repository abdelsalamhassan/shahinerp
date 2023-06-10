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
                        <h6 class="panel-title txt-dark">إضافة نوع مركبة</h6>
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
                            <form action="{{url('/vms')}}/VehicleTypes" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">تصنيف المركبة</label>
                                    <select name="vehicle_classification_id" id="vehicle_classification_id" class="select2" required>
                                        @forelse($vClasses as $vClass)
                                            <option value="{{$vClass->id}}" @if($vClass->id == old('vehicle_classification_id')) selected @endif>{{$vClass->vehicle_classification_ar.' - '.$vClass->vehicle_classification_en }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">نوع المركبة - عربى</label>
                                    <input name="vehicle_type_ar" type="text" class="form-control input-sm" value="{{ old('vehicle_type_ar') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">نوع المركبة - إنجليزى</label>
                                    <input name="vehicle_type_en" type="text" class="form-control input-sm" value="{{ old('vehicle_type_en') }}" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">صورة البروفايل</label>
                                    <div class="fileinput fileinput-new input-group col-sm-6" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                                        <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">Select file</span> <span class="fileinput-exists btn-text">Change</span>
                                            <input type="file" name="vehicle_profile_pic" id="vehicle_profile_pic" class="upload">
                                        </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text"> Remove</span></a>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label mb-10 text-left">عرض صورة البروفايل</label>
                                    <img src="{{asset('img/user.png')}}" class="img-thumbnail preview-md block" id="img_vehicle_profile_preview" />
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
                        <h6 class="panel-title txt-dark">{{__('vms::vehicle.Vehicle Types')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#vehicleTypesModal" >
                       <span>{{__('vms::vehicle.Add Vehicle Type')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="vehicleTypesTable" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Id</th>
                                            <th>{{__('vms::vehicle.Vehicle Classification')}}</th>
                                            <th>{{__('vms::vehicle.Vehicle Type - Arabic')}}</th>
                                            <th>{{__('vms::vehicle.Vehicle Type - English')}}</th>
                                            <th>{{__('vms::vehicle.Profile')}}</th>
                                            <th>{{__('vms::vehicle.Created By')}}</th>
                                            <th> {{__('vms::vehicle.Created Time')}}</th>
                                            <th>{{__('vms::vehicle.Options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($vTypes as $vType)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$vType->vehicleClassification->vehicle_classification_ar.' - '.$vType->vehicleClassification->vehicle_classification_en}}</td>
                                            <td>{{$vType->vehicle_type_ar}}</td>
                                            <td>{{$vType->vehicle_type_en}}</td>
                                            <td>@if(!is_null($vType->vehicle_profile_pic))<img src="{{url(Storage::url($vType->vehicle_profile_pic))}}" class="preview-xs" alt="Vehicle Profile" />@else{{'--'}}@endif </td>
                                            <td>{{$vType->user->name}}</td>
                                            <td>{{$vType->created_at}}</td>
                                            <td>
                                                <a href="{{url('/vms')}}/VehicleTypes/{{$vType->id}}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vtype" method="post" action="{{url('/vms')}}/VehicleTypes/{{$vType->id}}">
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

    <div class="modal fade" id="vehicleTypesModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <table style="width:100%">
                  <tr>
                      <td>
                          <h5 class="modal-title" id="exampleModalLabel">{{__('vms::vehicle.Add Vehicle Type')}}</h5>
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
              <form id="vehicleTypesForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="vehicleTypesId" id="vehicleTypesId" class="form-control" value="0">
                  {{-- <div class="form-group">
                    <label class="control-label mb-10 text-left">العلامة التجارية</label>
                    <select name="vehicle_trademark_id" id="vehicle_trademark_id" class="optional">
                        <option value=""></option>
                        @forelse($vTrademarks as $vTrademark)
                            <option value="{{$vTrademark->id}}">{{$vTrademark->vehicle_trademark_ar.' - '.$vTrademark->vehicle_trademark_en}}</option>
                            @empty
                        @endforelse
                    </select>
                 </div> --}}
                 <div class="form-group">
                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.Vehicle Classification')}}</label>
                    <select name="vehicle_classification_id" id="vehicle_classification_id" class="optional" required>
                        <option value=""></option>
                        @forelse($vClasses as $vClass)
                            <option value="{{$vClass->id}}" @if($vClass->id == old('vehicle_classification_id')) selected @endif>{{$vClass->vehicle_classification_ar.' - '.$vClass->vehicle_classification_en }}</option>
                        @empty
                        @endforelse
                    </select>
                </div>
                <div class="form-group">
                <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Vehicle Type - Arabic')}}</label>
                <input type="text"  name="vehicle_type_ar" id="vehicle_type_ar" class="form-control"  value=""/>
                </div>
                <div class="form-group">
                    <label for="recipient-name" class="col-form-label">{{__('vms::vehicle.Vehicle Type - English')}}</label>
                    <input type="text"  name="vehicle_type_en" id="vehicle_type_en" class="form-control"  value=""/>
                </div>
                <div class="form-group">
                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.Profile Picture')}}</label>
                    <div class="fileinput fileinput-new input-group " data-provides="fileinput" style="display: inline-block;">
                        <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div>
                        <span class="input-group-addon fileupload btn btn-info btn-anim btn-file"><i class="fa fa-upload"></i> <span class="fileinput-new btn-text">{{__('vms::vehicle.Select File')}}</span> <span class="fileinput-exists btn-text">{{__('vms::vehicle.Change')}}</span>
                            <input type="file" name="vehicle_profile_pic" id="vehicle_profile_pic" class="upload">
                        </span><a href="#" class="input-group-addon btn btn-danger btn-anim fileinput-exists" data-dismiss="fileinput"><i class="fa fa-trash"></i><span class="btn-text">{{__('vms::vehicle.Remove')}}</span></a>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.Show Profile Picture')}}</label>
                    <img src="{{asset('img/user.png')}}" class="img-thumbnail preview-md block" id="img_vehicle_profile_preview" />
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('vms::vehicle.Close')}}</button>
              <button id="vehicleTypesSave" type="submit" form="vehicleTypesForm" class="btn btn-primary btn-icon-anim "><span>{{__('vms::vehicle.Save')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i></button>
            </div>
          </div>
        </div>
      </div>
    
@endsection


@section('addCustomScripts')
    <script>
        function resetForm(){
            $('input[type=hidden]').val('');
            $("#vehicleTypesForm")[0].reset();
            
            $('img#img_vehicle_profile_preview').attr('src','http://shahinerp.test/img/user.png');
            $('#vehicle_classification_id').trigger('change');
        }
               
      $(document).ready(function(){
       //Yajra Table
       let vehicleTypesTbl = $('table#vehicleTypesTable').DataTable({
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
               {data: 'vehicle_classification.vehicle_classification_ar', name: 'vehicleClassification.vehicle_classification_ar'},
               {data: 'vehicle_type_ar', name: 'vehicle_type_ar'},
               {data: 'vehicle_type_en', name: 'vehicle_type_en'},
               {data: 'vehicle_profile_pic', name: 'vehicle_profile_pic'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 

        // Get Data For One Record To Update It
        $('table#vehicleTypesTable').on('click', ".edit_vehicleTypes_btn", function () {
                var currentID = vehicleTypesTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('VehicleTypes.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('vehicleTypesForm'));
                    },
                    success: function (data) {
                        $('input#vehicleTypesId').val(data.id);
                        $('select#vehicle_classification_id').val(data.vehicle_classification_id).trigger('change',{vehicle_classification_id:data.vehicle_classification_id});
                        $('input#vehicle_type_ar').val(data.vehicle_type_ar);
                        $('input#vehicle_type_en').val(data.vehicle_type_en);
                        if(data.vehicle_profile_pic){ 
                            $('img#img_vehicle_profile_preview').attr('src',data.vehicle_profile_pic);
                        }
                        //var formData = new FormData($('#vehicleTypesForm')[0]);
                        $('div#vehicleTypesModal').modal();
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('vehicleTypesForm').unblock();
                    }
                });

        });



        // Save Vehicle types
        $('#vehicleTypesForm').submit(function(e){
            e.preventDefault();
            var formData = new FormData($('#vehicleTypesForm')[0]);
            let vehicleTypesId = parseInt($('input#vehicleTypesId').val());
            
            formData.set('_token',$('meta[name="csrf-token"]').attr('content'));
            if(!isNaN(vehicleTypesId) && vehicleTypesId > 0){
                formData.append('_method','PUT');
            }
            $.ajax({
            type: 'post',
            enctype: 'multipart/form-data',
            url : (!isNaN(vehicleTypesId)) && vehicleTypesId > 0 ? '{{ route('VehicleTypes.update')}}' : "{{ route('VehicleTypes.store') }}" ,
            data: formData,
            processData: false,
            cache:false,
            contentType: false,
            beforeSend: function () {
            blockElement($('#vehicleTypesForm'));
             },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(vehicleTypesId)) && vehicleTypesId > 0) {
                        $('div#vehicleTypesModal').modal('hide');
                    }
                    resetForm();
                    vehicleTypesTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            },
            complete: function () {
            $('#vehicleTypesForm').unblock();
         }
        
           })
        });

        /////////Clear Form///////////////

        $("#vehicleTypesModal").on("hidden.bs.modal", function(){
            resetForm();
        });



         //Delete Record
         $('body').on('click', '.deleteVehicleTypes', function (e) {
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
                                vehicleTypesTbl.draw();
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
        $('input#vehicle_profile_pic').change(function(e){
            previewImage(e.target,'img_vehicle_profile_preview');
        });
        $('a.fileinput-exists').on('click',function () {
            $('img#img_vehicle_profile_preview').attr('src','{{asset('img/user.png')}}');
        });
       
      })
    </script>
@endsection

