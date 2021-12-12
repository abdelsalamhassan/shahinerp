@extends('layouts.main')

@section('pageContent')


    {{-- <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{ __('einvoice::einvoice.addNewnotice') }}</h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div id="collapse_1" class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="form-wrap">
                        <form action="{{ url('/einvoice') }}/notices" method="POST">
                            @csrf
                            @method('POST')

                            <div class="row">

                                <div class="form-group col-md-1">
                                    <label class="control-label mb-10 text-left">
                                        Get Invoice
                                        <i class="fa fa-plus bold text-success" style="cursor: pointer;font-size: larger;"
                                            title="Add Supplier" id="get_invoice"></i>
                                    </label>
                                </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="col-sm-12">

        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">{{ __('einvoice::einvoice.notices') }} </h6>
                </div>
                <div class="clearfix"></div>
            </div><br>

            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1"
                                class="table table-condensed table-hover table-bordered display txt-center">
                                <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Notice Serial Number</th>
                                        <th>رقم ألفا الأشعار</th>
                                        <th>Invoice Serial Number</th>
                                        <th>قيمة الأشعار</th>
                                        <th>تاريخ إصدار الأشعار</th>

                                        <th>إسم العميل</th>
                                        <th>إسم الشركة</th>
                                        <th>{{__('einvoice::einvoice.options')}}</th>


                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($notices as $notice)
                                       <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$notice->serial_number}}</td>
                                            <td>{{$notice->alpha_serial_number}}</td>
                                            <td>{{$notice->invoice->serial_number}}</td>
                                            <td>{{$notice->total_amount_with_vat}}</td>
                                            <td>{{$notice->issue_date}}</td>
                                            <td>{{$notice->invoice->customer->name_ar}}</td>
                                            <td>{{$notice->invoice->company->name_ar}}</td>
                                           
                                            <td>

                                                {{-- <a href="{{ url('/einvoice') }}/notices/{{ $notice->id }}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post"
                                                    action="{{ url('/einvoice') }}/notices/{{ $notice->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm destroy">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form> --}}
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}





    {{-- <div id="modal_get_invoice" class="modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"
        style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h5 class="modal-title">Get Invoice</h5>
                </div>
                <div class="modal-body">

                    <form action="{{ url('/einvoice') }}/notices/getInvoice" method="post">
                        @csrf
                        <div class="form-group ">
                            <label class="control-label mb-10 text-left">{{ __('einvoice::einvoice.serialNumber') }}
                            </label>
                            <input name="serial_number" type="text" class="form-control input-sm"
                                value="{{ old('serial_number') }}">
                        </div>
                        <div class="form-group ">
                            <label class="control-label mb-10 text-left">{{ __('einvoice::einvoice.issueDate') }}
                            </label>
                            <input name="issue_date" type="date" class="form-control input-sm"
                                value="{{ old('issue_date') }}">
                        </div>

                        <div class="form-group mb-0">
                            <button type="submit"
                                class="btn btn-primary btn-icon-anim">{{ __('einvoice::einvoice.add') }}</button>
                        </div>
                    </form>
                </div>


                <div class="modal-footer">
                    <button type="button" class="btn btn-default"
                        data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div> --}}

@stop

@section('addCustomScripts')
    <script>
        $(document).ready(function() {

            $('body').on('click', 'button.destroy', function() {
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
        });

        // $('i#get_invoice').click(function() {
        //     $('div#modal_get_invoice').modal();
        // });

    </script>
@stop
