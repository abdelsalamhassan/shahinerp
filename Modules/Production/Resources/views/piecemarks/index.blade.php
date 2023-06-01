@extends('layouts.main')

@section('pageContent')
    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">

                <div class="panel-heading">
                    <div class="pull-right">
                        <a href="javascript:void(0)" class="btn btn-primary fa fa-plus" id="addPieceMark" data-toggle="collapse"   aria-expanded="true">
                            {{__('production::production.add_new_pieceMark')}}</a>
                    </div>
                    <div class="pull-left"  >
                        <label class="panel-title txt-dark">{{__('production::production.all_pieceMarks')}}</label>
                    </div>
                    <div class="clearfix"></div>
                </div>

                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tbl_pieceMark" class="table table-condensed table-hover table-bordered data-table display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>id</th>
                                        <th>{{__('production::production.building')}}</th>
                                        <th>{{__('production::production.profile_name')}}</th>
                                        <th>{{__('production::production.profile_size')}}</th>
                                        <th>{{__('production::production.length')}}</th>
                                        <th>{{__('production::production.mark_name')}}</th>
                                        <th>{{__('production::production.area')}}</th>
                                        <th>{{__('production::production.weight')}}</th>
                                        <th>{{__('production::production.need_painting')}}</th>
                                        <th>{{__('production::production.need_galvanization')}}</th>
                                        <th>{{__('production::production.need_fit-Up')}}</th>
                                        <th>{{__('production::production.created_by')}}</th>
                                        <th>{{__('production::production.created_at')}}</th>
                                        <th>{{__('production::production.options')}}</th>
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

    <div class="modal fade" id="pieceMarkModel" aria-hidden="true" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog  ">
            <div class="modal-content modal-lg">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title" id="modalHeading"></h5>
                </div>
                <!--  <div class="modal-body" > --!>
                      <!-- Form Row -->
                <div class="row" style="margin: auto;">
                    <div class="col-md-12">
                        <div class="panel panel-default card-view border-panel">
                            <div class="refresh-container">
                                <div class="la-anim-1"></div>
                            </div>
                            <div>
                                <div class="panel-body">

                                    <div class="form-wrap">
                                        <div class="form-body">
                                            <form id="pieceMarkForm"  method="post" role="form">
                                                @csrf
                                                <div class="row">
                                                    <input type="hidden" name="pieceMark_id" id="pieceMark_id" class="form-control">
                                                    <div class="form-group  col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.building_name')}}</label>
                                                        <select name="building_id" id="building_id" class="optional" required>
                                                            <option value=""></option>
                                                            @forelse($buildings as $building)
                                                                <option value="{{$building->id}}">
                                                                    {{ $building->name }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>

                                                    <div class="form-group  col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.profile_name')}}</label>
                                                        <select name="profile_name_id" id="profile_name_id" class="optional" required>
                                                            <option value=""></option>
                                                            @forelse($profileNames as $profile)
                                                                <option value="{{$profile->id}}" >
                                                                    {{ $profile->name }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>

                                                    <div class="form-group  col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.profile_size')}}</label>
                                                        <select name="profile_size_id" id="profile_size_id" class="optional" required>
                                                            <option value=""></option>
                                                            @forelse($profileSizes as $size)
                                                                <option value="{{$size->id}}">
                                                                    {{ $size->name }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>

                                                    <div class="form-group  col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.length (mm/Piece)')}}</label>
                                                        <select name="length_id" id="length_id" class="optional" required>
                                                            <option value=""></option>
                                                            @forelse($lengths as $length)
                                                                <option value="{{$length->id}}">
                                                                    {{ $length->value }}
                                                                </option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="form-group col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.mark_name')}}</label>
                                                        <input  name="name" type="text" id="name" class="form-control input-sm" value="{{ old('name') }}" required>
                                                    </div>

                                                    <div class="form-group col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.area (M2/Piece)')}}</label>
                                                        <input id="area" name="area" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ old('area')}}" required>
                                                    </div>

                                                    <div class="form-group col-md-3">
                                                        <label class="control-label mb-10 text-left">{{__('production::production.weight (KG/Piece)')}}</label>
                                                        <input id="weight" name="weight" type="number" min="0.01" step="0.01" class="form-control input-sm" value="{{ old('weight') }}" required>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="form-group  mt-30 mr-30">
                                                        <label class="control-label text-right block pull-left" style="margin-right: 15px;">
                                                            <ul>
                                                                <li class="list-group-item node-permissions_treeview">
                                                                    <input name="is_painted" type="checkbox" id="is_painted" value="1">
                                                                    {{ __('production::production.need_painting') }}
                                                                </li>
                                                            </ul>
                                                        </label>
                                                    </div>

                                                    <div class="form-group  mt-30 mr-30 ">
                                                        <label class="control-label text-right block pull-left" style="margin-right: 20px;">
                                                            <ul>
                                                                <li class="list-group-item node-permissions_treeview">
                                                                    <input name="is_galvanized" type="checkbox" id="is_galvanized" value="1">
                                                                    {{ __('production::production.need_galvanization') }}
                                                                </li>
                                                            </ul>
                                                        </label>
                                                    </div>
                                                    <div class="form-group  mt-25 mr-30" >
                                                        <label class="control-label text-right block pull-left" style="margin-right: 20px;">
                                                            <ul>
                                                                <li class="list-group-item node-permissions_treeview">
                                                                    <input name="is_fitup" type="checkbox" id="is_fitup" value="1">
                                                                    {{ __('production::production.need_fit-Up') }}
                                                                </li>
                                                            </ul>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="clearfix"></div>

                                                <div class="row" style="margin-top: 20px;">
                                                    <div class="form-group col-md-2">
                                                        <div class="form-actions">
                                                            <div class="form-group mt-30 mr-30">
                                                                <button type="submit" id="saveBtn"
                                                                        class="btn btn-primary">
                                                                </button>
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">{{__('production::production.close')}}</button>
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

            $('#addPieceMark').click(function () {
                $('#pieceMarkForm')[0].reset();
                $('input#pieceMark_id').val('');
                $('select#building_id').trigger('change');
                $('select#profile_name_id').trigger('change');
                $('select#profile_size_id').trigger('change');
                $('select#length_id').trigger('change');
                $("#modalHeading").html("{{__('production::production.add_new_pieceMark')}}");
                $("#saveBtn").html("{{__('production::production.add_data')}}");
                $('#pieceMarkModel').modal('show');
            });

            $('#pieceMarkForm').submit(function (e) {
                e.preventDefault();
                // let jobForm = $(this);
                var formData = new FormData($('#pieceMarkForm')[0]);
                let pieceMark_id = parseInt($('input#pieceMark_id').val());
                // check if had value assign to method PUT ( update route )
                if (!isNaN(pieceMark_id) && pieceMark_id > 0) {
                    formData.append('_method', 'PUT');
                }
                console.log(pieceMark_id);

                $.ajax({
                    data:formData, //get all values from Form and then pass this Form to URL.
                    url: (!isNaN(pieceMark_id)) && pieceMark_id > 0 ? '{{ route('pieceMark.update')}}' : "{{ route('pieceMark.store') }}",
                    type:"POST",
                    dataType:'json',
                    processData: false,
                    contentType: false,
                    cache: false,
                    success: function (data) {
                        if (data.success) {
                            showSuccess("Success", data.message);
                        }
                        $('#pieceMarkForm').each(function () {
                            $('input#pieceMark_id').val('');
                            this.reset();
                            //this condition for hidding Form after Updating data.
                            if(!isNaN(pieceMark_id) && pieceMark_id >0)
                            {
                                $('#pieceMarkModel').modal('hide');
                            }
                        });
                        pieceMarkTbl.draw();
                    },
                    error: function (error) {
                        var err = JSON.parse(error.responseText);
                        if (typeof err.errors[0] !== "undefined")
                            showError('error', err.errors[0]);
                        else
                            showError('error', err.message);
                    },
                });
            });

            let pieceMarkTbl =  $('table#tbl_pieceMark').DataTable({
                dom: 'Blfrtip',
                buttons: [
                    //Copy Table
                    {
                        extend:    'copyHtml5',
                        text:      '<i class="fa fa-copy"></i>',
                        titleAttr: 'Copy'
                    },
                    //EXCEl Sheet
                    {
                        extend:    'excelHtml5',
                        text:      '<i class="fa fa-file-excel-o"></i>',
                        titleAttr: 'Excel'
                    },
                    {
                        extend: 'print',
                        text: '<i class="fa fa-print"></i>',
                        exportOptions: {
                            columns: ':visible'
                        },
                        customize: function ( win ) {
                            $(win.document.body)
                                .css( 'font-size', '10pt' )
                        }
                    },
                    //JSON Collection
                    {
                        text: '<i class="fa fa-file-code-o"></i>',
                        titleAttr: 'JSON Collection',
                        action: function ( e, dt, button, config ) {
                            var data = dt.buttons.exportData();

                            $.fn.dataTable.fileSave(
                                new Blob( [ JSON.stringify( data ) ] ),
                                'Export.json'
                            );
                        }
                    },
                    //HIDE Colmuns
                    {
                        extend:    'colvis',
                        colvis: 'Change columns',
                        columnText: function ( dt, idx, title ) {
                            return (idx+1)+': '+title;
                        },
                        text:      '<i class="fa fa-spin fa-eye-slash"></i>',
                        titleAttr: 'Column visibility'
                    },

                ],
                stateSave: true,
                lengthMenu: [[10, 25, 50, 100, 200, 500, -1], [10, 25, 50, 100, 200, 500, "All"]],
                serverSide:true,
                processing:true,

                ajax:window.location.href,
                columns:[
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData: 1, searchable: false},
                    {data:'id',name:'id',visible:false},
                    {data:'building.name',name:'building.name'},
                    {data:'profile_name.name',name:'profileName.name'},
                    {data:'profile_size.name',name:'profileSize.name'},
                    {data:'length.value',name:'length.value'},
                    {data:'name',name:'name'},
                    {data:'area',name:'area'},
                    {data:'weight',name:'weight'},
                    {data:'is_painted',name:'is_painted'},
                    {data:'is_galvanized',name:'is_galvanized'},
                    {data:'is_fitup',name:'is_fitup'},
                    {data:'user.name',name:'user.name'},
                    {data:'created_at',name:'created_at'},
                    {data:'options',name:'options'},
                ],
                order: [[ 1, "desc" ]]
            });

            // Get Data For One Record To Update It
            $('table#tbl_pieceMark').on('click', ".edit_pieceMark_btn", function () {
                var currentID = pieceMarkTbl.row($(this).closest("tr").find('td:eq(0)')).data().id;
                $("#modalHeading").html("{{__('production::production.edit_pieceMark')}}");
                $("#saveBtn").html("{{__('production::production.update')}}");
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('pieceMark.edit')}}",
                    dataType: 'json',
                    type: 'GET',
                    data: {
                        id: currentID,
                    },
                    beforeSend: function () {
                        blockElement($('body'));
                    },
                    success: function (data) {
                        $('input#pieceMark_id').val(data.id);
                        $('select#building_id').val(data.building_id).trigger('change');
                        $('select#profile_name_id').val(data.profile_name_id).trigger('change');
                        $('select#profile_size_id').val(data.profile_size_id).trigger('change');
                        $('select#length_id').val(data.length_id).trigger('change');
                        $('input#name').val(data.name);
                        $('input#area').val(data.area);
                        $('input#weight').val(data.weight);
                        $('input#is_painted').prop('checked',data.is_painted);
                        $('input#is_galvanized').prop('checked',data.is_galvanized);
                        $('input#is_fitup').prop('checked',data.is_fitup);
                    },
                    error: function () {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function () {
                        $('body').unblock();
                    }
                });

                $('div#pieceMarkModel').modal();
            });

            $('body').on('click', 'button.frm_del_vClassification_submit', function () {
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
                }, function(isConfirmed){
                    if(isConfirmed){
                        let actionUrl = clickedButton.closest('form').attr('action');
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            url: actionUrl,
                            dataType: 'json',
                            type: 'delete',
                            success: function (data) {
                                showSuccess('Success',data.message);
                                pieceMarkTbl.draw(); //Make automatic refresh for yajra table in index page after
                                // deleting record to show remaining values.
                            },
                            error: function (error) {
                                if(typeof error.responseJSON.message !== "undefined"){
                                    showError('error', error.responseJSON.message);
                                }else{
                                    showError('error', 'Unexpected error occurred');
                                }
                            },
                            complete: function () {
                                $('body').unblock();
                            }
                        });
                    }else{
                        return false;
                    }
                });
            });
        });
    </script>
@endsection


