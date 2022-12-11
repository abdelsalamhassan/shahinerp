@extends('layouts.main')


@section('pageContent')
    @if(!$custody->is_accounting_approved)
        <!-- Form Row -->
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default card-view border-panel">
                    <div class="refresh-container">
                        <div class="la-anim-1"></div>
                    </div>
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">{{__('finance::finance.add_custody_invoice')}}</h6>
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
                                <form action="{{route('custodies.addInvoices' , $custody->id)}}" method="post"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="form-group col-md-4">
                                                <label
                                                    class="control-label mb-10 text-left">{{__('finance::finance.invoice_number')}}</label>
                                                <input name="invoice_number" id="invoice_number" type="text"
                                                       class="form-control input-sm" value="{{ old('invoice_number') }}"
                                                       required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label
                                                    class="control-label mb-10 text-left">{{__('finance::finance.po_no')}}</label>
                                                <input name="purchase_request_number"  type="text"
                                                       class="form-control input-sm" value="{{ old('purchase_request_number')}}"
                                                       required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label
                                                    class="control-label mb-10 text-left">{{__('finance::finance.department')}}</label>
                                                <input name="department"  type="text"
                                                       class="form-control input-sm" value="{{ old('department') }}"
                                                       required>
                                            </div>
                                            {{--                                        <div class="form-group col-md-4">--}}
                                            {{--                                            <label--}}
                                            {{--                                                class="control-label mb-10 text-left">{{__('وصف الفاتورة')}}</label>--}}
                                            {{--                                            <input name="invoice_description" id="invoice_description" type="text"--}}
                                            {{--                                                   class="form-control input-sm" value="{{ old('invoice_description') }}"--}}
                                            {{--                                                   required>--}}
                                            {{--                                        </div>--}}
                                            <div class="form-group col-md-4">
                                                <label
                                                    class="control-label mb-10 text-left">{{__('finance::finance.invoice_date')}}</label>
                                                <input name="invoice_date" id="invoice_date" type="text"
                                                       class="form-control input-sm txt_date_input"
                                                       value="{{ old('invoice_date') }}" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label
                                                    class="control-label mb-10 text-left">{{__('finance::finance.supplier')}}</label>
                                                <input name="supplier" id="supplier" type="text"
                                                       class="form-control input-sm" value="{{ old('supplier') }}"
                                                       required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label
                                                    class="control-label mb-10 text-left">{{__('finance::finance.invoice_total_price')}}</label>
                                                <input name="total_price" id="total_price" type="number" step="0.001"
                                                       class="form-control input-sm" value="{{ old('total_price') }}"
                                                       required>
                                            </div>

                                            {{--                                        <div class="form-group col-md-4">--}}
                                            {{--                                            <label class="control-label mb-10 text-left">{{__('Add Attachment')}}</label>--}}
                                            {{--                                            <div class="fileinput fileinput-new input-group" data-provides="fileinput">--}}
                                            {{--                                                <div class="form-control" data-trigger="fileinput"><i--}}
                                            {{--                                                        class="glyphicon glyphicon-file fileinput-exists"></i> <span--}}
                                            {{--                                                        class="fileinput-filename"></span></div>--}}
                                            {{--                                                <span--}}
                                            {{--                                                    class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i--}}
                                            {{--                                                        class="fa fa-upload"></i> <span--}}
                                            {{--                                                        class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span--}}
                                            {{--                                                        class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>--}}
                                            {{--                                                    <input type="file" name="invoice_attachment" id="invoice_attachment">--}}
                                            {{--                                                </span><a href="#"--}}
                                            {{--                                                          class="input-group-addon btn btn-danger btn-anim fileinput-exists"--}}
                                            {{--                                                          data-dismiss="fileinput"><i class="fa fa-trash"></i><span--}}
                                            {{--                                                        class="btn-text">{{__('vms::vehicle.delete')}}</span></a>--}}
                                            {{--                                            </div>--}}
                                            {{--                                        </div>--}}
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-4">
                                                <label class="control-label mb-10 text-left">{{__('finance::finance.notes')}}</label>
                                                <textarea name="invoice_notes" class="form-control" rows="3" style="resize: none;">{{ old('invoice_notes') }}</textarea>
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
    @endif

    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('')}}</h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1" class="table table-condensed table-hover table-bordered display txt-center" >
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{__('finance::finance.invoice_no')}}</th>
{{--                                        <th>{{__('وصف الفاتورة ')}}</th>--}}
                                        <th>{{__('finance::finance.supplier')}}</th>
                                        <th>{{__('finance::finance.invoice_date')}}</th>
                                        <th>{{__('finance::finance.invoice_total_price')}}</th>
                                        <th>{{__('finance::finance.add_by')}}</th>
                                        <th>{{__('finance::finance.options')}}</th>
                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($invoices as $invoice)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$invoice->invoice_number}}</td>
{{--                                            <td>{{$invoice->invoice_description}}</td>--}}
                                            <td>{{$invoice->supplier}}</td>
                                            <td>{{$invoice->invoice_date}}</td>
                                            <td>{{$invoice->total_price}}</td>
                                            <td>{{$invoice->user->name}}</td>



                                            <td>
                                                @if(! $custody->is_saved)
                                                    <form class="inline-block frm_del_vClassification" method="post" action="{{route('custodies.deleteInvoice' , $invoice->id)}}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm frm_del_vClassification_submit">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    {{'--'}}
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <hr class="light-grey-hr" />
                             <h6>{{__('finance::finance.invoices_total_price')}} {{$total_invoice_price}} {{__('vms::vehicle.sar')}} </h6>
                        <hr class="light-grey-hr" />
                        <div class="row">
                            <div class="col-sm-4">
                            </div>
                            <div class="col-sm-4 text-center">
                                @if((!$custody->is_saved) || ($custody->is_saved && !$custody->is_accounting_approved))
                                    <form class="inline-block" style="width: 75%;" method="post"
                                          action="@if(!$custody->is_saved){{route('custodies.saveCustody',$custody->id)}}
                                          @elseif($custody->is_saved && !$custody->is_accounting_approved){{route('custodies.accountApproval',$custody->id)}}@endif">
                                        @csrf
                                        @endif
                                        <div class="form-group">
                                            <textarea name="invoice_notes" class="form-control" rows="5" style="resize: none;" placeholder="{{__('vms::vehicle.notes')}}"
                                            @if($custody->is_saved){{'disabled'}}@endif>{{$custody->invoice_notes}}</textarea>
                                        </div>

                                        @if(!$custody->is_saved)
                                            <div class="form-group">
                                                <input name="price_in_words"  type="hidden" class="form-control" style="height: 27px !important;" value="{{$price_in_wrods}}">
                                                <button type="submit" class="btn btn-success btn-icon btn-icon-anim">
                                                    <span>{{__('vms::vehicle.save_invoice_data')}}</span>
                                                    <i class="fa fa-save"></i>
                                                </button>
                                            </div>
                                        @endif


                                        @if(
                                            $custody->is_saved && (((!$custody->is_accounting_approved)) )
                                        )
                                            <div class="form-group inline-block">
                                                <label class="control-label mb-10 text-left">هل توافق على فواتير البيان المدخلة ؟</label>
                                                <div class="radio-list">
                                                    <div class="radio-inline pl-50">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_accounting_approved" id="rad_req_rej" value="0" checked>
                                                            <label for="rad_req_rej">لا</label>
                                                        </span>
                                                    </div>
                                                    <div class="radio-inline">
                                                        <span class="radio radio-primary">
                                                            <input type="radio" name="is_accounting_approved" id="rad_req_app" value="1">
                                                            <label for="rad_req_app">نعم</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm btn-icon btn-icon-anim">
                                                <span>حفظ</span>
                                                <i class="fa fa-floppy-o"></i>
                                            </button>
                                        @endif

                                        @if((!$custody->is_saved) || ($custody->is_saved && !$custody->is_accounting_approved))
                                    </form>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->


@endsection


@section('addScripts')
    <script>
        $(document).ready(function () {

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
