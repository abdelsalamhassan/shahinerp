{{--@extends('maintenance::reports.main')--}}

{{--@section('content')--}}

    {{--<div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">--}}
        {{--<table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">--}}
            {{--<thead>--}}
            {{--<tr>--}}
                {{--<th colspan="@if(!$is_totals_report) {{'12'}} @else {{'12'}} @endif" class="head_table" style="text-align:center;">--}}
                    {{--<p style="font-size:12px;font-family:Droidkufi;">تقرير مخرجات مستودع الصيانه اليوميه</p>--}}
                    {{--<p style="font-size:12px;margin-top:-10px;">Daily maintenance output report</p>--}}
                {{--</th>--}}
            {{--</tr>--}}
            {{--<tr style="background:#eee;">--}}
                {{--<th class="second_head_table" style="text-align:center;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>--}}
                {{--</th>--}}
                {{--@if(!$is_totals_report)--}}
                    {{--<th class="second_head_table" style="text-align:center;">--}}
                        {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> رقم امر الاخراج</p>--}}
                        {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                    {{--</th>--}}
                {{--@endif--}}

                {{--<th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> اخراج بموجب </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}

                {{--<th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">اجمالى السعر  </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
                {{--<th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">  اسم الصنف </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
                {{--<th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">  الكميه </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
                {{--<th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">   </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
                {{--<th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">   </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
                {{--<th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">الكميه الفرعيه </p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
                {{--@if(!$is_totals_report)--}}
                    {{--<th class="second_head_table" style="text-align:center;">--}}
                        {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> رقم الفاتوره</p>--}}
                        {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                    {{--</th>--}}
                {{--@endif--}}

                {{--@if(!$is_totals_report)--}}
                    {{--<th class="second_head_table" style="text-align:center;">--}}
                        {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> تاريخ الخروج </p>--}}
                        {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>--}}
                    {{--</th>--}}
                {{--@endif--}}

            {{--</tr>--}}
            {{--</thead>--}}
            {{--<tbody>--}}
            {{--@forelse($issues as $issue)--}}
                {{--<tr>--}}
                    {{--<td class="tbl_td">{{$loop->iteration}}</td>--}}
                        {{--<td class="tbl_td">{{$issue->number}}</td>--}}
                        {{--<td class="tbl_td">{{$issue->type}}</td>--}}

                    {{--<td class="tbl_td">{{ $issue->total_price }}</td>--}}
                    {{--@forelse($issue->item as $item)--}}
                        {{--<td class="tbl_td">{{$item->item->item_name_ar}}</td>--}}
                        {{--<td class="tbl_td">{{$item->item->secondary_quantity}} </td>--}}
                        {{--@empty--}}
                    {{--@endforelse--}}


                    {{--<td class="tbl_td">{{$issue->entry->entry_code}}</td>--}}
                    {{--<td class="tbl_td">{{$issue->item->itemSecondaryUnit->item_unit_ar}}</td>--}}
                    {{--@if(!$is_totals_report)--}}
                        {{--<td class="tbl_td">{{$issue->total_secondary_quantity}}</td>--}}
                        {{--<td class="tbl_td">{{$issue->total_price}}</td>--}}
                        {{--<td class="tbl_td">{{$issue->created_at}}</td>--}}
                    {{--@else--}}
                        {{--<td class="tbl_td">{{$issue->tot_quantity}}</td>--}}
                        {{--<td class="tbl_td">{{$issue->tot_price}}</td>--}}
                    {{--@endif--}}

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
                        {{--<p style="color: #9e1847;   font-size: 16px; text-align: center" > اجمالى السعر -----}}
                            {{--@php($total = 0)--}}
                            {{--@foreach($issues as $issue)--}}
                                {{--@if(!$is_totals_report)--}}
                                    {{--@php($total += $issue->total_price)--}}
                                {{--@else--}}
                                    {{--@php($total += $issue->tot_price)--}}
                                {{--@endif--}}
                            {{--@endforeach--}}
                            {{--{{$total}}--}}
                        {{--</p>--}}
                    {{--</th>--}}
                {{--</tr>--}}
                {{--</thead>--}}
            {{--</table>--}}
        {{--</div>--}}

    {{--</div>--}}

{{--@endsection--}}






{{--*************************************************************************************************************************--}}

@extends('maintenance::reports.main')

@section('content')
    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
            <thead>
            <tr>
                <th colspan="@if(!$is_totals_report) {{'10'}} @else {{'12'}} @endif" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;">تقرير مخرجات مستودع الصيانه اليوميه</p>
                    <p style="font-size:12px;margin-top:-10px;">Daily maintenance output report</p>
                </th>
            </tr>
            </thead>
        </table>
    </div>
    <br>

    @forelse($issues as $issue)
    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
        <table style="width:100%;font-family:tahoma;font-size:16px; background-color: #00b4ae" cellpadding="0" cellspacing="0" border="0">
            <thead>
            <tr style="background:#eee;">
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">   </p>

                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">  </p>
                </th>

            </tr>
            </thead>
            <tbody>

                <tr>
                    <td class="tbl_td">{{$issue->total_price}}  اجمالى سعر  </td>
                    <td class="tbl_td">{{$issue->type}}  اخراج بموجب </td>
                    <td class="tbl_td">{{$issue->number}}  رقم اخراج </td>



                    <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
                        <thead>
                        <tr style="background:#eee;">
                            <th class="second_head_table" style="text-align:center;">
                                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                            </th>
                            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">  اسم الصنف </p>
                            </th>
                            <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                                <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">  الكميه </p>
                            </th>

                        </tr>
                        </thead>
                        <tbody>
                        @forelse($issue->issues as $item)
                            <tr>
                                <td class="tbl_td">{{$loop->iteration}}</td>
                                <td class="tbl_td">{{$item->item->item_name_ar}}</td>
                                <td class="tbl_td">{{$issue->secondary_quantity}}  {{$item->item->itemSecondaryUnit->unit_name_en}}</td>
                            </tr>

                        @empty
                        @endforelse
                        </tbody>
                    </table>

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
                        <p style="color: #9e1847;   font-size: 16px; text-align: center" > اجمالى السعر ---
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
