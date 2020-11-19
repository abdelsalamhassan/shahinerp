@extends('layouts.main')

@section('pageContent')
    <div class="row">

        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.Issues_Order_Serial_Items')}}</h6>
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
                                        <th>{{__('vms::vehicle.store_item_name')}}</th>
                                        <th>{{__('maintenance::maintenance.alpha_code')}}</th>
                                        <th>{{__('maintenance::maintenance.QuantityPrimaryUnit')}}</th>
                                        <th> {{__('maintenance::maintenance.QuantitySecondaryUnit')}}</th>
                                        <th>{{__('maintenance::maintenance.total_price')}}</th>

                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($order_serial as $item)
                                        <tr>
                                            <td class="tbl_td">{{$loop->iteration}}</td>
                                            <td class="tbl_td">{{ $item->item->item_name_en }}</td>
                                            <td class="tbl_td">{{ $item->item->alpha_code}} </td>
                                            <td class="tbl_td">{{ $item->primary_quantity }}</td>
                                            <td class="tbl_td">{{ $item->secondary_quantity }}</td>
                                            <td class="tbl_td">{{ $item->total_price }}</td>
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
        <hr class="light-grey-hr" />
        <h6>{{__('maintenance::maintenance.totalIssuesPrice')}}  <strong style="color:orange">{{$order_serial->sum('total_price')}} {{__('vms::vehicle.sar')}}</strong></h6>
        <hr class="light-grey-hr" />
    </div>
@endsection







