@extends('layouts.main')

@section('addStyles')
    <style>
        button#createOrder span i {
            color: #ffffff;
        }

        button#createOrder:hover > span i {
            color: #d2252b;
        }
    </style>
@endsection

@section('pageContent')

    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">{{__('maintenance::maintenance.order_paper_serial')}} </h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive">
                                <table id="datable_1"
                                       class="table table-condensed responsive table-hover table-bordered display txt-center">
                                    <thead class="bg-primary txt-light">
                                    <tr>
                                        <th>#</th>
                                        <th>{{__('maintenance::maintenance.order_paper_serial')}} </th>
                                        <th>{{__('maintenance::maintenance.total_price')}} </th>
                                        <th>{{__('maintenance::maintenance.option')}} </th>

                                    </tr>
                                    </thead>

                                    <tbody>
                                    @forelse($order_serial as $serial=>$value)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$serial}}</td>
                                            <td>{{$value->sum('total_price')}}</td>
                                            <td>
                                                <a href="{{url('/maintenance')}}/orderPaperSerialItems/{{$serial}}">
                                                    <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                        <i class="fa fa-info"></i>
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
        </div>
    </div>
    <!-- /DataTable Row -->
@endsection

