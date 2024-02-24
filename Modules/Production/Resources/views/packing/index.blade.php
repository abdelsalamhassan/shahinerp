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
                        <h6 class="panel-title txt-dark">Packing</h6>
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
                            @include('production::packing.addForm')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->

    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">packing</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table  id="packingTable"
                                    class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>id</th>
                                            <th>Packing date</th>
                                            <th>Packing Number</th>
                                            <th style="width: 10%">{{ __('production::production.job') }}</th>
                                            <th>Barcode</th>
                                            <th>Notes</th>
                                            <th>{{ __('production::production.Created By') }}</th>
                                            <th>{{ __('production::production.Created At') }}</th>
                                            <th>Packing Status</th>
{{--                                            <th>Packing Pieces Status</th>--}}
                                            <th>{{ __('production::production.Options') }}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
{{--                                        @foreach ($packing as $pack)--}}
{{--                                            <tr>--}}
{{--                                                <td>{{ $loop->iteration }}</td>--}}
{{--                                                <td>{{ $pack->packing_date }}</td>--}}
{{--                                                <td>{{ $pack->packing_note_number }}</td>--}}
{{--                                                <td>{{ $pack->job->contract->Name }}</td>--}}
{{--                                                <td>{{ $pack->packing_barcode }}</td>--}}
{{--                                                <td>{{ $pack->notes }}</td>--}}
{{--                                                <td>{{ $pack->user->name }}</td>--}}
{{--                                                <td>{{ $pack->created_at }}</td>--}}
{{--                                                <td>--}}

