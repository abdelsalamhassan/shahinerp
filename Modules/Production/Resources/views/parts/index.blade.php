@extends('layouts.main')


@section('pageContent')

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('Add New Part')}}</h6>
                    </div>
                    <div style="text-align:{{($lang=='ar')?'left':'right'}};">
                        <button type="button" class="btn btn-primary btn-icon-anim " data-toggle="modal" data-target="#partModal" >
                            <span>{{__('Add Part')}}</span>&nbsp;&nbsp;<i class="fa fa-plus"></i>
                        </button>
                    </div>

                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="partTable" class="table table-condensed table-hover table-bordered display txt-center" style="width: 100%;" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>id</th>
                                        <th>{{__('production::production.Building Name')}}</th>
                                        <th>{{__('production::production.Profile')}}</th>
                                        <th>{{__('production::production.Length')}}</th>
                                        <th>{{__('production::production.Grade')}}</th>
                                        <th>{{__('Name')}}</th>
                                        <th>{{__('production::production.weight')}}</th>
                                        <th>{{__('production::production.Created By')}}</th>
                                        <th>{{__('production::production.Created At')}}</th>
                                        <th>{{__('production::production.Options')}}</th>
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

    <div class="modal fade" id="partModal"  role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <table style="width:100%">
                        <tr>
                            <td>
                                <h5 class="modal-title" id="exampleModalLabel"> {{__('Parts')}}</h5>
                            </td>
                            <td>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </td>
                        </tr>
                    </table>
                </div>
                <div  class="modal-body">
                    <form id="partForm" method="POST" role="form">
                        @csrf
                        <input type="hidden" name="partID" id="partID" class="form-control"
                               value="0">
                        <div class="form-body" >
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('production::production.Job Number')}}</label>
                                    <select name="job_id" id="job_id" class="optional" required style="width: 40% !important;">
                                        <option value=""></option>
                                        @forelse($jobs as $job)
                                            <option value="{{$job->id}}">{{$job->contract->Name}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('Zone Name')}}
                                    </label>
                                    <select name="zone_id" id="zone_id" class="optional" required>
                                        <option value=""></option>
                                    </select>
                                </div>
                                <div class="form-group  col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('production::production.building_name')}}</label>
                                    <select name="building_id" id="building_id" class="optional" required>
                                        <option value=""></option>
                                    </select>
                                </div>

                                <div class="form-group col-md-4">
                                    <label class="control-label mb-10 text-left">{{__('production::production.Profile')}}</label>
                                    <select name="profile_size_id" id="profile_size_id" class="optional" required style="width: 40% !important;">
                                        <option value=""></option>
                                        @forelse($profileSizes as $profile)
                                            <option value="{{$profile->id}}">{{$profile->name}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-4" >
                                    <label class="control-label mb-10 text-left">{{__('production::production.Length')}}</label>
                                    <select name="length_id" id="length_id" class="optional" required style="width: 40% !important;">
                                        <option value=""></option>
                                        @forelse($lengths as $length)
                                            <option value="{{$length->id}}">{{$length->value}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>

                                <div class="form-group col-md-4" >
                                    <label class="control-label mb-10 text-left">{{__('production::production.Grade')}}</label>
                                    <select name="grade_id" id="grade_id" class="optional" required style="width: 40% !important;">
                                        <option value=""></option>
                                        @forelse($grades as $grade)
                                            <option value="{{$grade->id}}">{{$grade->name}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="form-group col-md-4" >
                                    <label class="control-label mb-10 text-left">{{__('production::production.weight')}}</label>
                                    <input type="number" name="weight" min="0.01" step="0.01" class="form-control" value="{{old('name')}}">
                                </div>
                                <div class="form-group col-md-4" >
                                    <label class="control-label mb-10 text-left">{{__('production::production.Name')}}</label>
                                    <input type="text" name="name" class="form-control" value="{{old('name')}}">
                                </div>

                            </div>
                        </div>

                    </form>
                </div>
                <div class="modal-footer">
                    <button id="close_material" type="button" style="background-color: #ccc" class="btn btn-secondary" data-dismiss="modal">{{__('production::production.Close')}}</button>
                    <button id="savePart" type="submit" form="partForm" class="btn btn-primary btn-icon-anim "><span>{{__('production::production.Save')}}</span>&nbsp;<i class="fa fa-plus"></i></button>
                </div>
            </div>
        </div>
    </div>


@endsection

@section('addCustomScripts')
    <script>

        $(document).ready(function(){
            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN':$('meta[name= "csrf-token"]').attr('content')
                }
            });

            $('#job_id').change(function(e,building) {
                var job_id = parseInt($(this).val());
                if(isNaN(job_id) || job_id<1){
                    return false;
                }
                $("#zone_id").empty().append("<option><option/>");
                $.ajax({
                    url: "{{ route('zones.byJob')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: job_id,
                    },
                    beforeSend: function() {
                        blockElement($('body'));
                    },
                    success: function(res) {
                        $.each(res, function(key, value) {
                            $('#zone_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });
                        if(typeof(building)!=="undefined")
                            $('#zone_id').val(building.zone_id).trigger('change',building.id)
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('body').unblock();
                    }
                });
            });

            $('#zone_id').change(function(e,building_id) {
                var zone_id = parseInt($(this).val());
                if(isNaN(zone_id) || zone_id<1){
                    return false;
                }
                $("#building_id").empty().append("<option><option/>");
                $.ajax({
                    url: "{{ route('buildings.byZone')}}",
                    dataType: 'json',
                    type: 'POST',
                    data: {
                        id: zone_id,
                    },
                    beforeSend: function() {
                        blockElement($('body'));
                    },
                    success: function(res) {
                        $.each(res, function(key, value) {
                            $('#building_id').append($("<option/>", {
                                value: value.id,
                                text: value.name,
                            }));
                        });

                        if(typeof(building_id)!=="undefined")
                            $('#building_id').val(building_id).trigger('change')
                    },
                    error: function() {
                        showError('error','Unexpected error occurred');
                    },
                    complete:function(){
                        $('body').unblock();
                    }
                });
            });

            {{--$('#building_id').change(function(e,editData) {--}}
            {{--    var building_id = $(this).val();--}}
            {{--    if(isNaN(parseInt(building_id))){--}}
            {{--        return false;--}}
            {{--    }--}}
            {{--    $("#profile_size_id").empty().append("<option><option/>");--}}
            {{--    $.ajax({--}}
            {{--        headers: {--}}
            {{--            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')--}}
            {{--        },--}}
            {{--        url: "{{ route('getBuildingProf')}}",--}}
            {{--        dataType: 'json',--}}
            {{--        type: 'get',--}}
            {{--        data: {--}}
            {{--            id: building_id,--}}
            {{--        },--}}
            {{--        beforeSend: function() {--}}
            {{--            blockElement($('#building_id').closest('form'));--}}
            {{--        },--}}
            {{--        success: function(res) {--}}
            {{--            $.each(res.profiles, function(key, value) {--}}
            {{--                $('#profile_size_id').append($("<option/>", {--}}
            {{--                    value: value.id,--}}
            {{--                    text: value.name,--}}
            {{--                }));--}}
            {{--            });--}}
            {{--            if(typeof(editData)!=="undefined")--}}
            {{--                $('#profile_size_id').val(editData.prof).trigger('change',editData)--}}
            {{--        },--}}
            {{--        error: function() {--}}
            {{--            showError('error','Unexpected error occurred');--}}
            {{--        },--}}
            {{--        complete:function(){--}}
            {{--            $('#building_id').closest('form').unblock();--}}
            {{--        }--}}
            {{--    });--}}
            {{--});--}}

            {{--$('#profile_size_id').change(function(e,editData) {--}}
            {{--    var prof = $(this).val();--}}
            {{--    if(isNaN(parseInt(prof))){--}}
            {{--        return false;--}}
            {{--    }--}}
            {{--    var job = $('#job_id').val();--}}
            {{--    $("#length_id").empty().append("<option><option/>");--}}
            {{--    $.ajax({--}}
            {{--        headers: {--}}
            {{--            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')--}}
            {{--        },--}}
            {{--        url: "{{ route('getProjProfLength')}}",--}}
            {{--        dataType: 'json',--}}
            {{--        type: 'get',--}}
            {{--        data: {--}}
            {{--            job,--}}
            {{--            prof--}}
            {{--        },--}}
            {{--        beforeSend: function() {--}}
            {{--            blockElement($('#profile_size_id').closest('form'));--}}
            {{--        },--}}
            {{--        success: function(res) {--}}
            {{--            $.each(res.lengths, function(key, value) {--}}
            {{--                $('#length_id').append($("<option/>", {--}}
            {{--                    value: value.id,--}}
            {{--                    text: value.value,--}}
            {{--                }));--}}
            {{--            });--}}
            {{--            if(typeof(editData)!=="undefined")--}}
            {{--                $('#length_id').val(editData.len).trigger('change',editData);--}}
            {{--        },--}}
            {{--        error: function() {--}}
            {{--            showError('error','Unexpected error occurred');--}}
            {{--        },--}}
            {{--        complete:function(){--}}
            {{--            $('#profile_size_id').closest('form').unblock();--}}
            {{--        }--}}
            {{--    });--}}
            {{--});--}}

            {{--$('#length_id').change(function(e,editData) {--}}
            {{--    var length  = $(this).val();--}}
            {{--    if(isNaN(parseInt(length))){--}}
            {{--        return false;--}}
            {{--    }--}}
            {{--    var prof    = $('#profile_size_id').val();--}}
            {{--    var job     = $('#job_id').val();--}}
            {{--    $("#grade_id").empty().append("<option><option/>");--}}
            {{--    $.ajax({--}}
            {{--        headers: {--}}
            {{--            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')--}}
            {{--        },--}}
            {{--        url: "{{ route('getProjProfLengthGrade')}}",--}}
            {{--        dataType: 'json',--}}
            {{--        type: 'get',--}}
            {{--        data: {--}}
            {{--            job,--}}
            {{--            prof,--}}
            {{--            length--}}
            {{--        },--}}
            {{--        beforeSend: function() {--}}
            {{--            blockElement($('#length_id').closest('form'));--}}
            {{--        },--}}
            {{--        success: function(res) {--}}
            {{--            $.each(res.grades, function(key, value) {--}}
            {{--                $('#grade_id').append($("<option/>", {--}}
            {{--                    value: value.id,--}}
            {{--                    text: value.name,--}}
            {{--                }));--}}
            {{--            });--}}
            {{--            if(typeof(editData)!=="undefined")--}}
            {{--                $('#grade_id').val(editData.grad).trigger('change');--}}
            {{--        },--}}
            {{--        error: function() {--}}
            {{--            showError('error','Unexpected error occurred');--}}
            {{--        },--}}
            {{--        complete:function(){--}}
            {{--            $('#length_id').closest('form').unblock();--}}
            {{--        }--}}
            {{--    });--}}
            {{--});--}}

        });

        function resetForm(){
            $("#partForm")[0].reset();
            $('#job_id').trigger('change');
            $('#zone_id').trigger('change');
            $('#building_id').trigger('change');
            $('#profile_size_id').trigger('change');
            $('#length_id').trigger('change');
            $('#grade_id').trigger('change');
        }

        $(document).ready(function(){
            //Yajra Table
            let preparedTbl = $('table#partTable').DataTable({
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
                    {data: 'building.name', name: 'building.name'},
                    {data: 'profile_size.name', name: 'profileSize.name'},
                    {data: 'length.value' , name: 'length.value'},
                    {data: 'grade.name' , name: 'grade.name'},
                    {data: 'name' , name: 'name'},
                    {data: 'weight' , name: 'weight'},
                    {data: 'user.name', name: 'user.name'},
                    {data: 'created_at', name: 'created_at'},
                    {data: 'tbl_options', name: 'tbl_options'}
                ],
                order: [[1, "desc"]]
            });

            // Get Data For One Record To Update It
            $('table#partTable').on('click', ".edit_part_btn", function () {
                var currentID = partTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('parts.edit')}}",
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
                        $('input#partID').val(data.id);
                        $('select#building').val(data.job_id).trigger('change',{prof:data.profile_size_id, len:data.length_id, grad:data.grade_id});
                        $('select#profile_size_id').val(data.profile_size_id);
                        $('select#length_id').val(data.length_id);
                        $('select#grade_id').val(data.grade_id);
                        $('input#name').val(data.name);
                        $('input#weight').val(data.weight);
                        $('div#partModal').modal();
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

            // Save Part
            $('#partForm').submit(function(e){
                e.preventDefault();
                let partID = parseInt($('input#partID').val());
                console.log( $("input[name = 'name']").val());
                $.ajax({
                    type: 'post',
                    url : (!isNaN(partID)) && partID > 0 ? '{{ route('parts.update')}}' : "{{ route('parts.store') }}" ,
                    data: {
                        '_token': "{{csrf_token()}}",
                        'id'             : $("input[name  = 'partID']").val(),
                        'building_id'    : $("select[name = 'building_id']").val(),
                        'profile_size_id': $("select[name = 'profile_size_id']").val(),
                        'length_id'      : $("select[name = 'length_id']").val(),
                        'grade_id'       : $("select[name = 'grade_id']").val(),
                        'name'           : $("input[name  = 'name']").val(),
                        'weight'         : $("input[name  = 'weight']").val(),

                    },
                    success: function(data){
                        if (data.success) {
                            showSuccess("Success", data.message);
                        }
                        if ((!isNaN(partID)) && partID > 0) {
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
            $("#partModal").on("hidden.bs.modal", function(){
                resetForm();
            });

            //Delete Record
            $('body').on('click', '.deletePart', function (e) {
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


        })
    </script>
@endsection
