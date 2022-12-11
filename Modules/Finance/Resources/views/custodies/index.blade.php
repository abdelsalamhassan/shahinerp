@extends('layouts.main')

@section('pageContent')
    <!-- Form Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default card-view border-panel">
                <div class="refresh-container">
                    <div class="la-anim-1"></div>
                </div>
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('finance::finance.add_custody')}}</h6>
                    </div>
                    <div class="pull-right">
                        <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1"
                           aria-expanded="true">
                            <i class="zmdi zmdi-chevron-down"></i>
                            <i class="zmdi zmdi-chevron-up"></i>
                        </a>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div id="collapse_1" class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="form-wrap">
                            <form action="{{route('custodies.store')}}" method="post"
                                  enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label
                                                class="control-label mb-10 text-left">{{__('finance::finance.additional_custody_number')}}</label>
                                            <input name="additional_custody_number" id="additional_custody_number" type="text"
                                                   class="form-control input-sm" value="{{ old('additional_custody_number') }}">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('finance::finance.custodian')}} </label>
                                            <select name="custodian_id"  required class="select2" style="direction: ltr">
                                                <option value=""></option>
                                                @foreach ($custodians as $custodian)
                                                    <option value="{{ $custodian->id }}" {{ old('custodian_id') == $custodian->id ? 'selected' : '' }}>{{ $custodian->custodian_name_ar}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('finance::finance.custody_type')}}</label>
                                            <select name="custody_type_id"  required class="select2" style="direction: ltr">
                                                <option value=""></option>
                                                @foreach ($custodyTpes as $custodyTpe)
                                                    <option value="{{ $custodyTpe->id }}" {{ old('custody_type_id') == $custodyTpe->id ? 'selected' : '' }}>{{ $custodyTpe->custody_type_name_ar }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label
                                                class="control-label mb-10 text-left">{{__('finance::finance.custody_date')}} </label>
                                            <input name="custody_date" id="custody_date" type="text"
                                                   class="form-control input-sm txt_date_input"
                                                   value="{{ old('custody_date') }}" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('finance::finance.value')}}</label>
                                            <input name="total_price" id="total_price" type="text"  class="form-control input-sm" value="{{ old('total_price') }}" >
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('finance::finance.invoice_attachment')}}</label>
                                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                <div class="form-control" data-trigger="fileinput"><i
                                                        class="glyphicon glyphicon-file fileinput-exists"></i> <span
                                                        class="fileinput-filename"></span></div>
                                                <span
                                                    class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i
                                                        class="fa fa-upload"></i> <span
                                                        class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span
                                                        class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                    <input type="file" name="custody_attachment" id="custody_attachment">
                                                </span><a href="#"
                                                          class="input-group-addon btn btn-danger btn-anim fileinput-exists"
                                                          data-dismiss="fileinput"><i class="fa fa-trash"></i><span
                                                        class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('finance::finance.pr_attachment')}}</label>
                                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                <div class="form-control" data-trigger="fileinput"><i
                                                        class="glyphicon glyphicon-file fileinput-exists"></i> <span
                                                        class="fileinput-filename"></span></div>
                                                <span
                                                    class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i
                                                        class="fa fa-upload"></i> <span
                                                        class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span
                                                        class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                                    <input type="file" name="pr_attachment" id="pr_attachment">
                                                </span><a href="#"
                                                          class="input-group-addon btn btn-danger btn-anim fileinput-exists"
                                                          data-dismiss="fileinput"><i class="fa fa-trash"></i><span
                                                        class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label class="control-label mb-10 text-left">{{__('finance::finance.notes')}}</label>
                                            <textarea name="custody_notes" class="form-control" rows="3" style="resize: none;">{{ old('custody_notes') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary btn-icon-anim">
                                        <span>{{__('finance::finance.add')}}</span> <i class="fa fa-plus"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('finance::finance.custodies')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="tblCustodies" {{--datable_1--}}
                                       class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>id</th>
                                        <th>{{__('finance::finance.custody_number')}}</th>
                                        <th>{{__('finance::finance.additional_custody_number')}}</th>
                                        <th>{{__('finance::finance.custodian')}}</th>
                                        <th>{{__('finance::finance.custody_type')}}</th>
                                        <th>{{__('finance::finance.value')}}</th>
                                        <th>{{__('finance::finance.invoice_value')}}</th>
                                        <th>{{__('المتبقى من العهدة  ')}}</th>
                                        <th>{{__('finance::finance.custody_date')}}</th>
                                        <th>{{__('finance::finance.notes')}}</th>
                                        <th>{{__('finance::finance.add_by')}}</th>
                                        <th>{{__('finance::finance.status')}}</th>
                                        <th>{{__('finance::finance.options')}}</th>

                                    </tr>
                                    </thead>

                                    <tbody>
{{--                                    @forelse($custodies as $custody)--}}
{{--                                        <tr>--}}
{{--                                            <td>{{$loop->iteration}}</td>--}}
{{--                                            <td>{{$custody->custody_number}}</td>--}}
{{--                                            <td>{{$custody->additional_custody_number}}</td>--}}
{{--                                            <td>{{$custody->custodian->custodian_name_ar}}</td>--}}
{{--                                            <td>{{$custody->custodyType->custody_type_name_ar}}</td>--}}
{{--                                            <td>{{$custody->total_price}}</td>--}}
{{--                                            <td> {{ $custody->invoices->sum('total_price')}}</td>--}}
{{--                                            <td> {{ ( $custody->total_price - $custody->invoices->sum('total_price')) }}</td>--}}
{{--                                            <td>{{$custody->custody_date}}</td>--}}
{{--                                            <td>{{$custody->custody_notes}}</td>--}}
{{--                                            <td>{{$custody->user->name}}</td>--}}
{{--                                            <td>--}}
{{--                                                <a href="{{route('custodies.show' ,$custody->id )}}"--}}
{{--                                                   target="_blank">--}}
{{--                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">--}}
{{--                                                        <i class="fa fa-folder-open"></i>--}}
{{--                                                    </button>--}}
{{--                                                </a>--}}
{{--                                                <a href="{{route('custodies.download',$custody->id)}}"--}}
{{--                                                   target="_blank">--}}
{{--                                                    <button class="btn btn-default btn-icon-anim btn-square btn-xsm">--}}
{{--                                                        <i class="fa fa-download"></i>--}}
{{--                                                    </button>--}}
{{--                                                </a>--}}
{{--                                                @if($custody->is_saved)--}}
{{--                                                    <a href="{{route('custodies.print',$custody->id)}}"--}}
{{--                                                       target="_blank">--}}
{{--                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">--}}
{{--                                                            <i class="fa fa-print"></i>--}}
{{--                                                        </button>--}}
{{--                                                    </a>--}}
{{--                                                @endif--}}

{{--                                                @if(! $custody->is_saved)--}}
{{--                                                    <a href="{{url('/finance')}}/custodies/{{$custody->id}}/edit">--}}
{{--                                                        <button class="btn btn-success btn-icon-anim btn-square btn-xsm">--}}
{{--                                                            <i class="fa fa-pencil"></i>--}}
{{--                                                        </button>--}}
{{--                                                    </a>--}}

{{--                                                <form class="inline-block frm_del_vClassification" method="post"--}}
{{--                                                      action="{{route('custodies.destroy',$custody->id)}}">--}}
{{--                                                    @csrf--}}
{{--                                                    @method('DELETE')--}}
{{--                                                    <button type="button"--}}
{{--                                                            class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">--}}
{{--                                                        <i class="fa fa-trash"></i>--}}
{{--                                                    </button>--}}
{{--                                                </form>--}}
{{--                                                @endif--}}
{{--                                            </td>--}}
{{--                                        </tr>--}}
{{--                                    @empty--}}
{{--                                    @endforelse--}}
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

@endsection


@section('addCustomScripts')
    <script>
        $(document).ready(function () {

            $('table#tblCustodies').dataTable( {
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
                processing: true,
                serverSide: true,
                ajax: window.location.href,//sys_base_url+'/strumis/customers',
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderData:1, searchable:false },
                    {data: 'id', name: 'id',visible:false},
                    {data: 'custody_number', name: 'custody_number'},
                    {data: 'additional_custody_number', name: 'additional_custody_number'},
                    {data: 'custodian.custodian_name_ar', name: 'custodian.custodian_name_ar'},
                    {data: 'custody_type.custody_type_name_ar', name: 'custodyType.custody_type_name_ar'},
                    {data: 'total_price', name: 'total_price'},
                    {data: 'total_invoice_price', name: 'total_invoice_price'},
                    {data: 'diffPrice', name: 'diffPrice'},
                    {data: 'custody_date', name: 'custody_date'},
                    {data: 'custody_notes', name: 'custody_notes'},
                    {data: 'user.name', name: 'user.name'},
                    {data: 'status', name: 'status'},
                    {data: 'tbl_options', name: 'tbl_options'}
                ],
                order: [[ 1, "desc" ]]
            });


            var today = new Date();
            today.setDate(today.getDate());
            $('input.txt_date_input').datetimepicker({
                format: 'YYYY-MM-DD',
                maxDate: today
            });


            $('button.frm_del_vClassification_submit').click(function () {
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
                }, function (isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });
            });
        });
    </script>
@endsection
