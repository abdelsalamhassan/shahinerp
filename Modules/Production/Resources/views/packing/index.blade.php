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
                                <table id="datable_1"
                                    class="table table-condensed table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Packing date</th>
                                            <th>Packing Number</th>
                                            <th style="width: 10%">{{ __('production::production.job') }}</th>
                                            <th>Notes</th>
                                            <th>{{ __('production::production.Created By') }}</th>
                                            <th>{{ __('production::production.Created At') }}</th>
                                            <th>Status</th>
                                            <th>Storing</th>
                                            <th>{{ __('production::production.Options') }}</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($packing as $pack)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $pack->packing_date }}</td>
                                                <td>{{ $pack->packing_note_number }}</td>
                                                <td>{{ $pack->job->contract->Name }}</td>
                                                <td>{{ $pack->notes }}</td>
                                                <td>{{ $pack->user->name }}</td>
                                                <td>{{ $pack->created_at }}</td>
                                                <td>
                                                    @if ($pack->saved_at)
                                                        <span
                                                            class="label label-danger">{{ __('production::production.Closed') }}</span>
                                                    @else
                                                        <span
                                                            class="label label-success">{{ __('production::production.Open') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($pack->saved_at && $pack->is_storing == 0 && $pack->in_store == 0 )
                                                        <form class="inline-block frm_del_vtype" method="post"
                                                              action="{{route('storing.insertPacking',$pack->id)}}">
                                                            @csrf
                                                            <button type="button"
                                                                    class="btn btn-info btn-icon-anim btn-square btn-xsm frm_del_insert_vtype_submit">
                                                                <i class="fa fa-save" title="Move To Store"></i>
                                                            </button>
                                                        </form>

                                                    @elseif($pack->saved_at && $pack->in_store == 1 && $pack->is_storing == 1)
                                                        <form class="inline-block frm_del_vtype" method="post"
                                                              action="{{route('storing.issuePacking',$pack->id)}}">
                                                            @csrf
                                                            <button type="button"
                                                                    class="btn btn-primary btn-icon-anim btn-square btn-xsm frm_del_out_vtype_submit">
                                                                <i class="fa fa-spinner" title="Issue From Store"></i>
                                                            </button>
                                                        </form>
                                                    {{--   Qc Check To Issue From Store --}}
                                                    @elseif($pack->saved_at && $pack->out_of_store == 1 )
                                                        <a href="">
                                                            <button class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                                <i class="fa fa-check" title="Qc Check To Issue From Store"></i>
                                                            </button>
                                                        </a>
                                                    @endif
                                                </td>
                                                <td>
                                                    <button
                                                        class="btn btn-primary btn-icon-anim btn-square btn-xsm btn_options_popover">
                                                        <i class="ti-more"></i>
                                                    </button>
                                                    <div class="tbl_options_div hidden">
                                                        @if (!$pack->saved_at)
                                                            <a href="{{ route('packing.edit', $pack->id) }}">
                                                                <button
                                                                    class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                                    <i class="fa fa-pencil"></i>
                                                                </button>
                                                            </a>
                                                            <form class="inline-block frm_del_vtype" method="post"
                                                                action="{{ route('packing.destroy', $pack->id) }}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button"
                                                                    class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vtype_submit">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                        <button type="button"
                                                            class="btn btn-primary btn-icon-anim btn-square btn-xsm btnPrntBarcode"
                                                            data-barcode="{{ $pack->packing_barcode }}"
                                                            title="Print Packing Barcode">
                                                            <i class="fa fa-barcode"></i>
                                                        </button>
                                                        <a href="{{ route('packing.show', $pack->id) }}">
                                                            <button
                                                                class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                                <i class="fa fa-folder-open"></i>
                                                            </button>
                                                        </a>
                                                        <a href="{{ route('packing.download', $pack->id) }}"
                                                            class="btn btn-primary btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-download"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach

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
    @include('production::packing.barcodeModal')
@endsection

@section('addScripts')
    <script src="{{ asset('vendors/bower_components/barCode/JsBarcode.all.min.js') }}"></script>
    <script>
        $(document).ready(function() {

            $('body').on('click', 'button.frm_del_vtype_submit', function() {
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
            $('body').on('click', 'button.frm_del_insert_vtype_submit', function() {
                var clickedButton = $(this);
                swal({
                    title: "هل تريد إضافة الحزمة إلى المستودع؟",
                    text: "سيتم إضافة الحزمة إلى المستودع",
                    type: "success",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "إضافة الحزمة",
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
            $('body').on('click', 'button.frm_del_out_vtype_submit', function() {
                var clickedButton = $(this);
                swal({
                    title: "هل تريد إخراج الحزمة من المستودع؟",
                    text: "سيتم إخراج الحزمة من المستودع",
                    type: "warning",
                    showCancelButton: true,
                    dangerMode: true,
                    confirmButtonText: "إخراج الحزمة",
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

            $('#job_id').change(function() {
                var job_id = $(this).val();
                $("#zone_id").empty();
                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('zones.byJob') }}",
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
                    },
                    error: function() {
                        showError('error', 'Unexpected error occurred');
                    },
                    complete: function() {
                        $('body').unblock();
                    }
                });
            });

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
