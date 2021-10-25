@extends('layouts.main')
@section('pageContent')

    <div class="col-md-12">
        <div class="panel panel-default card-view border-panel">
            <div class="refresh-container">
                <div class="la-anim-1"></div>
            </div>
            <div class="panel-heading">
                <div class="pull-left">
                    <h6 class="panel-title txt-dark">Add Service Invoice </h6>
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



                        <form action="{{url('/maintenance')}}/services/{{$service->id}}/addServiceInvoice" method="POST" enctype="multipart/form-data" >
                            @csrf
                            @method('POST')

                            <div class="form-group">
                                <label for="request_number">Request  Number</label>
                                <input type="text" name="request_number" class="form-control input-sm"
                                       value="{{$service->request_number}}" disabled>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="service_invoice_number">Service Invoice Number</label>
                                    <input type="text" name="service_invoice_number" class="form-control input-sm"
                                           value="{{old('service_invoice_number')}}">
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
                                            <option value="{{$supplier->id}}" @if($supplier->id == old('supplier_id')) selected @endif>{{$supplier->supplier_name_en}}</option>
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
                                <textarea type="text" name="service_invoice_note"  class="form-control input-sm" value="{{old('service_invoice_note')}}" rows="3"></textarea>
                            </div>
                            <div class="row">
                                <div class="form-group pt-10 col-md-10">
                                    <label for="service_invoice_price">Service Invoice Total Cost</label>
                                    <input type="number" name="service_invoice_price"  class="form-control input-sm" value="{{old('service_invoice_price')}}" >
                                </div>
                                <div class="form-group pt-30 col-md-2">
                                    <button type="submit" class="glyphicon glyphicon-plus btn btn-primary submit_button"> {{__('maintenance::maintenance.add')}}</button>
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
                    <h6 class="panel-title txt-dark"> Maintenance Services </h6>
                </div>
                <div class="clearfix"></div>
            </div><br>
            <div class="panel-wrapper collapse in">
                <div class="panel-body">
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table id="datable_1" class="table table-condensed   txt-center" >
                                <thead class="bg-primary txt-light">
                                <tr>
                                    <th>#</th>
                                    {{--<th>Request Number</th>--}}
                                    <th>Invoice Invoice</th>
                                    <th> Service Invoice Date</th>
                                    <th> Service Supplier</th>
                                    <th>Total Service Invoice Price</th>
                                    <th>{{__('maintenance::maintenance.options')}}</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($invoices as $invoice)
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$invoice->service_invoice_number}}</td>
                                        <td>{{$invoice->service_invoice_date}}</td>
                                        <td>{{$invoice->supplier->supplier_name_en}}</td>
                                        <td>{{$invoice->service_invoice_price}}</td>
                                        <td>
                                            <a href="{{url('/maintenance')}}/services/{{$invoice->id}}/editServiceInvoice">
                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                            </a>
                                            <a href="{{url('/maintenance')}}/services/addServiceInvoiceItem/{{$invoice->id}}">
                                                <button class="btn btn-info btn-icon-anim btn-square btn-xsm ">
                                                    <i class="fa fa-folder-open-o"></i>
                                                </button>
                                            </a>

                                            <form class="inline-block frm_del_vClassification"
                                                  action="{{url('/maintenance')}}/services/{{$service->id}}/{{$invoice->id}}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        class="btn btn-danger btn-icon-anim btn-square btn-xsm result">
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


@endsection

@section('addScripts')
    <script>
        var today = new Date();
        today.setDate(today.getDate());

        $('div.datetimepicker1 input,div.datetimepickerDate input').datetimepicker({
            format: 'YYYY-MM-DD',
            maxDate: today
        });

    </script>
    @endsection

@section('addCustomScripts')
    <script>
        $(document).ready(function(){
            $('button.result').click(function(){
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
                        clickedButton.closest('form').submit();
                    }else{
                        return false;
                    }
                });
            });
        });
    </script>
@endsection

