@extends('layouts.main')
@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Edit Service Invoice </h6>
                </div>
                <div class="pull-right">
                    <a class="pull-left inline-block mr-15" data-toggle="collapse" href="#collapse_1" aria-expanded="true">
                        <i class="zmdi zmdi-chevron-down"></i>
                        <i class="zmdi zmdi-chevron-up"></i>
                    </a>
                </div>
                <div class="clearfix"></div>
            </div>
            <div  id="collapse_1" class="panel-wrapper collapse in">
                <div  class="panel-body">
                    <div class="form-wrap">



                        <form action="{{url('/maintenance')}}/services/editServiceInvoice/{{$invoice->id}}" method="POST" enctype="multipart/form-data" >
                            @csrf
                            @method('PUT')

                            {{--<div class="form-group">--}}
                                {{--<label for="request_number">Request  Number</label>--}}
                                {{--<input type="text" name="request_number" class="form-control input-sm"--}}
                                       {{--value="{{$invoice->service->purchaseRequest->request_number}}" disabled>--}}
                            {{--</div>--}}
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="service_invoice_number">Service Invoice Number</label>
                                    <input type="text" name="service_invoice_number" class="form-control input-sm"
                                           value="{{$invoice->service_invoice_number}}">
                                </div>
                                <div class="col-md-6">
                                    <label for="service_invoice_number">Service Invoice Date</label>

                                    <div class='input-group date select_date2 datetimepicker1'>
                                        <input type='text' name="service_invoice_date" class="form-control"
                                               placeholder=" Pick Date "/>
                                        <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar"></span>
                                    </span>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.supplier')}}</label>
                                    <select name="supplier_id" id="supplier_id" required class="select2" style="direction: ltr">
                                        <option value=""></option>
                                        @forelse($suppliers as $supplier)
                                            <option value="{{$supplier->id}}" @if($supplier->id == $invoice->supplier_id) selected @endif>{{$supplier->supplier_name_en}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>


                                <div class="form-group col-md-6">
                                    <label class="control-label mb-10 text-left">{{__('vms::vehicle.attachment')}}</label>
                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"><i
                                                    class="glyphicon glyphicon-file fileinput-exists"></i> <span
                                                    class="fileinput-filename"></span></div>
                                        <span class="input-group-addon fileupload btn btn-default btn-anim btn-file"><i
                                                    class="fa fa-upload"></i> <span
                                                    class="fileinput-new btn-text">{{__('vms::vehicle.choose_file')}}</span> <span
                                                    class="fileinput-exists btn-text">{{__('vms::vehicle.change')}}</span>
                                            <input type="file" name="service_invoice_attachment" id="service_invoice_attachment"/>
                                        </span><a href="#"
                                                  class="input-group-addon btn btn-danger btn-anim fileinput-exists"
                                                  data-dismiss="fileinput"><i class="fa fa-trash"></i><span
                                                    class="btn-text">{{__('vms::vehicle.delete')}}</span></a>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group ">
                                <label for="service_invoice_note">Service Invoice Note</label>
                                <textarea type="text" name="service_invoice_note"  class="form-control input-sm" value="{{$invoice->service_invoice_note}}" rows="3"></textarea>
                            </div>
                            <div class="row">
                                <div class="form-group pt-10 col-md-10">
                                    <label for="service_invoice_price">Service Invoice Total Cost</label>
                                    <input type="number" name="service_invoice_price"  class="form-control input-sm" value="{{$invoice->service_invoice_price}}" >
                                </div>
                                <div class="form-group pt-30 col-md-2">
                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.edit')}}</button>
                                </div>
                            </div>

                        </form>



                    </div>
                </div>
            </div>
        </div>
    </div>

    @endsection