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
                        <h6 class="panel-title txt-dark">{{ __('vms::vehicle.add_invoice_elements') }}</h6>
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
                        <form action="{{ url('/einvoice') }}/notices/{{ $invoice->id }}" method="post">
                            @csrf
                            <div class="form-group ">
                                <input name="invoice_id" type="hidden" class="form-control input-sm"
                                    value="{{ $invoice->id }}">
                            </div>
                            {{-- <div class="form-group ">
                                <label class="control-label mb-10 text-left">Serial Number</label>
                                <input name="serial_number" id="serial_number" type="text" class="form-control input-sm"
                                    value="{{ old('serial_number') }}">
                            </div> --}}
                            <div class="form-group ">
                                <label class="control-label mb-10 text-left">alpha Serial Number</label>
                                <input name="alpha_serial_number" id="alpha_serial_number" type="text"
                                    class="form-control input-sm" value="{{ old('alpha_serial_number') }}">
                            </div>
                            <div class="form-group mb-0">
                                <button type="submit"
                                    class="btn btn-primary btn-icon-anim">{{ __('einvoice::einvoice.add') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Form Row -->


@stop
