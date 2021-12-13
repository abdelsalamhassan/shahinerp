@extends('layouts.main')

@section('pageContent')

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
                                                            
                                                <a href="{{ url('/einvoice') }}/Invoices/{{$notice->invoice->id}}/notice/{{ $notice->id }}"
                                                        target="_blank">
                                                        <button class="btn btn-default btn-icon-anim btn-square btn-xsm">
                                                            <i class="fa fa-folder-open"></i>
                                                        </button>
                                                    </a>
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
    </script>
@stop
