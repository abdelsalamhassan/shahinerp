@extends('layouts.main')
@section('pageContent')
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
                                        {{--<form class="inline-block frm_del_vClassification" method="post" action="{{url('/maintenance')}}/services/{{$invoice->id}}">--}}
                                        {{--@csrf--}}
                                        {{--@method('DELETE')--}}
                                        {{--<button type="button" class="btn btn-danger btn-icon-anim btn-square btn-xsm result">--}}
                                        {{--<i class="fa fa-trash"></i>--}}
                                        {{--</button>--}}
                                        {{--</form>--}}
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