@extends('layouts.main')

@section('pageContent')

    <!-- DataTable Row -->
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default border-panel card-view">
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div  class="pills-struct">
                            <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="store_quantities_tab_menu">
                                <li class="active" role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="free_quantities_tab_lnk" href="#free_quantities_table_tab">مواد مستودع الورشة</a></li>
                                <li role="presentation"><a  data-toggle="tab" id="reserved_quantities_table_lnk" role="tab" href="#reserved_quantities_table_tab" aria-expanded="false">المواد المخصصة للمركبات</a></li>

                            </ul>
                            <div class="tab-content" id="store_quantities_tab">
                                <div id="free_quantities_table_tab" class="tab-pane fade active in" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table class="table table-condensed table-hover table-bordered display txt-center datatables" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>إسم الصنف</th>
                                                    <th>الكمية</th>
                                                    <th>الخيارات</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                @forelse($itemsFreeQuantities as $freeQuantity)
                                                    <tr>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>
                                                            {{ $freeQuantity->itemType->item_type_ar }} -
                                                            {{ $freeQuantity->itemTrademark->item_trademark_ar }} -
                                                            {{ $freeQuantity->item_specifications }}
                                                        </td>
                                                        <td>{{ intval($freeQuantity->itemFreeQuantity())}}</td>
                                                        <td>
                                                            <a href="/vms/StoreItemQuantities/{{$freeQuantity->id}}/newEntry" target="_blank" title="إدخال كمية للمستودع">
                                                                <button class="btn btn-success btn-icon-anim btn-square btn-xsm">
                                                                    <i class="fa fa-plus"></i>
                                                                </button>
                                                            </a>
                                                            @if( $freeQuantity->itemFreeQuantity() )
                                                                <a href="/vms/StoreItemQuantities/{{$freeQuantity->id}}/newIssue" target="_blank" title="صرف كمية من المستودع">
                                                                    <button class="btn btn-danger btn-icon-anim btn-square btn-xsm">
                                                                        <i class="fa fa-minus"></i>
                                                                    </button>
                                                                </a>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="reserved_quantities_table_tab" class="tab-pane fade" role="tabpanel">
                                    <div class="table-wrap">
                                        <div class="table-responsive">
                                            <table class="table table-condensed table-hover table-bordered display txt-center datatables" >
                                                <thead class="bg-primary txt-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>إسم الصنف</th>
                                                    <th>الكمية</th>
                                                    <th>مخصصة إلى</th>
                                                    <th>الخيارات</th>
                                                </tr>
                                                </thead>

                                                <tbody>
                                                @forelse($itemsReservations as $reservation)
                                                    @foreach($reservation->itemReservedQuantities as $reservedQuantity)
                                                    <tr>
                                                        <td>{{$loop->iteration}}</td>
                                                        <td>
                                                            {{ $reservation->itemType->item_type_ar }} -
                                                            {{ $reservation->itemTrademark->item_trademark_ar }} -
                                                            {{ $reservation->item_specifications }}
                                                        </td>
                                                        <td>{{ $reservedQuantity->available_quantity }}</td>
                                                        <td>
                                                            {{ $reservedQuantity->vehicle->vehicle_plate_no_ar.' '.$reservedQuantity->vehicle->vehicle_plate_char_ar }}</td>
                                                        <td>
                                                            @if( $reservedQuantity->available_quantity )
                                                                <a href="/vms/StoreItemQuantities/{{$reservedQuantity->id}}/newReservedIssue" target="_blank" title="صرف كمية من المستودع">
                                                                    <button class="btn btn-danger btn-icon-anim btn-square btn-xsm">
                                                                        <i class="fa fa-minus"></i>
                                                                    </button>
                                                                </a>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @endforeach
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
            </div>
        </div>
    </div>
    <!-- /DataTable Row -->

@endsection

@section('addCustomScripts')
@endsection
