<div  class="pills-struct">
    <ul role="tablist" class="nav nav-pills nav-pills-rounded" id="store_quantities_tab_menu">
        <li class="active" role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="free_quantities_tab_lnk" href="#free_quantities_table_tab">{{__('vms::vehicle.StoreQuantities')}}</a></li>
        <li role="presentation"><a  data-toggle="tab" id="reserved_quantities_table_lnk" role="tab" href="#reserved_quantities_table_tab" aria-expanded="false">{{__('vms::vehicle.VehicleItems')}}</a></li>
    </ul>
    <div class="tab-content" id="store_quantities_tab">
        <div id="free_quantities_table_tab" class="tab-pane fade active in" role="tabpanel">
            <div class="table-wrap">
                <div class="table-responsive">
                    <table class="table table-condensed table-hover table-bordered display txt-center datatables" >
                        <thead class="bg-primary txt-light">
                        <tr>
                            <th>#</th>
                            <th>{{__('vms::vehicle.item_code')}}</th>
                            <th>{{__('vms::vehicle.item_type')}}</th>
                            <th>{{__('vms::vehicle.part_number')}}</th>
                            <th>{{__('vms::vehicle.trade_mark')}}</th>
                            {{--<th>{{__('vms::vehicle.item_name')}}</th>--}}
                            <th>{{__('vms::vehicle.unit')}}</th>
                            <th>{{__('vms::vehicle.quantity')}}</th>
                            <th>{{__('vms::vehicle.options')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($itemsFreeQuantities as $freeQuantity)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{ $freeQuantity->item_code }}</td>
                                <td>{{ $freeQuantity->itemType->item_type_name }}</td>
                                <td>{{ $freeQuantity->item_specifications }}</td>
                                <td>@if($freeQuantity->itemTrademark){{ $freeQuantity->itemTrademark->trademark_name }}@endif</td>
                                {{--<td>{{ $freeQuantity->item_description }}</td>--}}
                                <td>{{ $freeQuantity->itemUnit->item_unit_name }}</td>
                                <td>{{ doubleval($freeQuantity->itemFreeQuantity())}}</td>
                                <td>
                                    {{--<a href="{{url('/vms')}}/StoreItemQuantities/{{$freeQuantity->id}}/newEntry" target="_blank" title="{{__('vms::vehicle.add_quantity')}}">
										<button class="btn btn-success btn-icon-anim btn-square btn-xsm">
											<i class="fa fa-plus"></i>
										</button>
									</a>--}}
                                    {{--@if($issued_for_type == 'JobOrder')--}}
                                        @if( $freeQuantity->itemFreeQuantity() )
                                            <form onsubmit="return false" class="inline-block">
                                                <input type="hidden" class="hid_store_item_id" value="{{ $freeQuantity->id }}">
                                                <input type="hidden" class="hid_free_qty" value="{{ intval($freeQuantity->itemFreeQuantity())}}">
                                                <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_issue_free_qty">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </form>
                                        @endif
                                    {{--@endif--}}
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
                            <th>{{__('vms::vehicle.item_code')}}</th>
                            <th>{{__('vms::vehicle.item_type')}}</th>
                            <th>{{__('vms::vehicle.part_number')}}</th>
                            <th>{{__('vms::vehicle.trade_mark')}}</th>
                            {{--<th>{{__('vms::vehicle.item_name')}}</th>--}}
                            <th>{{__('vms::vehicle.unit')}}</th>
                            <th>{{__('vms::vehicle.quantity')}}</th>
                            <th>{{__('vms::vehicle.itemFor')}}</th>
                            <th>{{__('vms::vehicle.options')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($itemsReservations as $reservation)
                            @foreach($reservation->itemReservedQuantities as $reservedQuantity)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{ $reservation->item_code }}</td>
                                    <td>{{ $reservation->itemType->item_type_name }}</td>
                                    <td>{{ $reservation->item_specifications }}</td>
                                    <td>@if($reservation->itemTrademark){{ $reservation->itemTrademark->trademark_name }}@endif</td>
                                    {{--<td>{{ $reservation->item_description }}</td>--}}
                                    <td>{{ $reservation->itemUnit->item_unit_name }}</td>
                                    <td>{{ floatval($reservedQuantity->available_quantity) }}</td>
                                    <td>
                                        {{ $reservedQuantity->vehicle->plate_number }}</td>
                                    <td>
                                        {{--@if($issued_for_type == 'JobOrder')--}}
                                            @if( $reservedQuantity->available_quantity )
                                                <form onsubmit="return false" class="inline-block">
                                                    <input type="hidden" class="hid_item_id" value="{{ $reservation->id }}">
                                                    <input type="hidden" class="hid_vehicle_id" value="{{ $reservedQuantity->vehicle->id }}">
                                                    <input type="hidden" class="hid_qty_id" value="{{ $reservedQuantity->id }}">
                                                    <input type="hidden" class="hid_qty" value="{{ $reservedQuantity->available_quantity}}">
                                                    <button class="btn btn-danger btn-icon-anim btn-square btn-xsm btn_issue_reserved_qty">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        {{--@endif--}}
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
