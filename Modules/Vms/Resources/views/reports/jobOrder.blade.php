@extends('vms::reports.main')

@section('content')



    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
            <thead>
            <tr>
                <th colspan="10" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;">تقرير اوامر العمل</p>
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
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">عدد الكيلوميترات  </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> المركبه تابعه الى  </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> اسم السائق </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> التكلفه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">رقم أمر العمل </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">حالة أمر العمل </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">تاريخ أمر العمل</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
            </tr>
            </thead>
            <tbody>
            @forelse($orders as $order)
                <tr>
                    <td class="tbl_td">{{$loop->iteration}}</td>
                    <td class="tbl_td">{{$order->vehicle->vehicle_plate_char_ar}}   {{ $order->vehicle->vehicle_plate_no_ar}}</td>
                    <td class="tbl_td">{{$order->km_reading}}</td>
                    <td class="tbl_td">{{$order->vehicle->serviceLocation->vehicle_service_location_ar}}</td>
                    <td class="tbl_td">{{$order->driver->employee_name_ar}}</td>
                    <td class="tbl_td">{{$order->total_amount}}</td>
                    <td class="tbl_td">{{$order->job_order_number}}</td>
                    <td class="tbl_td">
                        @if($order->is_closed)
                            <span style="font-weight: bold;color: red;">{{__('vms::vehicle.vjob_closed')}}</span>
                        @else
                            <span style="font-weight: bold;color: limegreen;">{{__('vms::vehicle.vjob_open')}}</span>
                        @endif
                    </td>
                    <td class="tbl_td">{{$order->job_order_date}}</td>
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
                        <p style="color: #9e1847;   font-size: 16px; text-align: center"> اجمالى التكلفه فى الفتره المحدده ---
                            @php($total = 0)
                            @foreach($orders as $order)
                                    @php($total += $order->total_amount)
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
