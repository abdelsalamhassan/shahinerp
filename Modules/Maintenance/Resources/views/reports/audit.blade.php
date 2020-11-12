@extends('maintenance::reports.main')
@section('content')

    <style>

    .foot{
    background:#eee;font-size:17px !important;
    font-family: 'Open Sans', 'Helvetica Neue', Helvetica, Arial, sans-serif!important;
    font-weight: bolder!important;
    color: red!important;
    }
    </style>

    <div style="width:1024px;margin:auto;margin-top:-4px;" id="coil_sale_data">
        <table style="width:100%;font-family:tahoma;font-size:13px;" cellpadding="0" cellspacing="0" border="0">
            <thead>
            <tr>
                <th colspan="10" class="head_table" style="text-align:center;">
                    <p style="font-size:15px;font-family:Droidkufi;"> Item Report تقرير الأصناف</p>
                    <p style="font-size:12px;margin-top:-10px;">
                         {{$date." :"}}  تـاريـخ الاسـتــعلام عـن حـركــات الاصنـاف حـتـى تاريـخ  </p>
                </th>
            </tr>
            <tr style="background:#eee;">
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> كود الصنف</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Code Alpha</p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> اسم الصنف</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Item Name</p>
                </th>
                {{-- <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> وصف الصنف </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> صورة الصنف </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th> --}}
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> وحدة الصنف </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Item Unit</p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">اجمالي الادخالات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Item Entries</p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">سعر الادخالات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Entries Price</p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">اجمالي الاخراجات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Item Issues</p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">سعر الاخراجات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Issues Price</p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">المتبقي بالمستودعات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Avillable Quantity</p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">اجمالي سعر المتبقى</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">Avillable Quantity Price</p>
                </th>
            </tr>
            </thead>
            <tbody>
            @forelse($audit as $item)
                <tr>
                    <td class="tbl_td">{{$loop->iteration}}</td>
                    <td class="tbl_td">{{$item->alpha_code}}</td>
                    <td class="tbl_td">{{$item->item_name_ar}} / {{$item->item_name_en}}</td>
                    {{-- <td class="tbl_td">{{$item->item_description}}</td>
                    <td>
                        <div class="col-md-6 offset-md-3 book-desc">
                                <div class="card" style="transform: scale(1.2);">
                                    <img class="card-img-top" src="{{ url(Storage::url($item->item_image)) }}" class="img-thumbnail" style="width: 80px;height:80px;">
                                </div>
                        </div>
                    </td> --}}
                    <td class="tbl_td">{{$item->itemSecondaryUnit->unit_name_en."/".$item->itemSecondaryUnit->unit_name_ar}}</td>
                    <td class="tbl_td">{{$item->entries_quantity_by_date}}</td>
                    <td class="tbl_td">{{round($item->total_entry_price_by_date,4)}}</td>
                    <td class="tbl_td">{{$item->issue_quantity_by_date}}</td>
                    <td class="tbl_td">{{round($item->total_issue_price_by_date,4)}}</td>
                    <td class="tbl_td">{{$item->entries_quantity_by_date - $item->issue_quantity_by_date }}</td>
                    <td class="tbl_td">{{ round($item->total_entry_price_by_date,4)-round($item->total_issue_price_by_date,4) }}</td>
                </tr>
            @empty
            @endforelse
            <tr class="foot">
                <td class="foot">Total</td>
                <td class=""></td>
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
                <td class=""></td>
                <td class="foot">{{round($audit->sum('total_entry_price_by_date'),4)}}</td>
                <td class=""></td>
                <td class="foot">{{round($audit->sum('total_issue_price_by_date'),4)}}</td>
                <td class=""></td>
                <td class="foot">{{round($audit->sum('total_entry_price_by_date'),4) - round($audit->sum('total_issue_price_by_date'),4) }}</td>

            </tr>
            </tbody>
        </table>
    </div>

    <!-- /DataTable Row -->


@endsection
