{{--@extends('vms::reports.main')--}}

{{--@section('content')--}}



    {{--<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">--}}
        {{--<table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">--}}
            {{--<thead>--}}
            {{--<tr>--}}
                {{--<th colspan="10" class="head_table" style="text-align:center;">--}}
                    {{--<p style="font-size:12px;font-family:Droidkufi;">تقرير مصروفات المركبات </p>--}}
                    {{--<p style="font-size:12px;margin-top:-10px;"></p>--}}
                {{--</th>--}}
            {{--</tr>--}}
            {{--<tr>--}}
                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>--}}
                {{--</th>--}}
                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> رقم السياره </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}

                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> المركبه تابعه--}}
                        {{--الى </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> رقم امر--}}
                        {{--العمل </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> حالة امر العمل </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> تاريخ امر العمل </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">تكلفة امر--}}
                        {{--العمل </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> Job work</p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}

                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> Job work</p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}

                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">تاريخ </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
            {{--</tr>--}}
            {{--</thead>--}}
            {{--<tbody>--}}
            {{--@forelse($vehicles as $vehicle)--}}
                {{--<tr>--}}
                    {{--<td class="tbl_td">{{$loop->iteration}}</td>--}}
                    {{--<td class="tbl_td">{{$vehicle->vehicle_plate_char_ar}}  {{$vehicle->vehicle_plate_no_ar}}</td>--}}
                    {{--<td class="tbl_td">{{$vehicle->serviceLocation->vehicle_service_location_ar}}</td>--}}

                    {{--@foreach($vehicle->jobOrder as $vehicle2)--}}
                        {{--<td class="tbl_td">{{$vehicle2->job_order_number}} </td>--}}
                        {{--<td class="tbl_td">@if($vehicle2->is_closed == 1){{'Closed'}} @else {{' Still Open'}} @endif</td>--}}
                        {{--<td class="tbl_td">{{$vehicle2->job_order_date}}</td>--}}
                        {{--<td class="tbl_td">{{$vehicle2->total_amount}}</td>--}}
                        {{--@foreach($vehicle2->works as $vehicle3)--}}
                            {{--<td class="tbl_td">{{$vehicle3->work_hours}} : {{$vehicle3->work_minutes}}</td>--}}
                            {{--<td class="tbl_td">{{$vehicle3->total_work_cost}}</td>--}}
                        {{--@endforeach--}}
                    {{--@endforeach--}}


                        {{--@foreach($vehicle2->issues as $vehicle0)--}}
                            {{--{{dd($vehicle0)}}--}}
                            {{--<td class="tbl_td">{{$vehicle0->issued_for_type}}</td>--}}
                            {{--<td class="tbl_td">{{$vehicle0->total_price}}</td>--}}
                        {{--@endforeach--}}
                {{--</tr>--}}
            {{--@empty--}}
            {{--@endforelse--}}
            {{--</tbody>--}}

        {{--</table>--}}
        {{--<br><br>--}}
        {{--<div style="width:1024px;margin:auto;margin-top:-4px; border: 1px solid darkred;">--}}
            {{--<table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="2">--}}
                {{--<thead>--}}
                {{--<tr>--}}
                    {{--<th colspan="4" class="head_table" style="text-align:right;">--}}
                        {{--<p style="color: #9e1847;   font-size: 16px; text-align: center"> اجمالى التكلفه فى الفتره المحدده -----}}
                            {{--@php($total = 0)--}}
                            {{--@foreach($vehicles as $vehicle)--}}
                            {{--@php($total += $order->total_amount)--}}
                            {{--@endforeach--}}
                            {{--{{$total}}--}}
                        {{--</p>--}}
                    {{--</th>--}}
                {{--</tr>--}}
                {{--</thead>--}}
            {{--</table>--}}
        {{--</div>--}}


    {{--</div>--}}
    {{----}}

    {{--<form action="{{url('/kitcheninventory')}}/downloadPDF" method="get">--}}
       {{--<button>Generate PDF</button>--}}
    {{--</form>--}}
    {{----}}


{{--@endsection--}}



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
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> المركبه تابعه
                        الى </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> رقم امر
                        العمل </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> حالة امر العمل </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> تاريخ امر العمل </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">تكلفة امر
                        العمل </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> Job work</p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}

                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> Job work</p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}

                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">تاريخ </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
            </tr>
            </thead>
            <tbody>
            @forelse($vehicles as $vehicle)
                <tr>
                    <td class="tbl_td">{{$loop->iteration}}</td>
                    <td class="tbl_td">{{$vehicle->vehicle_plate_char_ar}}  {{$vehicle->vehicle_plate_no_ar}}</td>
                    <td class="tbl_td">{{$vehicle->serviceLocation->vehicle_service_location_ar}}</td>

                    @foreach($vehicle->jobOrder as $vehicle2)
                        <td class="tbl_td">{{$vehicle2->job_order_number}} </td>
                        <td class="tbl_td">@if($vehicle2->is_closed == 1){{'Closed'}} @elseif($vehicle2->is_closed == 0) {{' Still Open'}} @else {{ ' ' }} @endif</td>
                        <td class="tbl_td">{{$vehicle2->job_order_date}}</td>
                        <td class="tbl_td">{{$vehicle2->total_amount}}</td>
                    @endforeach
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
                            {{--@php($total = 0)--}}
                            {{--@foreach($vehicles as $vehicle)--}}
                            {{--@php($total += $order->total_amount)--}}
                            {{--@endforeach--}}
                            {{--{{$total}}--}}
                        </p>
                    </th>
                </tr>
                </thead>
            </table>
        </div>


    </div>
@endsection
