@extends('maintenance::reports.main')

@section('content')



    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
            <thead>
            <tr>
                <th colspan="@if(!$is_totals_report) {{'11'}} @else {{'7'}} @endif" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;">تقرير مدخلات مستودع الصيانه اليوميه</p>
                    <p style="font-size:12px;margin-top:-10px;">Daily maintenance input report</p>
                </th>
            </tr>
            <tr style="background:#eee;">
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>

                @if(!$is_totals_report)
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">code</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">entry code</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                    @endif
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> اسم الصنف</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">الكميه الاساسيه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">الكميه الفرعيه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> كود ألفا </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>

                @if(!$is_totals_report)
                    <th class="second_head_table" style="text-align:center;">
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;"> رقم الفاتوره</p>
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                    </th>
                @endif
                {{--<th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">added by</p>--}}
                    {{--<p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>--}}
                {{--</th>--}}
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">اجمالى السعر</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>


                @if(!$is_totals_report)
                    <th class="second_head_table" style="text-align:center;">
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> </p>
                        <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Added By</p>
                    </th>

                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">تاريخ الادخال </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                @endif
            </tr>
            </thead>
            <tbody>
            @forelse($entries as $entry)
                <tr>
                    <td class="tbl_td">{{$loop->iteration}}</td>
                    @if(!$is_totals_report)
                        <td class="tbl_td">{{ $entry->code}}</td>
                        <td class="tbl_td">{{ $entry->entry_code}}</td>

                        <td class="tbl_td">{{ $entry->item->item_name_ar}} <br /> {{ $entry->item->item_name_en}}</td>
                        <td class="tbl_td">{{$entry->primary_unit_quantity}} <br> {{ $entry->item->itemPrimaryUnit->unit_name_en}}</td>
                        <td class="tbl_td">{{$entry->secondary_unit_quantity}} <br> {{ $entry->item->itemSecondaryUnit->unit_name_en}}</td>
                        <td class="tbl_td">{{$entry->item->alpha_code}}</td>

                    @else
                        <td class="tbl_td">{{ $entry->item->item_name_ar}} <br/> {{ $entry->item->item_name_en}}</td>
                        <td class="tbl_td">{{$entry->tot_primary_quantity}}<br> {{ $entry->item->itemPrimaryUnit->unit_name_en}}</td>
                        <td class="tbl_td">{{$entry->tot_quantity}}<br> {{ $entry->item->itemSecondaryUnit->unit_name_en}}</td>

                    @endif
                    @if(!$is_totals_report)
                    <td class="tbl_td">{{ $entry->MaintenanceInvoice->invoice_number }}</td>
                    @endif

                    @if(!$is_totals_report)
                        <td class="tbl_td">{{ $entry->total_price }}</td>

                        <td class="tbl_td">{{ $entry->user->name }}</td>
                    @else
                        <td class="tbl_td">{{$entry->item->alpha_code}}</td>

                        <td class="tbl_td">{{ $entry->tot_price }}</td>
                    @endif
                    @if(!$is_totals_report)
                        <td class="tbl_td">{{$entry->created_at }}</td>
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
                    <th colspan="4" class="head_table" style="text-align:right;">
                        <p style="color: #9e1847;   font-size: 16px; text-align: center" > اجمالى السعر ---
                            @php
                                $total = 0;
                            @endphp
                            @foreach($entries as $entry)
                                @if(!$is_totals_report)
                                    @php
                                    $total += $entry->price_with_taxes;
                                    @endphp
                                @else
                                    @php
                                    $total += $entry->tot_price;
                                    @endphp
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