{{--                                                    @if (!$pack->saved_at)--}}
{{--                                                        <span class="label label-success">{{ __('production::production.Open') }}</span>--}}
{{--                                                    @elseif ($pack->saved_at && $pack->is_storing == 0 && $pack->in_store == 0 )--}}
{{--                                                        <span class="label label-success"  style="background: #00aff0;color: black">Waiting To Shipping Store</span>--}}
{{--                                                    @elseif($pack->saved_at && $pack->is_storing == 1 && $pack->out_of_store == 0  && $pack->out_qc_check == 0 )--}}
{{--                                                        <span class="label label-default">Waiting To Issue</span>--}}
{{--                                                    @elseif($pack->saved_at && $pack->out_of_store == 1 && $pack->out_qc_check == 0 )--}}
{{--                                                        <span class="label label-danger" style="background: #9e1847;">Waiting Qc Check For Issue </span>--}}
{{--                                                    @elseif($pack->saved_at  && $pack->out_qc_check == 2 )--}}
{{--                                                        <span class="label label-danger"> Qc Check Issue Rejected</span>--}}
{{--                                                    @elseif($pack->saved_at  /*&& $pack->out_qc_check == 1*/  && $pack->is_shipping == 0 )--}}
{{--                                                        <span class="label label-primary" style="background: #778890;">Waiting For Shipping</span>--}}
{{--                                                    @elseif($pack->saved_at && $pack->is_shipping == 1 && $pack->is_delivered == 0 )--}}
{{--                                                        <span class="label label-info" style="background: #b2c326;color: black">Waiting For Delivery</span>--}}
{{--                                                    @elseif($pack->saved_at && $pack->is_delivered == 1 && $pack->is_returned == 1 )--}}
{{--                                                        <span class="label label-primary">Returned</span>--}}
{{--                                                    @elseif ($pack->saved_at && $pack->is_delivered == 1 )--}}
{{--                                                            <span class="label label-success" style="background: #00B050;color: black">Packing Is Delivered</span>--}}
{{--                                                    @endif--}}
{{--                                                </td>--}}
{{--                                                <td>--}}
{{--                                                    <button--}}
{{--                                                        class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">--}}
{{--                                                        <i class="ti-more"></i>--}}
{{--                                                    </button>--}}
{{--                                                    <div class="tbl_options_div hidden">--}}
{{--                                                    @if (!$pack->saved_at && Auth::user()->hasPermission('Packing Accessory', 'Delete'))--}}
{{--                                                        <form class="inline-block frm_del_vtype" method="post"--}}
{{--                                                              action="{{route('packing.destroy',$pack->id)}}">--}}
{{--                                                            @csrf--}}
{{--                                                            @method('DELETE')--}}
{{--                                                            <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">--}}
{{--                                                                <i class="fa fa-trash"></i>--}}
{{--                                                            </button>--}}
{{--                                                        </form>--}}
{{--                                                            <a href="{{ route('packing.edit', $pack->id) }}">--}}
{{--                                                                <button--}}
{{--                                                                    class="btn btn-success btn-icon-anim btn-square btn-xsm">--}}
{{--                                                                    <i class="fa fa-pencil"></i>--}}
{{--                                                                </button>--}}
{{--                                                            </a>--}}


{{--                                                        @endif--}}
{{--                                                        <button type="button"--}}
{{--                                                            class="btn btn-primary btn-icon-anim btn-square btn-xsm btnPrntBarcode"--}}
{{--                                                            data-barcode="{{ $pack->packing_barcode }}"--}}
{{--                                                            title="Print Packing Barcode">--}}
{{--                                                            <i class="fa fa-barcode"></i>--}}
{{--                                                        </button>--}}
{{--                                                        <a href="{{ route('packing.show', $pack->id) }}">--}}
{{--                                                            <button--}}
{{--                                                                class="btn btn-primary btn-icon-anim btn-square btn-xsm">--}}
{{--                                                                <i class="fa fa-folder-open"></i>--}}
{{--                                                            </button>--}}
{{--                                                        </a>--}}
{{--                                                        <a href="{{ route('packing.download', $pack->id) }}"--}}
{{--                                                            class="btn btn-primary btn-icon-anim btn-square btn-xsm">--}}
{{--                                                            <i class="fa fa-download"></i>--}}
{{--                                                        </a>--}}
{{--                                                    </div>--}}
{{--                                                </td>--}}
{{--                                            </tr>--}}
{{--                                        @endforeach--}}

{{--                                    </tbody>--}}
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->
    @include('production::packing.barcodeModal')
    @include('production::pieces.qcInspectionModal')
@endsection

@section('addCustomScripts')
    <script src="{{ asset('vendors/bower_components/barCode/JsBarcode.all.min.js') }}"></script>
    <script>
        $(document).ready(function() {
           // Yajra Table
            let packingTbl = $('table#packingTable').DataTable({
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
                    {data: 'packing_date', name: 'packing_date'},
                    {data: 'packing_note_number', name: 'packing_note_number'},
                    {data:'job.contract.Name',name:'job.contract.Name'},
                    {data: 'packing_barcode', name: 'packing_barcode'},
                    {data: 'notes', name: 'notes'},
                    {data: 'user.name', name: 'user.name'},
                    {data: 'created_at', name: 'created_at'},
                    {data: 'packing_status', name: 'packing_status'},
                    {data: 'tbl_options', name: 'tbl_options'}
                ],
                order: [[1, "desc"]]
            });

            $('body').on('click', 'button.frm_del_vtype_submit', function(event) {
                event.preventDefault();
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
                }, function(isConfirmed) {
                    if (isConfirmed) {
                        clickedButton.closest('form').submit();
                    } else {
                        return false;
                    }
                });
            });

            // $('body').on('click', 'button.btn_storing_qc', function () {
            //     let actionType = '';
            //     let packing_id = $(this).data('packing_id');
            //     if ($(this).hasClass('btn_storing_qc')) {
            //         actionType = 'storing';
            //     }
            //     $('input#inscpect_packing_id').val(packing_id);
            //     $('input#packing_inscpect_action').val(actionType);
            //     $('div#packing_qc_inspection_modal').modal();
            // });

            {{--$('button#btn_submit_packing_inspect_action').click(function () {--}}
            {{--    let dataObj = {--}}
            {{--        packing_id: $('input#inscpect_packing_id').val(),--}}
            {{--        action: $('input#packing_inscpect_action').val(),--}}
            {{--        inspection: $('select#sel_packing_inspect_status').val(),--}}
            {{--        qc_status_notes: $('#packing_qc_status_notes').val(),--}}

            {{--    };--}}
            {{--    $.ajax({--}}
            {{--        headers: {--}}
            {{--            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')--}}
            {{--        },--}}
            {{--        url: "{{ route('pieces.completeQCAction')}}",--}}
            {{--        dataType: 'json',--}}
            {{--        type: 'POST',--}}
            {{--        data: dataObj,--}}
            {{--        beforeSend: function () {--}}
            {{--            blockElement($('div#packing_qc_inspection_modal'));--}}
            {{--        },--}}
            {{--        success: function (data) {--}}
            {{--            if (data.success) {--}}
            {{--                showSuccess("Success", data.message);--}}
            {{--                $('input#inscpect_packing_id').val('');--}}
            {{--                $('input#packing_inscpect_action').val('');--}}
            {{--                $('#packing_qc_status_notes').val('');--}}
            {{--                $('select#sel_packing_inspect_status').val('1').trigger('change');--}}
            {{--                $('div#packing_qc_inspection_modal').modal('hide');--}}

            {{--                window.location.reload();--}}
            {{--            }--}}
            {{--        },--}}
            {{--        error: function () {--}}
            {{--            showError('error', 'Unexpected error occurred');--}}
            {{--        },--}}
            {{--        complete: function () {--}}
            {{--            $('div#packing_qc_inspection_modal').unblock();--}}
            {{--        }--}}
            {{--    });--}}
            {{--});--}}

            $('body').popover({
                html: true,
                selector: 'button.btn_options_popover',
                placement: $('html').css('direction') == "rtl" ? 'right' : "left",
                content: function() {
                    return $(this).next('div').html();
                },
                animation: true
            });

            $('body').on('click', function(e) {
                if ((!$(e.target).hasClass('btn_options_popover')) && (!$(e.target).parents(
                        '.btn_options_popover').length) && !$(e.target).hasClass('popover-content')) {
                    $('button.btn_options_popover').popover('hide');
                }
            });

            function print_barcode(code) {
                JsBarcode("#item_barcode", code, {
                    format: "CODE128",
                    width: 1.5,
                    height: 50,
                    lineColor: "#000",
                    fontOptions: "normal",
                    font: "arial",
                    fontSize: 17
                });
                $('div#modal_barcode').modal();
            }

            $('#item_barcode_print').on('click', function() {
                var divContents = $('div#div_item_barcode_print').html();
                var is_bar_printer = $('input#prntr_type_barcode').is(':checked');
                var a = window.open();
                a.document.write('<html>');
                a.document.write('<body>');
                if (is_bar_printer) {
                    a.document.write('<div>');
                    a.document.write(divContents);
                    a.document.write('</div>');
                } else {
                    a.document.write('<table style="width: 100%;">');
                    for (rcount = 1; rcount <= 6; rcount++) {
                        a.document.write('<tr>');
                        for (ccount = 1; ccount <= 3; ccount++) {
                            a.document.write('<td>');
                            a.document.write(divContents);
                            a.document.write('</td>');
                        }
                        a.document.write('</tr>');
                    }
                    a.document.write('</table>');
                }
                a.document.write('</body></html>');
                a.document.close();
                a.onafterprint = window.close;
                a.print();
            });

            $('body').on('click', 'button.btnPrntBarcode', function() {
                var barcode = $(this).data('barcode');
                if (barcode.length) {
                    print_barcode(barcode);
                } else {
                    showError("Error", "Invalid Packing List Barcode");
                }
            })

        });
    </script>
@endsection
