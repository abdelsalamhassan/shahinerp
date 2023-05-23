@extends('layouts.main')

@section('addStyles')

@endsection

@section('pageContent')

    {{-- @if(true)
        <!-- Form Row -->
        <div class="row">
            <div class="col-md-12">
                <div id="add_tekla_file_panel" class="panel panel-default card-view border-panel">
                    <div  id="collapse_1" class="panel-wrapper collapse in">
                        <div  class="panel-body">
                            <div id="add_vehicle_form_tab" class="tab-pane fade active in" role="tabpanel">
                                <div class="form-wrap">
                                    <form action="{{route('preparation.store')}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Job Number')}}</label>
                                                    <select name="job_id" id="job_id" class="optional" required>
                                                        <option value=""></option>
                                                        @forelse($jobs as $job)
                                                            <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                                        @empty
                                                        @endforelse
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Profile')}}</label>
                                                    <select name="profile_size_id" id="profile_size_id" class="optional" required>
                                                        <option value=""></option>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Length')}}</label>
                                                    <select name="length_id" id="length_id" class="optional" required>
                                                        <option value=""></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-3">
                                                    <label class="control-label mb-10 text-left">{{__('Grade')}}</label>
                                                    <select name="grade_id" id="grade_id" class="optional" required>
                                                        <option value=""></option>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-3">
                                                    <label for="part_list_file" class="control-label mb-10">Quantity</label>
                                                    <input  class="form-control" type="number" name="quantity" id="quantity" min="1">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-group col-md-2">
                                                    <div class="form-actions">
                                                        <div class="form-group mt-30 mr-30">
                                                            <button type="submit" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Add Material')}}</span>&nbsp;<i class="fa fa-plus"></i> </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Form Row -->
    @endif --}}

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('production::production.Prepared Materials')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                    <div style="text-align:center;">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#preparedModal" >
                            {{__('production::production.Add Material')}}
                        </button>
                    </div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="preparedTable" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>id</th>
                                            <th>{{__('production::production.Job No.')}}</th>
                                            <th>{{__('production::production.Profile')}}</th>
                                            <th>{{__('production::production.Length')}}</th>
                                            <th>{{__('production::production.Grade')}}</th>
                                            <th>{{__('production::production.Quantity')}}</th>
                                            <th>{{__('production::production.Remaining')}}</th>
                                            <th>{{__('production::production.Created By')}}</th>
                                            <th>{{__('production::production.Created At')}}</th>
                                            <th>{{__('production::production.Options')}}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    {{-- @forelse($prepared as $item)
                                        <tr>
                                            <td>{{$loop->index+1}}</td>
                                            <td style="direction: ltr !important;">{{$item->job->contract->Name}}</td>
                                            <td>{{$item->profileSize->name}}</td>
                                            <td>{{$item->length->value}}</td>
                                            <td>{{$item->grade->name}}</td>
                                            <td>{{$item->quantity}}</td>
                                            <td>{{$item->remaining}}</td>
                                            <td>{{$item->user->name}}</td>
                                            <td>{{$item->created_at}}</td>
                                            <td>--</td>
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

    <div class="modal fade" id="preparedModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel"> {{__('production::production.Material Preparation')}}</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div  class="modal-body">
              <form id="preparedForm" method="POST" role="form">
                  @csrf
                  <input type="hidden" name="materialId" id="materialId" class="form-control"
                  value="0">
                  <div class="form-body" >
                    <div class="row">
                        <div class="form-group col-md-3" style="width: 500px !important;">
                            <label class="control-label mb-10 text-left">{{__('production::production.Job Number')}}</label>
                            <select name="job_id" id="job_id" class="optional" required style="width: 40% !important;">
                                <option value=""></option>
                                @forelse($jobs as $job)
                                    <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group col-md-3" style="width: 500px !important;">
                            <label class="control-label mb-10 text-left">{{__('production::production.Profile')}}</label>
                            <select name="profile_size_id" id="profile_size_id" class="optional" required style="width: 40% !important;">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="form-group col-md-3" style="width:500px !important;">
                            <label class="control-label mb-10 text-left">{{__('production::production.Length')}}</label>
                            <select name="length_id" id="length_id" class="optional" required style="width: 40% !important;">
                                <option value=""></option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-3" style="width:500px !important;">
                            <label class="control-label mb-10 text-left">{{__('production::production.Grade')}}</label>
                            <select name="grade_id" id="grade_id" class="optional" required style="width: 40% !important;">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="form-group col-md-3" style="width:500px !important;">
                            <label for="part_list_file" class="control-label mb-10">{{__('production::production.Quantity')}}</label>
                            <input  class="form-control" type="number" name="quantity" id="quantity" min="1" style="width:100% !important;">
                        </div>
                    </div>
                    {{-- <div class="row">
                        <div class="form-group col-md-2">
                            <div class="form-actions">
                                
                            </div>
                        </div>
                    </div> --}}
                </div>
            
              </form>
            </div>
            <div class="modal-footer">
              <button id="close_material" type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('production::production.Close')}}</button>
              <button id="saveMaterial" type="submit" form="preparedModal" class="btn btn-primary btn-icon-anim "><span>{{__('production::production.Save Material')}}</span>&nbsp;<i class="fa fa-plus"></i></button>
              {{-- <div class="form-group mt-30 mr-30">
                <button type="submit" class="btn btn-primary btn-icon btn-icon-anim"><span>{{__('Add Material')}}</span>&nbsp;<i class="fa fa-plus"></i> </button>
            </div> --}}
            </div>
          </div>
        </div>
      </div>


