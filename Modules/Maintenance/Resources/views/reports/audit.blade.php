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
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;">الرقم</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;">#</p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> كود الصنف</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"></p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> وصف الصنف </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;"> وحدة الصنف </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">اجمالي الادخالات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">سعر الادخالات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">اجمالي الاخراجات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">سعر الاخراجات</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">المتبقي  </p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
                <th class="second_head_table" style="text-align:center;border-left:2px solid #ccc;">
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;font-family:Droidkufi;direction:rtl;">اجمالي السعر</p>
                    <p style="margin-top:0px;margin-bottom:0px;font-size:11px;"> </p>
                </th>
            </tr>
            </thead>
            <tbody>
            @forelse($data as $item)
                <tr>
                    <td class="tbl_td">{{$loop->iteration}}</td>
                    <td class="tbl_td">{{$item->itemCode}}</td>
                    <td class="tbl_td">{{$item->itemDescription}}</td>
                    <td class="tbl_td">{{$item->itemUnit}}</td>
                    <td class="tbl_td">{{round($item->itemEntryQuantity,4) }}</td>
                    <td class="tbl_td">{{round($item->itemEntryPrice,4) }}</td>
                    <td class="tbl_td">{{round($item->itemIssueQuantity,4) }}</td>
                    <td class="tbl_td">{{round($item->itemIssuePrice,4) }}</td>

                    <td class="tbl_td">{{round($item->itemEntryQuantity,4) - round($item->itemIssueQuantity,4)}}</td>
                    <td class="tbl_td">{{round($item->itemEntryPrice,4) - round($item->itemIssuePrice,4) }}</td>


                    <td>{{$item->item_name_ar}} / {{$item->item_name_en}}</td>
                                        <td>{{$item->alpha_code}} </td>
                                        <td>{{$item->item_description}}</td>
                                        <td>
                                            <div class="col-md-6 offset-md-3 book-desc">
                                                    <div class="card" style="transform: scale(1.2);">
                                                        <img class="card-img-top" src="{{ url(Storage::url($item->item_image)) }}" class="img-thumbnail" style="width: 80px;height:80px;">
                                                    </div>
                                            </div>
                                        </td>

                                        <td>{{$item->secondary_quantity}} -- {{$item->itemSecondaryUnit->unit_name_en}}</td>

                                        <td>{{$item->total_entry_price}} </td>
                                        <td>{{$item->total_issue_price}} </td>
                                        <td>{{$item->price}} </td>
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
