@extends('vms::reports.main')

@section('content')



    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
        <table style="width:100%;font-family:tahoma;font-size:12px;" cellpadding="0" cellspacing="0" border="0">
            <thead>
            <tr>
                <th colspan="10" class="head_table" style="text-align:center;">
                    <p style="font-size:12px;font-family:Droidkufi;">تقرير مدخلات مستودع المركبات اليوميه</p>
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
                {{--@if(!$is_totals_report)--}}
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> رقم الفاتورة</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                {{--@endif--}}
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        تاريخ الفاتوره </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                    الكميه </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                    المورد  </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        اجمالى السعر </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                {{--@if(!$is_totals_report)--}}
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:1px;margin-bottom:3px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        تاريخ الانشاء</p>
                    <p style="margin-top:1px;margin-bottom:3px;font-size:12px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:1px;margin-bottom:3px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        اضيف بواسطة</p>
                    <p style="margin-top:1px;margin-bottom:3px;font-size:12px;"></p>
                </th>
                @endif
            </tr>
            </thead>
            <tbody>
            @forelse($entries as $entry)
                <tr>
                    <td class="tbl_td">{{$loop->iteration}}</td>
                    <td class="tbl_td">{{ $entry->storeItem->item_code }}</td>
                    <td class="tbl_td">{{ $entry->storeItem->item_description_ar }}</td>
                    @if(!$is_totals_report)
                        <td class="tbl_td">@if($entry->purchaseInvoice){{ $entry->purchaseInvoice->invoice_number }}@endif</td>
                        <td class="tbl_td">@if($entry->purchaseInvoice){{ $entry->purchaseInvoice->invoice_date }}@endif</td>

                        <td class="tbl_td">{{ $entry->quantity}} </td>
                         <td class="tbl_td">{{ $entry->purchaseInvoice->supplier->supplier_name_ar}} </td>
                        <td class="tbl_td">{{ $entry-> total_price}} </td>
                        <td class="tbl_td">{{ $entry->created_at}} </td>
                        <td class="tbl_td">{{ $entry->user->name}} </td>
                    @endif
                    @if($is_totals_report)
                        <td class="tbl_td">{{ $entry->tot_quantity }}</td>
                        <td class="tbl_td">{{ $entry->tot_price }}</td>
                    @endif




                    {{--@endif--}}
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
                        <p style="color: #9e1847;   font-size: 16px; text-align: center"> اجمالى الكمية ---
                            @php($total = 0)
                            @foreach($entries as $entry)
                                @if(!$is_totals_report)
                                    @php($total += $entry->quantity)
                                @else
                                    @php($total += $entry->tot_quantity)
                                @endif
                            @endforeach
                            {{$total}}
                        </p>
                    </th>
                    <th colspan="2" class="head_table" style="text-align:right;">
                        <p style="color: #9e1847;   font-size: 16px; text-align: center"> اجمالى السعر ---
                            @php($total = 0)
                            @foreach($entries as $entry)
                                @if(!$is_totals_report)
                                    @php($total += $entry->total_price)
                                @else
                                    @php($total += $entry->tot_price)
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
    {{--

    <form action="{{url('/kitcheninventory')}}/downloadPDF" method="get">
       <button>Generate PDF</button>
    </form>
    --}}


@endsection