@endsection

@section('addCustomScripts')
    <script>
       
        function resetForm(){
            $("#preparedForm")[0].reset();
            $('#job_id').trigger('change');
            $('#profile_size_id').trigger('change');
            $('#length_id').trigger('change');
            $('#grade_id').trigger('change');
        }
        $(document).ready(function(){
       //Yajra Table
       let preparedTbl = $('table#preparedTable').DataTable({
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
               {data: 'job.contract.Name', name: 'job.contract.Name'},
               {data: 'profile_size.name', name: 'profileSize.name'},
               {data: 'length.value' , name: 'length.value'},
               {data: 'grade.name' , name: 'grade.name'},
               {data: 'quantity' , name: 'quantity'},
               {data: 'remaining' , name: 'remaining'},
               {data: 'user.name', name: 'user.name'},
               {data: 'created_at', name: 'created_at'},
               {data: 'tbl_options', name: 'tbl_options'}
           ],
           order: [[1, "desc"]]
       }); 

        // Get Data For One Record To Update It
        $('table#preparedTable').on('click', ".edit_material_btn", function () {
                var currentID = preparedTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('preparation.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('body'));
                    },
                    success: function (data) {
                        console.log(data);
                        $('input#materialId').val(data.id);
                        $('select#job_id').val(data.job_id).trigger('change',{prof:data.profile_size_id, len:data.length_id, grad:data.grade_id});
                        $('select#profile_size_id').val(data.profile_size_id);
                        $('select#length_id').val(data.length_id);
                        $('select#grade_id').val(data.grade_id);
                        $('input#quantity').val(data.quantity);
                        $('div#preparedModal').modal();
                    },
                    error: function (data) {
                        if(typeof(data.responseJSON.message)!=="undefined")
                        showError('error', data.responseJSON.message);
                        else
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });
            });

            
               // Save Material
        $('#preparedForm').submit(function(e){
            e.preventDefault();
            let materialId = parseInt($('input#materialId').val());
            console.log( $("input[name = 'name']").val());
            $.ajax({
            type: 'post',
            url : (!isNaN(materialId)) && materialId > 0 ? '{{ route('preparation.update')}}' : "{{ route('preparation.store') }}" ,
            data: {
                '_token'                : "{{csrf_token()}}" ,
                'id'                    : $("input[name  = 'materialId']").val(),
                'job_id'                : $("select[name = 'job_id']").val(),
                'profile_size_id'       : $("select[name = 'profile_size_id']").val(),
                'length_id'             : $("select[name = 'length_id']").val(),
                'grade_id'              : $("select[name = 'grade_id']").val(),
                'quantity'              : $("input[name  = 'quantity']").val(),

            },
            success: function(data){
                  if (data.success) {
                        showSuccess("Success", data.message);
                    }
                    if ((!isNaN(materialId)) && materialId > 0) {
                        $('div#preparedModal').modal('hide');
                    }
                    resetForm();
                    preparedTbl.draw();
            }, error:function(reject){
              showError('Error',reject.responseJSON.message)
            }
        
           })
        });

      /////////Clear Form///////////////

        $("#preparedModal").on("hidden.bs.modal", function(){
            resetForm();
        });

         //Delete Record
         $('body').on('click', '.deleteMaterial', function (e) {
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
                            console.log(data);
                            showSuccess('Success', data.message);
                            preparedTbl.draw();
                        },
                        error: function (data) {
                            //showError('error', data.message);
                            if(typeof(data.responseJSON.message)!=="undefined")
                            showError('error', data.responseJSON.message);
                            else
                             showError('error', 'Unexpected error occurred');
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

        $('#job_id').change(function(e,editData) {
            var job_id = $(this).val();
            if(isNaN(parseInt(job_id))){
                return false;
            }
            $("#profile_size_id").empty().append("<option><option/>");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('getProjProf')}}",
                dataType: 'json',
                type: 'get',
                data: {
                    id: job_id,
                },
                beforeSend: function() {
                    blockElement($('#job_id').closest('form'));
                },
                success: function(res) {
                    $.each(res.profiles, function(key, value) {
                        $('#profile_size_id').append($("<option/>", {
                            value: value.id,
                            text: value.name,
                        }));
                    });
                    if(typeof(editData)!=="undefined")
                    $('#profile_size_id').val(editData.prof).trigger('change',editData)
                },
                error: function() {
                    showError('error','Unexpected error occurred');
                },
                complete:function(){
                    $('#job_id').closest('form').unblock();
                }
            });
        });

        $('#profile_size_id').change(function(e,editData) {
            var prof = $(this).val();
            if(isNaN(parseInt(prof))){
                return false;
            }
            var job = $('#job_id').val();
            $("#length_id").empty().append("<option><option/>");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('getProjProfLength')}}",
                dataType: 'json',
                type: 'get',
                data: {
                    job,
                    prof
                },
                beforeSend: function() {
                    blockElement($('#profile_size_id').closest('form'));
                },
                success: function(res) {
                    $.each(res.lengths, function(key, value) {
                        $('#length_id').append($("<option/>", {
                            value: value.id,
                            text: value.value,
                        }));
                    });
                    if(typeof(editData)!=="undefined")
                    $('#length_id').val(editData.len).trigger('change',editData);
                },
                error: function() {
                    showError('error','Unexpected error occurred');
                },
                complete:function(){
                    $('#profile_size_id').closest('form').unblock();
                }
            });
        });

        $('#length_id').change(function(e,editData) {
            var length  = $(this).val();
            if(isNaN(parseInt(length))){
                return false;
            }
            var prof    = $('#profile_size_id').val();
            var job     = $('#job_id').val();
            $("#grade_id").empty().append("<option><option/>");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ route('getProjProfLengthGrade')}}",
                dataType: 'json',
                type: 'get',
                data: {
                    job,
                    prof,
                    length
                },
                beforeSend: function() {
                    blockElement($('#length_id').closest('form'));
                },
                success: function(res) {
                    $.each(res.grades, function(key, value) {
                        $('#grade_id').append($("<option/>", {
                            value: value.id,
                            text: value.name,
                        }));
                    });
                    if(typeof(editData)!=="undefined")
                    $('#grade_id').val(editData.grad).trigger('change');
                },
                error: function() {
                    showError('error','Unexpected error occurred');
                },
                complete:function(){
                    $('#length_id').closest('form').unblock();
                }
            });
        });




       
      })
    </script>
@endsection
