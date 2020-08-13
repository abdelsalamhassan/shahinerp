@extends('kitcheninventory::reports.main')

@section('content')

    <style>

    .foot{
    background:#eee;font-size: 17 !important;
    font-family: 'Open Sans', 'Helvetica Neue', Helvetica, Arial, sans-serif!important;
    font-weight: bolder!important;
    color: red!important;
    }
    </style>

    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
        <table style="width:100%;font-family:tahoma;font-size:13px;" cellpadding="0" cellspacing="0" border="0">
            <thead>
            <tr>
                <th colspan="9" class="head_table" style="text-align:center;">
                    <p style="font-size:15px;font-family:Droidkufi;"> Item Report تقرير الأصناف</p>
                    <p style="font-size:12px;margin-top:-10px;">
                         {{$date." :"}}  تـاريـخ الاسـتــعلام عـن حـركــات الاصنـاف حـتـى تاريـخ  </p>
                    {{--<p style="font-size:12px;margin-top:-10px; color: #1b4b72">--}}
                        {{--{{$start_date}}/ تاريخ بداية التقرير/{{$end_date}}---   تاريخ نهاية التقرير--}}
                    {{--</p>--}}
                </th>
            </tr>
            <tr style="background:#eee;">
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> إسم الصنف
                        الاساسيه</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">
                        الوحدة الفرعية للصنف</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        اجمالي وزن الادخالات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        سعر الادخالات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        اجمالي وزن الاخراجات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                         سعر الاخراجات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        المتبقي بالوحدة الفرعية  </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">
                        اجمالي السعر</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
            </tr>
            </thead>
            <tbody>
            @forelse($data as $item)
                <tr>
                    <td class="tbl_td">{{$loop->iteration}}</td>
                    <td class="tbl_td">{{$item->item}}</td>
                    <td class="tbl_td">{{$item->itemUnit}}</td>
                    <td class="tbl_td">{{round($item->entryQuantity,4) }}</td>
                    <td class="tbl_td">{{round($item->entryPrice,4) }}</td>
                    <td class="tbl_td">{{round($item->issueQuantity,4) }}</td>
                    <td class="tbl_td">{{round($item->issuePrice,4) }}</td>
                    <td class="tbl_td">{{round($item->entryQuantity,4) - round($item->issueQuantity,4)}}</td>
                    <td class="tbl_td">{{round($item->entryPrice,4) - round($item->issuePrice,4) }}</td>
                </tr>
            @empty
            @endforelse
            <tr class="foot">
                <td class="foot">Total</td>
                <td class=""></td>
                <td class=""></td>
                <td class=""></td>
                <td class="foot"> سعر الادخالات </td>
                <td class=""></td>
                <td class="foot"> سعر الاخراجات</td>
                <td class=""></td>
                <td class="foot"> السعر بالمخزن</td>

            </tr>
            <tr class="foot">
                <td class="foot">Price</td>
                <td class=""></td>
                <td class=""></td>
                <td class=""></td>
                <td class="foot">{{$totalEntry }}</td>
                <td class=""></td>
                <td class="foot">{{$totalIssue }}</td>
                <td class=""></td>
                <td class="foot">{{$totalPrice}}</td>

            </tr>

            </tbody>
        </table>
    </div>



    <!-- /DataTable Row -->


@endsection
