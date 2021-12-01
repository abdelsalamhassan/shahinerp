@extends('layouts.main')

@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Add New invoice</h6>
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
                        <form action="{{ url('/einvoice') }}/invoices" method="POST">
                            @csrf
                            @method('POST')

                            <div class="row">

                                <div class="form-group col-md-3">
                                    <label for="unique_id">ID</label>
                                    <input type="text" name="unique_id" class="form-control input-sm"
                                        value="{{ old('unique_id') }}">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="serial_number">ID</label>
                                    <input type="text" name="serial_number" class="form-control input-sm"
                                        value="{{ old('serial_number') }}">
                                </div>


                                <div class="form-group col-md-3">
                                    <label>Choose Company</label>
                                    <select name="company_id" id="company_id" required class="select2"
                                        style="direction: ltr">
                                        <option value="1">1</option>
                                        @foreach ($companies as $company) {}
                                            <option value="{{ $company->id }}"
                                                {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                                {{ $company->name_en }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>Choose Salesmen</label>
                                    <select name="salesman_id" id="salesman_id" required class="select2"
                                        style="direction: ltr">
                                        <option value="1">1</option>
                                        @foreach ($salesmen as $sales) {}
                                            <option value="{{ $sales->id }}"
                                                {{ old('salesman_id') == $slaes->id ? 'selected' : '' }}>
                                                {{ $sales->name_en }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>Choose Salesmen</label>
                                    <select name="customer_id" id="customer_id" required class="select2"
                                        style="direction: ltr">
                                        <option value="1">1</option>
                                        @foreach ($customers as $customer) {}
                                            <option value="{{ $customer->id }}"
                                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                {{ $customer->name_en }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                 <div class="form-group col-md-3">
                                    <label for="alpha_serial_number">Alpha Serial Number</label>
                                    <input type="text" name="alpha_serial_number" class="form-control input-sm"
                                        value="{{ old('alpha_serial_number') }}">
                                </div>

                                <div class="form-group col-md-3">
                                    <label></label>
                                    <select name="is_simplified" id="is_simplified" required class="select2"
                                        style="direction: ltr">
                                        <option value="1">Implified</option>
                                        <option value="0">Not Implified</option>
                                    </select>
                                </div>
                                 <div class="form-group col-md-3">
                                    <label for="total_amount">Total Amount</label>
                                    <input type="text" name="total_amount" class="form-control input-sm"
                                        value="{{ old('total_amount') }}">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="total_discount">Total Discount</label>
                                    <input type="text" name="total_discount" class="form-control input-sm"
                                        value="{{ old('total_discount') }}">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="total_amount_no_vat">Total Amount Without Vat</label>
                                    <input type="text" name="total_amount_no_vat" class="form-control input-sm"
                                        value="{{ old('total_amount_no_vat') }}">
                                </div>
                                {{-- <div class="form-group col-md-3">
                                    <label for="amount_currency_id">Amount Currency</label>
                                    <input type="text" name="amount_currency_id" class="form-control input-sm"
                                        value="{{ old('amount_currency_id') }}">
                                </div> --}}
                                <div class="form-group col-md-3">
                                    <label for="vat_percentage">Vat Percentage</label>
                                    <input type="text" name="vat_percentage" class="form-control input-sm"
                                        value="{{ old('vat_percentage') }}">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="vat_amount">Vat Percentage</label>
                                    <input type="text" name="vat_amount" class="form-control input-sm"
                                        value="{{ old('vat_amount') }}">
                                </div>




                           </div>



                            <div class="form-group pt-30 col-md-2">
                                <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> Add
                                </button>
                            </div>

                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>

    <div class="col-sm-12">

        <div class="panel panel-default border-panel card-view">
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">invoices </h6>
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

                                        <th>Company</th>
                                        <th>Code</th>
                                        <th> Arabic Name</th>
                                        <th> English Name</th>
                                        <th>Added By</th>
                                        <th>Options</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($invoices as $invoice)
                                        <tr>
                                            {{-- <td>{{$loop->iteration}}</td> --}}
                                            {{-- <td>{{$invoice-> }}</td>
                                        <td>{{$invoice-> }}</td>
                                        <td>{{$invoice-> }}</td>
                                        <td>{{$invoice-> }}</td>
                                        <td>{{$invoice-> }}</td>
                                        <td>{{$invoice-> }}</td>
                                        <td>{{$invoice-> }}</td> --}}


                                            <td>

                                                <a href="{{ url('/einvoice') }}/invoices/{{ $invoice->id }}/edit">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                </a>
                                                <form class="inline-block frm_del_vClassification" method="post"
                                                    action="{{ url('/einvoice') }}/invoices/{{ $invoice->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm destroy">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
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
    </div>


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
