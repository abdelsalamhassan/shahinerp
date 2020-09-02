@extends('vms::reports.main')

@section('content')



    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
            <thead>
                <tr>
                    <th colspan="10" class="head_table" style="text-align:center;">
                        <p style="font-size:12px;font-family:Droidkufi;">تقرير خدمات الصيانه الخارجيه  </p>
                        <p style="font-size:12px;margin-top:-10px;"></p>
                    </th>
                </tr>
                <tr>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> وصف الخدمه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> رقم المركبة </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> رقم الفاتوره </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> المورد  </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">  اجمالى سعر الخدمه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> تاريخ الخدمه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
            </tr>
            </thead>
            <tbody>
            @forelse($services as $service)
                <tr>
                    <td class="tbl_td">{{ $loop->iteration }}</td>
                    <td class="tbl_td">{{ $service-> purchaseInvoiceService -> service_description}}</td>
                    <td class="tbl_td">{{ $service->ServiceVehicle }}</td>
                    {{--<td class="tbl_td">
                        @if($service->is_for)
                            @if($service->is_for->plate_number)
                                {{ $service->is_for->plate_number }}
                            @elseif($service->is_for->job_order_number)
                                {{ $service->is_for->vehicle->plate_number }}<br />{{ $service->is_for->job_order_number }}
                            @endif
                        @else
                            {{__('vms::vehicle.workshop')}}
                        @endif
                    </td>--}}
                    <td class="tbl_td">{{ $service->purchaseInvoiceService ->invoice-> invoice_number }}</td>
                    <td class="tbl_td">{{ $service->purchaseInvoiceService ->invoice-> supplier ->supplier_name_ar }} </td>

                    {{--<td class="tbl_td">{{ $service->quantity}} </td>--}}
                    <td class="tbl_td">{{ $service-> total_price}} </td>
                    <td class="tbl_td">{{ $service->purchaseInvoiceService->invoice->invoice_date}} </td>
                    {{--<td class="tbl_td">{{ $service->user->name}} </td>--}}
               {{----}}
                    {{--<td class="tbl_td">{{ $service->storeItem->item_description_ar }}</td>--}}
                    {{--<td class="tbl_td">{{ $service->tot_quantity }}</td>--}}
                    {{--<td class="tbl_td">{{ $service->tot_price }}</td>--}}
                </tr>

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
                        <p style="color: #9e1847;   font-size: 16px; text-align: center"> اجمالى السعر ---
                            @php($total = 0)
                            @foreach($services as $service)
                                {{--@if(!$is_totals_report)--}}
                                    @php($total += $service->total_price)
                                {{--@else--}}
                                    {{--@php($total += $service->tot_price)--}}
                                {{--@endif--}}
                            @endforeach
                            {{$total}}
                        </p>
                    </th>
                </tr>
                </thead>
            </table>
        </div>


    </div>
    {{--

    <form action="{{url('/kitcheninventory')}}/downloadPDF" method="get">
       <button>Generate PDF</button>
    </form>
    --}}


@endsection
