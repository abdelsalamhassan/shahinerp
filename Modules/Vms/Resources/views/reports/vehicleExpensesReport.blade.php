
@extends('vms::reports.main')

@section('content')
    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
            <thead>
            <tr>
                <th colspan="10" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;">تقرير مصروفات المركبات </p>
                    <p style="font-size:12px;margin-top:-10px;"></p>
                </th>
            </tr>
            <tr>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> رقم السياره </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> نوع العملية </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">وصف العملية</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> تاريخ العملية </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الكميه  </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> تكلفة العملية </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
            </tr>
            </thead>
            <tbody>

            @php
            $counter = 0;
            $total   = 0;
            @endphp
            @forelse($vehicles as $vehicle)
                @forelse($vehicle->issues as $issue)
                    @php
                        $total+=$issue-> total_price;
                    @endphp
                    <tr>
                        <td class="tbl_td">{{++$counter}}</td>
                        <td class="tbl_td">{{$vehicle->vehicle_plate_char_ar}}  {{$vehicle->vehicle_plate_no_ar}}</td>
                        <td class="tbl_td">صرف من المستودع</td>
                        <td class="tbl_td">{{ $issue->storeItem->item_description_ar }}</td>
                        <td class="tbl_td">{{ $issue->issue_date}} </td>
                        <td class="tbl_td">{{ $issue->quantity}} {{ $issue->storeItem->itemUnit->item_unit_ar }} </td>
                        <td class="tbl_td">{{ $issue-> total_price}} </td>
                    </tr>
                @empty
                @endforelse

                @forelse($vehicle->jobOrder as $job)
                    @forelse($job->issues as $issue)
                    @php
                    $total+=$issue-> total_price;
                    @endphp
                    <tr>
                        <td class="tbl_td">{{++$counter}}</td>
                        <td class="tbl_td">{{$vehicle->vehicle_plate_char_ar}}  {{$vehicle->vehicle_plate_no_ar}}</td>
                        <td class="tbl_td">صرف من المستودع</td>
                        <td class="tbl_td">{{ $issue->storeItem->item_description_ar }}</td>
                        <td class="tbl_td">{{ $issue->issue_date }} </td>
                        <td class="tbl_td">{{ $issue->quantity}} {{ $issue->storeItem->itemUnit->item_unit_ar }} </td>
                        <td class="tbl_td">{{ $issue-> total_price}} </td>
                    </tr>
                    @empty
                    @endforelse
                @empty
                @endforelse

                @forelse($vehicle->externalMaintenanceServices as $service)
                    @php
                        $total+=$service-> total_price;
                    @endphp
                    <tr>
                        <td class="tbl_td">{{++$counter}}</td>
                        <td class="tbl_td">{{$vehicle->vehicle_plate_char_ar}}  {{$vehicle->vehicle_plate_no_ar}}</td>
                        <td class="tbl_td">صيانة خارجية</td>
                        <td class="tbl_td">{{ $service->purchaseInvoiceService->service_description }}</td>
                        <td class="tbl_td">{{ $service->purchaseInvoiceService->invoice->invoice_date}} </td>
                        <td class="tbl_td">{{ $service->quantity}}  {{--{{ $service->purchaseInvoiceService->unit->item_unit_ar }}--}}</td>
                        <td class="tbl_td">{{ $service-> total_price}} </td>
                    </tr>
                @empty
                @endforelse

                @forelse($vehicle->jobOrder as $job)
                    @forelse($job->externalMaintenanceServices as $service)
                    @php
                    $total+=$service-> total_price;
                    @endphp
                    <tr>
                        <td class="tbl_td">{{++$counter}}</td>
                        <td class="tbl_td">{{$vehicle->vehicle_plate_char_ar}}  {{$vehicle->vehicle_plate_no_ar}}</td>
                        <td class="tbl_td">صيانة خارجية</td>
                        <td class="tbl_td">{{ $service->purchaseInvoiceService->service_description }}</td>
                        <td class="tbl_td">{{ $service->purchaseInvoiceService->invoice->invoice_date}} </td>
                        <td class="tbl_td">{{ $service->quantity}}  {{--{{ $service->purchaseInvoiceService->unit->item_unit_ar }}--}}</td>
                        <td class="tbl_td">{{ $service-> total_price}} </td>
                    </tr>
                    @empty
                    @endforelse
                @empty
                @endforelse

                @forelse($vehicle->jobOrder as $job)
                    @forelse($job->works as $work)
                    @php
                    $total+=$work-> total_work_cost;
                    @endphp
                    <tr>
                        <td class="tbl_td">{{++$counter}}</td>
                        <td class="tbl_td">{{$vehicle->vehicle_plate_char_ar}}  {{$vehicle->vehicle_plate_no_ar}}</td>
                        <td class="tbl_td">عمل بشرى</td>
                        <td class="tbl_td">{{ $work->work_description }}</td>
                        <td class="tbl_td">{{ $work->created_at}} </td>
                        <td class="tbl_td">{{ $work-> total_work_cost}} </td>
                    </tr>
                    @empty
                    @endforelse
                @empty
                @endforelse
            @empty
            @endforelse
            </tbody>

        </table>
        <br><br>
        <div style="width:1024px;margin:auto;margin-top:-4px; border: 1px solid darkred;">
            <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="2">
                <thead>
                <tr>
                    <th colspan="4" class="head_table" style="text-align:right;">
                        <p style="color: #9e1847;   font-size: 16px; text-align: center"> اجمالى التكلفه فى الفتره المحدده ---
                            {{--@php($total = 0)--}}
                            {{--@foreach($vehicles as $vehicle)--}}
                            {{--@php($total += $order->total_amount)--}}
                            {{--@endforeach--}}
                            {{ $total }}
                        </p>
                    </th>
                </tr>
                </thead>
            </table>
        </div>


    </div>
@endsection
