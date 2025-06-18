@extends('vms::reports.main')

@section('content')

    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
            <thead>
            <tr>
                <th colspan="11" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;">تقرير مخرجات مستودع المركبات اليوميه</p>
                    <p style="font-size:12px;margin-top:-10px; color: #1b4b72">
                        فى الفترة من : {{ $start_date}} إلى : {{$end_date}}
                    </p>
                </th>
            </tr>
            <tr style="background:#eee;">
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> كود الصنف</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> اسم الصنف</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
            @if($is_totals_report)
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> الكميه الكليه</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">  اجمالى السعر </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
            @else
                    <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">الكميه </p>
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                    </th>
                    <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">اجمالى السعر </p>
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                    </th>
                    <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                        <p style="margin-top:1px;margin-bottom:3px;font-size:11px;font-family:Droidkufi;direction:rtl;">تاريخ الصرف</p>
                        <p style="margin-top:1px;margin-bottom:3px;font-size:12px;"></p>
                    </th>
                    <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                        <p style="margin-top:1px;margin-bottom:3px;font-size:11px;font-family:Droidkufi;direction:rtl;">رقم إذن الصرف</p>
                        <p style="margin-top:1px;margin-bottom:3px;font-size:12px;"></p>
                    </th>
                    <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                        <p style="margin-top:1px;margin-bottom:3px;font-size:11px;font-family:Droidkufi;direction:rtl;">صرف بواسطة</p>
                        <p style="margin-top:1px;margin-bottom:3px;font-size:12px;"></p>
                    </th>
                    <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                        <p style="margin-top:1px;margin-bottom:3px;font-size:11px;font-family:Droidkufi;direction:rtl;">صرف إلى</p>
                        <p style="margin-top:1px;margin-bottom:3px;font-size:12px;"></p>
                    </th>
                    <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                        <p style="margin-top:1px;margin-bottom:3px;font-size:11px;font-family:Droidkufi;direction:rtl;">الملاحظات</p>
                        <p style="margin-top:1px;margin-bottom:3px;font-size:12px;"></p>
                    </th>
                    @endif
                </tr>
            </thead>
            <tbody>
            @forelse($issues as $issue)
                <tr>
                    <td class="tbl_td">{{$loop->iteration}}</td>
                    <td class="tbl_td">{{ $issue->storeItem->item_code }}</td>
                    <td class="tbl_td">{{ $issue->storeItem->item_description_ar }}</td>
                    @if(!$is_totals_report)
                        <td class="tbl_td">{{ $issue->quantity}} </td>
                        <td class="tbl_td">{{ $issue-> total_price}} </td>
                        <td class="tbl_td">{{ $issue->issue_date}} </td>
                        <td class="tbl_td">{{ $issue->issue_number}} </td>
                        <td class="tbl_td">{{ $issue->user->name}} </td>
                        <td class="tbl_td">
                            @if($issue->issued_for)
                                @if($issue->issued_for->plate_number)
                                    {{ $issue->issued_for->plate_number }}
                                @elseif($issue->issued_for->job_order_number)
                                    {{ $issue->issued_for->vehicle->plate_number }}{{--<br />{{ $issue->issued_for->job_order_number }}--}}
                                @endif
                            @else
                                {{__('vms::vehicle.workshop')}}
                            @endif
                        </td>
                        <td class="tbl_td">{{ $issue->issue_notes}} </td>
                    @else
                    {{--@if($is_totals_report)--}}
                        <td class="tbl_td">{{ $issue->tot_quantity }}</td>
                        <td class="tbl_td">{{ $issue->tot_price }}</td>
                    @endif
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
                    
                    <th colspan="2" class="head_table" style="text-align:right;">
                        <p style="color: #9e1847;   font-size: 16px; text-align: center"> إجمالي الكمية ---
                            @php($total = 0)
                            @foreach($issues as $issue)
                                @if(!$is_totals_report)
                                    @php($total += $issue->quantity)
                                @else
                                    @php($total += $issue->tot_quantity)
                                @endif
                            @endforeach
                            {{$total}}
                        </p>
                    </th>
                    <th colspan="2" class="head_table" style="text-align:right;">
                        <p style="color: #9e1847;   font-size: 16px; text-align: center"> اجمالى السعر ---
                            @php($total = 0)
                            @foreach($issues as $issue)
                                @if(!$is_totals_report)
                                    @php($total += $issue->total_price)
                                @else
                                    @php($total += $issue->tot_price)
                                @endif
                            @endforeach
                            {{$total}}
                        </p>
                    </th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection
